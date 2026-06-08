<script setup>
import LayoutGuru from '@/Layouts/LayoutGuru.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, computed, watch } from 'vue';
import { ArrowLeftIcon, CalendarDaysIcon, MagnifyingGlassIcon, XMarkIcon, ArchiveBoxIcon } from '@heroicons/vue/24/outline';
import FormPenilaian from './Components/FormPenilaian.vue';

const props = defineProps({
    kelasList:       Array,
    kelas:           Object,
    kelasId:         Number,
    tahunAjaran:     Object,
    activeYear:      Object,
    years:           Array,
    siswas:          Array,
    penilaianData:   Object,
    curriculumItems: Object, 
    narasiMap:       Object, 
    filters:         Object,
    arsipCounts:     Object,
    totalMinggu:     Number,
    weekRangeLabel:  String,
});

const selectedKelasId = ref(props.kelasId || props.kelasList[0]?.id);
const selectedYearId = ref(props.tahunAjaran?.id || props.activeYear?.id);
const scoringMode     = ref(false);
const activeSiswaId   = ref(null);
const success         = ref(false);
const searchQuery     = ref('');

const filteredSiswas = computed(() => {
    if (!searchQuery.value.trim()) return props.siswas || [];
    const q = searchQuery.value.toLowerCase().trim();
    return (props.siswas || []).filter(s =>
        s.nama_lengkap?.toLowerCase().includes(q) ||
        s.nomor_induk?.toLowerCase().includes(q)
    );
});

// Pagination
const currentPage = ref(1);
const pageSize = ref(10); // Menampilkan 10 siswa per halaman

const totalPages = computed(() => Math.ceil((filteredSiswas.value?.length || 0) / pageSize.value));

const paginatedSiswas = computed(() => {
    const start = (currentPage.value - 1) * pageSize.value;
    const end = start + pageSize.value;
    return filteredSiswas.value.slice(start, end);
});

watch(searchQuery, () => {
    currentPage.value = 1;
});

const selectedJenis = ref(props.filters?.jenis || 'Bulanan');
const selectedBulan = ref(props.filters?.bulan || new Date().toISOString().slice(0, 7));
const selectedMinggu = ref(props.filters?.minggu || Math.min(Math.ceil(new Date().getDate() / 7), 5));
const selectedTanggal = ref((props.filters?.tanggal ? props.filters.tanggal.slice(0, 7) : null) || new Date().toISOString().slice(0, 7));

const namaBulan = computed(() => {
    const d = new Date(selectedBulan.value + '-01');
    return d.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
});

const mingguOptions = computed(() => {
    return Array.from({ length: props.totalMinggu || 5 }, (_, i) => i + 1);
});

const setFilter = () => {
    const params = {
        kelas_id: selectedKelasId.value,
        tahun_ajaran_id: selectedYearId.value,
        jenis: selectedJenis.value,
    };
    if (selectedJenis.value === 'Mingguan') {
        params.bulan = selectedBulan.value;
        params.minggu = selectedMinggu.value;
    } else if (selectedJenis.value === 'Bulanan') {
        params.tanggal = selectedTanggal.value;
    }
    router.get(route('guru.penilaian.index'), params, { preserveState: false });
};

const setJenis = (jenis) => {
    selectedJenis.value = jenis;
    setFilter();
};

// Apakah mode hanya edit narasi (Bulanan/Semester tidak bisa input nilai)
const isNarasiOnlyMode = computed(() => ['Bulanan', 'Semester'].includes(selectedJenis.value));

// Syarat dapat mengedit penilaian Bulanan/Semester
const canEdit = (siswa) => {
    if (selectedJenis.value === 'Mingguan') return true;
    const counts = props.arsipCounts?.[siswa.id];
    if (!counts) return false;
    if (selectedJenis.value === 'Bulanan') {
        // Semua minggu dalam bulan harus sudah dinilai
        return (counts.mingguan_bulan_ini ?? 0) >= (props.totalMinggu || 4);
    }
    if (selectedJenis.value === 'Semester') {
        // Minimal 3 bulan penilaian bulanan harus sudah ada
        return (counts.bulanan ?? 0) >= 3;
    }
    return true;
};

// Pesan alasan terkunci
const lockReason = (siswa) => {
    const counts = props.arsipCounts?.[siswa.id];
    if (selectedJenis.value === 'Bulanan') {
        const filled = counts?.mingguan_bulan_ini ?? 0;
        const total  = props.totalMinggu || 4;
        return `Baru ${filled} dari ${total} minggu terisi`;
    }
    if (selectedJenis.value === 'Semester') {
        const filled = counts?.bulanan ?? 0;
        return `Baru ${filled} dari 3 bulan terisi`;
    }
    return '';
};

const startScoring = (siswa) => {
    activeSiswaId.value = siswa.id;
    scoringMode.value = true;
};

