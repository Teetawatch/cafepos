@extends('layouts.admin')

@section('page-title', 'จัดการสินค้า')

@section('content')
{{-- Filters --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap items-end gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="ค้นหาชื่อสินค้า..." class="input-field w-52">
        <select name="category_id" class="input-field w-40">
            <option value="">ทุกหมวดหมู่</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary btn-sm">ค้นหา</button>
    </form>
    <a href="{{ route('admin.products.create') }}" class="btn-secondary btn-sm inline-flex items-center gap-2 cursor-pointer">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        เพิ่มสินค้า
    </a>
</div>

{{-- Products Table --}}
<div class="card overflow-hidden p-0">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-cream/50 text-left text-warm-gray">
                    <th class="px-4 py-3 font-medium">สินค้า</th>
                    <th class="px-4 py-3 font-medium">หมวดหมู่</th>
                    <th class="px-4 py-3 font-medium text-right">ราคา</th>
                    <th class="px-4 py-3 font-medium text-right">Stock</th>
                    <th class="px-4 py-3 font-medium text-center">สถานะ</th>
                    <th class="px-4 py-3 font-medium text-center">จัดการ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr class="border-t border-cream hover:bg-cream/30 transition-colors duration-200">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-cream overflow-hidden flex-shrink-0">
                                @if($product->image)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <svg class="w-5 h-5 text-caramel/30" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                @endif
                            </div>
                            <span class="font-medium text-espresso">{{ $product->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-warm-gray">{{ $product->category->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-right font-display font-bold text-espresso">฿{{ number_format($product->price) }}</td>
                    <td class="px-4 py-3 text-right">
                        <span class="font-display {{ $product->stock_available <= 5 ? 'text-red-500 font-bold' : 'text-espresso' }}">{{ $product->stock_available }}</span>
                        <span class="text-warm-gray text-xs">/{{ $product->stock_total }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($product->is_active)
                            <span class="badge-confirmed">เปิด</span>
                        @else
                            <span class="badge-expired">ปิด</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-caramel hover:text-espresso cursor-pointer transition-colors duration-200">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="event.preventDefault(); confirmDelete(this, 'ลบสินค้า \'{{ addslashes($product->name) }}\' ออกจากระบบ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 cursor-pointer transition-colors duration-200">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-warm-gray">ไม่พบสินค้า</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $products->withQueryString()->links() }}</div>
@endsection
