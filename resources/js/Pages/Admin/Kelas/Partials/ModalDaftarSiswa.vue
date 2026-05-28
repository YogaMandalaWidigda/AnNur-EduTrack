<script setup>
import { XMarkIcon } from '@heroicons/vue/24/outline';
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import ModalDasar from '@/Components/ModalDasar.vue';
import DialogKonfirmasi from '@/Components/DialogKonfirmasi.vue';

const props = defineProps({
    show: Boolean,
    selectedClass: Object,
    allStudents: Array
});

const emit = defineEmits(['close']);

const formatDate = (d) => {
    if (!d) return '-';
    return new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
};

const searchStudent = ref('');

const availableStudents = computed(() => {
    if (!props.allStudents || !props.selectedClass) return [];
    const targetYearId = props.selectedClass.tahun_ajaran_id;
    const list = props.allStudents.filter(s => {
        return !(s.kelas && s.kelas.some(k => k.tahun_ajaran_id === targetYearId));
    });
    if (!searchStudent.value) return list;
    return list.filter(s => s.nama_lengkap.toLowerCase().includes(searchStudent.value.toLowerCase()));
});

const addForm = useForm({ siswa_id: '' });

const submitAdd = () => {
    if (!addForm.siswa_id) return;
    addForm.post(route('admin.kelas.assign-student', props.selectedClass.id), {
        onSuccess: () => { addForm.reset(); searchStudent.value = ''; },
        preserveScroll: true,
    });
};

// Remove student
const isDeleteOpen  = ref(false);
const studentToRemove = ref(null);
const isRemoving    = ref(false);

const confirmRemove = (siswaId) => { studentToRemove.value = siswaId; isDeleteOpen.value = true; };
const doRemove = () => {
    isRemoving.value = true;
    useForm({ siswa_id: studentToRemove.value }).post(route('admin.kelas.remove-student', props.selectedClass.id), {
        preserveScroll: true,
        onSuccess: () => { isDeleteOpen.value = false; },
        onFinish: () => { isRemoving.value = false; studentToRemove.value = null; }
    });
};

const close = () => { addForm.reset(); searchStudent.value = ''; emit('close'); };
</script>

<template>
    <!-- ModalDasar: daftar & kelola siswa -->
    <ModalDasar
        :show="show"
        max-width="lg"
        @close="close"
    >
        <div class="flex flex-col h-full max-h-[85vh]">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-800">Peserta Didik — Kelas {{ selectedClass?.nama || '' }}</h2>
                <button @click="close" class="p-2 text-slate-400 hover:text-slate-600 bg-slate-50 hover:bg-slate-100 rounded-xl transition-colors">
                    <XMarkIcon class="w-5 h-5" />
                </button>
            </div>
            <!-- Subheader info -->
            <div class="px-6 py-3 bg-slate-50 border-b border-slate-100">
                <p class="text-xs text-slate-500 font-medium">
                    Tahun Ajaran: <span class="font-bold text-slate-700">{{ selectedClass?.tahun_ajaran?.nama || '-' }}</span>
                    &nbsp;·&nbsp;
                    <span class="font-bold text-emerald-700">{{ selectedClass?.siswas?.length || 0 }} siswa terdaftar</span>
                </p>
            </div>

            <!-- Tambah Siswa -->
            <div class="px-6 py-4 border-b border-slate-100 bg-white">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">Tambah Siswa ke Kelas</p>
                <form @submit.prevent="submitAdd" class="flex gap-2">
                    <select v-model="addForm.siswa_id"
                        class="flex-1 border border-slate-200 rounded-xl py-2 px-3 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                        <option value="" disabled>-- Pilih siswa tersedia --</option>
                        <option v-for="s in availableStudents" :key="s.id" :value="s.id">
                            {{ s.nama_lengkap }} ({{ s.nomor_induk || 'Tanpa NI' }})
                        </option>
                    </select>
                    <button type="submit"
                        :disabled="addForm.processing || !addForm.siswa_id"
                        class="shrink-0 px-4 py-2 text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-colors disabled:opacity-50 flex items-center gap-2">
                        <svg v-if="addForm.processing" class="animate-spin w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                        <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Tambahkan
                    </button>
                </form>
                <p v-if="availableStudents.length === 0 && addForm.siswa_id === ''" class="text-[11px] text-amber-600 mt-2 font-medium">
                    Semua siswa sudah terdaftar di kelas pada tahun ajaran ini.
                </p>
            </div>

            <!-- Daftar Siswa -->
            <div class="flex-1 overflow-y-auto px-6 py-4">
                <div v-if="selectedClass?.siswas?.length" class="space-y-2">
                    <div v-for="(siswa, idx) in selectedClass.siswas" :key="siswa.id"
                        class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100 hover:border-slate-200 transition-all group">
                        <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-bold text-sm flex items-center justify-center shrink-0">
                            {{ idx + 1 }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-slate-700 truncate">{{ siswa.nama_lengkap }}</p>
                            <p class="text-[10px] text-slate-400 font-medium uppercase">
                                {{ siswa.jenis_kelamin }} · {{ siswa.tempat_lahir }}, {{ formatDate(siswa.tanggal_lahir) }}
                            </p>
                        </div>
                        <button @click="confirmRemove(siswa.id)"
                            title="Keluarkan dari kelas"
                            class="p-1.5 rounded-lg text-slate-300 hover:text-rose-600 hover:bg-rose-50 transition-all opacity-0 group-hover:opacity-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zm7-6h4m-2-2v4"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <div v-else class="py-16 text-center">
                    <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-slate-500">Kelas ini masih kosong</p>
                    <p class="text-xs text-slate-400 mt-1">Gunakan form di atas untuk menambahkan siswa.</p>
                </div>
            </div>

            <!-- Footer Tutup -->
            <div class="px-6 py-4 border-t border-slate-100 bg-white shrink-0">
                <button @click="close"
                    class="w-full py-2.5 text-sm font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
                    Selesai
                </button>
            </div>
        </div>
    </ModalDasar>

    <!-- Konfirmasi keluarkan siswa -->
    <DialogKonfirmasi
        :show="isDeleteOpen"
        title="Keluarkan Siswa dari Kelas?"
        message="Siswa akan dikeluarkan dari kelas ini. Anda dapat menambahkannya kembali kapan saja."
        confirm-label="Ya, Keluarkan"
        :processing="isRemoving"
        @close="isDeleteOpen = false"
        @confirm="doRemove"
    />
</template>

