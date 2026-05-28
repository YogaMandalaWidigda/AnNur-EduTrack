<script setup>
import { ref } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import LayoutAdmin from '@/Layouts/LayoutAdmin.vue';
import { ArrowLeftIcon, PencilIcon, TrashIcon, PlusIcon, ArrowDownTrayIcon, DocumentPlusIcon } from '@heroicons/vue/24/outline';
import InputTeks from '@/Components/InputTeks.vue';
import LabelInput from '@/Components/LabelInput.vue';
import ModalEditTujuanDasar from './ModalEditTujuanDasar.vue';
import DialogKonfirmasi from '@/Components/DialogKonfirmasi.vue';
import ModalDasar from '@/Components/ModalDasar.vue';

const props = defineProps({
    year: Object,
    elements: Array,
    classes: Array
});

// Objective Management
const isAddModalDasarOpen = ref(false);
const isEditModalDasarOpen = ref(false);
const isDeleteModalOpen = ref(false);

const selectedTema = ref(null);
const selectedElemen = ref(null);
const selectedTujuan = ref(null);
const tujuanIdToDelete = ref(null);
const isDeleting = ref(false);

const form = useForm({
    elemen_id: null,
    kelas_id: null,
    deskripsi: ''
});

const isImportModalDasarOpen = ref(false);
const selectedTemaForImport = ref(null);
const importForm = useForm({
    file: null
});

const isImportNarasiModalOpen = ref(false);
const selectedTemaForImportNarasi = ref(null);
const importNarasiForm = useForm({
    file: null
});

const openImportModalDasar = (tema) => {
    selectedTemaForImport.value = tema;
    importForm.reset();
    isImportModalDasarOpen.value = true;
};

const openImportNarasiModal = (tema) => {
    selectedTemaForImportNarasi.value = tema;
    importNarasiForm.reset();
    isImportNarasiModalOpen.value = true;
};

const submitImport = () => {
    importForm.post(route('admin.tahun-ajaran.tujuans.import', selectedTemaForImport.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            isImportModalDasarOpen.value = false;
            importForm.reset();
        }
    });
};

const submitImportNarasi = () => {
    importNarasiForm.post(route('admin.tahun-ajaran.narasi.import', selectedTemaForImportNarasi.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            isImportNarasiModalOpen.value = false;
            importNarasiForm.reset();
        }
    });
};

const openAddModalDasar = (tema, elemen) => {
    selectedTema.value = tema;
    selectedElemen.value = elemen;
    form.elemen_id = elemen.id;
    form.kelas_id = null;
    form.deskripsi = '';
    isAddModalDasarOpen.value = true;
};

const submitTujuan = () => {
    form.post(route('admin.tahun-ajaran.tujuans.store', selectedTema.value.id), {
        onSuccess: () => {
            isAddModalDasarOpen.value = false;
            form.reset();
        },
        preserveScroll: true
    });
};

const openEditModalDasar = (tj) => {
    selectedTujuan.value = tj;
    isEditModalDasarOpen.value = true;
};

const deleteTujuan = (id) => {
    tujuanIdToDelete.value = id;
    isDeleteModalOpen.value = true;
};

const confirmDelete = () => {
    isDeleting.value = true;
    router.delete(route('admin.tahun-ajaran.tujuans.destroy', tujuanIdToDelete.value), {
        preserveScroll: true,
        onSuccess: () => {
            isDeleteModalOpen.value = false;
        },
        onFinish: () => isDeleting.value = false
    });
};

const getObjectivesByElement = (tema, elementId) => {
    return tema.tujuans.filter(t => t.elemen_id === elementId);
};
</script>

