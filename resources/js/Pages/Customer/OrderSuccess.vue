<script setup>
import { computed } from 'vue';
import { Link, Head } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';

defineOptions({ layout: CustomerLayout });

const props = defineProps({
    order: Object,
});

const steps = [
    { key: 'confirmed', label: 'ชำระแล้ว' },
    { key: 'preparing', label: 'เตรียม' },
    { key: 'ready', label: 'พร้อมรับ' },
    { key: 'completed', label: 'เสร็จ' },
];

const currentIndex = computed(() => {
    const idx = steps.findIndex(s => s.key === props.order.status);
    return idx >= 0 ? idx : 0;
});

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
    <Head title="สั่งซื้อสำเร็จ" />

    <div class="py-6 text-center">
        <!-- Success Icon -->
        <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-10 h-10 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h1 class="text-xl font-bold text-espresso mb-1">ชำระเงินสำเร็จ!</h1>
        <p class="text-warm-gray text-sm mb-6">ขอบคุณสำหรับการสั่งซื้อ</p>

        <!-- Order Status -->
        <div class="card mb-4 text-left">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-espresso">Order #{{ order.order_number }}</h2>
                <span :class="statusBadgeClass">{{ statusLabel }}</span>
            </div>

            <!-- Status Steps -->
            <div class="flex items-center justify-between mb-6 px-2">
                <div v-for="(step, index) in steps" :key="step.key" class="flex flex-col items-center flex-1">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold mb-1"
                         :class="index <= currentIndex ? 'bg-espresso text-white' : 'bg-cream text-warm-gray'">
                        <svg v-if="index < currentIndex" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <template v-else>{{ index + 1 }}</template>
                    </div>
                    <span class="text-xs" :class="index <= currentIndex ? 'text-espresso font-medium' : 'text-warm-gray'">{{ step.label }}</span>
                </div>
            </div>

            <!-- Order Details -->
            <div class="space-y-2 text-sm border-t border-cream pt-4">
                <div v-for="item in order.items" :key="item.id" class="flex justify-between">
                    <span class="text-warm-gray">{{ item.product_name }} x{{ item.quantity }}</span>
                    <span class="font-display text-espresso">฿{{ Number(item.item_total).toLocaleString() }}</span>
                </div>
                <div class="border-t border-cream pt-2 mt-2 flex justify-between font-bold text-espresso">
                    <span>ยอดรวม</span>
                    <span class="font-display text-caramel">฿{{ Number(order.total_amount).toLocaleString() }}</span>
                </div>
            </div>
        </div>

        <Link href="/order" class="btn-primary inline-flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
            สั่งอีกครั้ง
        </Link>
    </div>
</template>
