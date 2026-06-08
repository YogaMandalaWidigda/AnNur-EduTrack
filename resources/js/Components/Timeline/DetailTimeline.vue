<script setup>
import ModalDasar from '@/Components/ModalDasar.vue';
import { UserCircleIcon } from '@heroicons/vue/24/solid';

const props = defineProps({
    show: Boolean,
    post: Object,
    commentForm: Object,
});

const emit = defineEmits(['close', 'lightbox', 'toggleComment', 'deleteComment', 'submitComment']);

const formatDate = (d) => {
    if (!d) return '-';
    return new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });
};

const getUserAvatarUrl = (user) => user?.profile_photo_url || (user?.profile_photo ? `/storage/${user.profile_photo}` : '');
</script>

<template>
    <ModalDasar :show="show" @close="emit('close')" max-width="half">
        <div v-if="post" class="p-8">
            <div class="flex justify-between items-start gap-5 mb-6">
                <div class="flex items-start gap-3.5">
                    <div class="w-12 h-12 rounded-full bg-emerald-100 overflow-hidden flex items-center justify-center text-emerald-700 font-bold text-sm shrink-0 border border-emerald-200">
                        <img v-if="getUserAvatarUrl(post.user)" :src="getUserAvatarUrl(post.user)" class="w-full h-full object-cover" />
                        <UserCircleIcon v-else class="w-12 h-12 text-slate-400 bg-white" />
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 leading-tight">{{ post.judul }}</h2>
                        <p class="text-xs text-slate-400 mt-1.5">{{ post.user?.name }} · {{ formatDate(post.created_at) }}</p>
                    </div>
                </div>
                <button @click="emit('close')" class="p-2.5 rounded-full hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="grid gap-6 lg:grid-cols-[0.85fr_1.15fr]">
                <div class="space-y-4">
                    <div class="w-full rounded-2xl bg-slate-50 border border-slate-200 p-5">
                        <p class="text-[15px] text-slate-700 whitespace-pre-line leading-7">{{ post.konten }}</p>
                    </div>

                    <!-- Media Gallery -->
                    <div v-if="post.media?.length" class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        <button v-for="(m, i) in post.media" :key="m.id" @click="emit('lightbox', { media: post.media, index: i })" class="rounded-xl overflow-hidden bg-slate-100 aspect-square cursor-pointer hover:opacity-90 transition-opacity relative group border border-slate-200">
                            <img v-if="m.tipe === 'image'" :src="m.url" class="w-full h-full object-cover" />
                            <div v-else class="w-full h-full relative">
                                <video :src="m.url" class="w-full h-full object-cover"></video>
                                <div class="absolute inset-0 flex items-center justify-center bg-black/20 group-hover:bg-black/40 transition-colors">
                                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"></path></svg>
                                </div>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Comments Section -->
                <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden flex flex-col min-h-[30rem] h-full">
                    <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between">
                        <div>
                            <h4 class="text-sm font-bold text-slate-800">Komentar</h4>
                            <p class="text-[11px] text-slate-400">{{ post.comments?.length || 0 }} balasan</p>
                        </div>
                    </div>

                    <div class="flex-1 p-5 overflow-y-auto">
                        <div v-if="post.comments?.length" class="space-y-3">
                            <div v-for="c in post.comments" :key="c.id" class="rounded-2xl border border-slate-200 bg-slate-50 p-3">
                                <div class="flex items-start gap-3">
                                    <div class="w-9 h-9 rounded-full bg-blue-100 overflow-hidden text-blue-700 flex items-center justify-center text-xs font-bold shrink-0 border border-blue-200">
                                        <img v-if="getUserAvatarUrl(c.user)" :src="getUserAvatarUrl(c.user)" class="w-full h-full object-cover" />
                                        <UserCircleIcon v-else class="w-9 h-9 text-slate-400 bg-white" />
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <p class="text-xs font-bold text-slate-800 leading-tight">{{ c.user?.name || 'Pengguna' }}</p>
                                                <p class="text-[10px] text-slate-400 mt-0.5">{{ formatDate(c.created_at) }}</p>
                                            </div>
                                            <button @click="emit('deleteComment', c.id)" class="p-1.5 rounded-lg hover:bg-rose-100 text-slate-400 hover:text-rose-600 transition-colors shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </div>
                                        <p class="text-sm text-slate-600 mt-2 leading-6 whitespace-pre-line">{{ c.komentar }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-else class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 py-8 text-center">
                            <p class="text-sm font-medium text-slate-500">Belum ada komentar.</p>
                        </div>
                    </div>

                    <!-- Admin comment form -->
                    <div class="mt-auto border-t border-slate-100 p-5 bg-slate-50/70">
                        <form @submit.prevent="emit('submitComment', post.id)" class="flex gap-2 items-end">
                            <div class="flex-1">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Tulis komentar</label>
                                <textarea v-model="commentForm.komentar" rows="2" placeholder="Tulis komentar sebagai Admin..." required
                                    class="w-full border-slate-200 rounded-2xl py-3 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 resize-none"></textarea>
                            </div>
                            <button type="submit" :disabled="commentForm.processing" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-3 rounded-2xl text-sm font-bold transition-colors disabled:opacity-50">Kirim</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </ModalDasar>
</template>
