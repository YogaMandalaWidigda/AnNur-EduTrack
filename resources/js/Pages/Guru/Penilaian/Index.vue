<script setup>
import LayoutGuru from '@/Layouts/LayoutGuru.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, computed, watch } from 'vue';
import { ArrowLeftIcon, ExclamationTriangleIcon, CalendarDaysIcon, MagnifyingGlassIcon, XMarkIcon, BoltIcon, ArchiveBoxIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    kelasList:       Array,
    kelas:           Object,
    kelasId:         Number,
    tahunAjaran:     Object,
    activeYear:      Object,
    years:           Array,
    siswas:          Array,
    penilaianData:   Object,
    curriculumItems: Object, // { elemenNama: [{id, tujuan, narasis}] }
    narasiMap:       Object, // { tujuanId: { nilai: narasi } }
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
const isGeneratingAI  = ref(false);
const searchQuery     = ref('');

const filteredSiswas = computed(() => {
    if (!searchQuery.value.trim()) return props.siswas || [];
    const q = searchQuery.value.toLowerCase().trim();
    return (props.siswas || []).filter(s =>
        s.nama_lengkap?.toLowerCase().includes(q) ||
        s.nomor_induk?.toLowerCase().includes(q)
    );
});

const selectedJenis = ref(props.filters?.jenis || 'Bulanan');
const selectedBulan = ref(props.filters?.bulan || new Date().toISOString().slice(0, 7));
const selectedMinggu = ref(props.filters?.minggu || Math.min(Math.ceil(new Date().getDate() / 7), 5));
const selectedTanggal = ref((props.filters?.tanggal ? props.filters.tanggal.slice(0, 7) : null) || new Date().toISOString().slice(0, 7));
const selectedTanggalAkhir = ref(props.filters?.tanggal_akhir || new Date().toISOString().split('T')[0]);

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

const buildNilai = (siswaId) => {
    const existing = props.penilaianData?.[siswaId]?.data_nilai ?? {};
    const result = {};
    Object.keys(props.curriculumItems || {}).forEach(elemen => {
        result[elemen] = {};
        (props.curriculumItems[elemen] || []).forEach(item => {
            const key = item.tujuan ?? item; // support both old & new structure
            result[elemen][key] = existing?.[elemen]?.[key] ?? null;
        });
    });
    return result;
};

// Ambil narasi untuk tujuan+nilai tertentu
const getNarasi = (tujuanId, nilai) => {
    if (!nilai) return null;
    return props.narasiMap?.[tujuanId]?.[nilai] ?? null;
};

// Manajemen foto upload
const fotoFiles = ref([]);
const fotoPreviews = ref([]);
const existingFotos = ref([]);

const onFotoChange = (e) => {
    const files = Array.from(e.target.files);
    files.forEach(f => {
        fotoFiles.value.push(f);
        fotoPreviews.value.push(URL.createObjectURL(f));
    });
};

const removeFotoPreview = (idx) => {
    fotoFiles.value.splice(idx, 1);
    fotoPreviews.value.splice(idx, 1);
};

const form = useForm({
    siswa_id:        null,
    kelas_id:        props.kelasId,
    tahun_ajaran_id: props.tahunAjaran?.id,
    jenis:           'Mingguan',
    tanggal:         null,
    tanggal_akhir:   null,
    data_nilai:      {},
    catatan:         '',
    bulan:           null,
    minggu:          null,
    fotos:           [],
});

const startScoring = (siswa) => {
    activeSiswaId.value = siswa.id;
    const existing = props.penilaianData?.[siswa.id];
    form.siswa_id   = siswa.id;
    form.kelas_id   = selectedKelasId.value;
    form.tahun_ajaran_id = props.tahunAjaran?.id;
    form.jenis      = selectedJenis.value;

    // Gunakan tanggal dari filter server agar sinkron
    if (selectedJenis.value === 'Mingguan') {
        form.tanggal = props.filters.tanggal;
        form.tanggal_akhir = props.filters.tanggal_akhir;
    } else if (selectedJenis.value === 'Bulanan') {
        form.tanggal = props.filters.tanggal || selectedTanggal.value;
        form.tanggal_akhir = null;
    } else {
        form.tanggal = null;
        form.tanggal_akhir = null;
    }

    form.data_nilai = buildNilai(siswa.id);
    form.catatan    = existing?.catatan ?? '';
    form.bulan      = selectedBulan.value;
    form.minggu     = selectedMinggu.value;
    // Reset foto state
    fotoFiles.value = [];
    fotoPreviews.value = [];
    existingFotos.value = existing?.fotos ?? [];
    scoringMode.value = true;
};

const cancelScoring = () => {
    scoringMode.value = false;
    activeSiswaId.value = null;
};

const activeSiswa = computed(() => props.siswas?.find(s => s.id === activeSiswaId.value));

const submit = () => {
    form.fotos = fotoFiles.value;
    form.post(route('guru.penilaian.store'), {
        forceFormData: true,
        onSuccess: () => {
            success.value = true;
            setTimeout(() => success.value = false, 3000);
            scoringMode.value = false;
            activeSiswaId.value = null;
            fotoFiles.value = [];
            fotoPreviews.value = [];
        },
    });
};

const skala = [1, 2, 3, 4, 5];

const getSkalaColor = (num, selected) => {
    if (selected != null && Number(selected) === num) {
        const colors = {
            1: 'bg-rose-600 text-white border-rose-600',
            2: 'bg-orange-500 text-white border-orange-500',
            3: 'bg-amber-500 text-white border-amber-500',
            4: 'bg-indigo-600 text-white border-indigo-600',
            5: 'bg-emerald-600 text-white border-emerald-600',
        };
        return (colors[num] || 'bg-slate-800 text-white') + ' shadow-sm';
    }
    return 'bg-slate-50 text-slate-400 border-slate-100';
};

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
            
            <!-- Warning No Curriculum -->
            <div v-if="Object.keys(curriculumItems || {}).length === 0 && !scoringMode" 
                class="bg-amber-50 border border-amber-200 rounded-2xl p-6 text-amber-700 font-bold flex flex-col gap-2">
                <div class="flex items-center gap-3">
                    <ExclamationTriangleIcon class="w-5 h-5" />
                    Tujuan Pembelajaran Belum Tersedia
                </div>
                <p class="text-[11px] font-medium ml-8">Daftar penilaian tidak dapat ditampilkan karena tujuan pembelajaran untuk kelas ini belum diatur oleh administrator.</p>
            </div>

            <transition name="fade" mode="out-in">
                <!-- VIEW 1: DAFTAR SISWA -->
                <div v-if="!scoringMode">
                    <!-- Tab Filter Penilaian -->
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

                    <!-- Filter Bar -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
                        <div class="flex flex-col md:flex-row items-end gap-6">
                            <!-- Periode Mingguan: Bulan + Minggu ke- -->
                            <div v-if="selectedJenis === 'Mingguan'" class="w-full flex flex-col gap-4">
                                <div class="flex flex-col md:flex-row gap-4">
                                    <div class="w-full md:w-56">
                                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 block">Pilih Bulan</label>
                                        <input type="month" v-model="selectedBulan" @change="setFilter"
                                            class="w-full border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 bg-slate-50 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all" />
                                    </div>
                                    <div class="w-full md:w-40">
                                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 block">Minggu Ke-</label>
                                        <select v-model="selectedMinggu" @change="setFilter"
                                            class="w-full border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 bg-slate-50 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                                            <option v-for="w in mingguOptions" :key="w" :value="w">Minggu {{ w }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 text-[11px]">
                                    <CalendarDaysIcon class="w-3.5 h-3.5 text-emerald-500" />
                                    <span class="font-bold text-slate-500">Periode: <span class="text-slate-700">{{ weekRangeLabel }}</span></span>
                                </div>
                            </div>

                            <!-- Periode Bulanan -->
                            <div v-if="selectedJenis === 'Bulanan'" class="w-full md:w-64">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 block">Pilih Bulan</label>
                                <div class="relative group">
                                    <input type="month" v-model="selectedTanggal" @change="setFilter"
                                        class="w-full border-slate-200 rounded-xl pl-11 pr-4 py-3 text-sm font-bold text-slate-700 bg-slate-50 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all" />
                                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                                        <CalendarDaysIcon class="w-4 h-4" />
                                    </div>
                                </div>
                            </div>

                            <div v-if="tahunAjaran && !tahunAjaran.is_active" class="mb-1">
                                <span class="bg-amber-100 text-amber-700 text-[10px] font-bold px-3 py-1.5 rounded-lg uppercase tracking-widest border border-amber-200 flex items-center gap-2">
                                    <ArchiveBoxIcon class="w-3.5 h-3.5" />
                                    Arsip
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                        <div class="px-8 py-5 border-b border-slate-50 bg-slate-50/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Daftar Anak Didik ({{ selectedJenis }})</h3>
                            <div class="relative w-full md:w-72">
                                <div class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                                <MagnifyingGlassIcon class="w-4 h-4" />
                            </div>
                                <input type="text" v-model="searchQuery" placeholder="Cari nama Peserta Didik..."
                                    class="w-full border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-sm font-bold text-slate-700 bg-slate-50 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-300" />
                                <button v-if="searchQuery" @click="searchQuery = ''" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-300 hover:text-slate-500 transition-colors">
                                    <XMarkIcon class="w-4 h-4" />
                                </button>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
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
                                    <tr v-for="(siswa, idx) in filteredSiswas" :key="siswa.id" class="transition-colors">
                                        <td class="px-8 py-5 text-slate-400 font-bold text-xs">{{ idx + 1 }}</td>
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
                                            <button @click="startScoring(siswa)" 
                                                class="bg-slate-800 text-white font-bold text-[10px] px-6 py-2.5 rounded-xl transition-all uppercase tracking-widest shadow-sm active:scale-95">
                                                {{ penilaianData?.[siswa.id] ? 'Edit Penilaian' : 'Input Nilai' }}
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="!filteredSiswas.length">
                                        <td colspan="4" class="px-8 py-16 text-center text-slate-400 italic font-medium">
                                            {{ searchQuery ? 'Tidak ada siswa yang cocok dengan pencarian "' + searchQuery + '"' : 'Tidak ada data siswa ditemukan' }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- VIEW 2: FORM PENILAIAN -->
                <div v-else-if="activeSiswa" class="max-w-4xl mx-auto">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col">
                        <div class="px-8 py-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-slate-50/10">
                            <div>
                                <h2 class="font-bold text-slate-800 text-xl tracking-tight leading-none capitalize">{{ activeSiswa.nama_lengkap }}</h2>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-2">
                                    Penilaian {{ selectedJenis }}
                                    <template v-if="selectedJenis === 'Mingguan'"> &bull; {{ weekRangeLabel }}</template>
                                    <template v-if="selectedJenis === 'Bulanan'"> &bull; {{ namaBulan }}</template>
                                    &bull; Skala 1 - 5
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button @click="cancelScoring" class="px-5 py-2.5 text-[10px] font-bold text-slate-500 hover:text-slate-800 uppercase tracking-widest transition-colors mb-0">Batal</button>
                                <button @click="submit" :disabled="form.processing"
                                    class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[10px] px-8 py-2.5 rounded-xl transition-all shadow-lg shadow-emerald-50 active:scale-95 disabled:opacity-50 tracking-widest uppercase mb-0">
                                    {{ form.processing ? 'Menyimpan...' : 'Simpan Nilai' }}
                                </button>
                            </div>
                        </div>

                        <div class="p-8 space-y-10">
                            <div v-for="(tujuans, elemen) in curriculumItems" :key="elemen" class="space-y-4">
                                <!-- Elemen Header -->
                                <div class="flex items-center gap-3">
                                    <div class="w-1 h-5 bg-indigo-600 rounded-full"></div>
                                    <h4 class="text-[11px] font-bold text-slate-800 uppercase tracking-wider">Elemen: {{ elemen }}</h4>
                                </div>
                                
                                <!-- Tujuan Pembelajaran -->
                                <div class="space-y-3">
                                    <div v-for="item in tujuans" :key="item.id ?? item"
                                        class="flex flex-col gap-3 p-5 rounded-xl bg-slate-50/50 border border-slate-100">
                                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                            <p class="text-[13px] font-bold text-slate-600 leading-relaxed flex-1">{{ item.tujuan ?? item }}</p>
                                            <div class="flex gap-1 shrink-0 bg-white p-1 rounded-xl border border-slate-100 shadow-sm">
                                                <button v-for="s in skala" :key="s"
                                                    type="button"
                                                    @click="form.data_nilai[elemen][item.tujuan ?? item] = s"
                                                    :class="['text-[11px] font-bold px-4 py-2 rounded-lg transition-all duration-200 min-w-[3rem] active:scale-95 border',
                                                        getSkalaColor(s, form.data_nilai[elemen]?.[item.tujuan ?? item])]">
                                                    {{ s }}
                                                </button>
                                            </div>
                                        </div>
                                        <!-- Narasi output berdasarkan nilai dipilih -->
                                        <div v-if="item.id && form.data_nilai[elemen]?.[item.tujuan] != null">
                                            <div v-if="getNarasi(item.id, form.data_nilai[elemen]?.[item.tujuan])"
                                                class="bg-emerald-50 border border-emerald-100 rounded-xl px-4 py-2.5 text-[11px] font-medium text-emerald-700 leading-relaxed flex items-start gap-2">
                                                <span class="text-[9px] font-bold uppercase tracking-widest text-emerald-500 mt-0.5 shrink-0">Narasi:</span>
                                                <span>{{ getNarasi(item.id, form.data_nilai[elemen]?.[item.tujuan]) }}</span>
                                            </div>
                                            <p v-else class="text-[10px] text-slate-300 italic px-1">Narasi belum diatur admin untuk nilai ini.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div v-if="Object.keys(curriculumItems || {}).length === 0" class="py-10 text-center text-slate-400 font-medium">
                                Tidak ada poin penilaian yang tersedia.
                            </div>

                            <!-- Catatan -->
                            <div class="pt-8 border-t border-slate-100 space-y-3">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Catatan Perkembangan</label>
                                <textarea v-model="form.catatan" rows="4" placeholder="Tuliskan catatan perkembangan anak di sini..."
                                    class="w-full border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 resize-none bg-slate-50 placeholder:text-slate-300 transition-all"></textarea>
                            </div>

                            <!-- Upload Foto Dokumentasi -->
                            <div class="pt-6 border-t border-slate-100 space-y-4">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Dokumentasi Foto</label>

                                <!-- Foto tersimpan sebelumnya -->
                                <div v-if="existingFotos.length" class="grid grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
                                    <div v-for="(f, i) in existingFotos" :key="i"
                                        class="relative group aspect-square rounded-xl overflow-hidden border border-slate-200 bg-slate-100">
                                        <img :src="'/storage/' + f" class="w-full h-full object-cover" />
                                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <span class="text-[9px] text-white font-bold uppercase tracking-widest">Tersimpan</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Preview foto baru -->
                                <div v-if="fotoPreviews.length" class="grid grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
                                    <div v-for="(prev, i) in fotoPreviews" :key="i"
                                        class="relative group aspect-square rounded-xl overflow-hidden border-2 border-dashed border-emerald-300 bg-emerald-50">
                                        <img :src="prev" class="w-full h-full object-cover" />
                                        <button @click="removeFotoPreview(i)" type="button"
                                            class="absolute top-1 right-1 bg-rose-600 text-white rounded-full w-5 h-5 text-xs font-bold shadow-sm opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            &times;
                                        </button>
                                    </div>
                                </div>

                                <!-- Input file -->
                                <label class="flex flex-col items-center justify-center w-full h-28 border-2 border-dashed border-slate-200 rounded-xl cursor-pointer bg-slate-50 hover:bg-slate-100 transition-colors">
                                    <svg class="w-7 h-7 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Klik untuk upload foto</p>
                                    <p class="text-[9px] text-slate-300 mt-1">JPG, PNG, WEBP • Maks. 5MB per file</p>
                                    <input type="file" multiple accept="image/*" class="hidden" @change="onFotoChange" />
                                </label>
                            </div>

                            <div class="flex justify-end pt-4">
                                <button @click="submit" :disabled="form.processing"
                                    class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[10px] px-10 py-3 rounded-xl transition-all shadow-lg shadow-emerald-50 active:scale-95 disabled:opacity-50 tracking-widest uppercase w-full md:w-auto">
                                    {{ form.processing ? 'Menyimpan...' : 'Simpan Penilaian' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </transition>
        </div>
    </LayoutGuru>
</template>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: all 0.3s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; transform: translateY(5px); }
</style>


