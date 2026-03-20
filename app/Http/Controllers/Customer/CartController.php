<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\DeliveryLocation;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function show()
    {
        $items = $this->cartService->getItems();
        $deliveryLocations = DeliveryLocation::active()->get();

        $itemTotals = [];
        foreach ($items as $cartId => $item) {
            $itemTotals[$cartId] = $this->cartService->getItemTotal($item);
        }

        return view('customer.cart', [
            'items' => $items,
            'itemTotals' => $itemTotals,
            'subtotal' => $this->cartService->getSubtotal(),
            'totalCups' => $this->cartService->getTotalCups(),
            'cartCount' => $this->cartService->count(),
            'deliveryLocations' => $deliveryLocations,
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'sweetness_level' => 'required|string',
            'additional_shot' => 'nullable|boolean',
        ]);

        $product = Product::with('activeOptions')->findOrFail($request->product_id);

        // Check stock
        if ($product->stock_available < $request->quantity) {
            return back()->with('error', 'สินค้าหมด stock');
        }

        // Collect selected options
        $selectedOptions = [];
        if ($request->has('options')) {
            foreach ($request->options as $optionId) {
                $option = $product->activeOptions->find($optionId);
                if ($option) {
                    $selectedOptions[] = [
                        'id' => $option->id,
                        'name' => $option->name,
                        'additional_price' => (float) $option->additional_price,
                    ];
                }
            }
        }

        $this->cartService->add([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_price' => (float) $product->price,
            'product_image' => $product->image,
            'quantity' => (int) $request->quantity,
            'sweetness_level' => $request->sweetness_level,
            'additional_shot' => (bool) $request->additional_shot,
            'options' => $selectedOptions,
            'note' => $request->note ?? '',
        ]);

        return redirect()->route('menu.index', ['ref' => $request->ref])
            ->with('success', "เพิ่ม {$product->name} ลงตะกร้าแล้ว");
    }

    public function remove(Request $request)
    {
        $this->cartService->remove($request->cart_id);

        return back()->with('success', 'ลบสินค้าออกจากตะกร้าแล้ว');
    }

    public function updateQuantity(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);

        $this->cartService->updateQuantity($request->cart_id, $request->quantity);

        return back()->with('success', 'อัปเดตจำนวนแล้ว');
    }
}
