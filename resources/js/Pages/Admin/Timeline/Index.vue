<script setup>
import { ref, watch } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { debounce } from 'lodash';

import LayoutAdmin from '@/Layouts/LayoutAdmin.vue';
import { RectangleStackIcon, PlayIcon } from '@heroicons/vue/24/solid';
import ModalKonfirmasiHapus from '@/Components/ModalKonfirmasiHapus.vue';
import MediaLightbox from '@/Components/MediaLightbox.vue';

// Import Partials
import FilterTimeline from '@/Components/Timeline/FilterTimeline.vue';
import TimelineCard from '@/Components/Timeline/TimelineCard.vue';
import FormTimeline from '@/Components/Timeline/FormTimeline.vue';
import DetailTimeline from '@/Components/Timeline/DetailTimeline.vue';

/**
 * Props & Data Initializer
 */
const props = defineProps({
    posts: Object,
    kelasList: Array,
    filters: Object,
});

/**
 * Filter Logic
 */
const search = ref(props.filters.search || '');
const filterTipe = ref(props.filters.tipe || '');
const filterKelas = ref(props.filters.kelas_id || '');

watch([search, filterTipe, filterKelas], debounce(() => {
    router.get(route('admin.timeline.index'), {
        search: search.value, tipe: filterTipe.value, kelas_id: filterKelas.value
    }, { preserveState: true, replace: true });
}, 300));

/**
 * Form Management Logic
 */
const isFormOpen = ref(false);
const editingPost = ref(null);
const mediaPreview = ref([]);

const form = useForm({
    judul: '', konten: '', tipe: 'sekolah', kelas_id: '', media: [], removed_media_ids: []
});

const openForm = (post = null) => {
    editingPost.value = post;
    if (post) {
        form.judul = post.judul; 
        form.konten = post.konten; 
        form.tipe = post.tipe;
        form.kelas_id = post.kelas_id || '';
        mediaPreview.value = post.media ? post.media.map(m => ({ id: m.id, url: m.url, tipe: m.tipe, name: m.file_name })) : [];
    } else {
        form.reset(); 
        mediaPreview.value = [];
    }
    form.media = []; 
    form.removed_media_ids = [];
    isFormOpen.value = true;
};

const closeForm = () => { isFormOpen.value = false; editingPost.value = null; };

const onFileChange = (e) => {
    const files = Array.from(e.target.files);
    form.media = [...form.media, ...files];
    files.forEach(f => {
        const url = URL.createObjectURL(f);
        const ext = f.name.split('.').pop().toLowerCase();
        mediaPreview.value.push({ url, tipe: ['mp4','mov','avi'].includes(ext) ? 'video' : 'image', name: f.name, isNew: true });
    });
};

const removeMedia = (index) => {
    const item = mediaPreview.value[index];
    if (item.id) form.removed_media_ids.push(item.id);
    else {
        const newIdx = mediaPreview.value.slice(0, index).filter(m => m.isNew).length;
        const dt = new DataTransfer();
        Array.from(form.media).forEach((f, i) => { if (i !== newIdx) dt.items.add(f); });
        form.media = Array.from(dt.files);
    }
    mediaPreview.value.splice(index, 1);
};

const submitForm = () => {
    const formData = new FormData();
    formData.append('judul', form.judul);
    formData.append('konten', form.konten);
    formData.append('tipe', form.tipe);
    if (form.tipe === 'kelas') formData.append('kelas_id', form.kelas_id);
    if (form.media) form.media.forEach((f, i) => formData.append(`media[${i}]`, f));
    form.removed_media_ids.forEach((id, i) => formData.append(`removed_media_ids[${i}]`, id));

    const url = editingPost.value
        ? route('admin.timeline.update', editingPost.value.id)
        : route('admin.timeline.store');

    router.post(url, formData, {
        forceFormData: true, 
        preserveScroll: true,
        onSuccess: () => closeForm(),
    });
};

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
    commentForm.post(route('admin.timeline.comment.store', postId), {
        preserveScroll: true,
        onSuccess: () => {
            commentForm.reset();
            reloadAndSyncDetail();
        },
    });
};

const deleteComment = (id) => {
    if (confirm('Hapus komentar ini?')) {
        router.delete(route('admin.timeline.comment.destroy', id), {
            preserveScroll: true,
            onSuccess: reloadAndSyncDetail
        });
    }
};

