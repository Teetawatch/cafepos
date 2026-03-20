@extends('layouts.customer')

@section('title', $product->name . ' - Coffee Shop')

@section('content')
<div class="py-6" x-data="{
    quantity: 1,
    sweetness: '100%',
    additionalShot: false,
    selectedOptions: [],
    shotPrice: {{ $additionalShotPrice }},
    get unitPrice() {
        let base = {{ $product->price }};
        let shot = this.additionalShot ? this.shotPrice : 0;
        let opts = this.selectedOptions.reduce((sum, id) => {
            const opt = this.optionPrices[id] || 0;
            return sum + opt;
        }, 0);
        return base + shot + opts;
    },
    get totalPrice() {
        return this.unitPrice * this.quantity;
    },
    optionPrices: {
        @foreach($product->activeOptions as $option)
            '{{ $option->id }}': {{ $option->additional_price }},
        @endforeach
    }
}">
    {{-- Back button --}}
    <a href="{{ route('menu.index') }}" class="inline-flex items-center gap-2 text-warm-gray text-sm mb-4 cursor-pointer hover:text-espresso transition-colors duration-200">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        กลับไปเมนู
    </a>

    {{-- Product Image --}}
    <div class="aspect-square rounded-2xl bg-cream mb-6 overflow-hidden">
        @if($product->image)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-center">
                <svg class="w-20 h-20 text-caramel/30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        @endif
    </div>

    {{-- Product Info --}}
    <div class="mb-6">
        <div class="flex items-start justify-between mb-2">
            <h1 class="text-xl font-bold text-espresso">{{ $product->name }}</h1>
            <span class="text-xl font-bold text-caramel font-display whitespace-nowrap ml-4">{{ number_format($product->price) }}.-</span>
        </div>
        @if($product->description)
            <p class="text-warm-gray text-sm">{{ $product->description }}</p>
        @endif
        <div class="mt-2">
            @if($product->isInStock())
                <span class="text-xs text-green-600 font-medium">เหลือ {{ $product->stock_available }} แก้ว</span>
            @else
                <span class="text-xs text-red-500 font-medium">สินค้าหมด</span>
            @endif
        </div>
    </div>

    @if($product->isInStock())
    <form action="{{ route('cart.add') }}" method="POST">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <input type="hidden" name="ref" value="{{ request('ref') }}">

        {{-- Sweetness Level --}}
        <div class="card mb-4">
            <h3 class="font-semibold text-sm text-espresso mb-3">ระดับความหวาน</h3>
            <div class="grid grid-cols-5 gap-2">
                @foreach(['0%', '25%', '50%', '100%', '125%'] as $level)
                    <label class="cursor-pointer">
                        <input type="radio" name="sweetness_level" value="{{ $level }}" x-model="sweetness" class="hidden peer">
                        <div class="text-center py-2 px-1 rounded-xl border-2 text-xs font-medium transition-all duration-200
                                    peer-checked:border-caramel peer-checked:bg-caramel/10 peer-checked:text-espresso
                                    border-gray-200 text-warm-gray hover:border-caramel/50">
                            {{ $level }}
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Additional Shot --}}
        <div class="card mb-4">
            <label class="flex items-center justify-between cursor-pointer">
                <div>
                    <h3 class="font-semibold text-sm text-espresso">เพิ่มช็อตกาแฟ</h3>
                    <p class="text-xs text-warm-gray">+{{ number_format($additionalShotPrice, 0) }} บาท</p>
                </div>
                <div class="relative">
                    <input type="checkbox" name="additional_shot" value="1" x-model="additionalShot" class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 rounded-full peer-checked:bg-caramel transition-colors duration-200"
                         @click="additionalShot = !additionalShot"></div>
                    <div class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform duration-200"
                         :class="additionalShot ? 'translate-x-5' : ''"
                         @click="additionalShot = !additionalShot"></div>
                </div>
            </label>
        </div>

        {{-- Product Options --}}
        @if($product->activeOptions->count() > 0)
        <div class="card mb-4">
            <h3 class="font-semibold text-sm text-espresso mb-3">ตัวเลือกเพิ่มเติม</h3>
            <div class="space-y-2">
                @foreach($product->activeOptions as $option)
                    <label class="flex items-center justify-between py-2 cursor-pointer">
                        <div class="flex items-center gap-3">
                            <input type="checkbox" name="options[]" value="{{ $option->id }}"
                                   x-model="selectedOptions"
                                   :value="'{{ $option->id }}'"
                                   class="w-5 h-5 rounded border-gray-300 text-caramel focus:ring-caramel cursor-pointer">
                            <span class="text-sm text-espresso">{{ $option->name }}</span>
                        </div>
                        @if($option->additional_price > 0)
                            <span class="text-xs text-warm-gray">+{{ number_format($option->additional_price) }} บาท</span>
                        @endif
                    </label>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Note --}}
        <div class="card mb-4">
            <h3 class="font-semibold text-sm text-espresso mb-3">หมายเหตุ</h3>
            <input type="text" name="note" placeholder="เช่น ไม่ใส่นม, เพิ่มน้ำแข็ง..." class="input-field">
        </div>

        {{-- Quantity --}}
        <div class="card mb-6">
            <h3 class="font-semibold text-sm text-espresso mb-3">จำนวน</h3>
            <div class="flex items-center gap-4">
                <button type="button" @click="quantity = Math.max(1, quantity - 1)"
                        class="w-10 h-10 rounded-xl bg-cream flex items-center justify-center cursor-pointer hover:bg-caramel/20 transition-colors duration-200">
                    <svg class="w-5 h-5 text-espresso" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                </button>
                <input type="number" name="quantity" x-model.number="quantity" min="1" max="{{ $product->stock_available }}"
                       class="w-16 text-center text-lg font-bold text-espresso border-0 bg-transparent focus:ring-0">
                <button type="button" @click="quantity = Math.min({{ $product->stock_available }}, quantity + 1)"
                        class="w-10 h-10 rounded-xl bg-cream flex items-center justify-center cursor-pointer hover:bg-caramel/20 transition-colors duration-200">
                    <svg class="w-5 h-5 text-espresso" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </button>
            </div>
        </div>

        {{-- Add to Cart Button --}}
        <div class="fixed bottom-0 left-0 right-0 bg-white/80 backdrop-blur-lg border-t border-cream p-4">
            <div class="max-w-lg mx-auto">
                <button type="submit" class="btn-primary w-full flex items-center justify-center gap-3 text-base">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <span>เพิ่มลงตะกร้า</span>
                    <span class="font-display" x-text="'฿' + totalPrice.toLocaleString()"></span>
                </button>
            </div>
        </div>
    </form>
    @endif
</div>
@endsection
