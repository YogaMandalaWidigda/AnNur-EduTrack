<script setup>
import { ref, watch, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { DocumentCheckIcon, CheckCircleIcon, XCircleIcon, EyeIcon, XMarkIcon } from '@heroicons/vue/24/outline';
import ModalDasar from '@/Components/ModalDasar.vue';

const props = defineProps({
    progressData: Array,
    progressFilters: Object,
});

const showDetailModal = ref(false);
const selectedKelas = ref(null);

const filter = ref({
    jenis_progress: props.progressFilters?.jenis_progress || 'Mingguan',
    bulan: props.progressFilters?.bulan || new Date().toISOString().slice(0, 7),
    minggu: props.progressFilters?.minggu || Math.min(Math.ceil(new Date().getDate() / 7), 5),
});

const judul = computed(() => {
    const labels = { Mingguan: 'Penilaian Mingguan', Bulanan: 'Penilaian Bulanan', Raport: 'Publish Raport' };
    return 'Progress ' + (labels[filter.value.jenis_progress] || filter.value.jenis_progress);
});

const statusLabel = computed(() => {
    return filter.value.jenis_progress === 'Raport' ? 'Published' : 'Dinilai';
});

const fetchProgress = () => {
    router.get(route('admin.dashboard'), filter.value, {
        preserveState: true,
        preserveScroll: true,
        only: ['progressData', 'progress_filters'],
    });
};

watch(() => filter.value.jenis_progress, () => fetchProgress());
watch(() => filter.value.bulan, () => fetchProgress());
watch(() => filter.value.minggu, () => fetchProgress());

const openDetail = (progress) => {
    selectedKelas.value = progress;
    showDetailModal.value = true;
};
const closeDetail = () => {
    showDetailModal.value = false;
    setTimeout(() => { selectedKelas.value = null; }, 300);
};
</script>

<template>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <!-- Header + Filters -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
            <div class="flex items-center gap-2">
                <DocumentCheckIcon class="w-5 h-5 text-blue-500" />
                <h3 class="font-bold text-slate-700 text-sm uppercase">{{ judul }}</h3>
            </div>

            <div class="flex flex-wrap items-center gap-3 bg-slate-50/50 p-2 rounded-2xl border border-slate-100">
                <!-- Penilaian Apa-->
                <div class="relative group">
                    <select v-model="filter.jenis_progress"
                        class="appearance-none text-[11px] font-bold uppercase tracking-wide rounded-xl border border-slate-200 bg-white text-slate-700 pl-4 pr-10 py-2.5 shadow-sm hover:border-blue-300 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all cursor-pointer">
                        <option value="Mingguan">Penilaian Mingguan</option>
                        <option value="Bulanan">Penilaian Bulanan</option>
                        <option value="Raport">Publish Raport</option>
                    </select>
                </div>

                <!-- Bulan -->
                <div v-if="filter.jenis_progress !== 'Raport'" class="relative group">
                    <input v-model="filter.bulan" type="month"
                        class="appearance-none text-[11px] font-bold uppercase tracking-wide rounded-xl border border-slate-200 bg-white text-slate-700 px-4 py-2.5 shadow-sm hover:border-blue-300 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all cursor-pointer" />
                </div>

                <!-- Minggu -->
                <div v-if="filter.jenis_progress === 'Mingguan'" class="relative group">
                    <select v-model="filter.minggu"
                        class="appearance-none text-[11px] font-bold uppercase tracking-wide rounded-xl border border-slate-200 bg-white text-slate-700 pl-4 pr-10 py-2.5 shadow-sm hover:border-blue-300 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all cursor-pointer">
                        <option v-for="w in 5" :key="w" :value="w"> Minggu ke-{{ w }}</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Cards Grid -->
        <div v-if="progressData && progressData.length" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            <div
                v-for="progress in progressData" :key="progress.id"
                class="p-4 rounded-xl border border-slate-100 bg-slate-50 hover:bg-white transition-all shadow-sm hover:shadow-md group flex flex-col gap-3"
            >
                <div class="flex items-start justify-between">
                    <div>
                        <h4 class="font-bold text-slate-800 text-sm">{{ progress.nama_kelas }}</h4>
                        <p class="text-xs text-slate-500 mt-0.5">Guru: <span class="font-semibold text-slate-700">{{ progress.guru }}</span></p>
                    </div>
                    <span class="text-xs font-black px-2 py-1 bg-blue-100 text-blue-700 rounded-lg">{{ progress.persentase_sudah }}%</span>
                </div>

                <!-- Progress Bar -->
                <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden flex">
                    <div class="bg-emerald-500 h-2 transition-all duration-500" :style="{ width: progress.persentase_sudah + '%' }"></div>
                </div>

                <div class="flex items-center justify-between text-xs mt-auto pt-2 border-t border-slate-200 border-dashed">
                    <span class="text-emerald-600 font-semibold flex items-center gap-1">
                        <CheckCircleIcon class="w-3.5 h-3.5"/> {{ progress.sudah_dinilai }} {{ statusLabel }}
                    </span>
                    <span class="text-slate-400">/</span>
                    <span class="text-amber-600 font-semibold flex items-center gap-1">
                        <XCircleIcon class="w-3.5 h-3.5"/> {{ progress.belum_dinilai }} Belum
                    </span>
                </div>

                <!-- Tombol Lihat Detail -->
                <div v-if="progress.total_siswa > 0" class="pt-2 border-t border-slate-100 mt-1">
                    <button
                        @click="openDetail(progress)"
                        class="w-full py-1.5 flex items-center justify-center gap-1.5 text-[10px] font-bold text-slate-600 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-lg transition-colors uppercase tracking-widest"
                    >
                        Lihat Detail Penilaian
                    </button>
                </div>
            </div>
        </div>
        <div v-else class="flex flex-col items-center py-8 text-slate-400">
            <DocumentCheckIcon class="w-10 h-10 mb-2 opacity-40" />
            <p class="text-sm">Belum ada data progress penilaian</p>
        </div>
    </div>

    <!-- Modal Detail -->
    <ModalDasar :show="showDetailModal" maxWidth="4xl" @close="closeDetail">
        <div class="p-6">
            <div class="flex items-center justify-between mb-5 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Detail Status Penilaian Siswa</h3>
                    <p class="text-sm text-slate-500 mt-0.5" v-if="selectedKelas">
                        Kelas: <span class="font-semibold">{{ selectedKelas.nama_kelas }}</span>
                    </p>
                </div>
            </div>

            <div v-if="selectedKelas" class="max-h-[60vh] overflow-y-auto custom-scrollbar border border-slate-200 rounded-2xl overflow-hidden">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-widest text-[10px]">
                        <tr>
                            <th class="px-5 py-4 border-b border-slate-200 w-10 text-center">No</th>
                            <th class="px-5 py-4 border-b border-slate-200">Nama Lengkap</th>
                            <th class="px-5 py-4 border-b border-slate-200">Panggilan</th>
                            <th class="px-5 py-4 border-b border-slate-200 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <tr v-for="(siswa, idx) in selectedKelas.detail_siswa" :key="idx" class="hover:bg-slate-50 transition-colors">
                            <td class="px-5 py-3 text-center text-slate-400 font-semibold text-xs">{{ idx + 1 }}</td>
                            <td class="px-5 py-3">
                                <p class="font-bold text-slate-800 text-sm max-w-[200px] truncate" :title="siswa.nama_lengkap">{{ siswa.nama_lengkap }}</p>
                            </td>
                            <td class="px-5 py-3">
                                <span class="text-xs font-semibold text-slate-500">{{ siswa.nama_panggilan }}</span>
                            </td>
                            <td class="px-5 py-3 text-center">
                                <span class="text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full border"
                                    :class="siswa.status === 'Sudah' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200'">
                                    {{ siswa.status === 'Sudah' ? 'Sudah Dinilai' : 'Belum Dinilai' }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-6 pt-5 border-t border-slate-100 flex justify-end">
                <button @click="closeDetail" class="bg-slate-800 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-700 transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </ModalDasar>
</template>
