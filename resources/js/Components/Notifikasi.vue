<script setup>
import { ref, watch, nextTick, onMounted, onUnmounted } from 'vue';
import { usePage, router } from '@inertiajs/vue3';

const page = usePage();
const show = ref(false);
const message = ref('');
const type = ref('success');

let timer = null;

const triggerNotifikasi = async (msg, toastType) => {
    // Bersihkan timer lama
    if (timer) {
        clearTimeout(timer);
        timer = null;
    }

    // Paksa toast tertutup
    show.value = false;

    // Tunggu Vue menghapus elemen dari DOM
    await nextTick();

    // Beri jeda sangat singkat agar CSS Transition ter-reset sepenuhnya
    setTimeout(() => {
        message.value = msg;
        type.value = toastType;
        show.value = true;

        timer = setTimeout(() => {
            show.value = false;
            timer = null;
        }, 3500);
    }, 50);
};

const hide = () => {
    if (timer) {
        clearTimeout(timer);
        timer = null;
    }
    show.value = false;
};

const checkAndTriggerFlash = () => {
    if (page.props.flash?.success) {
        triggerNotifikasi(page.props.flash.success, 'success');
    } else if (page.props.flash?.error) {
        triggerNotifikasi(page.props.flash.error, 'error');
    } else if (page.props.errors && Object.keys(page.props.errors).length > 0) {
        triggerNotifikasi('Terdapat kesalahan input, silakan periksa kembali form Anda.', 'error');
    } else if (page.props.status) {
        triggerNotifikasi(page.props.status, 'success');
    }
};

onMounted(() => {
    // Cek flash saat komponen pertama kali dimuat (initial load)
    checkAndTriggerFlash();
});

watch(() => page.props.flash, () => {
    checkAndTriggerFlash();
}, { deep: true });

watch(() => page.props.errors, () => {
    if (page.props.errors && Object.keys(page.props.errors).length > 0) {
        checkAndTriggerFlash();
    }
}, { deep: true });

onUnmounted(() => {
});
</script>

<template>
    <Transition
        enter-active-class="transform transition ease-out duration-300"
        enter-from-class="-translate-y-4 opacity-0 md:translate-y-0 md:translate-x-4"
        enter-to-class="translate-y-0 opacity-100 md:translate-x-0"
        leave-active-class="transition ease-in duration-200"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-if="show"
            class="fixed top-4 right-4 left-4 md:left-auto md:top-6 md:right-6 md:max-w-sm z-[100] bg-white shadow-2xl rounded-2xl border border-gray-100 p-4 flex items-center gap-4 overflow-hidden"
        >
            <div :class="[
                'w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 shadow-lg',
                type === 'success' ? 'bg-green-500 shadow-green-100' : 'bg-red-500 shadow-red-100'
            ]">
                <svg v-if="type === 'success'" class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.3" d="M5 13l4 4L19 7"></path>
                </svg>
                <svg v-else class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.3" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </div>

            <div class="flex-1">
                <p class="text-[10px] font-black uppercase tracking-[0.2em]"
                   :class="type === 'success' ? 'text-green-600' : 'text-red-600'">
                    {{ type === 'success' ? 'Berhasil' : 'Kesalahan' }}
                </p>
                <p class="text-sm font-bold text-gray-800 tracking-tight mt-0.5">{{ message }}</p>
            </div>

            <button @click="hide" class="text-gray-300 hover:text-gray-500 transition-colors p-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <!-- Progress bar -->
            <div
                :key="message + type"
                class="absolute bottom-0 left-0 h-1 animate-progress"
                :class="type === 'success' ? 'bg-green-500' : 'bg-red-500'"
                style="animation-duration: 3500ms"
            ></div>
        </div>
    </Transition>
</template>

<style scoped>
@keyframes progress {
    from { width: 100%; }
    to   { width: 0%; }
}
.animate-progress {
    animation-name: progress;
    animation-timing-function: linear;
    animation-fill-mode: forwards;
}
</style>

