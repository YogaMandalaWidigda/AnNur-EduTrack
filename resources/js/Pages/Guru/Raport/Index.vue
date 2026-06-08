<script setup>
import LayoutGuru from '@/Layouts/LayoutGuru.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { MagnifyingGlassIcon, XMarkIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    kelasList: Array, kelas: Object, kelasId: Number,
    tahunAjaran: Object, activeYear: Object, years: Array,
    siswas: Array, raportData: Object, semesterPenilaianData: Object, filters: Object,
});

const selectedKelasId = ref(props.kelasId || props.kelasList[0]?.id);
const selectedYearId  = ref(props.tahunAjaran?.id || props.activeYear?.id);

const searchQuery = ref('');
const sortOrder = ref('asc');

const filteredSiswas = computed(() => {
    let list = props.siswas || [];
    
    if (searchQuery.value.trim()) {
        const q = searchQuery.value.toLowerCase().trim();
        list = list.filter(s =>
            s.nama_lengkap?.toLowerCase().includes(q) ||
            s.nomor_induk?.toLowerCase().includes(q)
        );
    }
    
    list = [...list].sort((a, b) => {
        const nameA = a.nama_lengkap ? a.nama_lengkap.toLowerCase() : '';
        const nameB = b.nama_lengkap ? b.nama_lengkap.toLowerCase() : '';
        if (nameA < nameB) return sortOrder.value === 'asc' ? -1 : 1;
        if (nameA > nameB) return sortOrder.value === 'asc' ? 1 : -1;
        return 0;
    });
    
    return list;
});

const setFilter = () => {
    router.get(route('guru.raport.index'), {
        kelas_id: selectedKelasId.value,
        tahun_ajaran_id: selectedYearId.value,
    }, { preserveState: false });
};

const onKelasChange = () => setFilter();

const statusConfig = {
    draft:     { label: 'Draft', cls: 'bg-slate-100 text-slate-500 border-slate-200' },
    final:     { label: 'Final', cls: 'bg-amber-50 text-amber-600 border-amber-200' },
    published: { label: 'Dipublikasikan', cls: 'bg-emerald-50 text-emerald-600 border-emerald-200' },
};

const getStatus = (siswaId) => {
    const r = props.raportData?.[siswaId];
    if (!r) return { label: 'Belum Ada', cls: 'bg-slate-50 text-slate-400 border-slate-100' };
    return statusConfig[r.status] ?? statusConfig.draft;
};
</script>

<template>
    <Head title="Raport Siswa" />
    <LayoutGuru>
        <template #title>Raport Siswa</template>

        <!-- Filter Bar -->
        <div class="mb-6 flex flex-col md:flex-row gap-4 items-center">
            <!-- Search Input -->
            <div class="relative flex-grow w-full">
                <div class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                    <MagnifyingGlassIcon class="w-4 h-4" />
                </div>
                <input type="text" v-model="searchQuery" placeholder="Cari Nama Siswa"
                    class="w-full border-slate-200 rounded-xl pl-10 pr-10 py-2.5 text-sm font-semibold text-slate-700 bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400" />
                <button v-if="searchQuery" @click="searchQuery = ''" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-300 hover:text-slate-500 transition-colors">
                    <XMarkIcon class="w-4 h-4" />
                </button>
            </div>

            <!-- Sort Order Dropdown -->
            <div class="w-full md:w-48 shrink-0">
                <select v-model="sortOrder"
                    class="w-full bg-white border border-slate-200 rounded-xl py-2.5 px-4 text-sm font-semibold text-slate-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                    <option value="asc">Urutkan: A - Z</option>
                    <option value="desc">Urutkan: Z - A</option>
                </select>
            </div>
        </div>

        <!-- Tabel Daftar Siswa -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
            <div class="px-8 py-5 border-b border-slate-50 bg-slate-50/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Daftar Siswa</h3>
                </div>
               
            </div>
            <div v-if="!siswas?.length" class="py-20 text-center text-slate-400 italic">
                Pilih kelas untuk melihat daftar siswa.
            </div>
            <div v-else-if="!filteredSiswas.length" class="py-20 text-center text-slate-400 italic font-medium">
                Tidak ada siswa yang cocok dengan pencarian "{{ searchQuery }}"
            </div>
            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100 text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                            <th class="px-8 py-4 w-12">No</th>
                            <th class="px-8 py-4">Nama Siswa</th>
                            <th class="px-8 py-4 text-center">Status Raport</th>
                            <th class="px-8 py-4 text-center">Presensi (H/S/I/A)</th>
                            <th class="px-8 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <tr v-for="(siswa, idx) in filteredSiswas" :key="siswa.id" class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-8 py-5 text-slate-400 font-bold text-xs">{{ idx + 1 }}</td>
                            <td class="px-8 py-5">
                                <div class="font-bold text-slate-700 capitalize">{{ siswa.nama_lengkap }}</div>
                                <div class="text-[10px] text-slate-400 uppercase tracking-wider">{{ siswa.nomor_induk || '-' }}</div>
                            </td>
                            <td class="px-8 py-5 text-center">
                                <span :class="[getStatus(siswa.id).cls, 'text-[9px] font-bold px-3 py-1.5 rounded-xl border uppercase tracking-widest']">
                                    {{ getStatus(siswa.id).label }}
                                </span>
                            </td>
                            <td class="px-8 py-5 text-center text-xs font-bold text-slate-600">
                                <span v-if="raportData?.[siswa.id]">
                                    {{ raportData[siswa.id].total_hadir }}/{{ raportData[siswa.id].total_sakit }}/{{ raportData[siswa.id].total_izin }}/{{ raportData[siswa.id].total_alpha }}
                                </span>
                                <span v-else class="text-slate-300">-</span>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <template v-if="raportData?.[siswa.id] || semesterPenilaianData?.[siswa.id]">
                                    <Link :href="route('guru.raport.show', siswa.id) + '?kelas_id=' + kelasId + '&tahun_ajaran_id=' + tahunAjaran?.id"
                                        class="bg-slate-800 hover:bg-slate-900 text-white font-bold text-[9px] px-5 py-2.5 rounded-xl transition-all uppercase tracking-widest">
                                        {{ raportData?.[siswa.id] ? 'Edit Raport' : 'Buat Raport' }}
                                    </Link>
                                </template>
                                <template v-else>
                                    <div class="flex flex-col items-end gap-1">
                                        <span class="bg-slate-100 text-slate-400 font-bold text-[9px] px-4 py-2 rounded-xl border border-slate-200 flex items-center gap-1.5 cursor-not-allowed uppercase tracking-widest">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                            Terkunci
                                        </span>
                                        <span class="text-[9px] text-slate-400 font-medium">Nilai Semester Belum Ada</span>
                                    </div>
                                </template>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </LayoutGuru>
</template>