<template>
    <Head title="Atur Kurikulum & Tujuan" />

    <LayoutAdmin>
        <template #title>
            Kurikulum & Materi
        </template>

        <!-- Header -->
        <div class="mb-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <Link :href="route('admin.tahun-ajaran.index')" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <ArrowLeftIcon class="w-5 h-5" />
                </Link>
                <div>
                    <h1 class="text-lg font-bold text-slate-800">Atur Kurikulum & Tujuan</h1>
                    <p class="text-[11px] text-slate-400 font-bold uppercase tracking-widest leading-none">TAHUN AJARAN: {{ year.nama }}</p>
                </div>
            </div>

            <Link :href="route('admin.tahun-ajaran.elemen.index')" class="w-full md:w-auto text-indigo-600 hover:text-indigo-800 text-xs font-bold uppercase tracking-widest transition-all">
                Kelola Elemen Master &rarr;
            </Link>
        </div>

        <div v-if="year.temas.length === 0" class="bg-white rounded-2xl border border-dashed border-slate-200 p-20 text-center shadow-sm">
            <h3 class="text-lg font-bold text-slate-800">Tema Belum Terdaftar</h3>
            <p class="text-slate-400 text-sm mt-2">Tambahkan tema terlebih dahulu di halaman manajemen tema.</p>
            <Link :href="route('admin.tahun-ajaran.temas.create', year.id)" class="inline-block mt-6 bg-emerald-600 text-white px-6 py-2 rounded-xl text-xs font-bold uppercase tracking-widest">Tambah Tema</Link>
        </div>

        <div v-else class="space-y-12">
            <div v-for="tema in year.temas" :key="tema.id" class="space-y-6">
                <!-- Tema Header -->
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 bg-slate-50/50 p-4 rounded-2xl border border-slate-100">
                    <div class="flex items-center gap-4">
                        <div class="px-4 py-1.5 bg-indigo-600 text-white rounded-lg text-[10px] font-black uppercase tracking-wider shadow-sm">
                            {{ tema.semester === 'Ganjil' ? 'Semester I' : 'Semester II' }}
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-800 uppercase tracking-tight">{{ tema.nama }}</h3>
                            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">{{ tema.jenis }}</p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button @click="openImportModalDasar(tema)" class="text-xs font-bold bg-white border border-slate-200 text-slate-600 hover:border-emerald-500 hover:text-emerald-600 px-4 py-2 rounded-xl transition-all shadow-sm flex items-center gap-2">
                            <ArrowDownTrayIcon class="w-4 h-4" />
                            Import Tujuan
                        </button>
                        <button @click="openImportNarasiModal(tema)" class="text-xs font-bold bg-white border border-slate-200 text-slate-600 hover:border-indigo-500 hover:text-indigo-600 px-4 py-2 rounded-xl transition-all shadow-sm flex items-center gap-2">
                            <ArrowDownTrayIcon class="w-4 h-4" />
                            Import Narasi Penilaian
                        </button>
                    </div>
                </div>

                <!-- Element Grids -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div v-for="el in elements" :key="el.id" class="bg-white rounded-2xl border border-slate-200 shadow-sm flex flex-col overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-50 flex items-center justify-between bg-slate-50/20">
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">{{ el.nama }}</span>
                            <button @click="openAddModalDasar(tema, el)" class="text-[10px] font-bold text-emerald-600 hover:text-emerald-700 uppercase tracking-wider flex items-center gap-1">
                                <PlusIcon class="w-3 h-3" />
                                Tujuan
                            </button>
                        </div>

                        <div class="flex-1 min-h-[100px]">
                            <table class="w-full text-sm text-left">
                                <tbody class="divide-y divide-slate-50">
                                    <tr v-if="getObjectivesByElement(tema, el.id).length === 0">
                                        <td class="px-6 py-8 text-center text-[11px] text-slate-400 italic">Belum ada tujuan pembelajaran.</td>
                                    </tr>
                                    <tr v-else v-for="(tj, idx) in getObjectivesByElement(tema, el.id)" :key="tj.id" class="group hover:bg-slate-50/50 transition-colors">
                                        <td class="px-6 py-4 flex flex-col gap-1.5">
                                            <div class="text-slate-700 text-xs leading-relaxed font-medium"> <span class="text-slate-300 mr-1 font-bold">{{ idx+1 }}.</span> {{ tj.deskripsi }}</div>
                                            <div class="flex items-center gap-2">
                                                <span v-if="tj.kelas" class="text-[8px] font-bold uppercase text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-md border border-indigo-100/50">Kelas {{ tj.kelas.nama }}</span>
                                                <span v-else class="text-[8px] font-bold uppercase text-slate-400 bg-slate-50 px-2 py-0.5 rounded-md border border-slate-100/50">Semua Kelas</span>
                                                
                                                <div class="ml-auto flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                                    <button @click="openEditModalDasar(tj)" class="p-1.5 text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 rounded-lg transition-all" title="Edit Tujuan">
                                                        <PencilIcon class="w-3.5 h-3.5" />
                                                    </button>
                                                    <button @click="deleteTujuan(tj.id)" class="p-1.5 text-slate-400 hover:bg-rose-50 hover:text-rose-600 rounded-lg transition-all" title="Hapus Tujuan">
                                                        <TrashIcon class="w-3.5 h-3.5" />
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Objective ModalDasar -->
        <ModalDasar :show="isAddModalDasarOpen" @close="isAddModalDasarOpen = false">
            <div class="p-8">
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-slate-800">Tambah Tujuan Pembelajaran</h3>
                    <p class="text-[11px] text-slate-400 font-bold uppercase tracking-widest mt-1">
                        {{ selectedTema?.nama }} &bull; {{ selectedElemen?.nama }}
                    </p>
                </div>

                <form @submit.prevent="submitTujuan" class="space-y-4">
                    <div>
                        <LabelInput for="kelas_id" value="Target Kelas (Opsional)" class="text-xs font-semibold text-slate-600 mb-1" />
                        <select v-model="form.kelas_id" class="w-full border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 cursor-pointer bg-white">
                            <option :value="null">Berlaku untuk Semua Kelas</option>
                            <option v-for="kls in classes" :key="kls.id" :value="kls.id">Kelas {{ kls.nama }}</option>
                        </select>
                    </div>

                    <div>
                        <LabelInput for="deskripsi" value="Deskripsi Tujuan" class="text-xs font-semibold text-slate-600 mb-1" />
                        <textarea 
                            v-model="form.deskripsi" 
                            rows="6"
                            class="w-full border-slate-200 rounded-xl py-3 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all placeholder:text-slate-300"
                            placeholder="Contoh: Menghargai diri sendiri dan orang lain...&#10;(Gunakan baris baru untuk menambah banyak tujuan sekaligus)"
                            required
                        ></textarea>
                        <p class="mt-2 text-[10px] text-slate-400 leading-tight">TIP: Anda bisa memasukkan banyak tujuan sekaligus dengan menggunakan baris baru (pencet Enter).</p>
                    </div>

                    <div class="flex justify-end gap-3 pt-6">
                        <button type="button" @click="isAddModalDasarOpen = false" class="text-slate-500 px-4 py-2 text-sm font-medium hover:bg-slate-50 rounded-lg">Batal</button>
                        <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg text-sm font-bold shadow-lg shadow-emerald-50 disabled:opacity-50" :disabled="form.processing">Simpan Tujuan</button>
                    </div>
                </form>
            </div>
        </ModalDasar>

        <!-- Import ModalDasar -->
        <ModalDasar :show="isImportModalDasarOpen" @close="isImportModalDasarOpen = false">
            <div class="p-8">
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-slate-800">Import Tujuan Pembelajaran</h3>
                    <p class="text-[11px] text-slate-400 font-bold uppercase tracking-widest mt-1">
                        TEMA: {{ selectedTemaForImport?.nama }}
                    </p>
                </div>

                <form @submit.prevent="submitImport" class="space-y-6">
                    <!-- Info Template -->
                    <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4">
                        <h4 class="text-xs font-bold text-indigo-800 uppercase tracking-widest mb-2">Petunjuk Import</h4>
                        <p class="text-sm text-indigo-600 mb-3 leading-relaxed">
                            Pastikan data Anda sesuai dengan format template yang disediakan. Sistem akan otomatis mendeteksi Elemen Kurikulum atau membuat baru jika belum ada.
                        </p>
                        <a :href="route('admin.tahun-ajaran.tujuans.template', selectedTemaForImport?.id || 0)" class="inline-flex items-center gap-2 bg-white text-indigo-600 font-bold text-xs px-4 py-2 rounded-lg border border-indigo-200 hover:bg-indigo-600 hover:text-white transition-all">
                            <ArrowDownTrayIcon class="w-4 h-4" />
                            Download Template Excel
                        </a>
                    </div>

                    <!-- Input File -->
                    <div>
                        <LabelInput for="file_excel" value="Upload File Excel" class="text-xs font-semibold text-slate-600 mb-2" />
                        <div class="border-2 border-dashed border-slate-300 rounded-xl p-6 text-center hover:border-emerald-500 hover:bg-emerald-50/50 transition-all group">
                            <input 
                                type="file" 
                                id="file_excel" 
                                accept=".xlsx, .xls, .csv"
                                @input="importForm.file = $event.target.files[0]"
                                class="hidden"
                            />
                            <label for="file_excel" class="cursor-pointer flex flex-col items-center">
                                <DocumentPlusIcon class="w-8 h-8 text-slate-400 group-hover:text-emerald-500 mb-3 transition-colors" />
                                <span class="text-sm font-bold text-slate-700 group-hover:text-emerald-600 transition-colors">
                                    {{ importForm.file ? importForm.file.name : 'Klik untuk memilih file' }}
                                </span>
                                <span class="text-xs text-slate-400 mt-1">Format: .xlsx, .xls, .csv</span>
                            </label>
                        </div>
                        <div v-if="importForm.errors.file" class="text-red-500 text-xs mt-2 font-medium">{{ importForm.errors.file }}</div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="button" @click="isImportModalDasarOpen = false" class="text-slate-500 px-4 py-2 text-sm font-medium hover:bg-slate-50 rounded-lg transition-colors">Batal</button>
                        <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg text-sm font-bold shadow-lg shadow-emerald-50 disabled:opacity-50 transition-all" :disabled="importForm.processing || !importForm.file">
                            {{ importForm.processing ? 'Mengimpor...' : 'Mulai Import' }}
                        </button>
                    </div>
                </form>
            </div>
        </ModalDasar>

        <!-- Import Narasi ModalDasar -->
        <ModalDasar :show="isImportNarasiModalOpen" @close="isImportNarasiModalOpen = false">
            <div class="p-8">
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-slate-800">Import Template Narasi Penilaian</h3>
                    <p class="text-[11px] text-slate-400 font-bold uppercase tracking-widest mt-1">
                        TEMA: {{ selectedTemaForImportNarasi?.nama }}
                    </p>
                </div>

                <form @submit.prevent="submitImportNarasi" class="space-y-6">
                    <!-- Info Template -->
                    <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4">
                        <h4 class="text-xs font-bold text-indigo-800 uppercase tracking-widest mb-2">Petunjuk Import Narasi</h4>
                        <p class="text-sm text-indigo-600 mb-3 leading-relaxed">
                            Template Excel ini berisi daftar Tujuan Pembelajaran yang sudah ada pada tema ini. Anda cukup mengisi kolom BB (Skala 1) sampai Menonjol (Skala 5) untuk masing-masing tujuan.
                        </p>
                        <a :href="route('admin.tahun-ajaran.narasi.template', selectedTemaForImportNarasi?.id || 0)" class="inline-flex items-center gap-2 bg-white text-indigo-600 font-bold text-xs px-4 py-2 rounded-lg border border-indigo-200 hover:bg-indigo-600 hover:text-white transition-all">
                            <ArrowDownTrayIcon class="w-4 h-4" />
                            Download Template Narasi Excel
                        </a>
                    </div>

                    <!-- Input File -->
                    <div>
                        <LabelInput for="file_excel_narasi" value="Upload File Excel" class="text-xs font-semibold text-slate-600 mb-2" />
                        <div class="border-2 border-dashed border-slate-300 rounded-xl p-6 text-center hover:border-indigo-500 hover:bg-indigo-50/50 transition-all group">
                            <input 
                                type="file" 
                                id="file_excel_narasi" 
                                accept=".xlsx, .xls, .csv"
                                @input="importNarasiForm.file = $event.target.files[0]"
                                class="hidden"
                            />
                            <label for="file_excel_narasi" class="cursor-pointer flex flex-col items-center">
                                <DocumentPlusIcon class="w-8 h-8 text-slate-400 group-hover:text-indigo-500 mb-3 transition-colors" />
                                <span class="text-sm font-bold text-slate-700 group-hover:text-indigo-600 transition-colors">
                                    {{ importNarasiForm.file ? importNarasiForm.file.name : 'Klik untuk memilih file' }}
                                </span>
                                <span class="text-xs text-slate-400 mt-1">Format: .xlsx, .xls, .csv</span>
                            </label>
                        </div>
                        <div v-if="importNarasiForm.errors.file" class="text-red-500 text-xs mt-2 font-medium">{{ importNarasiForm.errors.file }}</div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="button" @click="isImportNarasiModalOpen = false" class="text-slate-500 px-4 py-2 text-sm font-medium hover:bg-slate-50 rounded-lg transition-colors">Batal</button>
                        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg text-sm font-bold shadow-lg shadow-indigo-50 disabled:opacity-50 transition-all" :disabled="importNarasiForm.processing || !importNarasiForm.file">
                            {{ importNarasiForm.processing ? 'Mengimpor...' : 'Mulai Import Narasi' }}
                        </button>
                    </div>
                </form>
            </div>
        </ModalDasar>

        <ModalEditTujuanDasar 
            :show="isEditModalDasarOpen" 
            :objective="selectedTujuan"
            :elements="elements"
            :classes="classes"
            @close="isEditModalDasarOpen = false"
        />

        <DialogKonfirmasi
            :show="isDeleteModalOpen"
            title="Hapus Tujuan"
            message="Yakin ingin menghapus tujuan pembelajaran ini?"
            :processing="isDeleting"
            @close="isDeleteModalOpen = false"
            @confirm="confirmDelete"
        />
    </LayoutAdmin>
</template>


