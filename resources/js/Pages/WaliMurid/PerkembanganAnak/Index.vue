<script setup>
import LayoutWali from '@/Layouts/LayoutWali.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { InboxIcon } from '@heroicons/vue/24/outline';

import StatCardsPerkembangan from '../Components/StatCardsPerkembangan.vue';
import RadarPerkembangan from '../Components/RadarPerkembangan.vue';
import PenilaianMingguanList from '../Components/PenilaianMingguanList.vue';
import PenilaianDetailCard from '../Components/PenilaianDetailCard.vue';

const props = defineProps({
    anakList: { type: Array, default: () => [] },
    selectedAnak: { type: Object, default: null },
    kelas: { type: Object, default: null },
    penilaianMingguan: { type: Array, default: () => [] },
    penilaianBulanan: { type: Object, default: null },
    raportSemester: { type: Object, default: null },
    curriculumItems: { type: Object, default: () => ({}) },
    activeYear: { type: Object, default: null },
    filters: { type: Object, default: () => ({}) },
    bulan: { type: String, default: '' },
    grafikData: { type: Array, default: () => [] }
});

const selectedAnakId = ref(props.selectedAnak?.id || null);
const selectedBulan = ref(props.bulan || new Date().toISOString().slice(0, 7));
const detailMode = ref('mingguan');

const setFilter = () => {
    if (!selectedAnakId.value) return;
    router.get(route('wali-murid.anak.index'), {
        anak_id: selectedAnakId.value,
        bulan: selectedBulan.value,
    }, { preserveState: false });
};

const onBulanChange = (val) => {
    selectedBulan.value = val;
    setFilter();
};

const hitungUmur = (tglLahir) => {
    if (!tglLahir) return '-';
    const birth = new Date(tglLahir);
    const now = new Date();
    const totalBulan = (now.getFullYear() - birth.getFullYear()) * 12 + (now.getMonth() - birth.getMonth());
    return `${Math.floor(totalBulan / 12)} th ${totalBulan % 12} bln`;
};

const formatTanggal = (t) => {
    if (!t) return '-';
    return new Date(t).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
};

const namaBulan = computed(() => {
    return new Date(selectedBulan.value + '-01').toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
});

const skalaLabel = { 1: 'BB', 2: 'MB', 3: 'BSH', 4: 'BSB', 5: '★ Menonjol' };
const skalaColors = {
    1: { bg: 'bg-rose-50', text: 'text-rose-700', border: 'border-rose-200', badge: 'bg-rose-600' },
    2: { bg: 'bg-orange-50', text: 'text-orange-700', border: 'border-orange-200', badge: 'bg-orange-500' },
    3: { bg: 'bg-amber-50', text: 'text-amber-700', border: 'border-amber-200', badge: 'bg-amber-500' },
    4: { bg: 'bg-indigo-50', text: 'text-indigo-700', border: 'border-indigo-200', badge: 'bg-indigo-600' },
    5: { bg: 'bg-emerald-50', text: 'text-emerald-700', border: 'border-emerald-200', badge: 'bg-emerald-600' },
};

const getNilai = (penilaian, elemenNama, tujuanDeskripsi) => {
    return penilaian.data_nilai?.[elemenNama]?.[tujuanDeskripsi] ?? null;
};
</script>

<template>
    <Head title="Perkembangan Anak" />
    <LayoutWali>
        <template #title>Perkembangan Anak</template>

        <div v-if="!selectedAnak" class="bg-white rounded-2xl p-16 text-center border border-slate-100 shadow-sm mt-4">
            <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <InboxIcon class="w-8 h-8 text-slate-300" />
            </div>
            <h3 class="font-bold text-slate-600 mb-1">Data Anak Belum Konek</h3>
            <p class="text-sm text-slate-400">Silakan hubungi administrator sekolah untuk menautkan data siswa dengan akun Anda.</p>
        </div>

        <div v-else class="space-y-8 pb-12">

            <!-- Stat Cards + Filter Bulan -->
            <StatCardsPerkembangan 
                :selectedAnak="selectedAnak"
                :selectedBulan="selectedBulan"
                :hitungUmur="hitungUmur"
                @update:selectedBulan="onBulanChange"
            />

            <!-- Grafik Perkembangan (Radar Chart) -->
            <RadarPerkembangan 
                :grafikData="grafikData"
                :selectedBulan="selectedBulan"
                :formatTanggal="formatTanggal"
            />

            <!-- Tombol Navigasi Detail Penilaian -->
            <div class="mt-10 mb-4 border-b border-slate-200">
                <div class="flex flex-wrap gap-6 px-2">
                    <button v-for="tab in [
                        { key: 'mingguan', label: 'Rincian Mingguan' },
                        { key: 'bulanan', label: 'Rincian Bulanan' },
                        { key: 'semester', label: 'Raport Semester' }
                    ]" :key="tab.key"
                        @click="detailMode = tab.key"
                        :class="[detailMode === tab.key ? 'border-emerald-600 text-emerald-600' : 'border-transparent text-slate-400 hover:text-slate-600 hover:border-slate-300', 'pb-4 font-bold text-sm border-b-2 transition-all']">
                        {{ tab.label }}
                    </button>
                </div>
            </div>

            <!-- Detail Penilaian -->
            <div v-show="detailMode === 'mingguan'">
                <PenilaianMingguanList 
                    :penilaianMingguan="penilaianMingguan"
                    :namaBulan="namaBulan"
                    :curriculumItems="curriculumItems"
                    :formatTanggal="formatTanggal"
                    :getNilai="getNilai"
                    :skalaColors="skalaColors"
                    :skalaLabel="skalaLabel"
                />
            </div>

            <div v-show="detailMode === 'bulanan'">
                <PenilaianDetailCard 
                    title="Rincian Penilaian Bulanan"
                    :subtitle="'Bulan ' + namaBulan"
                    :penilaian="penilaianBulanan"
                    :curriculumItems="curriculumItems"
                    :skalaColors="skalaColors"
                    :skalaLabel="skalaLabel"
                />
            </div>

            <div v-show="detailMode === 'semester'">
                <PenilaianDetailCard 
                    title="Raport Semester"
                    :subtitle="activeYear?.nama"
                    :penilaian="raportSemester"
                    :curriculumItems="curriculumItems"
                    :skalaColors="skalaColors"
                    :skalaLabel="skalaLabel"
                />
            </div>
        </div>
    </LayoutWali>
</template>
