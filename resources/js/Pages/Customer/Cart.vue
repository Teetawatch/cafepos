<script setup>
import { ref, computed } from 'vue';
import { Link, Head, useForm, router } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';

defineOptions({ layout: CustomerLayout });

const props = defineProps({
    items: Object,
    itemTotals: Object,
    subtotal: Number,
    totalCups: Number,
    deliveryLocations: Array,
});

const deliveryMethod = ref('pickup');
const deliveryLocationId = ref('');
const customerName = ref('');
const customerPhone = ref('');
const noteText = ref('');

const selectedLocation = computed(() => {
    return props.deliveryLocations.find(l => l.id == deliveryLocationId.value);
});

const deliveryFee = computed(() => {
    if (deliveryMethod.value !== 'delivery' || !selectedLocation.value) return 0;
    if (props.totalCups >= 10) return 0;
    return parseFloat(selectedLocation.value.fee_per_cup) * props.totalCups;
});

const total = computed(() => props.subtotal + deliveryFee.value);

const itemEntries = computed(() => {
    return Object.entries(props.items || {}).map(([cartId, item]) => ({
        cartId,
        ...item,
        itemTotal: props.itemTotals[cartId] || 0,
    }));
});

function removeItem(cartId) {
    router.post('/cart/remove', { cart_id: cartId }, {
        preserveScroll: true,
    });
}

const orderForm = useForm({
    delivery_method: 'pickup',
    delivery_location_id: '',
    customer_name: '',
    customer_phone: '',
    note: '',
    ref: new URLSearchParams(window.location.search).get('ref') || '',
});

function submitOrder() {
    orderForm.delivery_method = deliveryMethod.value;
    orderForm.delivery_location_id = deliveryLocationId.value;
    orderForm.customer_name = customerName.value;
    orderForm.customer_phone = customerPhone.value;
    orderForm.note = noteText.value;
    orderForm.post('/orders');
}
</script>

