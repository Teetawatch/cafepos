@extends('layouts.admin')

@section('page-title', 'รายงานประจำเดือน')

@section('content')
{{-- Month Filter --}}
<div class="card mb-6">
    <form action="{{ route('admin.reports.monthly') }}" method="GET" class="flex items-end gap-4">
        <div>
            <label class="text-xs text-warm-gray mb-1 block">เดือน</label>
            <input type="month" name="month" value="{{ $month }}" class="input-field w-44">
        </div>
        <button type="submit" class="btn-primary btn-sm">ดูรายงาน</button>
    </form>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 gap-4 mb-6">
    <div class="card">
        <p class="text-xs text-warm-gray">ยอดขายรวม</p>
        <p class="text-2xl font-bold font-display text-espresso mt-1">฿{{ number_format($totalSales) }}</p>
    </div>
    <div class="card">
        <p class="text-xs text-warm-gray">จำนวนออเดอร์</p>
        <p class="text-2xl font-bold font-display text-espresso mt-1">{{ $totalOrders }}</p>
    </div>
</div>

{{-- Daily Chart (simple bar) --}}
<div class="card mb-6">
    <h3 class="font-bold text-espresso mb-4">ยอดขายรายวัน</h3>
    <div class="overflow-x-auto">
        <div class="min-w-[600px]">
            @php $maxSale = $dailySales->max('total') ?: 1; @endphp
            <div class="flex items-end gap-1 h-48">
                @foreach($dailySales as $day)
                    <div class="flex-1 flex flex-col items-center justify-end group cursor-pointer">
                        <div class="text-xs text-warm-gray opacity-0 group-hover:opacity-100 transition-opacity duration-200 mb-1 font-display">
                            ฿{{ number_format($day->total) }}
                        </div>
                        <div class="w-full bg-caramel/80 rounded-t-lg hover:bg-caramel transition-colors duration-200"
                             style="height: {{ ($day->total / $maxSale) * 100 }}%"></div>
                        <div class="text-[10px] text-warm-gray mt-1 font-display">{{ \Carbon\Carbon::parse($day->date)->thaiShortDate() }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Top Products --}}
<div class="card">
    <h3 class="font-bold text-espresso mb-4">สินค้าขายดีประจำเดือน</h3>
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
@endsection
