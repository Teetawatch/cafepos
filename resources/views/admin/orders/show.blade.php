@extends('layouts.admin')

@section('page-title', 'Order #' . $order->order_number)

@section('content')
<div class="max-w-3xl">
    {{-- Back --}}
    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 text-warm-gray text-sm mb-4 cursor-pointer hover:text-espresso transition-colors duration-200">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        กลับ
    </a>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        {{-- Order Info --}}
        <div class="card md:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-lg text-espresso">Order #{{ $order->order_number }}</h3>
                <span class="{{ $order->status_badge_class }}">{{ $order->status_label }}</span>
            </div>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-warm-gray">ลูกค้า</span>
                    <p class="font-medium text-espresso">{{ $order->customer_name ?: '-' }}</p>
                </div>
                <div>
                    <span class="text-warm-gray">เบอร์โทร</span>
                    <p class="font-medium text-espresso">{{ $order->customer_phone ?: '-' }}</p>
                </div>
                <div>
                    <span class="text-warm-gray">วิธีรับ</span>
                    <p class="font-medium text-espresso">{{ $order->delivery_method === 'pickup' ? 'รับที่ร้าน' : 'จัดส่ง' }}</p>
                </div>
                @if($order->deliveryLocation)
                <div>
                    <span class="text-warm-gray">จัดส่งที่</span>
                    <p class="font-medium text-espresso">{{ $order->deliveryLocation->name }}</p>
                </div>
                @endif
                <div>
                    <span class="text-warm-gray">Ref</span>
                    <p class="font-medium text-espresso">{{ $order->ref ?: '-' }}</p>
                </div>
                <div>
                    <span class="text-warm-gray">เวลาสั่ง</span>
                    <p class="font-medium text-espresso">{{ $order->created_at->thaiDateTime() }}</p>
                </div>
            </div>
            @if($order->note)
                <div class="mt-4 p-3 bg-cream rounded-xl text-sm">
                    <span class="text-warm-gray">หมายเหตุ:</span> {{ $order->note }}
                </div>
            @endif
        </div>

        {{-- Status Change --}}
        <div class="card">
            <h3 class="font-bold text-sm text-espresso mb-3">เปลี่ยนสถานะ</h3>
            @if(in_array($order->status, ['pending_payment', 'confirmed', 'preparing', 'ready']))
