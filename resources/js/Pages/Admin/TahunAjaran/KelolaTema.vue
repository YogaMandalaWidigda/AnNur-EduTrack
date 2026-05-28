<script setup>
import { ref } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import LayoutAdmin from '@/Layouts/LayoutAdmin.vue';
import { ArrowLeftIcon, PlusIcon, PencilIcon, TrashIcon, ArrowDownTrayIcon, DocumentPlusIcon, XMarkIcon } from '@heroicons/vue/24/outline';
import InputTeks from '@/Components/InputTeks.vue';
import LabelInput from '@/Components/LabelInput.vue';
import PesanErrorInput from '@/Components/PesanErrorInput.vue';
import ThemeEditModalDasar from './Partials/ThemeEditModalDasar.vue';
import DialogKonfirmasi from '@/Components/DialogKonfirmasi.vue';
import ModalDasar from '@/Components/ModalDasar.vue';

const props = defineProps({
    year: Object
});

const isAddModalDasarOpen = ref(false);
const isEditModalDasarOpen = ref(false);
const isDeleteModalOpen = ref(false);
const selectedTema = ref(null);
const temaIdToDelete = ref(null);
const isDeleting = ref(false);

const DEFAULT_FORM = {
    nama: '',
    jenis: 'Intrakurikuler',
    semester: 'Ganjil',
};

const form = useForm({ ...DEFAULT_FORM });

const resetForm = () => {
    form.reset();
    form.clearErrors();
    Object.assign(form, { ...DEFAULT_FORM });
};

const submit = () => {
    form.post(route('admin.tahun-ajaran.temas.store', props.year.id), {
        onSuccess: () => {
            resetForm();
            isAddModalDasarOpen.value = false;
        }
    });
};

const closeAddModalDasar = () => {
    isAddModalDasarOpen.value = false;
    resetForm();
};

const openEditModalDasar = (tema) => {
    selectedTema.value = tema;
    isEditModalDasarOpen.value = true;
};

const deleteTema = (id) => {
    temaIdToDelete.value = id;
    isDeleteModalOpen.value = true;
};

const confirmDelete = () => {
    isDeleting.value = true;
    router.delete(route('admin.tahun-ajaran.temas.destroy', temaIdToDelete.value), {
        onSuccess: () => {
            isDeleteModalOpen.value = false;
        },
        onFinish: () => isDeleting.value = false
    });
};
</script>

