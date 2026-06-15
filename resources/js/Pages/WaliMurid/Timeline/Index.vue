<script setup>
import { ref, watch } from 'vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { debounce } from 'lodash';

import LayoutWali from '@/Layouts/LayoutWali.vue';
import MediaLightbox from '@/Components/MediaLightbox.vue';
import { MagnifyingGlassIcon, NewspaperIcon } from '@heroicons/vue/24/outline';

// Import Shared Timeline Components
import TimelineCard from '@/Components/Timeline/TimelineCard.vue';
import DetailTimeline from '@/Components/Timeline/DetailTimeline.vue';

/**
 * Props & Data Initializer
 */
const props = defineProps({ posts: Object, filters: Object });
const authId = usePage().props.auth?.user?.id;

/**
 * Filter Logic
 */
const search = ref(props.filters.search || '');

watch(search, debounce(() => {
    router.get(route('wali-murid.timeline.index'), { search: search.value }, { preserveState: true, replace: true });
}, 300));

/**
 * Detail & Comment Logic
 */
const detailPost = ref(null);
const showDetail = ref(false);
const commentForm = useForm({ komentar: '' });

const openDetail = (post) => { detailPost.value = post; showDetail.value = true; };

const reloadAndSyncDetail = () => {
    router.reload({
        only: ['posts'],
        preserveScroll: true,
        onSuccess: () => {
            if (detailPost.value) {
                const updated = props.posts.data.find(p => p.id === detailPost.value.id);
                if (updated) detailPost.value = updated;
            }
        }
    });
};

const submitComment = (postId) => {
    commentForm.post(route('wali-murid.timeline.comment', postId), {
        preserveScroll: true,
        onSuccess: () => {
            commentForm.reset();
            reloadAndSyncDetail();
        }
    });
};

const deleteComment = (commentId) => {
    if (confirm('Hapus komentar ini?')) {
        router.delete(route('wali-murid.timeline.comment.destroy', commentId), {
            preserveScroll: true,
            onSuccess: reloadAndSyncDetail
        });
    }
};

const updateComment = (commentId, komentar) => {
    router.put(route('wali-murid.timeline.comment.update', commentId), { komentar }, {
        preserveScroll: true,
        onSuccess: () => reloadAndSyncDetail(),
    });
};

// Sync detailPost when props.posts change
watch(() => props.posts, () => {
    if (detailPost.value) {
        const updated = props.posts.data.find(p => p.id === detailPost.value.id);
        if (updated) detailPost.value = updated;
    }
}, { deep: true });

/**
 * Lightbox Logic
 */
const isLightboxOpen = ref(false);
const lightboxMedia = ref([]);
const lightboxIndex = ref(0);

const openLightbox = ({ media, index }) => {
    lightboxMedia.value = media;
    lightboxIndex.value = index;
    isLightboxOpen.value = true;
};
</script>

<template>
    <Head title="Timeline Kegiatan" />
    <LayoutWali>
        <template #title>Timeline Kegiatan</template>

        <!-- Filter -->
        <div class="mb-6">
            <div class="relative">
                <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
                <input v-model="search" type="text" placeholder="Cari kegiatan..."
                    class="w-full md:w-72 pl-10 pr-4 bg-white border border-slate-200 rounded-xl py-2.5 text-sm font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400" />
            </div>
        </div>

        <!-- Posts List -->
        <div class="space-y-4">
            <TimelineCard 
                v-for="post in posts.data" 
                :key="post.id"
                :post="post"
                :auth-id="authId"
                @detail="openDetail"
                @lightbox="openLightbox"
                :show-actions="true"
            />
            
            <!-- Empty State -->
            <div v-if="posts.data.length === 0" class="py-20 text-center">
                <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <NewspaperIcon class="w-8 h-8 text-slate-300" />
                </div>
                <h3 class="font-bold text-slate-600 mb-1">Belum Ada Kegiatan</h3>
                <p class="text-sm text-slate-400">Kegiatan dari sekolah dan kelas anak Anda akan muncul di sini.</p>
            </div>
        </div>

        <!-- Paginasi -->
        <div v-if="posts.links && posts.links.length > 3" class="flex justify-center mt-8 gap-1">
            <template v-for="link in posts.links" :key="link.label">
                <button @click="link.url && router.get(link.url, {}, { preserveState: true })" :disabled="!link.url" v-html="link.label"
                    class="px-3 py-2 text-xs font-bold rounded-lg transition-all" :class="link.active ? 'bg-emerald-600 text-white' : 'bg-white text-slate-500 hover:bg-slate-50 border border-slate-200 disabled:opacity-40'"></button>
            </template>
        </div>

        <!-- Detail Modal -->
        <DetailTimeline 
            :show="showDetail"
            :post="detailPost"
            :comment-form="commentForm"
            @close="showDetail = false"
            @submit-comment="submitComment"
            @delete-comment="deleteComment"
            @update-comment="updateComment"
            @lightbox="openLightbox"
        />

        <MediaLightbox :show="isLightboxOpen" :mediaList="lightboxMedia" :initialIndex="lightboxIndex" @close="isLightboxOpen = false" />
    </LayoutWali>
</template>
