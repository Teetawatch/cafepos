@extends('layouts.customer')

@section('title', 'สั่งซื้อสำเร็จ - Coffee Shop')

@section('content')
<div class="py-6 text-center">
    {{-- Success Icon --}}
    <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg class="w-10 h-10 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
    </div>
    <h1 class="text-xl font-bold text-espresso mb-1">ชำระเงินสำเร็จ!</h1>
    <p class="text-warm-gray text-sm mb-6">ขอบคุณสำหรับการสั่งซื้อ</p>

    {{-- Order Status --}}
    <div class="card mb-4 text-left">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-espresso">Order #{{ $order->order_number }}</h2>
            <span class="{{ $order->status_badge_class }}">{{ $order->status_label }}</span>
        </div>

        {{-- Status Steps --}}
        <div class="flex items-center justify-between mb-6 px-2">
            @php
                $steps = ['confirmed' => 'ชำระแล้ว', 'preparing' => 'เตรียม', 'ready' => 'พร้อมรับ', 'completed' => 'เสร็จ'];
                $currentIndex = array_search($order->status, array_keys($steps));
                if ($currentIndex === false) $currentIndex = 0;
            @endphp
            @foreach($steps as $key => $label)
                @php $index = array_search($key, array_keys($steps)); @endphp
                <div class="flex flex-col items-center flex-1">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold mb-1
                        {{ $index <= $currentIndex ? 'bg-espresso text-white' : 'bg-cream text-warm-gray' }}">
                        @if($index < $currentIndex)
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        @else
                            {{ $index + 1 }}
                        @endif
                    </div>
                    <span class="text-xs {{ $index <= $currentIndex ? 'text-espresso font-medium' : 'text-warm-gray' }}">{{ $label }}</span>
                </div>
            @endforeach
        </div>

        {{-- Order Details --}}
        <div class="space-y-2 text-sm border-t border-cream pt-4">
            @foreach($order->items as $item)
                <div class="flex justify-between">
                    <span class="text-warm-gray">{{ $item->product_name }} x{{ $item->quantity }}</span>
                    <span class="font-display text-espresso">฿{{ number_format($item->item_total) }}</span>
                </div>
            @endforeach
            <div class="border-t border-cream pt-2 mt-2 flex justify-between font-bold text-espresso">
                <span>ยอดรวม</span>
                <span class="font-display text-caramel">฿{{ number_format($order->total_amount) }}</span>
            </div>
        </div>
    </div>

    <a href="{{ route('menu.index') }}" class="btn-primary inline-flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
        สั่งอีกครั้ง
    </a>
</div>
@endsection