<template>
    <Head title="Kelola Tema Pembelajaran" />

    <LayoutAdmin>
        <template #title>
            Manajemen Tema
        </template>

        <div class="mb-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <Link :href="route('admin.tahun-ajaran.index')" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <ArrowLeftIcon class="w-5 h-5" />
                </Link>
                <div>
                    <h1 class="text-lg font-bold text-slate-800">Tema Pembelajaran</h1>
                </div>
            </div>

            <button @click="isAddModalDasarOpen = true" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-6 rounded-xl transition-all flex items-center gap-2 text-xs uppercase tracking-widest shadow-lg shadow-emerald-50">
                <PlusIcon class="w-4 h-4" />
                Tambah Tema
            </button>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-8 py-4 w-16 text-center text-[11px] font-bold text-slate-500 uppercase tracking-widest">No.</th>
                            <th class="px-8 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Nama Tema</th>
                            <th class="px-8 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Jenis</th>
                            <th class="px-8 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest text-center">Semester</th>
                            <th class="px-8 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest text-center">Total Tujuan</th>
                            <th class="px-8 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <tr v-if="year.temas.length === 0">
                            <td colspan="6" class="px-8 py-12 text-center text-slate-400 italic">Belum ada tema terdaftar untuk tahun ajaran ini.</td>
                        </tr>
                        <tr v-for="(tema, index) in year.temas" :key="tema.id" class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-8 py-3 text-center text-slate-500 font-medium">{{ index + 1 }}</td>
                            <td class="px-8 py-3 font-bold text-slate-700">{{ tema.nama }}</td>
                            <td class="px-8 py-3">
                                <span :class="[
                                    'text-[10px] font-bold uppercase px-3 py-1 rounded-full border',
                                    tema.jenis === 'Intrakurikuler' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-orange-50 text-orange-600 border-orange-100'
                                ]">{{ tema.jenis }}</span>
                            </td>
                            <td class="px-8 py-3 text-center">
                                <span class="bg-indigo-50 text-indigo-600 text-[10px] font-bold px-3 py-1 rounded-full uppercase border border-indigo-100">{{ tema.semester }}</span>
                            </td>
                            <td class="px-8 py-3 text-center">
                                <Link :href="route('admin.tahun-ajaran.temas.index', year.id)" class="inline-flex items-center justify-center min-w-[32px] h-8 bg-slate-50 text-slate-600 rounded-full font-bold text-[10px] border border-slate-200 hover:bg-indigo-600 hover:text-white transition-colors">
                                    {{ tema.tujuans_count }}
                                </Link>
                            </td>
                            <td class="px-8 py-3 text-right">
                                <div class="flex justify-end gap-3">
                                    <button @click="openEditModalDasar(tema)" class="p-2 text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 rounded-lg transition-all" title="Edit Tema">
                                        <PencilIcon class="w-4 h-4" />
                                    </button>
                                    <button @click="deleteTema(tema.id)" class="p-2 text-slate-400 hover:bg-rose-50 hover:text-rose-600 rounded-lg transition-all" title="Hapus Tema">
                                        <TrashIcon class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add ModalDasar -->
        <ModalDasar :show="isAddModalDasarOpen" @close="closeAddModalDasar" max-width="md">
            <div class="p-6">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-lg font-bold text-slate-800">Tambah Tema Baru</h3>
                    <button
                        type="button"
                        @click="closeAddModalDasar"
                        class="rounded-xl bg-slate-50 p-2 text-slate-400 transition-colors hover:bg-slate-100 hover:text-slate-600"
                    >
                        <XMarkIcon class="h-5 w-5" />
                    </button>
                </div>

                <form @submit.prevent="submit" class="space-y-5">
                    <div>
                        <LabelInput for="nama" value="Nama Tema" class="text-xs font-semibold text-slate-600 mb-1" />
                        <InputTeks id="nama" v-model="form.nama" type="text" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm transition-all focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20" placeholder="Ketik nama tema..." required />
                        <PesanErrorInput :message="form.errors.nama" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <LabelInput for="jenis" value="Jenis" class="text-xs font-semibold text-slate-600 mb-1" />
                            <select v-model="form.jenis" class="w-full border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 cursor-pointer bg-white">
                                <option value="Intrakurikuler">Intrakurikuler</option>
                                <option value="Kokurikuler">Kokurikuler (P5)</option>
                            </select>
                        </div>
                        <div>
                            <LabelInput for="semester" value="Semester" class="text-xs font-semibold text-slate-600 mb-1" />
                            <select v-model="form.semester" class="w-full border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 cursor-pointer bg-white">
                                <option value="Ganjil">Ganjil</option>
                                <option value="Genap">Genap</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex gap-3 border-t border-slate-100 pt-4">
                        <button type="button" @click="closeAddModalDasar" class="flex-1 rounded-xl bg-slate-100 py-2.5 text-sm font-bold text-slate-600 transition-colors hover:bg-slate-200">Batal</button>
                        <button type="submit" :disabled="form.processing" class="flex-1 rounded-xl bg-emerald-600 py-2.5 text-sm font-bold text-white transition-colors hover:bg-emerald-700 disabled:opacity-60">{{ form.processing ? 'Menyimpan...' : 'Simpan Tema' }}</button>
                    </div>
                </form>
            </div>
        </ModalDasar>

        <ThemeEditModalDasar :show="isEditModalDasarOpen" :tema="selectedTema" @close="isEditModalDasarOpen = false" />
        <DialogKonfirmasi :show="isDeleteModalOpen" title="Hapus Tema" message="Yakin ingin menghapus tema ini? Semua tujuan pembelajaran di dalamnya akan ikut terhapus." :processing="isDeleting" @close="isDeleteModalOpen = false" @confirm="confirmDelete" />
    </LayoutAdmin>
</template>


