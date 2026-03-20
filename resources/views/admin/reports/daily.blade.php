@extends('layouts.admin')

@section('page-title', 'รายงานประจำวัน')

@section('content')
{{-- Date Filter --}}
<div class="card mb-6">
    <form action="{{ route('admin.reports.daily') }}" method="GET" class="flex items-end gap-4">
        <div>
            <label class="text-xs text-warm-gray mb-1 block">วันที่</label>
            <input type="date" name="date" value="{{ $date }}" class="input-field w-44">
        </div>
        <button type="submit" class="btn-primary btn-sm">ดูรายงาน</button>
    </form>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="card">
        <p class="text-xs text-warm-gray">ยอดขายรวม</p>
        <p class="text-xl font-bold font-display text-espresso mt-1">฿{{ number_format($totalSales) }}</p>
    </div>
    <div class="card">
        <p class="text-xs text-warm-gray">จำนวนออเดอร์</p>
        <p class="text-xl font-bold font-display text-espresso mt-1">{{ $totalOrders }}</p>
    </div>
    <div class="card">
        <p class="text-xs text-warm-gray">รับที่ร้าน</p>
        <p class="text-xl font-bold font-display text-espresso mt-1">{{ $pickupOrders }}</p>
    </div>
    <div class="card">
        <p class="text-xs text-warm-gray">จัดส่ง</p>
        <p class="text-xl font-bold font-display text-espresso mt-1">{{ $deliveryOrders }}</p>
    </div>
</div>

{{-- Top Products --}}
<div class="card mb-6">
    <h3 class="font-bold text-espresso mb-4">สินค้าขายดีประจำวัน</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-warm-gray border-b border-cream">
                    <th class="pb-2 font-medium">#</th>
                    <th class="pb-2 font-medium">สินค้า</th>
                    <th class="pb-2 font-medium text-right">จำนวน</th>
                    <th class="pb-2 font-medium text-right">ยอดขาย</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topProducts as $i => $product)
                <tr class="border-b border-cream/50">
                    <td class="py-2 text-warm-gray">{{ $i + 1 }}</td>
                    <td class="py-2 text-espresso font-medium">{{ $product->product_name }}</td>
                    <td class="py-2 text-right font-display">{{ $product->total_qty }}</td>
                    <td class="py-2 text-right font-display font-bold text-caramel">฿{{ number_format($product->total_sales) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-6 text-center text-warm-gray">ไม่มีข้อมูล</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Order List --}}
<div class="card">
    <h3 class="font-bold text-espresso mb-4">รายการออเดอร์</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-warm-gray border-b border-cream">
                    <th class="pb-2 font-medium">เลขออเดอร์</th>
                    <th class="pb-2 font-medium">เวลา</th>
                    <th class="pb-2 font-medium">วิธีรับ</th>
                    <th class="pb-2 font-medium text-right">ยอดรวม</th>
                    <th class="pb-2 font-medium">สถานะ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr class="border-b border-cream/50">
                    <td class="py-2"><a href="{{ route('admin.orders.show', $order) }}" class="text-caramel hover:text-espresso cursor-pointer transition-colors duration-200">#{{ $order->order_number }}</a></td>
                    <td class="py-2 text-warm-gray">{{ $order->created_at->format('H:i') }}</td>
                    <td class="py-2 text-warm-gray">{{ $order->delivery_method === 'pickup' ? 'รับที่ร้าน' : 'จัดส่ง' }}</td>
                    <td class="py-2 text-right font-display font-bold text-espresso">฿{{ number_format($order->total_amount) }}</td>
                    <td class="py-2"><span class="{{ $order->status_badge_class }}">{{ $order->status_label }}</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-6 text-center text-warm-gray">ไม่มีออเดอร์ในวันนี้</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
