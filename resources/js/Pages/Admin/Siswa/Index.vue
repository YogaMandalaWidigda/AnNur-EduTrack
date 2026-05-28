<script setup>
import { ref, watch } from 'vue';
import LayoutAdmin from '@/Layouts/LayoutAdmin.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { debounce } from 'lodash';
import { MagnifyingGlassIcon, PlusIcon } from '@heroicons/vue/24/outline';
import TabelSiswa from './Partials/TabelSiswa.vue';
import ModalDetailSiswa from './Partials/ModalDetailSiswa.vue';
import DialogKonfirmasi from '@/Components/DialogKonfirmasi.vue';

const props = defineProps({
    students: Object,
    guardians: Array,
    classes: Array,
    activeYear: Object,
    years: Array,
    filters: Object
});

const search = ref(props.filters.search || '');
const kelasId = ref(props.filters.kelas_id || '');
const tahunAjaranId = ref(props.filters.tahun_ajaran_id ?? '');
const isDetailModalOpen = ref(false);
const isDeleteModalOpen = ref(false);
const selectedStudent = ref(null);
const studentIdToDelete = ref(null);
const isDeleting = ref(false);

watch([search, kelasId, tahunAjaranId], debounce(() => {
    doSearch();
}, 300));

const doSearch = () => {
    router.get(route('admin.siswa.index'), {
        search: search.value,
        kelas_id: kelasId.value,
        tahun_ajaran_id: tahunAjaranId.value
    }, {
        preserveState: true,
        replace: true
    });
};

const resetSearch = () => {
    search.value = '';
    kelasId.value = '';
    tahunAjaranId.value = '';
    router.get(route('admin.siswa.index'), {}, { preserveState: true, replace: true });
};

// URL export CSV dengan filter yang sedang aktif
const exportUrl = () => {
    const params = new URLSearchParams();
    if (search.value)        params.append('search',          search.value);
    if (kelasId.value)       params.append('kelas_id',        kelasId.value);
    if (tahunAjaranId.value) params.append('tahun_ajaran_id', tahunAjaranId.value);
    return route('admin.siswa.export') + (params.toString() ? '?' + params.toString() : '');
};

const openDetailModalDasar = (item) => {
    selectedStudent.value = item;
    isDetailModalOpen.value = true;
};

const closeDetailModalDasar = () => {
    isDetailModalOpen.value = false;
    selectedStudent.value = null;
};

const deleteStudent = (id) => {
    studentIdToDelete.value = id;
    isDeleteModalOpen.value = true;
};

const confirmDelete = () => {
    isDeleting.value = true;
    router.delete(route('admin.siswa.destroy', studentIdToDelete.value), {
        preserveScroll: true,
        onSuccess: () => {
            isDeleteModalOpen.value = false;
            studentIdToDelete.value = null;
        },
        onFinish: () => isDeleting.value = false
    });
};
</script>

<template>
    <Head title="Manajemen Siswa" />

    <LayoutAdmin>
        <template #title>
            Manajemen Siswa
        </template>

        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
            <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto">
                <div class="relative">
                    <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
                    <input 
                        v-model="search"
                        type="text" 
                        placeholder="Cari nama atau nomor induk..." 
                        class="w-full md:w-72 pl-10 pr-4 bg-white border border-slate-200 rounded-xl py-2.5 text-sm font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400"
                    >
                </div>

                <select 
                    v-model="tahunAjaranId"
                    class="w-full md:w-48 bg-white border-slate-200 rounded-xl py-2.5 px-4 text-sm font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer text-slate-600"
                >
                    <option value="">Semua Tahun</option>
                    <option v-for="yr in years" :key="yr.id" :value="yr.id">{{ yr.nama }}</option>
                </select>

                <select 
                    v-model="kelasId"
                    class="w-full md:w-48 bg-white border-slate-200 rounded-xl py-2.5 px-4 text-sm font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer text-slate-600"
                >
                    <option value="">Semua Siswa</option>
                    <option value="unassigned">Belum Masuk Kelas</option>
                    <option v-for="kls in classes" :key="kls.id" :value="kls.id">{{ kls.nama }}</option>
                </select>
            </div>

            <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto">
                <a
                    :href="exportUrl()"
                    class="w-full md:w-auto bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-xl transition-all flex items-center justify-center gap-2 text-xs uppercase tracking-widest"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Unduh Data
                </a>
                <Link :href="route('admin.siswa.create')" class="w-full md:w-auto bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-6 rounded-xl transition-all flex items-center justify-center gap-2 text-xs uppercase tracking-widest">
                    <PlusIcon class="w-4 h-4" />
                    Tambah Siswa
                </Link>
            </div>
        </div>

        <!-- Table Component -->
        <TabelSiswa 
            :students="students"
            :activeYear="activeYear"
            @view="openDetailModalDasar"
            @delete="deleteStudent"
        />

        <!-- Detail ModalDasar -->
        <ModalDetailSiswa
            :show="isDetailModalOpen"
            :student="selectedStudent"
            @close="closeDetailModalDasar"
        />

        <!-- Delete Confirmation ModalDasar -->
        <DialogKonfirmasi
            :show="isDeleteModalOpen"
            title="Hapus Data Siswa"
            :message="`Apakah Anda yakin ingin menghapus data ini? Semua informasi mengenai siswa tersebut akan hilang dari sistem.`"
            confirm-label="Ya, Hapus"
            :processing="isDeleting"
            @close="isDeleteModalOpen = false"
            @confirm="confirmDelete"
        />
    </LayoutAdmin>
</template>




