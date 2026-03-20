<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductOption;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->latest()->paginate(15);
        $categories = Category::ordered()->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::active()->ordered()->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock_total' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        $product = Product::create($validated);

        // Handle options
        if ($request->has('options')) {
            foreach ($request->options as $option) {
                if (!empty($option['name'])) {
                    ProductOption::create([
                        'product_id' => $product->id,
                        'name' => $option['name'],
                        'additional_price' => $option['additional_price'] ?? 0,
                        'is_active' => true,
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'เพิ่มสินค้าสำเร็จ');
    }

    public function show(Product $product)
    {
        return redirect()->route('admin.products.edit', $product);
    }

    public function edit(Product $product)
    {
        $categories = Category::active()->ordered()->get();
        $product->load('options');
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        $product->update($validated);

        // Handle options
        if ($request->has('options')) {
            $existingIds = [];
            foreach ($request->options as $option) {
                if (!empty($option['name'])) {
                    if (!empty($option['id'])) {
                        ProductOption::where('id', $option['id'])->update([
                            'name' => $option['name'],
                            'additional_price' => $option['additional_price'] ?? 0,
                            'is_active' => isset($option['is_active']),
                        ]);
                        $existingIds[] = $option['id'];
                    } else {
                        $newOption = ProductOption::create([
                            'product_id' => $product->id,
                            'name' => $option['name'],
                            'additional_price' => $option['additional_price'] ?? 0,
                            'is_active' => true,
                        ]);
                        $existingIds[] = $newOption->id;
                    }
                }
            }
            // Remove deleted options
            $product->options()->whereNotIn('id', $existingIds)->delete();
        }

        return redirect()->route('admin.products.index')->with('success', 'อัปเดตสินค้าสำเร็จ');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'ลบสินค้าสำเร็จ');
    }

    public function adjustStock(Request $request, Product $product, StockService $stockService)
    {
        $request->validate([
            'stock_total' => 'required|integer|min:0',
            'note' => 'nullable|string|max:255',
        ]);

        $stockService->adjust($product->id, $request->stock_total, $request->note ?? '');

        return back()->with('success', 'ปรับ stock สำเร็จ');
    }
}
