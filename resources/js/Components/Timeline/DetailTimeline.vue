<script setup>
import { ref, computed } from 'vue';
import ModalDasar from '@/Components/ModalDasar.vue';
import { UserCircleIcon } from '@heroicons/vue/24/solid';
import { usePage } from '@inertiajs/vue3';

const props = defineProps({
    show: Boolean,
    post: Object,
    commentForm: Object,
});

const emit = defineEmits(['close', 'lightbox', 'toggleComment', 'deleteComment', 'submitComment', 'updateComment']);

const editingCommentId = ref(null);
const editCommentText = ref('');

const startEdit = (comment) => {
    editingCommentId.value = comment.id;
    editCommentText.value = comment.komentar;
};

const cancelEdit = () => {
    editingCommentId.value = null;
    editCommentText.value = '';
};

const saveEdit = (commentId) => {
    if (!editCommentText.value.trim()) return;
    emit('updateComment', commentId, editCommentText.value);
    editingCommentId.value = null;
    editCommentText.value = '';
};

const page = usePage();
const roles = page.props.auth?.roles || [];

const displayRole = computed(() => {
    if (roles.includes('admin')) return 'Admin';
    if (roles.includes('guru')) return 'Guru';
    if (roles.includes('wali_murid')) return 'Wali Murid';
    return page.props.auth?.user?.name || 'Pengguna';
});

const postComments = computed(() => props.post?.comments || props.post?.approved_comments || []);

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
                    <div v-if="post.media && post.media.length > 0" class="relative group">
                        <div @click="emit('lightbox', { media: post.media, index: activeIndex })" class="relative w-full h-80 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 cursor-pointer hover:opacity-95 transition-opacity">
                            <img v-if="post.media[activeIndex].tipe === 'image'" :src="post.media[activeIndex].url" class="w-full h-full object-contain" />
                            <div v-else class="w-full h-full flex items-center justify-center bg-slate-800 relative">
                                <video :src="post.media[activeIndex].url" class="w-full h-full object-contain"></video>
                                <div class="absolute inset-0 flex items-center justify-center bg-black/20 group-hover:bg-black/40 transition-colors">
                                    <svg class="w-12 h-12 text-white opacity-80" fill="currentColor" viewBox="0 0 20 20"><path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"></path></svg>
                                </div>
                            </div>
                            <div v-if="post.media.length > 1" class="absolute top-3 right-3 bg-black/50 backdrop-blur-sm text-white text-[10px] font-bold px-2.5 py-1 rounded-full border border-white/20 z-10">
                                {{ activeIndex + 1 }} / {{ post.media.length }}
                            </div>
                        </div>

                        <!-- Dots -->
                        <div v-if="post.media.length > 1" class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-1.5 z-10 bg-black/30 px-2 py-1.5 rounded-full backdrop-blur-sm">
                            <button v-for="(_, i) in post.media" :key="i" @click.stop="activeIndex = i" :class="['w-1.5 h-1.5 rounded-full transition-all', activeIndex === i ? 'bg-white w-3' : 'bg-white/60 hover:bg-white']"></button>
                        </div>
                    </div>
                </div>

                <!-- Comments Section -->
                <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden flex flex-col min-h-[30rem] h-full">
                    <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between">
                        <div>
                            <h4 class="text-sm font-bold text-slate-800">Komentar</h4>
                            <p class="text-[11px] text-slate-400">{{ postComments.length }} balasan</p>
                        </div>
                    </div>

                    <div class="flex-1 p-5 overflow-y-auto">
                        <div v-if="postComments.length" class="space-y-3">
                            <div v-for="c in postComments" :key="c.id" class="rounded-2xl border border-slate-200 bg-slate-50 p-3">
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
                                            <div class="flex items-center gap-1">
                                                <button v-if="c.user_id === page.props.auth?.user?.id && editingCommentId !== c.id" @click="startEdit(c)" class="p-1.5 rounded-lg hover:bg-emerald-100 text-slate-400 hover:text-emerald-600 transition-colors shrink-0">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                </button>
                                                <button v-if="c.user_id === page.props.auth?.user?.id || displayRole === 'Admin'" @click="emit('deleteComment', c.id)" class="p-1.5 rounded-lg hover:bg-rose-100 text-slate-400 hover:text-rose-600 transition-colors shrink-0">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </div>
                                        </div>
                                        <div v-if="editingCommentId === c.id" class="mt-2">
                                            <textarea v-model="editCommentText" rows="2" class="w-full border-slate-200 rounded-xl py-2 px-3 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 resize-none"></textarea>
                                            <div class="flex items-center justify-end gap-2 mt-2">
                                                <button @click="cancelEdit" class="px-3 py-1.5 text-xs font-medium text-slate-500 hover:bg-slate-100 rounded-lg transition-colors">Batal</button>
                                                <button @click="saveEdit(c.id)" class="px-3 py-1.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg transition-colors">Simpan</button>
                                            </div>
                                        </div>
                                        <p v-else class="text-sm text-slate-600 mt-2 leading-6 whitespace-pre-line">{{ c.komentar }}</p>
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
                                <textarea v-model="commentForm.komentar" rows="2" :placeholder="`Tulis komentar sebagai ${displayRole}...`" required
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
