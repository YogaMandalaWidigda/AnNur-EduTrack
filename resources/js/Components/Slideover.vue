<script setup>
import { computed, onMounted, onUnmounted, watch } from 'vue';

const props = defineProps({
    show:      { type: Boolean, default: false },
    title:     { type: String, default: '' },
    maxWidth:  { type: String, default: 'md' }, // sm | md | lg | xl
    closeable: { type: Boolean, default: true },
});

const emit = defineEmits(['close']);

watch(() => props.show, (v) => {
    document.body.style.overflow = v ? 'hidden' : '';
});

const close = () => { if (props.closeable) emit('close'); };
const closeOnEscape = (e) => { if (e.key === 'Escape' && props.show) close(); };

onMounted(() => document.addEventListener('keydown', closeOnEscape));
onUnmounted(() => {
    document.removeEventListener('keydown', closeOnEscape);
    document.body.style.overflow = '';
});

const widthClass = computed(() => ({
    sm:  'max-w-sm',
    md:  'max-w-md',
    lg:  'max-w-lg',
    xl:  'max-w-xl',
}[props.maxWidth]));
</script>

<template>
    <Teleport to="body">
        <!-- Backdrop -->
        <Transition
            enter-active-class="transition-opacity ease-out duration-300"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition-opacity ease-in duration-200"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div v-if="show" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40" @click="close" />
        </Transition>

        <!-- Panel -->
        <Transition
            enter-active-class="transition ease-out duration-300 transform"
            enter-from-class="translate-x-full"
            enter-to-class="translate-x-0"
            leave-active-class="transition ease-in duration-200 transform"
            leave-from-class="translate-x-0"
            leave-to-class="translate-x-full"
        >
            <div
                v-if="show"
                :class="['fixed inset-y-0 right-0 z-50 w-full flex flex-col bg-white shadow-2xl overflow-hidden', widthClass]"
            >
                <!-- Header -->
                <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100 shrink-0">
                    <h2 class="text-base font-bold text-slate-800">{{ title }}</h2>
                    <button @click="close" class="p-2 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <!-- Content -->
                <div class="flex-1 overflow-y-auto">
                    <slot />
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

