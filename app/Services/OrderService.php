<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemOption;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ShopSetting;
use Illuminate\Support\Facades\DB;

class OrderService
{
    protected StockService $stockService;
    protected CartService $cartService;
    protected DeliveryFeeService $deliveryFeeService;

    public function __construct(
        StockService $stockService,
        CartService $cartService,
        DeliveryFeeService $deliveryFeeService
    ) {
        $this->stockService = $stockService;
        $this->cartService = $cartService;
        $this->deliveryFeeService = $deliveryFeeService;
    }

    public function createOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $cartItems = $this->cartService->getItems();

            if (empty($cartItems)) {
                throw new \Exception('ตะกร้าว่าง');
            }

            $subtotal = $this->cartService->getSubtotal();
            $totalCups = $this->cartService->getTotalCups();
            $deliveryLocationId = $data['delivery_method'] === 'delivery'
                ? ($data['delivery_location_id'] ?? null)
                : null;
            $deliveryFee = $this->deliveryFeeService->calculate($totalCups, $deliveryLocationId);

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'delivery_method' => $data['delivery_method'] ?? 'pickup',
                'delivery_location_id' => $deliveryLocationId,
                'delivery_fee' => $deliveryFee,
                'subtotal' => $subtotal,
                'total_amount' => $subtotal + $deliveryFee,
                'status' => 'pending_payment',
                'expires_at' => now()->addMinutes(5),
                'customer_name' => $data['customer_name'] ?? null,
                'customer_phone' => $data['customer_phone'] ?? null,
                'note' => $data['note'] ?? null,
                'ref' => $data['ref'] ?? null,
            ]);

            foreach ($cartItems as $item) {
                $product = Product::find($item['product_id']);
                if (!$product) continue;

                $shotPrice = $item['additional_shot'] ? (float) ShopSetting::get('additional_shot_price', 10) : 0;
                $optionsPrice = collect($item['options'] ?? [])->sum('additional_price');
                $itemTotal = ($product->price + $shotPrice + $optionsPrice) * $item['quantity'];

                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_price' => $product->price,
                    'quantity' => $item['quantity'],
                    'sweetness_level' => $item['sweetness_level'] ?? '100%',
                    'additional_shot' => $item['additional_shot'] ?? false,
                    'additional_shot_price' => $shotPrice,
                    'item_total' => $itemTotal,
                    'note' => $item['note'] ?? null,
                ]);

                // Save options
                foreach ($item['options'] ?? [] as $option) {
                    OrderItemOption::create([
                        'order_item_id' => $orderItem->id,
                        'product_option_id' => $option['id'],
                        'option_name' => $option['name'],
                        'additional_price' => $option['additional_price'],
                    ]);
                }

                // Reserve stock
                $this->stockService->reserve($product->id, $item['quantity'], $order->id);
            }

            // Create pending payment
            Payment::create([
                'order_id' => $order->id,
                'amount' => $order->total_amount,
                'payment_method' => 'promptpay',
                'status' => 'pending',
            ]);

            // Clear cart
            $this->cartService->clear();

            return $order;
        });
    }

    public function expireOrder(Order $order): void
    {
        if ($order->status !== 'pending_payment') {
            return;
        }

        DB::transaction(function () use ($order) {
            $order->update(['status' => 'expired']);

            // Release reserved stock
            foreach ($order->items as $item) {
                $this->stockService->release($item->product_id, $item->quantity, $order->id);
            }

            // Mark payment as failed
            $order->payments()->where('status', 'pending')->update(['status' => 'failed']);
        });
    }

    public function confirmPayment(Order $order, string $note = ''): void
    {
        if ($order->status !== 'pending_payment') {
            throw new \Exception('ออเดอร์นี้ไม่อยู่ในสถานะรอชำระเงิน');
        }

        if ($order->isExpired()) {
            $this->expireOrder($order);
            throw new \Exception('ออเดอร์หมดเวลาแล้ว');
        }

        DB::transaction(function () use ($order, $note) {
            $order->update(['status' => 'confirmed']);

            // Deduct stock
            foreach ($order->items as $item) {
                $this->stockService->deduct($item->product_id, $item->quantity, $order->id);
            }

            // Update payment
            $order->payment()->update([
                'status' => 'verified',
                'verified_at' => now(),
                'note' => $note,
            ]);
        });
    }

    public function updateStatus(Order $order, string $status): void
    {
        $order->update(['status' => $status]);
    }

    public function cancelOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            // If pending payment, release reserved stock
            if ($order->status === 'pending_payment') {
                foreach ($order->items as $item) {
                    $this->stockService->release($item->product_id, $item->quantity, $order->id);
                }
            }

            $order->update(['status' => 'cancelled']);
            $order->payments()->where('status', 'pending')->update(['status' => 'failed']);
        });
    }
}
