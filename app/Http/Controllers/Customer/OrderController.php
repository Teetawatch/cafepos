<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function store(Request $request, CartService $cartService)
    {
        $request->validate([
            'delivery_method' => 'required|in:pickup,delivery',
            'delivery_location_id' => 'required_if:delivery_method,delivery|nullable|exists:delivery_locations,id',
            'customer_name' => 'nullable|string|max:100',
            'customer_phone' => 'nullable|string|max:20',
            'note' => 'nullable|string|max:500',
        ]);

        if ($cartService->isEmpty()) {
            return back()->with('error', 'ตะกร้าว่าง กรุณาเลือกสินค้าก่อน');
        }

        try {
            $order = $this->orderService->createOrder([
                'delivery_method' => $request->delivery_method,
                'delivery_location_id' => $request->delivery_location_id,
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'note' => $request->note,
                'ref' => $request->ref,
            ]);

            return redirect()->route('payment.show', $order);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function expire(Order $order)
    {
        $this->orderService->expireOrder($order);

        return redirect()->route('menu.index')->with('info', 'ออเดอร์หมดเวลาแล้ว');
    }

    public function success(Order $order)
    {
        if (!in_array($order->status, ['confirmed', 'preparing', 'ready', 'completed'])) {
            return redirect()->route('menu.index');
        }

        $order->load('items.options', 'deliveryLocation');

        return view('customer.order-success', [
            'order' => $order,
            'cartCount' => 0,
        ]);
    }

    public function track(Order $order)
    {
        $order->load('items.options', 'deliveryLocation');

        return view('customer.order-track', [
            'order' => $order,
            'cartCount' => 0,
        ]);
    }
}
