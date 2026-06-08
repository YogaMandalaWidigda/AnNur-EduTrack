<script setup>
import { ref, watch } from 'vue';
import LayoutAdmin from '@/Layouts/LayoutAdmin.vue';
import { Head, router } from '@inertiajs/vue3';
import { debounce } from 'lodash';
import { MagnifyingGlassIcon, PlusIcon } from '@heroicons/vue/24/outline';
import TabelKelas from './Components/TabelKelas.vue';
import ModalFormKelas from './Components/ModalFormKelas.vue';
import ModalDaftarSiswa from './Components/ModalDaftarSiswa.vue';
import DialogKonfirmasi from '@/Components/DialogKonfirmasi.vue';

const props = defineProps({
    classes: Object,
    academicYears: Array,
    allAcademicYears: Array,
    teachers: Array,
    allStudents: Array,
    filters: Object
});

const search = ref(props.filters.search || '');
const academic_year_id = ref(props.filters.tahun_ajaran_id || '');

watch([search, academic_year_id], debounce(() => {
    router.get(route('admin.kelas.index'), { 
        search: search.value, 
        tahun_ajaran_id: academic_year_id.value 
    }, {
        preserveState: true,
        replace: true
    });
}, 300));

// State for ModalDasars
const isFormModalOpen = ref(false);
const isStudentModalOpen = ref(false);
const isDeleteModalOpen = ref(false);
const selectedClass = ref(null);
const classIdToDelete = ref(null);
const isDeleting = ref(false);

// Actions
const openFormModalDasar = (item = null) => {
    selectedClass.value = item;
    isFormModalOpen.value = true;
};

const closeFormModalDasar = () => {
    isFormModalOpen.value = false;
    selectedClass.value = null;
};

const openStudentModalDasar = (item) => {
    selectedClass.value = item;
    isStudentModalOpen.value = true;
};

const closeStudentModalDasar = () => {
    isStudentModalOpen.value = false;
    selectedClass.value = null;
};

// Sync selectedClass if the classes prop updates
watch(() => props.classes, (newClasses) => {
    if (selectedClass.value) {
        const updated = newClasses.data.find(c => c.id === selectedClass.value.id);
        if (updated) {
            selectedClass.value = updated;
        }
    }
}, { deep: true });

const deleteClass = (id) => {
    classIdToDelete.value = id;
    isDeleteModalOpen.value = true;
};

const confirmDelete = () => {
    isDeleting.value = true;
    router.delete(route('admin.kelas.destroy', classIdToDelete.value), {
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
    <Head title="Manajemen Kelas" />

    <LayoutAdmin>
        <template #title>
            Manajemen Kelas
        </template>

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                <div class="relative">
                    <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
                    <input v-model="search" type="text" placeholder="Cari nama kelas..."
                        class="w-full sm:w-64 pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400"/>
                </div>
                <select v-model="academic_year_id"
                    class="w-full sm:w-48 bg-white border border-slate-200 rounded-xl py-2.5 px-4 text-sm font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer text-slate-600">
                    <option value="">Semua Tahun Ajaran</option>
                    <option v-for="y in allAcademicYears" :key="y.id" :value="y.id">{{ y.nama }}</option>
                </select>
            </div>
            <button @click="openFormModalDasar()" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-5 rounded-xl transition-colors text-sm shrink-0">
                <PlusIcon class="w-4 h-4" />
                Tambah Kelas
            </button>
        </div>

        <!-- Table Component -->
        <TabelKelas 
            :classes="classes" 
            @add="openFormModalDasar()"
            @edit="openFormModalDasar"
            @delete="deleteClass"
            @viewStudents="openStudentModalDasar"
        />

        <!-- ModalDasars -->
        <ModalFormKelas 
            :show="isFormModalOpen"
            :kelas="selectedClass"
            :academicYears="academicYears"
            :teachers="teachers"
            @close="closeFormModalDasar"
            @success="closeFormModalDasar"
        />

        <ModalDaftarSiswa 
            :show="isStudentModalOpen"
            :selectedClass="selectedClass"
            :allStudents="allStudents"
            @close="closeStudentModalDasar"
        />

        <DialogKonfirmasi
            :show="isDeleteModalOpen"
            title="Hapus Kelas ini?"
            message="Semua data terkait mungkin akan ikut terhapus atau kehilangan relasi. Tindakan ini tidak dapat dibatalkan."
            confirm-label="Ya, Hapus Kelas"
            :processing="isDeleting"
            @close="isDeleteModalOpen = false"
            @confirm="confirmDelete"
        />
    </LayoutAdmin>
</template>




