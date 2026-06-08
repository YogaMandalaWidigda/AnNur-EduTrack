<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    show:       { type: Boolean, default: false },
    title:      { type: String, default: 'Konfirmasi Hapus' },
    message:    { type: String, default: 'Tindakan ini tidak dapat dibatalkan.' },
    confirmLabel: { type: String, default: 'Ya, Hapus' },
    cancelLabel:  { type: String, default: 'Batal' },
    processing: { type: Boolean, default: false },
    danger:     { type: Boolean, default: true },
});

const emit = defineEmits(['close', 'confirm']);

const dialog = ref();
watch(() => props.show, (v) => {
    if (v) {
        document.body.style.overflow = 'hidden';
        dialog.value?.showModal();
    } else {
        document.body.style.overflow = '';
        setTimeout(() => dialog.value?.close(), 250);
    }
});
</script>

<template>
    <dialog class="z-[60] m-0 min-h-full min-w-full overflow-y-auto bg-transparent backdrop:bg-transparent" ref="dialog">
        <!-- Backdrop -->
        <Transition
            enter-active-class="ease-out duration-200"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="ease-in duration-150"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div v-if="show" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center px-4">
                <Transition
                    enter-active-class="ease-out duration-200"
                    enter-from-class="opacity-0 scale-95"
                    enter-to-class="opacity-100 scale-100"
                    leave-active-class="ease-in duration-150"
                    leave-from-class="opacity-100 scale-100"
                    leave-to-class="opacity-0 scale-95"
                >
                    <div v-if="show" class="w-full max-w-sm bg-white rounded-2xl shadow-2xl overflow-hidden">
                        <div class="p-6">
                            <!-- Icon -->
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center mx-auto mb-4"
                                :class="danger ? 'bg-rose-50' : 'bg-amber-50'">
                                <svg class="w-6 h-6" :class="danger ? 'text-rose-500' : 'text-amber-500'"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>

                            <h3 class="text-base font-bold text-slate-800 text-center mb-2">{{ title }}</h3>
                            <p class="text-sm text-slate-500 text-center leading-relaxed">{{ message }}</p>
                        </div>

                        <div class="flex gap-3 p-4 pt-0">
                            <button @click="$emit('close')" class="flex-1 py-2.5 text-sm font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
                                {{ cancelLabel }}
                            </button>
                            <button
                                @click="$emit('confirm')"
                                :disabled="processing"
                                class="flex-1 py-2.5 text-sm font-bold text-white rounded-xl transition-colors disabled:opacity-60 disabled:cursor-not-allowed flex items-center justify-center gap-2"
                                :class="danger ? 'bg-rose-600 hover:bg-rose-700' : 'bg-amber-500 hover:bg-amber-600'"
                            >
                                <svg v-if="processing" class="animate-spin w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                                </svg>
                                <span>{{ processing ? 'Memproses...' : confirmLabel }}</span>
                            </button>
                        </div>
                    </div>
                </Transition>
            </div>
        </Transition>
    </dialog>
</template>
