<script setup>
import { ref, watch } from 'vue';
import LayoutAdmin from '@/Layouts/LayoutAdmin.vue';
import { Head, router } from '@inertiajs/vue3';
import { debounce } from 'lodash';
import { MagnifyingGlassIcon, PlusIcon } from '@heroicons/vue/24/outline';
import TabelGuru from './Components/TabelGuru.vue';
import ModalFormGuru from './Components/ModalFormGuru.vue';
import ModalKonfirmasiHapus from '@/Components/ModalKonfirmasiHapus.vue';

const props = defineProps({
    gurus: Object,
    filters: Object
});

const search = ref(props.filters.search || '');
const direction = ref(props.filters.direction || 'asc');
const isModalOpen = ref(false);
const isDeleteModalOpen = ref(false);
const isDeleting = ref(false);
const selectedTeacher = ref(null);
const teacherIdToDelete = ref(null);

watch([search, direction], debounce(() => {
    router.get(route('admin.guru.index'), { 
        search: search.value,
        direction: direction.value
    }, {
        preserveState: true,
        replace: true
    });
}, 300));

const openModalDasar = (guru = null) => {
    selectedTeacher.value = guru;
    isModalOpen.value = true;
};

const closeModalDasar = () => {
    isModalOpen.value = false;
    selectedTeacher.value = null;
};

const deleteGuru = (id) => {
    teacherIdToDelete.value = id;
    isDeleteModalOpen.value = true;
};

const confirmDelete = () => {
    isDeleting.value = true;
    router.delete(route('admin.guru.destroy', teacherIdToDelete.value), {
        preserveScroll: true,
        onSuccess: () => {
            isDeleteModalOpen.value = false;
        },
        onFinish: () => {
            isDeleting.value = false;
        }
    });
};
</script>

<template>
    <Head title="Manajemen Guru" />

    <LayoutAdmin>
        <template #title>
            Manajemen Guru
        </template>

        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
            <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto">
                <div class="relative">
                    <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
                    <input 
                        v-model="search"
                        type="text" 
                        placeholder="Cari nama atau email guru..." 
                        class="w-full md:w-72 pl-10 pr-4 bg-white border border-slate-200 rounded-xl py-2.5 text-sm font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400"
                    >
                </div>
                <select 
                    v-model="direction"
                    class="w-full md:w-48 bg-white border-slate-200 rounded-xl py-2.5 px-4 text-sm font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer text-slate-600"
                >
                    <option value="asc">Nama (A-Z)</option>
                    <option value="desc">Nama (Z-A)</option>
                </select>
            </div>

            <button @click="openModalDasar()" class="w-full md:w-auto bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-6 rounded-xl transition-all flex items-center justify-center gap-2 text-xs uppercase tracking-widest">
                <PlusIcon class="w-4 h-4" />
                Tambah Guru
            </button>
        </div>

        <!-- Table Component -->
        <TabelGuru 
            :gurus="gurus"
            @add="openModalDasar"
            @edit="openModalDasar"
            @delete="deleteGuru"
        />

        <!-- Form ModalDasar -->
        <ModalFormGuru 
            :show="isModalOpen"
            :teacher="selectedTeacher"
            @close="closeModalDasar"
            @success="closeModalDasar"
        />

        <ModalKonfirmasiHapus
            :show="isDeleteModalOpen"
            title="Hapus Data Guru"
            :message="`Apakah Anda yakin ingin menghapus data guru ini? Semua informasi mengenai guru tersebut akan hilang dari sistem.`"
            :processing="isDeleting"
            @close="isDeleteModalOpen = false"
            @confirm="confirmDelete"
        />
    </LayoutAdmin>
</template>




