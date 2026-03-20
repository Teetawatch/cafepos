@extends('layouts.admin')

@section('page-title', 'สถานที่จัดส่ง')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-warm-gray">ทั้งหมด {{ $locations->count() }} สถานที่</p>
    <a href="{{ route('admin.delivery-locations.create') }}" class="btn-secondary btn-sm inline-flex items-center gap-2 cursor-pointer">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        เพิ่มสถานที่
    </a>
</div>

<div class="card overflow-hidden p-0">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-cream/50 text-left text-warm-gray">
                    <th class="px-4 py-3 font-medium">ชื่อสถานที่</th>
                    <th class="px-4 py-3 font-medium">ที่อยู่</th>
                    <th class="px-4 py-3 font-medium text-right">ค่าส่ง/แก้ว</th>
                    <th class="px-4 py-3 font-medium text-center">สถานะ</th>
                    <th class="px-4 py-3 font-medium text-center">จัดการ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($locations as $location)
                <tr class="border-t border-cream hover:bg-cream/30 transition-colors duration-200">
                    <td class="px-4 py-3 font-medium text-espresso">{{ $location->name }}</td>
                    <td class="px-4 py-3 text-warm-gray text-xs">{{ Str::limit($location->address, 60) }}</td>
                    <td class="px-4 py-3 text-right font-display font-bold text-espresso">฿{{ number_format($location->fee_per_cup) }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($location->is_active)
                            <span class="badge-confirmed">เปิด</span>
                        @else
                            <span class="badge-expired">ปิด</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.delivery-locations.edit', $location) }}" class="text-caramel hover:text-espresso cursor-pointer transition-colors duration-200">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form action="{{ route('admin.delivery-locations.destroy', $location) }}" method="POST" onsubmit="event.preventDefault(); confirmDelete(this, 'ลบสถานที่ \'{{ addslashes($location->name) }}\' ออกจากระบบ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 cursor-pointer transition-colors duration-200">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-warm-gray">ไม่พบสถานที่จัดส่ง</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
