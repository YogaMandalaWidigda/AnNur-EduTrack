<script setup>
import { onMounted, onUnmounted, ref, watch } from 'vue';

const props = defineProps({
    show: Boolean,
    mediaList: {
        type: Array,
        default: () => []
    },
    initialIndex: {
        type: Number,
        default: 0
    }
});

const emit = defineEmits(['close']);

const currentIndex = ref(0);
const dialog = ref();
const showSlot = ref(props.show);

watch(() => props.show, (newVal) => {
    if (newVal) {
        currentIndex.value = props.initialIndex;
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

const close = () => {
    emit('close');
};

const next = () => {
    if (currentIndex.value < props.mediaList.length - 1) {
        currentIndex.value++;
    }
};

const prev = () => {
    if (currentIndex.value > 0) {
        currentIndex.value--;
    }
};

const handleKeydown = (e) => {
    if (!props.show) return;
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowRight') next();
    if (e.key === 'ArrowLeft') prev();
};

onMounted(() => {
    window.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
    window.removeEventListener('keydown', handleKeydown);
    document.body.style.overflow = '';
});

// Removed unused computed state

const downloadMedia = async (url, filename) => {
    try {
        const response = await fetch(url);
        const blob = await response.blob();
        const downloadUrl = window.URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = downloadUrl;
        link.download = filename || 'download';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        window.URL.revokeObjectURL(downloadUrl);
    } catch (error) {
        console.error('Error downloading file:', error);
        // Fallback for simple download
        const link = document.createElement('a');
        link.href = url;
        link.download = filename || 'download';
        link.target = '_blank';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
};
</script>

<template>
    <dialog
        ref="dialog"
        class="z-[110] m-0 min-h-full min-w-full overflow-y-auto bg-transparent backdrop:bg-transparent"
    >
        <Transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition ease-in duration-200"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div v-show="show" class="fixed inset-0 bg-black/90 backdrop-blur-sm">
                <!-- Close Button -->
                <button @click="close" class="absolute top-4 right-4 text-white/70 hover:text-white p-2 rounded-full hover:bg-white/10 transition-colors z-10">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>

                <!-- Download Button -->
                <button v-if="mediaList[currentIndex]" @click="downloadMedia(mediaList[currentIndex].url, mediaList[currentIndex].file_name)" class="absolute top-4 right-16 text-white/70 hover:text-white p-2 rounded-full hover:bg-white/10 transition-colors z-10 flex items-center gap-2" title="Unduh">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    <span class="text-sm font-medium hidden md:block">Unduh</span>
                </button>

                <!-- Navigation Prev -->
                <button v-if="currentIndex > 0" @click="prev" class="absolute left-4 top-1/2 -translate-y-1/2 text-white/70 hover:text-white p-3 rounded-full hover:bg-white/10 transition-colors z-10">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>

                <!-- Navigation Next -->
                <button v-if="currentIndex < mediaList.length - 1" @click="next" class="absolute right-4 top-1/2 -translate-y-1/2 text-white/70 hover:text-white p-3 rounded-full hover:bg-white/10 transition-colors z-10">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>

                <!-- Content -->
                <div class="relative w-full h-full flex items-center justify-center p-4 md:p-12" @click.self="close">
                    <div v-if="mediaList[currentIndex]" class="max-w-full max-h-full relative flex flex-col items-center justify-center">
                        <img v-if="mediaList[currentIndex].tipe === 'image'" :src="mediaList[currentIndex].url" class="max-w-full max-h-[85vh] object-contain rounded-lg shadow-2xl" />
                        <video v-else :src="mediaList[currentIndex].url" controls autoplay class="max-w-full max-h-[85vh] object-contain rounded-lg shadow-2xl"></video>

                        <div class="absolute -bottom-8 left-0 right-0 text-center text-white/60 text-sm">
                            {{ currentIndex + 1 }} / {{ mediaList.length }}
                        </div>
                    </div>
                </div>
            </div>
        </Transition>
    </dialog>
</template>

