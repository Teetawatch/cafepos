@extends('layouts.customer')

@section('title', 'ตะกร้า - Coffee Shop')

@section('content')
<div class="py-6" x-data="{
    deliveryMethod: 'pickup',
    deliveryLocationId: '',
    deliveryLocations: @js($deliveryLocations),
    get selectedLocation() {
        return this.deliveryLocations.find(l => l.id == this.deliveryLocationId);
    },
    get deliveryFee() {
        if (this.deliveryMethod !== 'delivery' || !this.selectedLocation) return 0;
        const totalCups = {{ $totalCups }};
        if (totalCups >= 10) return 0;
        return parseFloat(this.selectedLocation.fee_per_cup) * totalCups;
    },
    get total() {
        return {{ $subtotal }} + this.deliveryFee;
    }
}">
    <h1 class="text-xl font-bold text-espresso mb-6">ตะกร้าสินค้า</h1>

    @if(count($items) === 0)
        <div class="text-center py-16">
            <div class="w-20 h-20 bg-cream rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-caramel/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <h2 class="font-semibold text-espresso mb-1">ตะกร้าว่าง</h2>
            <p class="text-warm-gray text-sm mb-4">ยังไม่มีสินค้าในตะกร้า</p>
            <a href="{{ route('menu.index') }}" class="btn-secondary inline-flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                กลับไปเมนู
            </a>
        </div>
    @else
        {{-- Cart Items --}}
        <div class="space-y-3 mb-6">
            @foreach($items as $cartId => $item)
                <div class="card">
                    <div class="flex gap-3">
                        <div class="w-16 h-16 rounded-xl bg-cream flex-shrink-0 overflow-hidden">
                            @if($item['product_image'])
                                <img src="{{ asset('storage/' . $item['product_image']) }}" alt="{{ $item['product_name'] }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-8 h-8 text-caramel/30" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between">
                                <h3 class="font-semibold text-sm text-espresso">{{ $item['product_name'] }}</h3>
                                <form action="{{ route('cart.remove') }}" method="POST" class="ml-2">
                                    @csrf
                                    <input type="hidden" name="cart_id" value="{{ $cartId }}">
                                    <button type="submit" class="text-warm-gray hover:text-red-500 cursor-pointer transition-colors duration-200">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </form>
                            </div>
                            <div class="text-xs text-warm-gray mt-0.5 space-y-0.5">
                                <div>หวาน {{ $item['sweetness_level'] }}</div>
                                @if($item['additional_shot'])
                                    <div>+ ช็อตกาแฟ</div>
                                @endif
                                @foreach($item['options'] ?? [] as $opt)
                                    <div>+ {{ $opt['name'] }}</div>
                                @endforeach
                                @if($item['note'])
                                    <div class="italic">{{ $item['note'] }}</div>
                                @endif
                            </div>
                            <div class="flex items-center justify-between mt-2">
                                <span class="text-xs text-warm-gray">x{{ $item['quantity'] }}</span>
                                <span class="font-bold text-sm text-caramel font-display">
                                    ฿{{ number_format($itemTotals[$cartId]) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Delivery Method --}}
        <div class="card mb-4">
            <h3 class="font-semibold text-sm text-espresso mb-3">วิธีรับสินค้า</h3>
            <div class="grid grid-cols-2 gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="delivery_method_preview" value="pickup" x-model="deliveryMethod" class="hidden peer">
                    <div class="text-center py-3 px-4 rounded-xl border-2 text-sm font-medium transition-all duration-200
                                peer-checked:border-caramel peer-checked:bg-caramel/10 peer-checked:text-espresso
                                border-gray-200 text-warm-gray hover:border-caramel/50">
                        <svg class="w-6 h-6 mx-auto mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        รับที่ร้าน
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="delivery_method_preview" value="delivery" x-model="deliveryMethod" class="hidden peer">
                    <div class="text-center py-3 px-4 rounded-xl border-2 text-sm font-medium transition-all duration-200
                                peer-checked:border-caramel peer-checked:bg-caramel/10 peer-checked:text-espresso
                                border-gray-200 text-warm-gray hover:border-caramel/50">
                        <svg class="w-6 h-6 mx-auto mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        จัดส่ง
                    </div>
                </label>
            </div>

            {{-- Delivery Location --}}
            <div x-show="deliveryMethod === 'delivery'" x-transition class="mt-4">
                <label class="text-sm font-medium text-espresso mb-2 block">เลือกสถานที่จัดส่ง</label>
                <select x-model="deliveryLocationId" class="input-field">
                    <option value="">-- เลือกสถานที่ --</option>
                    @foreach($deliveryLocations as $location)
                        <option value="{{ $location->id }}">{{ $location->name }} ({{ number_format($location->fee_per_cup) }}฿/แก้ว)</option>
                    @endforeach
                </select>
                <div x-show="deliveryLocationId && deliveryFee > 0" class="mt-2 text-xs text-warm-gray">
                    ค่าส่ง: <span class="font-medium text-caramel" x-text="'฿' + deliveryFee.toLocaleString()"></span>
                    <span class="text-warm-gray">({{ $totalCups }} แก้ว)</span>
                </div>
                <div x-show="deliveryLocationId && deliveryFee === 0 && deliveryMethod === 'delivery'" class="mt-2 text-xs text-green-600 font-medium">
                    ฟรีค่าส่ง! (สั่ง 10 แก้วขึ้นไป)
                </div>
            </div>
        </div>

        {{-- Customer Info --}}
        <form action="{{ route('order.store') }}" method="POST" id="orderForm">
            @csrf
            <input type="hidden" name="ref" value="{{ request('ref') }}">
            <input type="hidden" name="delivery_method" :value="deliveryMethod">
            <input type="hidden" name="delivery_location_id" :value="deliveryLocationId">

            <div class="card mb-4">
                <h3 class="font-semibold text-sm text-espresso mb-3">ข้อมูลผู้สั่ง</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-xs text-warm-gray mb-1 block">ชื่อ</label>
                        <input type="text" name="customer_name" placeholder="ชื่อผู้สั่ง" class="input-field" value="{{ old('customer_name') }}">
                    </div>
                    <div>
                        <label class="text-xs text-warm-gray mb-1 block">เบอร์โทร</label>
                        <input type="tel" name="customer_phone" placeholder="เบอร์โทรศัพท์" class="input-field" value="{{ old('customer_phone') }}">
                    </div>
                    <div>
                        <label class="text-xs text-warm-gray mb-1 block">หมายเหตุ</label>
                        <textarea name="note" rows="2" placeholder="หมายเหตุเพิ่มเติม..." class="input-field">{{ old('note') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Summary --}}
            <div class="card mb-6">
                <h3 class="font-semibold text-sm text-espresso mb-3">สรุปรายการ</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between text-warm-gray">
                        <span>รวมสินค้า ({{ $totalCups }} แก้ว)</span>
                        <span class="font-display">฿{{ number_format($subtotal) }}</span>
                    </div>
                    <div class="flex justify-between text-warm-gray" x-show="deliveryMethod === 'delivery'">
                        <span>ค่าจัดส่ง</span>
                        <span class="font-display" x-text="'฿' + deliveryFee.toLocaleString()"></span>
                    </div>
                    <div class="border-t border-cream pt-2 mt-2">
                        <div class="flex justify-between font-bold text-espresso text-base">
                            <span>ยอดรวมทั้งหมด</span>
                            <span class="font-display text-caramel" x-text="'฿' + total.toLocaleString()"></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Submit --}}
            <button type="submit" class="btn-primary w-full flex items-center justify-center gap-2 text-base mb-4">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                สั่งซื้อ & ชำระเงิน
            </button>
        </form>

        <a href="{{ route('menu.index') }}" class="block text-center text-sm text-warm-gray hover:text-espresso cursor-pointer transition-colors duration-200">
            <svg class="w-4 h-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            สั่งเพิ่ม
        </a>
    @endif
</div>
@endsection
