@extends('layouts.customer')

@section('title', 'ติดตามออเดอร์ - Coffee Shop')

@section('content')
<div class="py-6">
    <div class="card mb-4">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-espresso text-lg">Order #{{ $order->order_number }}</h2>
            <span class="{{ $order->status_badge_class }}">{{ $order->status_label }}</span>
        </div>

        @if(in_array($order->status, ['confirmed', 'preparing', 'ready', 'completed']))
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
        @endif

        <div class="space-y-2 text-sm border-t border-cream pt-4">
            @foreach($order->items as $item)
                <div class="flex justify-between">
                    <span class="text-warm-gray">{{ $item->product_name }} x{{ $item->quantity }}</span>
                    <span class="font-display text-espresso">฿{{ number_format($item->item_total) }}</span>
                </div>
            @endforeach
            <div class="border-t border-cream pt-2 flex justify-between font-bold text-espresso">
                <span>ยอดรวม</span>
                <span class="font-display text-caramel">฿{{ number_format($order->total_amount) }}</span>
            </div>
        </div>
    </div>

    <div class="flex gap-3">
        <a href="{{ route('order.track', $order) }}" class="btn-outline btn-sm flex-1 text-center">รีเฟรช</a>
        <a href="{{ route('menu.index') }}" class="btn-secondary btn-sm flex-1 text-center">สั่งเพิ่ม</a>
    </div>
</div>
@endsection
