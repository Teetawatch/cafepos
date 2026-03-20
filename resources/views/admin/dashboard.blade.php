@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
{{-- Stats Cards --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-warm-gray">ยอดขายวันนี้</p>
                <p class="text-2xl font-bold font-display text-espresso mt-1">฿{{ number_format($todaySales) }}</p>
            </div>
            <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-warm-gray">ออเดอร์วันนี้</p>
                <p class="text-2xl font-bold font-display text-espresso mt-1">{{ $todayOrders }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-warm-gray">รอชำระเงิน</p>
                <p class="text-2xl font-bold font-display text-amber-600 mt-1">{{ $pendingOrders }}</p>
            </div>
            <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-warm-gray">Stock ใกล้หมด</p>
                <p class="text-2xl font-bold font-display text-red-500 mt-1">{{ $lowStockProducts->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Recent Orders --}}
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-espresso">ออเดอร์ล่าสุด</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-caramel hover:text-espresso cursor-pointer transition-colors duration-200">ดูทั้งหมด</a>
        </div>
        <div class="space-y-3">
            @forelse($recentOrders as $order)
                <a href="{{ route('admin.orders.show', $order) }}" class="flex items-center justify-between py-2 border-b border-cream last:border-0 cursor-pointer hover:bg-cream/50 -mx-2 px-2 rounded-lg transition-colors duration-200">
                    <div>
                        <span class="text-sm font-medium text-espresso">#{{ $order->order_number }}</span>
                        <div class="text-xs text-warm-gray">{{ $order->created_at->diffForHumans() }}</div>
                    </div>
                    <div class="text-right">
                        <span class="font-display font-bold text-sm text-espresso">฿{{ number_format($order->total_amount) }}</span>
                        <div><span class="{{ $order->status_badge_class }} text-[10px]">{{ $order->status_label }}</span></div>
                    </div>
                </a>
            @empty
                <p class="text-sm text-warm-gray text-center py-4">ยังไม่มีออเดอร์</p>
            @endforelse
        </div>
    </div>

    {{-- Top Products --}}
    <div class="card">
        <h3 class="font-bold text-espresso mb-4">สินค้าขายดีวันนี้</h3>
        <div class="space-y-3">
            @forelse($topProducts as $i => $product)
                <div class="flex items-center gap-3">
                    <span class="w-7 h-7 bg-cream rounded-lg flex items-center justify-center text-xs font-bold text-warm-gray">{{ $i + 1 }}</span>
                    <span class="flex-1 text-sm text-espresso">{{ $product->product_name }}</span>
                    <span class="font-display font-bold text-sm text-caramel">{{ $product->total_qty }} แก้ว</span>
                </div>
            @empty
                <p class="text-sm text-warm-gray text-center py-4">ยังไม่มีข้อมูล</p>
            @endforelse
        </div>
    </div>

    {{-- Low Stock --}}
    @if($lowStockProducts->count() > 0)
    <div class="card lg:col-span-2">
        <h3 class="font-bold text-espresso mb-4">
            <svg class="w-5 h-5 inline text-red-500 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            สินค้า Stock ใกล้หมด
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-warm-gray border-b border-cream">
                        <th class="pb-2 font-medium">สินค้า</th>
                        <th class="pb-2 font-medium text-right">Stock คงเหลือ</th>
                        <th class="pb-2 font-medium text-right">จอง</th>
                        <th class="pb-2 font-medium text-right">พร้อมขาย</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lowStockProducts as $product)
                    <tr class="border-b border-cream/50">
                        <td class="py-2 text-espresso">{{ $product->name }}</td>
                        <td class="py-2 text-right font-display">{{ $product->stock_total }}</td>
                        <td class="py-2 text-right font-display text-amber-600">{{ $product->stock_reserved }}</td>
                        <td class="py-2 text-right font-display font-bold {{ $product->stock_available <= 0 ? 'text-red-500' : 'text-espresso' }}">{{ $product->stock_available }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
