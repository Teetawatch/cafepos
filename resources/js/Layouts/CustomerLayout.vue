<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { ref, watch, onMounted } from 'vue';
import Toast from '@/Components/Toast.vue';

const page = usePage();

const toasts = ref([]);
let toastId = 0;

function showToast(message, type = 'success', duration = 3500) {
    const id = ++toastId;
    toasts.value.push({ id, message, type, removing: false });
    setTimeout(() => dismissToast(id), duration);
}

function dismissToast(id) {
    const toast = toasts.value.find(t => t.id === id);
    if (toast && !toast.removing) {
        toast.removing = true;
        setTimeout(() => {
            toasts.value = toasts.value.filter(t => t.id !== id);
        }, 300);
    }
}

function handleFlash() {
    const flash = page.props.flash;
    if (flash?.success) showToast(flash.success, 'success');
    if (flash?.error) showToast(flash.error, 'error', 5000);
    if (flash?.warning) showToast(flash.warning, 'warning', 5000);
    if (flash?.info) showToast(flash.info, 'info');
}

onMounted(handleFlash);
watch(() => page.props.flash, handleFlash, { deep: true });
</script>

<template>
    <div>
        <!-- Navbar -->
        <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-lg border-b border-cream shadow-sm">
            <div class="max-w-lg mx-auto px-4 py-3 flex items-center justify-between">
                <Link href="/order" class="flex items-center gap-2 cursor-pointer">
                    <img src="/images/logonavy.png" alt="พลาคาเฟ่" class="w-12 h-12 rounded-xl object-cover">
                    <span class="font-bold text-espresso text-lg">พลาคาเฟ่</span>
                </Link>
                <Link href="/cart" class="relative cursor-pointer p-2 rounded-xl hover:bg-cream transition-colors duration-200">
                    <svg class="w-6 h-6 text-espresso" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span v-if="page.props.cartCount > 0"
                          class="absolute -top-1 -right-1 bg-caramel text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center">
                        {{ page.props.cartCount }}
                    </span>
                </Link>
            </div>
        </nav>

        <!-- Content -->
        <main class="max-w-lg mx-auto px-4 pb-24">
            <slot />
        </main>

        <!-- Toast Container -->
        <div class="fixed top-5 right-5 z-[9999] flex flex-col gap-2 pointer-events-none">
            <Toast
                v-for="toast in toasts"
                :key="toast.id"
                :message="toast.message"
                :type="toast.type"
                :removing="toast.removing"
                @dismiss="dismissToast(toast.id)"
            />
        </div>
    </div>
</template>
