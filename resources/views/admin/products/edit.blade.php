@extends('layouts.admin')

@section('page-title', 'แก้ไขสินค้า: ' . $product->name)

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 text-warm-gray text-sm mb-4 cursor-pointer hover:text-espresso transition-colors duration-200">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        กลับ
    </a>

    {{-- Stock Adjust --}}
    <div class="card mb-4">
        <h3 class="text-sm font-medium text-espresso mb-3">ปรับ Stock (ปัจจุบัน: {{ $product->stock_total }} | จอง: {{ $product->stock_reserved }} | พร้อมขาย: {{ $product->stock_available }})</h3>
        <form action="{{ route('admin.products.adjustStock', $product) }}" method="POST" class="flex gap-3">
            @csrf
            <input type="number" name="stock_total" value="{{ $product->stock_total }}" min="0" required class="input-field w-28">
            <input type="text" name="note" placeholder="หมายเหตุ" class="input-field flex-1">
            <button type="submit" class="btn-secondary btn-sm">ปรับ</button>
        </form>
    </div>

    <div class="card" x-data="{ options: @js($product->options->map(fn($o) => ['id' => $o->id, 'name' => $o->name, 'additional_price' => $o->additional_price, 'is_active' => $o->is_active])->values()) }">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <div>
                <label class="text-sm font-medium text-espresso mb-1 block">ชื่อสินค้า *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="input-field">
            </div>
            <div>
                <label class="text-sm font-medium text-espresso mb-1 block">หมวดหมู่ *</label>
                <select name="category_id" required class="input-field">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-medium text-espresso mb-1 block">รายละเอียด</label>
                <textarea name="description" rows="3" class="input-field">{{ old('description', $product->description) }}</textarea>
            </div>
            <div>
                <label class="text-sm font-medium text-espresso mb-1 block">ราคา (บาท) *</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required class="input-field">
            </div>
            <div>
                <label class="text-sm font-medium text-espresso mb-1 block">รูปภาพ</label>
                @if($product->image)
                    <div class="mb-2">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-24 h-24 object-cover rounded-xl">
                    </div>
                @endif
                <input type="file" name="image" accept="image/*" class="input-field">
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ $product->is_active ? 'checked' : '' }} class="w-4 h-4 rounded border-gray-300 text-caramel focus:ring-caramel cursor-pointer">
                <label for="is_active" class="text-sm text-espresso cursor-pointer">เปิดขาย</label>
            </div>

            {{-- Options --}}
            <div class="border-t border-cream pt-4">
                <h3 class="text-sm font-medium text-espresso mb-3">ตัวเลือกเพิ่มเติม</h3>
                <template x-for="(opt, idx) in options" :key="idx">
                    <div class="flex gap-3 mb-2 items-center">
                        <input type="hidden" :name="'options[' + idx + '][id]'" :value="opt.id || ''">
                        <input type="text" :name="'options[' + idx + '][name]'" x-model="opt.name" placeholder="ชื่อตัวเลือก" class="input-field flex-1">
                        <input type="number" :name="'options[' + idx + '][additional_price]'" x-model="opt.additional_price" step="0.01" min="0" class="input-field w-28">
                        <label class="flex items-center gap-1 cursor-pointer text-xs text-warm-gray whitespace-nowrap">
                            <input type="checkbox" :name="'options[' + idx + '][is_active]'" :checked="opt.is_active" class="w-4 h-4 rounded border-gray-300 text-caramel cursor-pointer">
                            เปิด
                        </label>
                        <button type="button" @click="options.splice(idx, 1)" class="text-red-400 hover:text-red-600 cursor-pointer transition-colors duration-200">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </template>
                <button type="button" @click="options.push({ id: '', name: '', additional_price: 0, is_active: true })" class="text-sm text-caramel hover:text-espresso cursor-pointer transition-colors duration-200 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    เพิ่มตัวเลือก
                </button>
            </div>

            <div class="flex gap-3 pt-4 border-t border-cream">
                <button type="submit" class="btn-primary">อัปเดต</button>
                <a href="{{ route('admin.products.index') }}" class="btn-outline">ยกเลิก</a>
            </div>
        </form>
    </div>
</div>
@endsection