const updateComment = (commentId, komentar) => {
    router.put(route('admin.timeline.comment.update', commentId), { komentar }, {
        preserveScroll: true,
        onSuccess: () => reloadAndSyncDetail(),
    });
};

// Sync detailPost when posts prop updates
watch(() => props.posts, () => {
    if (detailPost.value) {
        const updated = props.posts.data.find(p => p.id === detailPost.value.id);
        if (updated) detailPost.value = updated;
    }
}, { deep: true });

/**
 * Delete Post Logic
 */
const isDeleteOpen = ref(false);
const deleteId = ref(null);
const isDeleting = ref(false);

const confirmDelete = (id) => { deleteId.value = id; isDeleteOpen.value = true; };
const doDelete = () => {
    isDeleting.value = true;
    router.delete(route('admin.timeline.destroy', deleteId.value), {
        preserveScroll: true,
        onSuccess: () => { isDeleteOpen.value = false; },
        onFinish: () => { isDeleting.value = false; }
    });
};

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
    <LayoutAdmin>
        <template #title>Timeline Kegiatan</template>

        <!-- Filters & Add Button -->
        <FilterTimeline 
            v-model:search="search"
            v-model:tipe="filterTipe"
            v-model:kelas-id="filterKelas"
            :kelasList="kelasList"
            @add="openForm()"
        />

        <!-- Posts List -->
        <div class="space-y-4">
            <TimelineCard 
                v-for="post in posts.data" 
                :key="post.id"
                :post="post"
                @detail="openDetail"
                @edit="openForm"
                @delete="confirmDelete"
                @lightbox="openLightbox"
            />
            
            <!-- Empty State -->
            <div v-if="posts.data.length === 0" class="py-20 text-center">
                <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <RectangleStackIcon class="w-8 h-8 text-slate-300" />
                </div>
                <h3 class="font-bold text-slate-600 mb-1">Belum Ada Postingan</h3>
                <p class="text-sm text-slate-400">Buat postingan pertama untuk membagikan kegiatan sekolah.</p>
            </div>
        </div>

        <!-- Paginasi -->
        <div v-if="posts.links && posts.links.length > 3" class="flex justify-center mt-8 gap-1">
            <template v-for="link in posts.links" :key="link.label">
                <button @click="link.url && router.get(link.url, {}, { preserveState: true })"
                    :disabled="!link.url" v-html="link.label"
                    class="px-3 py-2 text-xs font-bold rounded-lg transition-all"
                    :class="link.active ? 'bg-emerald-600 text-white' : 'bg-white text-slate-500 hover:bg-slate-50 border border-slate-200 disabled:opacity-40'">
                </button>
            </template>
        </div>

        <!-- Form Modal -->
        <FormTimeline 
            :show="isFormOpen"
            :is-editing="!!editingPost"
            :form="form"
            :kelasList="kelasList"
            @close="closeForm"
            @submit="submitForm"
        >
            <template #media-upload>
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Dokumentasi (Foto/Video)</label>
                    <input type="file" @change="onFileChange" multiple accept="image/*,video/*" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100" />
                    <p class="text-[10px] text-slate-400 mt-1">Mendukung format gambar (JPG/PNG) dan video (MP4/MOV/AVI) maksimal 50MB.</p>
                    <div v-if="mediaPreview.length" class="flex flex-wrap gap-2 mt-3">
                        <div v-for="(m, i) in mediaPreview" :key="i" class="relative w-20 h-20 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 group">
                            <img v-if="m.tipe === 'image'" :src="m.url" class="w-full h-full object-cover" />
                            <div v-else class="w-full h-full bg-slate-800 flex items-center justify-center">
                                <PlayIcon class="w-6 h-6 text-white" />
                            </div>
                            <button type="button" @click="removeMedia(i)" class="absolute top-0.5 right-0.5 bg-rose-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity">&times;</button>
                        </div>
                    </div>
                </div>
            </template>
        </FormTimeline>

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

        <ModalKonfirmasiHapus :show="isDeleteOpen" title="Hapus Postingan" message="Apakah Anda yakin ingin menghapus postingan ini beserta semua media dan komentarnya?" :processing="isDeleting" @close="isDeleteOpen = false" @confirm="doDelete" />
        <MediaLightbox :show="isLightboxOpen" :mediaList="lightboxMedia" :initialIndex="lightboxIndex" @close="isLightboxOpen = false" />
    </LayoutAdmin>
</template>
