<script setup>
defineProps({
    message: String,
    type: { type: String, default: 'success' },
    removing: { type: Boolean, default: false },
});

defineEmits(['dismiss']);

const icons = {
    success: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
    error: 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z',
    info: 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    warning: 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
};

const styles = {
    success: 'bg-[#f0fdf4] border-[#bbf7d0] text-[#166534]',
    error: 'bg-[#fef2f2] border-[#fecaca] text-[#991b1b]',
    info: 'bg-[#eff6ff] border-[#bfdbfe] text-[#1e40af]',
    warning: 'bg-[#fffbeb] border-[#fde68a] text-[#92400e]',
};
</script>

<template>
    <div
        class="pointer-events-auto min-w-[260px] max-w-[340px] px-3.5 py-3 rounded-[0.875rem] flex items-start gap-2.5 shadow-[0_4px_20px_rgba(0,0,0,0.12)] text-sm leading-relaxed border transition-all duration-300"
        :class="[styles[type] || styles.info, removing ? 'opacity-0 translate-x-6' : 'opacity-100 translate-x-0 animate-[slideIn_0.3s_ease]']"
    >
        <svg class="flex-shrink-0 w-[1.125rem] h-[1.125rem] mt-px" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="icons[type] || icons.info"/>
        </svg>
        <span class="flex-1">{{ message }}</span>
        <span class="ml-auto flex-shrink-0 cursor-pointer opacity-50 hover:opacity-100 leading-none px-0.5 text-base" @click="$emit('dismiss')">&#x2715;</span>
    </div>
</template>

<style scoped>
@keyframes slideIn {
    from { opacity: 0; transform: translateX(1.5rem); }
    to { opacity: 1; transform: translateX(0); }
}
</style>