<div class="space-y-3">
                @if($order->status === 'pending_payment')
                    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                        @csrf
                        <button type="submit" name="status" value="confirmed" class="btn-primary btn-sm w-full">ยืนยันชำระเงิน</button>
                    </form>
                    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" onsubmit="event.preventDefault(); confirmAction(this, 'ยืนยันยกเลิก', 'ต้องการยกเลิกออเดอร์นี้?', 'ยกเลิกออเดอร์', '#dc2626')">
                        @csrf
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" class="btn-danger btn-sm w-full">ยกเลิก</button>
                    </form>
                @elseif($order->status === 'confirmed')
                    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                        @csrf
                        <button type="submit" name="status" value="preparing" class="btn-secondary btn-sm w-full">กำลังเตรียม</button>
                    </form>
                    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" onsubmit="event.preventDefault(); confirmAction(this, 'ยืนยันยกเลิก', 'ต้องการยกเลิกออเดอร์นี้?', 'ยกเลิกออเดอร์', '#dc2626')">
                        @csrf
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" class="btn-danger btn-sm w-full">ยกเลิก</button>
                    </form>
                @elseif($order->status === 'preparing')
                    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                        @csrf
                        <button type="submit" name="status" value="ready" class="btn-primary btn-sm w-full">พร้อมรับ</button>
                    </form>
                @elseif($order->status === 'ready')
                    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                        @csrf
                        <button type="submit" name="status" value="completed" class="btn-primary btn-sm w-full">เสร็จสิ้น</button>
                    </form>
                @endif
            </div>
            @else
                <p class="text-sm text-warm-gray">ออเดอร์นี้ไม่สามารถเปลี่ยนสถานะได้</p>
            @endif
        </div>
    </div>

    {{-- Items --}}
    <div class="card mb-6">
        <h3 class="font-bold text-espresso mb-4">รายการสินค้า</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-warm-gray border-b border-cream">
                        <th class="pb-2 font-medium">สินค้า</th>
                        <th class="pb-2 font-medium text-center">จำนวน</th>
                        <th class="pb-2 font-medium">รายละเอียด</th>
                        <th class="pb-2 font-medium text-right">ราคา</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr class="border-b border-cream/50">
                        <td class="py-3 text-espresso font-medium">{{ $item->product_name }}</td>
                        <td class="py-3 text-center font-display">{{ $item->quantity }}</td>
                        <td class="py-3 text-xs text-warm-gray">
                            หวาน {{ $item->sweetness_level }}
                            @if($item->additional_shot) | +ช็อต @endif
                            @foreach($item->options as $opt)
                                | +{{ $opt->option_name }}
                            @endforeach
                            @if($item->note) <br><em>{{ $item->note }}</em> @endif
                        </td>
                        <td class="py-3 text-right font-display font-bold text-espresso">฿{{ number_format($item->item_total) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t border-cream">
                        <td colspan="3" class="py-2 text-right text-warm-gray">รวมสินค้า</td>
                        <td class="py-2 text-right font-display text-espresso">฿{{ number_format($order->subtotal) }}</td>
                    </tr>
                    @if($order->delivery_fee > 0)
                    <tr>
                        <td colspan="3" class="py-1 text-right text-warm-gray">ค่าจัดส่ง</td>
                        <td class="py-1 text-right font-display text-espresso">฿{{ number_format($order->delivery_fee) }}</td>
                    </tr>
                    @endif
                    <tr class="border-t border-espresso/20">
                        <td colspan="3" class="py-2 text-right font-bold text-espresso">ยอดรวมทั้งหมด</td>
                        <td class="py-2 text-right font-display font-bold text-caramel text-lg">฿{{ number_format($order->total_amount) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Payments --}}
    <div class="card">
        <h3 class="font-bold text-espresso mb-4">ข้อมูลการชำระเงิน</h3>
        @forelse($order->payments as $payment)
        @php
            $pClass = match($payment->status) {
                'verified' => 'badge-confirmed',
                'failed' => 'badge-expired',
                default => 'badge-pending',
            };
            $pLabel = match($payment->status) {
                'verified' => 'ยืนยันแล้ว',
                'failed' => 'ล้มเหลว',
                default => 'รอตรวจสอบ',
            };
        @endphp
        <div class="py-3 border-b border-cream last:border-0">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <span class="text-sm text-espresso font-medium">{{ $payment->payment_method === 'promptpay' ? 'PromptPay' : 'เงินสด' }}</span>
                    <div class="text-xs text-warm-gray">{{ $payment->created_at->thaiDateTime() }}</div>
                    @if($payment->verified_at)
                        <div class="text-xs text-green-600">ยืนยันเมื่อ {{ $payment->verified_at->thaiDateTime() }}</div>
                    @endif
                </div>
                <div class="text-right">
                    <span class="font-display font-bold text-espresso">฿{{ number_format($payment->amount) }}</span>
                    <div class="mt-1">
                        <span class="{{ $pClass }} text-[10px]">{{ $pLabel }}</span>
                    </div>
                </div>
            </div>

            {{-- Slip Image --}}
            @if($payment->slip_image)
                <div class="mb-3">
                    <p class="text-xs text-warm-gray mb-2 font-medium">สลิปการโอนเงิน</p>
                    <a href="{{ asset('storage/' . $payment->slip_image) }}" target="_blank" class="inline-block">
                        <img src="{{ asset('storage/' . $payment->slip_image) }}" alt="สลิปการโอนเงิน"
                             class="w-40 rounded-xl shadow-card border border-cream hover:opacity-90 transition-opacity cursor-zoom-in">
                    </a>
                    <p class="text-xs text-warm-gray mt-1">คลิกเพื่อดูรูปขนาดเต็ม</p>
                </div>

                {{-- Approve button (only when pending + has slip + order is pending_payment) --}}
                @if($payment->status === 'pending' && $order->status === 'pending_payment')
                    <div class="flex gap-2">
                        <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" name="status" value="confirmed"
                                    class="btn-primary btn-sm w-full flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                อนุมัติการชำระเงิน
                            </button>
                        </form>
                        <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST"
                              onsubmit="event.preventDefault(); confirmAction(this, 'ปฏิเสธการชำระเงิน', 'ต้องการปฏิเสธและยกเลิกออเดอร์นี้?', 'ยืนยัน', '#dc2626')">
                            @csrf
                            <input type="hidden" name="status" value="cancelled">
                            <button type="submit" class="btn-danger btn-sm">ปฏิเสธ</button>
                        </form>
                    </div>
                @endif
            @elseif($payment->status === 'pending' && $order->status === 'pending_payment')
                <p class="text-xs text-amber-600 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    รอลูกค้าอัปโหลดสลิป
                </p>
            @endif
        </div>
        @empty
            <p class="text-sm text-warm-gray">ยังไม่มีข้อมูลการชำระเงิน</p>
        @endforelse
    </div>
</div>
@endsection
