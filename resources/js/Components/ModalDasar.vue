<script setup>
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

const props = defineProps({
    show: { type: Boolean, default: false },
    maxWidth: { type: String, default: '2xl' },
    closeable: { type: Boolean, default: true },
});

const emit = defineEmits(['close']);
const dialog = ref();
const showSlot = ref(props.show);

watch(() => props.show, () => {
    if (props.show) {
        document.body.style.overflow = 'hidden';
        showSlot.value = true;
        dialog.value?.showModal();
    } else {
        document.body.style.overflow = '';
        setTimeout(() => {
            dialog.value?.close();
            showSlot.value = false;
        }, 250);
    }
});

const close = () => { if (props.closeable) emit('close'); };
const closeOnEscape = (e) => { if (e.key === 'Escape') { e.preventDefault(); if (props.show) close(); } };

onMounted(() => document.addEventListener('keydown', closeOnEscape));
onUnmounted(() => {
    document.removeEventListener('keydown', closeOnEscape);
    document.body.style.overflow = '';
});

const maxWidthClass = computed(() => ({
    sm:  'sm:max-w-sm',
    md:  'sm:max-w-md',
    lg:  'sm:max-w-lg',
    xl:  'sm:max-w-xl',
    '4xl': 'sm:max-w-4xl',
    half: 'sm:max-w-[50vw]',
    '2xl': 'sm:max-w-2xl',
}[props.maxWidth]));
</script>

<template>
    <dialog
        class="z-50 m-0 min-h-full min-w-full overflow-y-auto bg-transparent backdrop:bg-transparent"
        ref="dialog"
    >
        <div class="fixed inset-0 z-50 flex items-end sm:items-center justify-center px-4 py-6 sm:px-0 overflow-y-auto" scroll-region>

            <!-- Backdrop -->
            <Transition
                enter-active-class="ease-out duration-250"
                enter-from-class="opacity-0"
                enter-to-class="opacity-100"
                leave-active-class="ease-in duration-200"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <div v-show="show" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="close" />
            </Transition>

            <!-- Panel -->
            <Transition
                enter-active-class="ease-out duration-300"
                enter-from-class="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
                enter-to-class="opacity-100 translate-y-0 sm:scale-100"
                leave-active-class="ease-in duration-200"
                leave-from-class="opacity-100 translate-y-0 sm:scale-100"
                leave-to-class="opacity-0 translate-y-4 sm:scale-95"
            >
                <div
                    v-show="show"
                    class="relative w-full sm:mx-auto bg-white rounded-2xl shadow-2xl overflow-hidden transform transition-all max-h-[90vh] flex flex-col"
                    :class="maxWidthClass"
                >
                    <slot v-if="showSlot" />
                </div>
            </Transition>
        </div>
    </dialog>
</template>

