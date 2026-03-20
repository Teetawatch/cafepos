@extends('layouts.customer')

@section('title', 'เมนู - Coffee Shop')

@section('content')
<div class="py-6">
    {{-- Hero Section --}}
    <div class="bg-gradient-to-br from-espresso to-espresso/90 rounded-2xl p-6 mb-6 text-white">
        <h1 class="text-2xl font-extrabold mb-1">Coffee Shop</h1>
        <p class="text-cream text-sm">เลือกเครื่องดื่มที่คุณชื่นชอบ</p>
        @if($ref)
            <div class="mt-3 inline-flex items-center gap-2 bg-white/15 px-3 py-1.5 rounded-lg text-xs font-medium">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                {{ $ref }}
            </div>
        @endif
    </div>

    {{-- Category Tabs + Product Grid --}}
    <div x-data="{ activeCategory: 'all' }">
        {{-- Category Tabs --}}
        <div class="flex gap-2 overflow-x-auto pb-3 mb-6 scrollbar-hide">
            <button @click="activeCategory = 'all'"
                    :class="activeCategory === 'all' ? 'bg-espresso text-white' : 'bg-white text-warm-gray hover:bg-cream'"
                    class="flex-shrink-0 px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200 cursor-pointer">
                ทั้งหมด
            </button>
            @foreach($categories as $category)
                <button @click="activeCategory = '{{ $category->id }}'"
                        :class="activeCategory === '{{ $category->id }}' ? 'bg-espresso text-white' : 'bg-white text-warm-gray hover:bg-cream'"
                        class="flex-shrink-0 px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200 cursor-pointer whitespace-nowrap">
                    {{ $category->name }}
                </button>
            @endforeach
        </div>

        {{-- Product Grid --}}
        @foreach($categories as $category)
        <div x-show="activeCategory === 'all' || activeCategory === '{{ $category->id }}'" x-transition class="mb-8">
            <h2 class="text-lg font-bold text-espresso mb-4">{{ $category->name }}</h2>
            <div class="grid grid-cols-2 gap-3">
                @foreach($category->activeProducts as $product)
                    <a href="{{ route('product.show', $product) }}"
                       class="card-hover group block">
                        <div class="aspect-square rounded-xl bg-cream mb-3 overflow-hidden">
                            @if($product->image)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-12 h-12 text-caramel/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <h3 class="font-semibold text-sm text-espresso leading-tight mb-1">{{ $product->name }}</h3>
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-caramel font-display">{{ number_format($product->price) }}.-</span>
                            @if(!$product->isInStock())
                                <span class="text-xs text-red-500 font-medium">หมด</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
@endsection