<template>
    <Head title="ตะกร้า" />

    <div class="py-6">
        <h1 class="text-xl font-bold text-espresso mb-6">ตะกร้าสินค้า</h1>

        <!-- Empty Cart -->
        <div v-if="itemEntries.length === 0" class="text-center py-16">
            <div class="w-20 h-20 bg-cream rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-caramel/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <h2 class="font-semibold text-espresso mb-1">ตะกร้าว่าง</h2>
            <p class="text-warm-gray text-sm mb-4">ยังไม่มีสินค้าในตะกร้า</p>
            <Link href="/order" class="btn-secondary inline-flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                กลับไปเมนู
            </Link>
        </div>

        <template v-else>
            <!-- Cart Items -->
            <div class="space-y-3 mb-6">
                <div v-for="item in itemEntries" :key="item.cartId" class="card">
                    <div class="flex gap-3">
                        <div class="w-16 h-16 rounded-xl bg-cream flex-shrink-0 overflow-hidden">
                            <img v-if="item.product_image" :src="`/storage/${item.product_image}`" :alt="item.product_name" class="w-full h-full object-cover">
                            <div v-else class="w-full h-full flex items-center justify-center">
                                <svg class="w-8 h-8 text-caramel/30" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between">
                                <h3 class="font-semibold text-sm text-espresso">{{ item.product_name }}</h3>
                                <button @click="removeItem(item.cartId)" class="ml-2 text-warm-gray hover:text-red-500 cursor-pointer transition-colors duration-200">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                            <div class="text-xs text-warm-gray mt-0.5 space-y-0.5">
                                <div>หวาน {{ item.sweetness_level }}</div>
                                <div v-if="item.additional_shot">+ ช็อตกาแฟ</div>
                                <div v-for="opt in (item.options || [])" :key="opt.id">+ {{ opt.name }}</div>
                                <div v-if="item.note" class="italic">{{ item.note }}</div>
                            </div>
                            <div class="flex items-center justify-between mt-2">
                                <span class="text-xs text-warm-gray">x{{ item.quantity }}</span>
                                <span class="font-bold text-sm text-caramel font-display">
                                    ฿{{ Number(item.itemTotal).toLocaleString() }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delivery Method -->
            <div class="card mb-4">
                <h3 class="font-semibold text-sm text-espresso mb-3">วิธีรับสินค้า</h3>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" value="pickup" v-model="deliveryMethod" class="hidden peer">
                        <div class="text-center py-3 px-4 rounded-xl border-2 text-sm font-medium transition-all duration-200
                                    peer-checked:border-caramel peer-checked:bg-caramel/10 peer-checked:text-espresso
                                    border-gray-200 text-warm-gray hover:border-caramel/50">
                            <svg class="w-6 h-6 mx-auto mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            รับที่ร้าน
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" value="delivery" v-model="deliveryMethod" class="hidden peer">
                        <div class="text-center py-3 px-4 rounded-xl border-2 text-sm font-medium transition-all duration-200
                                    peer-checked:border-caramel peer-checked:bg-caramel/10 peer-checked:text-espresso
                                    border-gray-200 text-warm-gray hover:border-caramel/50">
                            <svg class="w-6 h-6 mx-auto mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            จัดส่ง
                        </div>
                    </label>
                </div>

                <!-- Delivery Location -->
                <div v-show="deliveryMethod === 'delivery'" class="mt-4">
                    <label class="text-sm font-medium text-espresso mb-2 block">เลือกสถานที่จัดส่ง</label>
                    <select v-model="deliveryLocationId" class="input-field">
                        <option value="">-- เลือกสถานที่ --</option>
                        <option v-for="location in deliveryLocations" :key="location.id" :value="location.id">
                            {{ location.name }} ({{ Number(location.fee_per_cup).toLocaleString() }}฿/แก้ว)
                        </option>
                    </select>
                    <div v-show="deliveryLocationId && deliveryFee > 0" class="mt-2 text-xs text-warm-gray">
                        ค่าส่ง: <span class="font-medium text-caramel">฿{{ deliveryFee.toLocaleString() }}</span>
                        <span class="text-warm-gray">({{ totalCups }} แก้ว)</span>
                    </div>
                    <div v-show="deliveryLocationId && deliveryFee === 0 && deliveryMethod === 'delivery'" class="mt-2 text-xs text-green-600 font-medium">
                        ฟรีค่าส่ง! (สั่ง 10 แก้วขึ้นไป)
                    </div>
                </div>
            </div>

            <!-- Customer Info -->
            <form @submit.prevent="submitOrder">
                <div class="card mb-4">
                    <h3 class="font-semibold text-sm text-espresso mb-3">ข้อมูลผู้สั่ง</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="text-xs text-warm-gray mb-1 block">ชื่อ</label>
                            <input type="text" v-model="customerName" placeholder="ชื่อผู้สั่ง" class="input-field">
                        </div>
                        <div>
                            <label class="text-xs text-warm-gray mb-1 block">เบอร์โทร</label>
                            <input type="tel" v-model="customerPhone" placeholder="เบอร์โทรศัพท์" class="input-field">
                        </div>
                        <div>
                            <label class="text-xs text-warm-gray mb-1 block">หมายเหตุ</label>
                            <textarea v-model="noteText" rows="2" placeholder="หมายเหตุเพิ่มเติม..." class="input-field"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Summary -->
                <div class="card mb-6">
                    <h3 class="font-semibold text-sm text-espresso mb-3">สรุปรายการ</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between text-warm-gray">
                            <span>รวมสินค้า ({{ totalCups }} แก้ว)</span>
                            <span class="font-display">฿{{ Number(subtotal).toLocaleString() }}</span>
                        </div>
                        <div v-show="deliveryMethod === 'delivery'" class="flex justify-between text-warm-gray">
                            <span>ค่าจัดส่ง</span>
                            <span class="font-display">฿{{ deliveryFee.toLocaleString() }}</span>
                        </div>
                        <div class="border-t border-cream pt-2 mt-2">
                            <div class="flex justify-between font-bold text-espresso text-base">
                                <span>ยอดรวมทั้งหมด</span>
                                <span class="font-display text-caramel">฿{{ total.toLocaleString() }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit" :disabled="orderForm.processing"
                        class="btn-primary w-full flex items-center justify-center gap-2 text-base mb-4"
                        :class="{ 'opacity-50': orderForm.processing }">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    สั่งซื้อ & ชำระเงิน
                </button>
            </form>

            <Link href="/order" class="block text-center text-sm text-warm-gray hover:text-espresso cursor-pointer transition-colors duration-200">
                <svg class="w-4 h-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                สั่งเพิ่ม
            </Link>
        </template>
    </div>
</template>
