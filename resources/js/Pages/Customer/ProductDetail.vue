<script setup>
import { ref, computed } from 'vue';
import { Link, Head, useForm } from '@inertiajs/vue3';
import CustomerLayout from '@/Layouts/CustomerLayout.vue';

defineOptions({ layout: CustomerLayout });

const props = defineProps({
    product: Object,
    additionalShotPrice: Number,
});

const quantity = ref(1);
const sweetness = ref('100%');
const additionalShot = ref(false);
const selectedOptions = ref([]);
const note = ref('');

const stockAvailable = computed(() => props.product.stock_total - props.product.stock_reserved);
const isInStock = computed(() => stockAvailable.value > 0);

const optionPrices = computed(() => {
    const map = {};
    (props.product.active_options || []).forEach(opt => {
        map[opt.id] = Number(opt.additional_price);
    });
    return map;
});

const unitPrice = computed(() => {
    let base = Number(props.product.price);
    let shot = additionalShot.value ? props.additionalShotPrice : 0;
    let opts = selectedOptions.value.reduce((sum, id) => sum + (optionPrices.value[id] || 0), 0);
    return base + shot + opts;
});

const totalPrice = computed(() => unitPrice.value * quantity.value);

const form = useForm({
    product_id: props.product.id,
    ref: new URLSearchParams(window.location.search).get('ref') || '',
    quantity: 1,
    sweetness_level: '100%',
    additional_shot: false,
    options: [],
    note: '',
});

function submit() {
    form.quantity = quantity.value;
    form.sweetness_level = sweetness.value;
    form.additional_shot = additionalShot.value;
    form.options = selectedOptions.value;
    form.note = note.value;
    form.post('/cart/add');
}

const sweetnessLevels = ['0%', '25%', '50%', '100%', '125%'];
</script>

<template>
    <Head :title="product.name" />

    <div class="py-6">
        <!-- Back button -->
        <Link href="/order" class="inline-flex items-center gap-2 text-warm-gray text-sm mb-4 cursor-pointer hover:text-espresso transition-colors duration-200">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            กลับไปเมนู
        </Link>

        <!-- Product Image -->
        <div class="aspect-square rounded-2xl bg-cream mb-6 overflow-hidden">
            <img v-if="product.image_url" :src="product.image_url" :alt="product.name" class="w-full h-full object-cover">
            <div v-else class="w-full h-full flex items-center justify-center">
                <svg class="w-20 h-20 text-caramel/30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>

        <!-- Product Info -->
        <div class="mb-6">
            <div class="flex items-start justify-between mb-2">
                <h1 class="text-xl font-bold text-espresso">{{ product.name }}</h1>
                <span class="text-xl font-bold text-caramel font-display whitespace-nowrap ml-4">{{ Number(product.price).toLocaleString() }}.-</span>
            </div>
            <p v-if="product.description" class="text-warm-gray text-sm">{{ product.description }}</p>
            <div class="mt-2">
                <span v-if="isInStock" class="text-xs text-green-600 font-medium">เหลือ {{ stockAvailable }} แก้ว</span>
                <span v-else class="text-xs text-red-500 font-medium">สินค้าหมด</span>
            </div>
        </div>

        <form v-if="isInStock" @submit.prevent="submit">
            <!-- Sweetness Level -->
            <div class="card mb-4">
                <h3 class="font-semibold text-sm text-espresso mb-3">ระดับความหวาน</h3>
                <div class="grid grid-cols-5 gap-2">
                    <label v-for="level in sweetnessLevels" :key="level" class="cursor-pointer">
                        <input type="radio" :value="level" v-model="sweetness" class="hidden peer">
                        <div class="text-center py-2 px-1 rounded-xl border-2 text-xs font-medium transition-all duration-200
                                    peer-checked:border-caramel peer-checked:bg-caramel/10 peer-checked:text-espresso
                                    border-gray-200 text-warm-gray hover:border-caramel/50">
                            {{ level }}
                        </div>
                    </label>
                </div>
            </div>

            <!-- Additional Shot -->
            <div class="card mb-4">
                <label class="flex items-center justify-between cursor-pointer" @click.prevent="additionalShot = !additionalShot">
                    <div>
                        <h3 class="font-semibold text-sm text-espresso">เพิ่มช็อตกาแฟ</h3>
                        <p class="text-xs text-warm-gray">+{{ additionalShotPrice.toLocaleString() }} บาท</p>
                    </div>
                    <div class="relative">
                        <div class="w-11 h-6 rounded-full transition-colors duration-200"
                             :class="additionalShot ? 'bg-caramel' : 'bg-gray-200'"></div>
                        <div class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform duration-200"
                             :class="additionalShot ? 'translate-x-5' : ''"></div>
                    </div>
                </label>
            </div>

            <!-- Product Options -->
            <div v-if="product.active_options && product.active_options.length > 0" class="card mb-4">
                <h3 class="font-semibold text-sm text-espresso mb-3">ตัวเลือกเพิ่มเติม</h3>
                <div class="space-y-2">
                    <label v-for="option in product.active_options" :key="option.id"
                           class="flex items-center justify-between py-2 cursor-pointer">
                        <div class="flex items-center gap-3">
                            <input type="checkbox" :value="option.id" v-model="selectedOptions"
                                   class="w-5 h-5 rounded border-gray-300 text-caramel focus:ring-caramel cursor-pointer">
                            <span class="text-sm text-espresso">{{ option.name }}</span>
                        </div>
                        <span v-if="Number(option.additional_price) > 0" class="text-xs text-warm-gray">
                            +{{ Number(option.additional_price).toLocaleString() }} บาท
                        </span>
                    </label>
                </div>
            </div>

            <!-- Note -->
            <div class="card mb-4">
                <h3 class="font-semibold text-sm text-espresso mb-3">หมายเหตุ</h3>
                <input type="text" v-model="note" placeholder="เช่น ไม่ใส่นม, เพิ่มน้ำแข็ง..." class="input-field">
            </div>

            <!-- Quantity -->
            <div class="card mb-6">
                <h3 class="font-semibold text-sm text-espresso mb-3">จำนวน</h3>
                <div class="flex items-center gap-4">
                    <button type="button" @click="quantity = Math.max(1, quantity - 1)"
                            class="w-10 h-10 rounded-xl bg-cream flex items-center justify-center cursor-pointer hover:bg-caramel/20 transition-colors duration-200">
                        <svg class="w-5 h-5 text-espresso" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                    </button>
                    <input type="number" v-model.number="quantity" min="1" :max="stockAvailable"
                           class="w-16 text-center text-lg font-bold text-espresso border-0 bg-transparent focus:ring-0">
                    <button type="button" @click="quantity = Math.min(stockAvailable, quantity + 1)"
                            class="w-10 h-10 rounded-xl bg-cream flex items-center justify-center cursor-pointer hover:bg-caramel/20 transition-colors duration-200">
                        <svg class="w-5 h-5 text-espresso" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                </div>
            </div>

            <!-- Add to Cart Button -->
            <div class="fixed bottom-0 left-0 right-0 bg-white/80 backdrop-blur-lg border-t border-cream p-4">
                <div class="max-w-lg mx-auto">
                    <button type="submit" :disabled="form.processing"
                            class="btn-primary w-full flex items-center justify-center gap-3 text-base"
                            :class="{ 'opacity-50': form.processing }">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span>เพิ่มลงตะกร้า</span>
                        <span class="font-display">฿{{ totalPrice.toLocaleString() }}</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</template>
