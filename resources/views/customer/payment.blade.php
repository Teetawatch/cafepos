@extends('layouts.customer')

@section('title', 'ชำระเงิน - Coffee Shop')

@section('content')
<div class="py-6" x-data="{
    secondsLeft: Math.max(0, Math.floor((new Date('{{ $order->expires_at->toIso8601String() }}') - new Date()) / 1000)),
    timer: null,
    get minutes() { return Math.floor(this.secondsLeft / 60) },
    get seconds() { return this.secondsLeft % 60 },
    get formattedTime() {
        return String(this.minutes).padStart(2, '0') + ':' + String(this.seconds).padStart(2, '0');
    },
    init() {
        this.timer = setInterval(() => {
            this.secondsLeft--;
            if (this.secondsLeft <= 0) {
                clearInterval(this.timer);
                document.getElementById('expireForm').submit();
            }
        }, 1000);
    }
}">
    {{-- Timer --}}
    <div class="text-center mb-6">
        <div class="inline-flex items-center gap-2 bg-amber-50 border border-amber-200 px-4 py-2 rounded-xl">
            <svg class="w-5 h-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="text-sm font-medium text-amber-700">ชำระเงินภายใน</span>
            <span class="font-bold font-display text-amber-700 text-lg" x-text="formattedTime"></span>
        </div>
    </div>

    <form id="expireForm" action="{{ route('order.expire', $order) }}" method="POST" class="hidden">@csrf</form>

    {{-- Order Info --}}
    <div class="card mb-4">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-bold text-espresso">Order #{{ $order->order_number }}</h2>
            <span class="{{ $order->status_badge_class }}">{{ $order->status_label }}</span>
        </div>
        <div class="space-y-1 text-sm text-warm-gray">
            <div class="flex justify-between">
                <span>วิธีรับ</span>
                <span class="font-medium text-espresso">{{ $order->delivery_method === 'pickup' ? 'รับที่ร้าน' : 'จัดส่ง' }}</span>
            </div>
            @if($order->deliveryLocation)
                <div class="flex justify-between">
                    <span>จัดส่งที่</span>
                    <span class="font-medium text-espresso">{{ $order->deliveryLocation->name }}</span>
                </div>
            @endif
        </div>
    </div>

    {{-- Items --}}
    <div class="card mb-4">
        <h3 class="font-semibold text-sm text-espresso mb-3">รายการสั่งซื้อ</h3>
        <div class="space-y-3">
            @foreach($order->items as $item)
                <div class="flex justify-between text-sm">
                    <div>
                        <span class="text-espresso">{{ $item->product_name }}</span>
                        <span class="text-warm-gray">x{{ $item->quantity }}</span>
                        <div class="text-xs text-warm-gray">
                            หวาน {{ $item->sweetness_level }}
                            @if($item->additional_shot) | + ช็อต @endif
                        </div>
                    </div>
                    <span class="font-display text-espresso font-medium">฿{{ number_format($item->item_total) }}</span>
                </div>
            @endforeach
        </div>
        <div class="border-t border-cream mt-3 pt-3 space-y-1">
            <div class="flex justify-between text-sm text-warm-gray">
                <span>รวมสินค้า</span>
                <span class="font-display">฿{{ number_format($order->subtotal) }}</span>
            </div>
            @if($order->delivery_fee > 0)
                <div class="flex justify-between text-sm text-warm-gray">
                    <span>ค่าจัดส่ง</span>
                    <span class="font-display">฿{{ number_format($order->delivery_fee) }}</span>
                </div>
            @endif
            <div class="flex justify-between font-bold text-base text-espresso pt-1">
                <span>ยอดรวม</span>
                <span class="font-display text-caramel">฿{{ number_format($order->total_amount) }}</span>
            </div>
        </div>
    </div>

    {{-- QR Payment --}}
    <div class="card text-center mb-4">
        <h3 class="font-semibold text-espresso mb-1">สแกนจ่ายผ่าน PromptPay</h3>
        <p class="text-xs text-warm-gray mb-4">สแกน QR Code ด้านล่างเพื่อชำระเงิน</p>
        <div class="bg-white rounded-2xl p-4 inline-block shadow-card mb-4">
            <img src="{{ $qrUrl }}" alt="PromptPay QR Code" class="w-56 h-56 mx-auto">
        </div>
        <div class="text-2xl font-bold font-display text-caramel">฿{{ number_format($order->total_amount, 2) }}</div>
        <p class="text-xs text-warm-gray mt-2">หลังชำระเงินแล้ว กรุณารอการยืนยันจากร้านค้า</p>
    </div>

    {{-- Refresh / Check --}}
    <div class="text-center">
        <a href="{{ route('payment.show', $order) }}" class="btn-outline btn-sm inline-flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            รีเฟรช
        </a>
    </div>
</div>
@endsection
