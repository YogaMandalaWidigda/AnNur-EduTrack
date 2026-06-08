<script setup>
import { ref, watch } from 'vue';
import LayoutAdmin from '@/Layouts/LayoutAdmin.vue';
import { Head, router } from '@inertiajs/vue3';
import { debounce } from 'lodash';
import { MagnifyingGlassIcon, PlusIcon } from '@heroicons/vue/24/outline';
import TabelTahun from './Components/TabelTahun.vue';
import ModalFormTahun from './Components/ModalFormTahun.vue';
import DialogKonfirmasi from '@/Components/DialogKonfirmasi.vue';

const props = defineProps({
    academicYears: Object,
    filters: Object,
});

const search = ref(props.filters?.search || '');
const sort = ref(['asc', 'desc'].includes(props.filters?.sort) ? props.filters.sort : 'desc');

watch([search, sort], debounce(() => {
    router.get(route('admin.tahun-ajaran.index'), {
        search: search.value,
        sort: sort.value
    }, { preserveState: true, replace: true });
}, 300));

const isModalOpen = ref(false);
const isDeleteModalOpen = ref(false);
const selectedYear = ref(null);
const yearIdToDelete = ref(null);
const isDeleting = ref(false);

const openModalDasar = (item = null) => {
    selectedYear.value = item;
    isModalOpen.value = true;
};

const closeModalDasar = () => {
    isModalOpen.value = false;
    selectedYear.value = null;
};

const deleteYear = (id) => {
    yearIdToDelete.value = id;
    isDeleteModalOpen.value = true;
};

const confirmDelete = () => {
    isDeleting.value = true;
    router.delete(route('admin.tahun-ajaran.destroy', yearIdToDelete.value), {
        preserveScroll: true,
        onSuccess: () => {
            isDeleteModalOpen.value = false;
            yearIdToDelete.value = null;
        },
        onFinish: () => isDeleting.value = false
    });
};

const toggleStatus = (id) => {
    router.patch(route('admin.tahun-ajaran.toggle-active', id), {}, {
        preserveScroll: true
    });
};
</script>

<template>
    <Head title="Manajemen Tahun Ajaran" />

    <LayoutAdmin>
        <template #title>
            Manajemen Tahun Ajaran
        </template>

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                <div class="relative">
                    <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
                    <input v-model="search" type="text" placeholder="Cari tahun ajaran..."
                        class="w-full sm:w-72 pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400"/>
                </div>
                <select v-model="sort"
                    class="w-full sm:w-44 bg-white border border-slate-200 rounded-xl py-2.5 px-4 text-sm font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer text-slate-600">
                    <option value="desc">Tahun Terbaru </option>
                    <option value="asc">Tahun Terlama </option>
                </select>
            </div>

            <button @click="openModalDasar()" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-5 rounded-xl transition-colors text-sm shrink-0">
                <PlusIcon class="w-4 h-4" />
                Tambah Tahun Ajaran
            </button>
        </div>

        <!-- Table Component -->
        <TabelTahun 
            :academicYears="academicYears"
            @edit="openModalDasar"
            @delete="deleteYear"
            @toggle="toggleStatus"
        />

        <!-- Form ModalDasar -->
        <ModalFormTahun 
            :show="isModalOpen"
            :year="selectedYear"
            @close="closeModalDasar"
            @success="closeModalDasar"
        />

        <!-- Delete Confirmation ModalDasar -->
        <DialogKonfirmasi
            :show="isDeleteModalOpen"
            title="Hapus Tahun Ajaran?"
            message="Semua data kelas dan kurikulum terkait juga akan terpengaruh. Tindakan ini tidak dapat dibatalkan."
            confirm-label="Ya, Hapus"
            :processing="isDeleting"
            @close="isDeleteModalOpen = false"
            @confirm="confirmDelete"
        />
    </LayoutAdmin>
</template>



<!--  -->