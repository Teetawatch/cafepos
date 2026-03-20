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

const showSteps = computed(() => {
    return ['confirmed', 'preparing', 'ready', 'completed'].includes(props.order.status);
});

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
    <Head title="ติดตามออเดอร์" />

    <div class="py-6">
        <div class="card mb-4">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-espresso text-lg">Order #{{ order.order_number }}</h2>
                <span :class="statusBadgeClass">{{ statusLabel }}</span>
            </div>

            <div v-if="showSteps" class="flex items-center justify-between mb-6 px-2">
                <div v-for="(step, index) in steps" :key="step.key" class="flex flex-col items-center flex-1">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold mb-1"
                         :class="index <= currentIndex ? 'bg-espresso text-white' : 'bg-cream text-warm-gray'">
                        <svg v-if="index < currentIndex" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <template v-else>{{ index + 1 }}</template>
                    </div>
                    <span class="text-xs" :class="index <= currentIndex ? 'text-espresso font-medium' : 'text-warm-gray'">{{ step.label }}</span>
                </div>
            </div>

            <div class="space-y-2 text-sm border-t border-cream pt-4">
                <div v-for="item in order.items" :key="item.id" class="flex justify-between">
                    <span class="text-warm-gray">{{ item.product_name }} x{{ item.quantity }}</span>
                    <span class="font-display text-espresso">฿{{ Number(item.item_total).toLocaleString() }}</span>
                </div>
                <div class="border-t border-cream pt-2 flex justify-between font-bold text-espresso">
                    <span>ยอดรวม</span>
                    <span class="font-display text-caramel">฿{{ Number(order.total_amount).toLocaleString() }}</span>
                </div>
            </div>
        </div>

        <div class="flex gap-3">
            <Link :href="`/orders/${order.id}/track`" class="btn-outline btn-sm flex-1 text-center">รีเฟรช</Link>
            <Link href="/order" class="btn-secondary btn-sm flex-1 text-center">สั่งเพิ่ม</Link>
        </div>
    </div>
</template>
