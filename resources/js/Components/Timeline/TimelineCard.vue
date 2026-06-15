<script setup>
import { ref } from 'vue';
import { UserCircleIcon } from '@heroicons/vue/24/solid';
const props = defineProps({
    post: Object,
    authId: [Number, String], // Optional: to show edit/delete buttons only for owner
    showActions: { type: Boolean, default: true },
});

const emit = defineEmits(['detail', 'edit', 'delete', 'lightbox']);

const activeIndex = ref(0);

const nextSlide = () => {
    if (activeIndex.value < props.post.media.length - 1) {
        activeIndex.value++;
    } else {
        activeIndex.value = 0;
    }
};

const prevSlide = () => {
    if (activeIndex.value > 0) {
        activeIndex.value--;
    } else {
        activeIndex.value = props.post.media.length - 1;
    }
};

const formatDate = (d) => {
    if (!d) return '-';
    return new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });
};

const getUserAvatarUrl = (user) => user?.profile_photo_url || (user?.profile_photo ? `/storage/${user.profile_photo}` : '');
</script>

<template>
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden transition-all hover:shadow-md">
        <!-- Post Header -->
        <div class="p-5 pb-4">
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-3">
                    <img
                        v-if="getUserAvatarUrl(post.user)"
                        :src="getUserAvatarUrl(post.user)"
                        :alt="post.user?.name || 'Pengguna'"
                        class="w-11 h-11 rounded-full object-cover shrink-0 ring-4 ring-emerald-50 border border-emerald-100 bg-emerald-100"
                    >
                    <UserCircleIcon
                        v-else
                        class="w-11 h-11 rounded-full text-slate-300 bg-white ring-4 ring-emerald-50 border border-emerald-100 shrink-0"
                    />
                    <div>
                        <p class="font-bold text-slate-900 text-sm leading-tight">{{ post.user?.name || 'Admin' }}</p>
                        <p class="text-[10px] text-slate-400 font-medium mt-0.5">{{ formatDate(post.created_at) }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-wrap justify-end">
                    <span :class="post.tipe === 'sekolah' ? 'bg-blue-50 text-blue-700 border-blue-100' : 'bg-amber-50 text-amber-700 border-amber-100'"
                        class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-lg border">
                        {{ post.tipe === 'sekolah' ? 'Sekolah' : post.kelas?.nama || 'Kelas' }}
                    </span>
                </div>
            </div>

            <h3 class="font-bold text-slate-900 mt-4 text-lg leading-snug">{{ post.judul }}</h3>
            <p class="text-slate-600 text-sm mt-2 leading-6 whitespace-pre-line line-clamp-3">{{ post.konten }}</p>
        </div>

        <!-- Media Preview -->
        <div v-if="post.media && post.media.length > 0" class="px-5 pb-3 relative group">
            <div @click="emit('lightbox', { media: post.media, index: activeIndex })" class="relative w-full h-80 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 cursor-pointer hover:opacity-95 transition-opacity">
                <img v-if="post.media[activeIndex].tipe === 'image'" :src="post.media[activeIndex].url" class="w-full h-full object-contain" />
                <div v-else class="w-full h-full flex items-center justify-center bg-slate-800 relative">
                    <video :src="post.media[activeIndex].url" class="w-full h-full object-contain"></video>
                    <div class="absolute inset-0 flex items-center justify-center bg-black/20 group-hover:bg-black/40 transition-colors">
                        <svg class="w-12 h-12 text-white opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div v-if="post.media.length > 1" class="absolute top-3 right-3 bg-black/50 backdrop-blur-sm text-white text-[10px] font-bold px-2.5 py-1 rounded-full border border-white/20 z-10">
                    {{ activeIndex + 1 }} / {{ post.media.length }}
                </div>
            </div>

            <!-- Dots -->
            <div v-if="post.media.length > 1" class="absolute bottom-6 left-1/2 -translate-x-1/2 flex items-center gap-1.5 z-10 bg-black/30 px-2 py-1.5 rounded-full backdrop-blur-sm">
                <button v-for="(_, i) in post.media" :key="i" @click.stop="activeIndex = i" :class="['w-1.5 h-1.5 rounded-full transition-all', activeIndex === i ? 'bg-white w-3' : 'bg-white/60 hover:bg-white']"></button>
            </div>
        </div>

        <!-- Actions -->
        <div v-if="showActions" class="px-5 py-4 border-t border-slate-100 flex items-center justify-between gap-3">
            <button @click="emit('detail', post)" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                Detail · {{ post.comments?.length || post.approved_comments?.length || 0 }} Komentar
            </button>
            
            <div v-if="!authId || post.user_id === authId" class="flex items-center gap-1">
                <button @click="emit('edit', post)" class="p-2 rounded-lg hover:bg-slate-100 transition-colors text-slate-400 hover:text-blue-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                </button>
                <button @click="emit('delete', post.id)" class="p-2 rounded-lg hover:bg-rose-50 transition-colors text-slate-400 hover:text-rose-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </div>
        </div>
    </div>
</template>
