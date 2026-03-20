<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, Head, router } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';

defineOptions({ layout: CustomerLayout });

const props = defineProps({
    order: Object,
    qrUrl: String,
});

const secondsLeft = ref(Math.max(0, Math.floor((new Date(props.order.expires_at) - new Date()) / 1000)));
let timer = null;

const minutes = computed(() => Math.floor(secondsLeft.value / 60));
const seconds = computed(() => secondsLeft.value % 60);
const formattedTime = computed(() => {
    return String(minutes.value).padStart(2, '0') + ':' + String(seconds.value).padStart(2, '0');
});

onMounted(() => {
    timer = setInterval(() => {
        secondsLeft.value--;
        if (secondsLeft.value <= 0) {
            clearInterval(timer);
            router.post(`/orders/${props.order.id}/expire`);
        }
    }, 1000);
});

onUnmounted(() => {
    if (timer) clearInterval(timer);
});

// Slip upload
const preview = ref(null);
const fileName = ref(null);
const slipFile = ref(null);

function handleFile(e) {
    const file = e.target.files[0];
    if (!file) return;
    fileName.value = file.name;
    slipFile.value = file;
    const reader = new FileReader();
    reader.onload = (ev) => { preview.value = ev.target.result; };
    reader.readAsDataURL(file);
}

function uploadSlip() {
    if (!slipFile.value) return;
    router.post(`/orders/${props.order.id}/slip`, {
        slip: slipFile.value,
    }, {
        forceFormData: true,
    });
}

function changeSlip(e) {
    const file = e.target.files[0];
    if (!file) return;
    router.post(`/orders/${props.order.id}/slip`, {
        slip: file,
    }, {
        forceFormData: true,
    });
}

const statusBadgeClass = computed(() => {
    const map = {
        pending_payment: 'badge-pending',
        confirmed: 'badge-confirmed',
        preparing: 'badge-preparing',
        ready: 'badge-ready',
        completed: 'badge-completed',
        expired: 'badge-expired',
        cancelled: 'badge-cancelled',
    };
    return map[props.order.status] || 'badge';
});

const statusLabel = computed(() => {
    const map = {
        pending_payment: 'รอชำระเงิน',
        confirmed: 'ชำระแล้ว',
        preparing: 'กำลังเตรียม',
        ready: 'พร้อมรับ',
        completed: 'เสร็จสิ้น',
        expired: 'หมดเวลา',
        cancelled: 'ยกเลิก',
    };
    return map[props.order.status] || props.order.status;
});
</script>

