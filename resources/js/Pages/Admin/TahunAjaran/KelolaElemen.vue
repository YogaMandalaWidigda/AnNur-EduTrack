<script setup>
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import LayoutAdmin from '@/Layouts/LayoutAdmin.vue';
import InputTeks from '@/Components/InputTeks.vue';
import LabelInput from '@/Components/LabelInput.vue';
import ModalEditElemenDasar from './ModalEditElemenDasar.vue';
import DialogKonfirmasi from '@/Components/DialogKonfirmasi.vue';
import { ref } from 'vue';
import { ArrowLeftIcon, PencilIcon, TrashIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    elements: Array
});

const isEditModalDasarOpen = ref(false);
const isDeleteModalOpen = ref(false);
const selectedElement = ref(null);
const elementIdToDelete = ref(null);
const isDeleting = ref(false);

const openEditModalDasar = (el) => {
    selectedElement.value = el;
    isEditModalDasarOpen.value = true;
};

const form = useForm({
    nama: ''
});

const submit = () => {
    form.post(route('admin.tahun-ajaran.elemen.store'), {
        onSuccess: () => form.reset(),
    });
};

const deleteElemen = (id) => {
    elementIdToDelete.value = id;
    isDeleteModalOpen.value = true;
};

const confirmDelete = () => {
    isDeleting.value = true;
    router.delete(route('admin.tahun-ajaran.elemen.destroy', elementIdToDelete.value), {
        onSuccess: () => {
            isDeleteModalOpen.value = false;
        },
        onFinish: () => isDeleting.value = false
    });
};
</script>

<template>
    <Head title="Kelola Elemen Kurikulum" />

    <LayoutAdmin>
        <template #title>
            Kurikulum & Materi
        </template>

        <div class="mb-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <Link :href="route('admin.tahun-ajaran.index')" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <ArrowLeftIcon class="w-5 h-5" />
                </Link>
                <div>
                    <h1 class="text-lg font-bold text-slate-800">Kelola Elemen Kurikulum</h1>
                    <p class="text-[11px] text-slate-400 font-bold uppercase tracking-widest leading-none">Master Data Elemen</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form Card -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sticky top-6">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-6">Tambah Elemen Baru</h3>
                    
                    <form @submit.prevent="submit" class="space-y-4">
                        <div>
                            <LabelInput for="nama" value="Nama Elemen" class="text-xs font-semibold text-slate-600 mb-1" />
                            <InputTeks id="nama" v-model="form.nama" type="text" class="w-full" placeholder="Contoh: Nilai Agama & Budi Pekerti" required />
                        </div>

                        <button type="submit" :disabled="form.processing" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl text-sm font-bold transition-all shadow-lg shadow-indigo-100 disabled:opacity-50 mt-2">
                            Simpan Elemen
                        </button>
                    </form>
                </div>
            </div>

            <!-- List Card -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                    <div class="p-6 border-b border-slate-50 flex items-center justify-between">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest px-2">Daftar Elemen Terdaftar</h3>
                        <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full uppercase tracking-wider">{{ elements.length }} Elemen</span>
                    </div>

                    <div class="overflow-x-auto overflow-y-auto max-h-[500px]">
                        <table class="w-full text-sm text-left">
                            <thead class="sticky top-0 bg-white z-10">
                                <tr class="bg-slate-50/50 border-b border-slate-100 shadow-sm">
                                    <th class="px-8 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Nama Elemen</th>
                                    <th class="px-8 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <tr v-if="elements.length === 0">
                                    <td colspan="2" class="px-8 py-12 text-center text-slate-400 italic">Belum ada elemen kurikulum terdaftar.</td>
                                </tr>
                                <tr v-else v-for="el in elements" :key="el.id" class="hover:bg-slate-50/50 transition-colors group">
                                    <td class="px-8 py-3">
                                        <div class="font-bold text-slate-700">{{ el.nama }}</div>
                                        <div class="text-[10px] text-slate-400 font-medium uppercase tracking-wider">Master Elemen</div>
                                    </td>
                                    <td class="px-8 py-3 text-right">
                                        <div class="flex justify-end gap-3">
                                            <button @click="openEditModalDasar(el)" class="p-2 text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 rounded-lg transition-all" title="Edit Elemen">
                                                    <PencilIcon class="w-4 h-4" />
                                            </button>
                                            <button @click="deleteElemen(el.id)" class="p-2 text-slate-400 hover:bg-rose-50 hover:text-rose-600 rounded-lg transition-all" title="Hapus Elemen">
                                                    <TrashIcon class="w-4 h-4" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <ModalEditElemenDasar 
            :show="isEditModalDasarOpen" 
            :element="selectedElement" 
            @close="isEditModalDasarOpen = false" 
        />

        <DialogKonfirmasi
            :show="isDeleteModalOpen"
            title="Hapus Elemen Kurikulum"
            :message="`Menghapus elemen master ini akan berdampak pada tujuan pembelajaran yang sudah menggunakan elemen ini. Yakin?`"
            :processing="isDeleting"
            @close="isDeleteModalOpen = false"
            @confirm="confirmDelete"
        />
    </LayoutAdmin>
</template>


