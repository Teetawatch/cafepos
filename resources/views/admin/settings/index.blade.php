@extends('layouts.admin')

@section('page-title', 'ตั้งค่าร้าน')

@section('content')
<div class="max-w-2xl">
    {{-- Shop Toggle --}}
    <div class="card mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-bold text-espresso">สถานะร้าน</h3>
                <p class="text-sm text-warm-gray mt-1">
                    ขณะนี้ร้าน
                    @if($settings['is_open'] === '1')
                        <span class="font-bold text-green-600">เปิด</span>
                    @else
                        <span class="font-bold text-red-500">ปิด</span>
                    @endif
                </p>
            </div>
            @if($settings['is_open'] === '1')
                <form action="{{ route('admin.shop.toggle') }}" method="POST" onsubmit="event.preventDefault(); confirmAction(this, 'ยืนยันปิดร้าน', 'ต้องการปิดร้านในขณะนี้?', 'ปิดร้าน', '#dc2626')">
                    @csrf
                    <button type="submit" class="btn-danger btn-sm">ปิดร้าน</button>
                </form>
            @else
                <form action="{{ route('admin.shop.toggle') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-primary btn-sm">เปิดร้าน</button>
                </form>
            @endif
        </div>
    </div>

    {{-- General Settings --}}
    <div class="card">
        <h3 class="font-bold text-espresso mb-4">ตั้งค่าทั่วไป</h3>

        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
            @csrf

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <div>
                <label class="text-sm font-medium text-espresso mb-1 block">ชื่อร้าน</label>
                <input type="text" name="shop_name" value="{{ $settings['shop_name'] }}" required class="input-field">
            </div>
            <div>
                <label class="text-sm font-medium text-espresso mb-1 block">เลข PromptPay</label>
                <input type="text" name="promptpay_number" value="{{ $settings['promptpay_number'] }}" class="input-field" placeholder="เบอร์โทร หรือ เลขบัตรประชาชน">
                <p class="text-xs text-warm-gray mt-1">ใช้สำหรับ generate QR Code PromptPay</p>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium text-espresso mb-1 block">ค่าส่งต่อแก้ว (บาท)</label>
                    <input type="number" name="fee_per_cup" value="{{ $settings['fee_per_cup'] }}" step="0.01" min="0" required class="input-field">
                </div>
                <div>
                    <label class="text-sm font-medium text-espresso mb-1 block">ฟรีค่าส่งเมื่อสั่ง (แก้ว)</label>
                    <input type="number" name="free_delivery_cups" value="{{ $settings['free_delivery_cups'] }}" min="1" required class="input-field">
                </div>
            </div>
            <div>
                <label class="text-sm font-medium text-espresso mb-1 block">ราคาเพิ่มช็อตกาแฟ (บาท)</label>
                <input type="number" name="additional_shot_price" value="{{ $settings['additional_shot_price'] }}" step="0.01" min="0" required class="input-field w-32">
            </div>

            <div class="pt-4 border-t border-cream">
                <button type="submit" class="btn-primary">บันทึกการตั้งค่า</button>
            </div>
        </form>
    </div>
</div>
@endsection