<template>
    <Head title="ชำระเงิน" />

    <div class="py-6">
        <!-- Timer -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center gap-2 bg-amber-50 border border-amber-200 px-4 py-2 rounded-xl">
                <svg class="w-5 h-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-sm font-medium text-amber-700">ชำระเงินภายใน</span>
                <span class="font-bold font-display text-amber-700 text-lg">{{ formattedTime }}</span>
            </div>
        </div>

        <!-- Order Info -->
        <div class="card mb-4">
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-bold text-espresso">Order #{{ order.order_number }}</h2>
                <span :class="statusBadgeClass">{{ statusLabel }}</span>
            </div>
            <div class="space-y-1 text-sm text-warm-gray">
                <div class="flex justify-between">
                    <span>วิธีรับ</span>
                    <span class="font-medium text-espresso">{{ order.delivery_method === 'pickup' ? 'รับที่ร้าน' : 'จัดส่ง' }}</span>
                </div>
                <div v-if="order.delivery_location" class="flex justify-between">
                    <span>จัดส่งที่</span>
                    <span class="font-medium text-espresso">{{ order.delivery_location.name }}</span>
                </div>
            </div>
        </div>

        <!-- Items -->
        <div class="card mb-4">
            <h3 class="font-semibold text-sm text-espresso mb-3">รายการสั่งซื้อ</h3>
            <div class="space-y-3">
                <div v-for="item in order.items" :key="item.id" class="flex justify-between text-sm">
                    <div>
                        <span class="text-espresso">{{ item.product_name }}</span>
                        <span class="text-warm-gray">x{{ item.quantity }}</span>
                        <div class="text-xs text-warm-gray">
                            หวาน {{ item.sweetness_level }}
                            <template v-if="item.additional_shot"> | + ช็อต</template>
                        </div>
                    </div>
                    <span class="font-display text-espresso font-medium">฿{{ Number(item.item_total).toLocaleString() }}</span>
                </div>
            </div>
            <div class="border-t border-cream mt-3 pt-3 space-y-1">
                <div class="flex justify-between text-sm text-warm-gray">
                    <span>รวมสินค้า</span>
                    <span class="font-display">฿{{ Number(order.subtotal).toLocaleString() }}</span>
                </div>
                <div v-if="Number(order.delivery_fee) > 0" class="flex justify-between text-sm text-warm-gray">
                    <span>ค่าจัดส่ง</span>
                    <span class="font-display">฿{{ Number(order.delivery_fee).toLocaleString() }}</span>
                </div>
                <div class="flex justify-between font-bold text-base text-espresso pt-1">
                    <span>ยอดรวม</span>
                    <span class="font-display text-caramel">฿{{ Number(order.total_amount).toLocaleString() }}</span>
                </div>
            </div>
        </div>

        <!-- QR Payment -->
        <div class="card text-center mb-4">
            <h3 class="font-semibold text-espresso mb-1">สแกนจ่ายผ่าน PromptPay</h3>
            <p class="text-xs text-warm-gray mb-4">สแกน QR Code ด้านล่างเพื่อชำระเงิน</p>
            <div class="bg-white rounded-2xl p-4 inline-block shadow-card mb-4">
                <img :src="qrUrl" alt="PromptPay QR Code" class="w-56 h-56 mx-auto">
            </div>
            <div class="text-2xl font-bold font-display text-caramel">฿{{ Number(order.total_amount).toFixed(2) }}</div>
            <p class="text-xs text-warm-gray mt-2">หลังชำระเงินแล้ว กรุณารอการยืนยันจากร้านค้า</p>
        </div>

        <!-- Slip Upload -->
        <div class="card mb-4">
            <template v-if="order.payment && order.payment.slip_image">
                <!-- Slip already uploaded -->
                <h3 class="font-semibold text-espresso mb-1">แนบสลิปการโอนเงิน</h3>
                <div class="flex flex-col items-center gap-3">
                    <div class="relative">
                        <img :src="`/storage/${order.payment.slip_image}`" alt="สลิปการโอนเงิน" class="w-48 rounded-xl shadow-card border border-cream mx-auto">
                        <div class="absolute -top-2 -right-2 bg-green-500 text-white rounded-full p-1">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>
                    </div>
                    <p class="text-xs text-green-600 font-medium">อัปโหลดสลิปแล้ว รอการยืนยันจากร้านค้า</p>
                    <label class="block w-full cursor-pointer">
                        <span class="btn-outline btn-sm w-full text-center block">เปลี่ยนสลิป</span>
                        <input type="file" accept="image/*" class="hidden" @change="changeSlip">
                    </label>
                </div>
            </template>
            <template v-else>
                <!-- Upload form -->
                <h3 class="font-semibold text-espresso mb-1">แนบสลิปการโอนเงิน</h3>
                <p class="text-xs text-warm-gray mb-4">อัปโหลดสลิปเพื่อยืนยันการชำระเงิน (jpg, png, webp ไม่เกิน 5MB)</p>
                <form @submit.prevent="uploadSlip">
                    <label class="block cursor-pointer">
                        <div class="border-2 border-dashed rounded-xl p-6 text-center hover:border-caramel transition-colors duration-200"
                             :class="preview ? 'border-caramel' : 'border-cream'">
                            <template v-if="!preview">
                                <svg class="w-10 h-10 text-warm-gray mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <p class="text-sm text-warm-gray">แตะเพื่อเลือกรูปสลิป</p>
                            </template>
                            <template v-else>
                                <img :src="preview" class="w-40 mx-auto rounded-xl shadow-card mb-2">
                                <p class="text-xs text-warm-gray">{{ fileName }}</p>
                            </template>
                        </div>
                        <input type="file" accept="image/*" class="hidden" @change="handleFile">
                    </label>
                    <button type="submit" class="btn-primary w-full mt-4"
                            :disabled="!preview"
                            :class="!preview ? 'opacity-50 cursor-not-allowed' : ''">
                        ส่งสลิปยืนยันการชำระเงิน
                    </button>
                </form>
            </template>
        </div>

        <!-- Refresh -->
        <div class="text-center">
            <Link :href="`/orders/${order.id}/payment`" class="btn-outline btn-sm inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                รีเฟรช
            </Link>
        </div>
    </div>
</template>