const cancelScoring = () => {
    scoringMode.value = false;
    activeSiswaId.value = null;
};

const handleSuccess = () => {
    success.value = true;
    setTimeout(() => success.value = false, 3000);
    scoringMode.value = false;
    activeSiswaId.value = null;
};

const activeSiswa = computed(() => props.siswas?.find(s => s.id === activeSiswaId.value));

</script>

<template>
    <Head title="Input Penilaian" />
    <LayoutGuru>
        <template #title>
            <div class="flex items-center gap-2">
                <button v-if="scoringMode" @click="cancelScoring" class="text-slate-400 hover:text-slate-600 transition-colors mr-2">
                    <ArrowLeftIcon class="w-5 h-5 text-slate-500" />
                </button>
                <span>Input Penilaian</span>
            </div>
        </template>

        <!-- UI Layout Standard -->
        <div class="space-y-6 pb-10">
            
            <transition name="fade" mode="out-in">
                <!-- VIEW 1: DAFTAR SISWA -->
                <div v-if="!scoringMode">
                    <!-- Tab Filter Penilaian -->
                    
                    <!-- Filter Bar -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
                        <div class="flex flex-wrap items-center gap-2 mb-6">
                        <button v-for="j in ['Mingguan', 'Bulanan', 'Semester']" :key="j"
                            @click="setJenis(j)"
                            :class="[
                                selectedJenis === j 
                                ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-500/20' 
                                : 'bg-white text-slate-500 hover:bg-slate-50 border-slate-200'
                            ]"
                            class="px-6 py-2.5 rounded-xl text-[10px] font-bold uppercase tracking-widest border transition-all active:scale-95">
                            {{ j }}
                        </button>
                    </div>

                        <div class="flex flex-col gap-2">
                            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                                <!-- Search Input (takes up remaining space) -->
                                <div class="relative flex-grow w-full">
                                    <div class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                                        <MagnifyingGlassIcon class="w-4 h-4" />
                                    </div>
                                    <input type="text" v-model="searchQuery" placeholder="Cari Nama Siswa"
                                        class="w-full border-slate-200 rounded-xl pl-10 pr-10 py-2.5 text-sm font-bold text-slate-700 bg-slate-50 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-300" />
                                    <button v-if="searchQuery" @click="searchQuery = ''" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-300 hover:text-slate-500 transition-colors">
                                        <XMarkIcon class="w-4 h-4" />
                                    </button>
                                </div>

                                <!-- Filters Block (small on the right) -->
                                <div class="flex flex-col md:flex-row items-end gap-4 shrink-0 w-full lg:w-auto">
                                    <!-- Periode Mingguan: Bulan + Minggu ke- -->
                                    <div v-if="selectedJenis === 'Mingguan'" class="flex flex-col md:flex-row gap-4 w-full md:w-auto">
                                        <div class="w-full md:w-48">
                                            <!-- <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 block">Pilih Bulan</label> -->
                                            <input type="month" v-model="selectedBulan" @change="setFilter"
                                                class="w-full border-slate-200 rounded-xl px-4 py-2.5 text-sm font-bold text-slate-700 bg-slate-50 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all" />
                                        </div>
                                        <div class="w-full md:w-40">
                                            <!-- <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 block">Minggu Ke-</label> -->
                                            <select v-model="selectedMinggu" @change="setFilter"
                                                class="w-full border-slate-200 rounded-xl px-4 py-2.5 text-sm font-bold text-slate-700 bg-slate-50 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                                                <option v-for="w in mingguOptions" :key="w" :value="w">Minggu {{ w }}</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Periode Bulanan -->
                                    <div v-if="selectedJenis === 'Bulanan'" class="w-full md:w-56">
                                        <!-- <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 block">Pilih Bulan</label> -->
                                        <div class="relative group">
                                            <input type="month" v-model="selectedTanggal" @change="setFilter"
                                                class="w-full border-slate-200 rounded-xl pl-11 pr-4 py-2.5 text-sm font-bold text-slate-700 bg-slate-50 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all" />
                                            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                                                <CalendarDaysIcon class="w-4 h-4" />
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Arsip Badge -->
                                    <div v-if="tahunAjaran && !tahunAjaran.is_active" class="shrink-0 mb-1">
                                        <span class="bg-amber-100 text-amber-700 text-[10px] font-bold px-3 py-2.5 rounded-lg uppercase tracking-widest border border-amber-200 flex items-center gap-2">
                                            <ArchiveBoxIcon class="w-3.5 h-3.5" />
                                            Arsip
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Periode Label below the flex row -->
                            <div v-if="selectedJenis === 'Mingguan'" class="flex items-center gap-2 text-[11px] mt-1 lg:justify-end">
                                <CalendarDaysIcon class="w-3.5 h-3.5 text-emerald-500" />
                                <span class="font-bold text-slate-500">Periode: <span class="text-slate-700">{{ weekRangeLabel }}</span></span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                        <div class="px-8 py-5 border-b border-slate-50 bg-slate-50/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Daftar Siswa</h3>
                        </div>
                        
                        <div v-if="Object.keys(curriculumItems || {}).length === 0" class="py-20 flex flex-col items-center justify-center text-center px-4">
                            <h4 class="text-slate-400 font-medium italic">Tujuan Pembelajaran Belum Tersedia</h4>
                        </div>
                        <div v-else class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead>
                                    <tr class="bg-slate-50/50 text-slate-500 text-[10px] font-bold uppercase tracking-widest border-b border-slate-100">
                                        <th class="px-8 py-4 w-16">No</th>
                                        <th class="px-8 py-4">Peserta Didik</th>
                                        <th class="px-8 py-4 text-center">Status Penilaian</th>
                                        <th class="px-8 py-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    <tr v-for="(siswa, idx) in paginatedSiswas" :key="siswa.id" class="transition-colors">
                                        <td class="px-8 py-5 text-slate-400 font-bold text-xs">{{ ((currentPage - 1) * pageSize) + idx + 1 }}</td>
                                        <td class="px-8 py-5">
                                            <div class="font-bold text-slate-700 capitalize">{{ siswa.nama_lengkap }}</div>
                                        </td>
                                        <td class="px-8 py-5 text-center">
                                            <span v-if="penilaianData?.[siswa.id]" class="bg-emerald-50 text-emerald-600 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest border border-emerald-100">
                                                Sudah Dinilai
                                            </span>
                                            <span v-else class="bg-slate-50 text-slate-400 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest border border-slate-100">
                                                Belum Ada Nilai
                                            </span>
                                        </td>
                                        <td class="px-8 py-5 text-right">
                                            <div v-if="canEdit(siswa)">
                                                <button @click="startScoring(siswa)"
                                                    :class="penilaianData?.[siswa.id] ? 'bg-blue-600 hover:bg-blue-700' : 'bg-emerald-600 hover:bg-emerald-700'"
                                                    class="text-white font-bold text-[10px] px-6 py-2.5 rounded-xl transition-all uppercase tracking-widest shadow-sm active:scale-95">
                                                    {{ penilaianData?.[siswa.id] ? 'Edit Penilaian' : 'Input Nilai' }}
                                                </button>
                                            </div>
                                            <div v-else class="flex flex-col items-end gap-1">
                                                <span class="bg-slate-100 text-slate-400 font-bold text-[10px] px-4 py-2 rounded-xl border border-slate-200 flex items-center gap-1.5 cursor-not-allowed">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                                    Terkunci
                                                </span>
                                                <span class="text-[9px] text-slate-400 font-medium">{{ lockReason(siswa) }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="!paginatedSiswas.length">
                                        <td colspan="4" class="px-8 py-16 text-center text-slate-400 italic font-medium">
                                            {{ searchQuery ? 'Tidak ada siswa yang cocok dengan pencarian "' + searchQuery + '"' : 'Tidak ada data siswa ditemukan' }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Paginasi -->
                        <div v-if="Object.keys(curriculumItems || {}).length > 0 && totalPages > 1" class="px-8 py-4 border-t border-slate-100 flex items-center justify-between bg-slate-50/30">
                            <span class="text-xs font-bold text-slate-400">
                                Halaman {{ currentPage }} dari {{ totalPages }} (Total: {{ filteredSiswas.length }} siswa)
                            </span>
                            <div class="flex gap-2">
                                <button @click="currentPage--" :disabled="currentPage === 1"
                                    class="px-4 py-2 text-xs font-bold bg-white border border-slate-200 rounded-lg hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                    Sebelumnya
                                </button>
                                <button @click="currentPage++" :disabled="currentPage === totalPages"
                                    class="px-4 py-2 text-xs font-bold bg-white border border-slate-200 rounded-lg hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                    Selanjutnya
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- VIEW 2: FORM PENILAIAN -->
                <div v-else-if="activeSiswa" class="w-full">
                    <FormPenilaian 
                        :activeSiswa="activeSiswa"
                        :selectedJenis="selectedJenis"
                        :selectedKelasId="selectedKelasId"
                        :tahunAjaranId="props.tahunAjaran?.id"
                        :filters="props.filters"
                        :selectedBulan="selectedBulan"
                        :selectedMinggu="selectedMinggu"
                        :selectedTanggal="selectedTanggal"
                        :curriculumItems="props.curriculumItems"
                        :penilaianData="props.penilaianData"
                        :narasiMap="props.narasiMap"
                        :weekRangeLabel="props.weekRangeLabel"
                        :namaBulan="namaBulan"
                        :isNarasiOnlyMode="isNarasiOnlyMode"
                        @cancel="cancelScoring"
                        @success="handleSuccess"
                    />
                </div>
            </transition>
        </div>
    </LayoutGuru>
</template>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: all 0.3s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; transform: translateY(5px); }
</style>


