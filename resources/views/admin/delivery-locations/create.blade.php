@extends('layouts.admin')

@section('page-title', 'เพิ่มสถานที่จัดส่ง')

@section('content')
<div class="max-w-lg">
    <a href="{{ route('admin.delivery-locations.index') }}" class="inline-flex items-center gap-2 text-warm-gray text-sm mb-4 cursor-pointer hover:text-espresso transition-colors duration-200">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        กลับ
    </a>

    <div class="card">
        <form action="{{ route('admin.delivery-locations.store') }}" method="POST" class="space-y-4">
            @csrf

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <div>
                <label class="text-sm font-medium text-espresso mb-1 block">ชื่อสถานที่ *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="input-field" placeholder="เช่น อาคาร A, ตึก B">
            </div>
            <div>
                <label class="text-sm font-medium text-espresso mb-1 block">ที่อยู่</label>
                <textarea name="address" rows="2" class="input-field" placeholder="ที่อยู่โดยละเอียด">{{ old('address') }}</textarea>
            </div>
            <div>
                <label class="text-sm font-medium text-espresso mb-1 block">ค่าส่งต่อแก้ว (บาท) *</label>
                <input type="number" name="fee_per_cup" value="{{ old('fee_per_cup', 5) }}" step="0.01" min="0" required class="input-field w-32">
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" checked class="w-4 h-4 rounded border-gray-300 text-caramel focus:ring-caramel cursor-pointer">
                <label for="is_active" class="text-sm text-espresso cursor-pointer">เปิดใช้งาน</label>
            </div>

            <div class="flex gap-3 pt-4 border-t border-cream">
                <button type="submit" class="btn-primary">บันทึก</button>
                <a href="{{ route('admin.delivery-locations.index') }}" class="btn-outline">ยกเลิก</a>
            </div>
        </form>
    </div>
</div>
@endsection
