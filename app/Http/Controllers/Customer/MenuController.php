<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ShopSetting;
use App\Services\CartService;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request, CartService $cartService)
    {
        $ref = $request->query('ref');
        $categories = Category::active()->ordered()->with('activeProducts.activeOptions')->get();

        return view('customer.menu', [
            'categories' => $categories,
            'ref' => $ref,
            'cartCount' => $cartService->count(),
        ]);
    }

    public function show(Product $product, CartService $cartService)
    {
        $product->load('activeOptions', 'category');

        return view('customer.product-detail', [
            'product' => $product,
            'cartCount' => $cartService->count(),
            'additionalShotPrice' => (float) ShopSetting::get('additional_shot_price', 10),
        ]);
    }
}
