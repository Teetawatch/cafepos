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

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-xl text-sm text-green-700 flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700 flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Slip Upload --}}
    <div class="card mb-4" x-data="{
        preview: null,
        fileName: null,
        handleFile(e) {
            const file = e.target.files[0];
            if (!file) return;
            this.fileName = file.name;
            const reader = new FileReader();
            reader.onload = (ev) => { this.preview = ev.target.result; };
            reader.readAsDataURL(file);
        }
    }">
        <h3 class="font-semibold text-espresso mb-1">แนบสลิปการโอนเงิน</h3>
        <p class="text-xs text-warm-gray mb-4">อัปโหลดสลิปเพื่อยืนยันการชำระเงิน (jpg, png, webp ไม่เกิน 5MB)</p>

        @if($order->payment && $order->payment->slip_image)
            {{-- Slip already uploaded --}}
            <div class="flex flex-col items-center gap-3">
                <div class="relative">
                    <img src="{{ asset('storage/' . $order->payment->slip_image) }}" alt="สลิปการโอนเงิน" class="w-48 rounded-xl shadow-card border border-cream mx-auto">
                    <div class="absolute -top-2 -right-2 bg-green-500 text-white rounded-full p-1">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    </div>
                </div>
                <p class="text-xs text-green-600 font-medium">อัปโหลดสลิปแล้ว รอการยืนยันจากร้านค้า</p>
                <form action="{{ route('payment.uploadSlip', $order) }}" method="POST" enctype="multipart/form-data" class="w-full">
                    @csrf
                    <label class="block w-full cursor-pointer">
                        <span class="btn-outline btn-sm w-full text-center block">เปลี่ยนสลิป</span>
                        <input type="file" name="slip" accept="image/*" class="hidden" @change="handleFile($event); $el.closest('form').submit()">
                    </label>
                </form>
            </div>
        @else
            {{-- Upload form --}}
            <form action="{{ route('payment.uploadSlip', $order) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @error('slip')
                    <div class="mb-3 p-2 bg-red-50 border border-red-200 rounded-lg text-xs text-red-600">{{ $message }}</div>
                @enderror
                <label class="block cursor-pointer">
                    <div class="border-2 border-dashed border-cream rounded-xl p-6 text-center hover:border-caramel transition-colors duration-200"
                         :class="preview ? 'border-caramel' : ''">
                        <template x-if="!preview">
                            <div>
                                <svg class="w-10 h-10 text-warm-gray mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <p class="text-sm text-warm-gray">แตะเพื่อเลือกรูปสลิป</p>
                                <p class="text-xs text-warm-gray mt-1" x-text="fileName || ''"></p>
                            </div>
                        </template>
                        <template x-if="preview">
                            <div>
                                <img :src="preview" class="w-40 mx-auto rounded-xl shadow-card mb-2">
                                <p class="text-xs text-warm-gray" x-text="fileName"></p>
                            </div>
                        </template>
                    </div>
                    <input type="file" name="slip" accept="image/*" class="hidden" @change="handleFile($event)">
                </label>
                <button type="submit" class="btn-primary w-full mt-4" :disabled="!preview" :class="!preview ? 'opacity-50 cursor-not-allowed' : ''">
                    ส่งสลิปยืนยันการชำระเงิน
                </button>
            </form>
        @endif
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
