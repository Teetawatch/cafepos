@extends('layouts.admin')

@section('page-title', 'จัดการออเดอร์')

@section('content')
{{-- Filters --}}
<div class="card mb-6">
    <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap items-end gap-4">
        <div class="flex-1 min-w-[200px]">
            <label class="text-xs text-warm-gray mb-1 block">ค้นหา</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="เลขออเดอร์, ชื่อ, เบอร์โทร" class="input-field">
        </div>
        <div class="w-40">
            <label class="text-xs text-warm-gray mb-1 block">สถานะ</label>
            <select name="status" class="input-field">
                <option value="">ทั้งหมด</option>
                @foreach(['pending_payment' => 'รอชำระ', 'confirmed' => 'ชำระแล้ว', 'preparing' => 'กำลังเตรียม', 'ready' => 'พร้อมรับ', 'completed' => 'เสร็จ', 'expired' => 'หมดเวลา', 'cancelled' => 'ยกเลิก'] as $val => $label)
                    <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-40">
            <label class="text-xs text-warm-gray mb-1 block">วันที่</label>
            <input type="date" name="date" value="{{ request('date') }}" class="input-field">
        </div>
        <button type="submit" class="btn-primary btn-sm">ค้นหา</button>
        <a href="{{ route('admin.orders.index') }}" class="btn-outline btn-sm">รีเซ็ต</a>
    </form>
</div>

{{-- Orders Table --}}
<div class="card overflow-hidden p-0">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-cream/50 text-left text-warm-gray">
                    <th class="px-4 py-3 font-medium">เลขออเดอร์</th>
                    <th class="px-4 py-3 font-medium">ลูกค้า</th>
                    <th class="px-4 py-3 font-medium">วิธีรับ</th>
                    <th class="px-4 py-3 font-medium text-right">ยอดรวม</th>
                    <th class="px-4 py-3 font-medium">สถานะ</th>
                    <th class="px-4 py-3 font-medium">เวลา</th>
                    <th class="px-4 py-3 font-medium text-center">จัดการ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr class="border-t border-cream hover:bg-cream/30 transition-colors duration-200">
                    <td class="px-4 py-3 font-medium text-espresso">#{{ $order->order_number }}</td>
                    <td class="px-4 py-3">
                        <div class="text-espresso">{{ $order->customer_name ?: '-' }}</div>
                        <div class="text-xs text-warm-gray">{{ $order->customer_phone ?: '' }}</div>
                    </td>
                    <td class="px-4 py-3 text-warm-gray">{{ $order->delivery_method === 'pickup' ? 'รับที่ร้าน' : 'จัดส่ง' }}</td>
                    <td class="px-4 py-3 text-right font-display font-bold text-espresso">฿{{ number_format($order->total_amount) }}</td>
                    <td class="px-4 py-3"><span class="{{ $order->status_badge_class }}">{{ $order->status_label }}</span></td>
                    <td class="px-4 py-3 text-xs text-warm-gray">{{ $order->created_at->format('d/m H:i') }}</td>
                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('admin.orders.show', $order) }}" class="text-caramel hover:text-espresso cursor-pointer transition-colors duration-200">
                            <svg class="w-5 h-5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-warm-gray">ไม่พบออเดอร์</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $orders->withQueryString()->links() }}
</div>
@endsection
