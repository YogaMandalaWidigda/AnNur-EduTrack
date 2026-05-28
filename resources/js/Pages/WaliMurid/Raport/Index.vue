<script setup>
import LayoutWali from '@/Layouts/LayoutWali.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { DocumentCheckIcon, PrinterIcon, AcademicCapIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    anakList: Array, selectedAnak: Object, raportList: Array, filters: Object,
});

const selectedAnakId = ref(props.selectedAnak?.id || props.anakList[0]?.id);

const setFilter = () => {
    router.get(route('wali-murid.raport.index'), { anak_id: selectedAnakId.value });
};

const skalaLabel = { 1: 'BB', 2: 'MB', 3: 'BSH', 4: 'BSB', 5: '★' };
const skalaColors = {
    1: 'bg-rose-100 text-rose-700',
    2: 'bg-orange-100 text-orange-700',
    3: 'bg-amber-100 text-amber-700',
    4: 'bg-indigo-100 text-indigo-700',
    5: 'bg-emerald-100 text-emerald-700',
};

const expandedRaportId = ref(null);
const toggleExpand = (id) => {
    expandedRaportId.value = expandedRaportId.value === id ? null : id;
};

const printRaport = () => window.print();

const formatDate = (d) => d ? new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }) : '-';
</script>

<template>
    <Head title="Raport Anak" />
    <LayoutWali>
        <template #title>Raport Anak</template>

        <!-- Pilih anak -->
        <div v-if="anakList?.length > 1" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-6">
            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Nama Anak</label>
            <select v-model="selectedAnakId" @change="setFilter"
                class="w-full md:w-80 border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 bg-slate-50 focus:ring-2 focus:ring-emerald-500/20">
                <option v-for="a in anakList" :key="a.id" :value="a.id">{{ a.nama_lengkap }}</option>
            </select>
        </div>

        <!-- Info anak -->
        <div v-if="selectedAnak" class="bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-2xl p-6 mb-6 text-white shadow-lg shadow-indigo-200">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center">
                    <AcademicCapIcon class="w-6 h-6 text-white" />
                </div>
                <div>
                    <h2 class="text-lg font-black capitalize">{{ selectedAnak.nama_lengkap }}</h2>
                    <p class="text-indigo-100 text-[11px] font-bold uppercase tracking-widest">Raport yang Dipublikasikan</p>
                </div>
            </div>
        </div>

        <!-- Tidak ada raport -->
        <div v-if="!raportList?.length" class="bg-white rounded-2xl border border-slate-200 shadow-sm py-20 text-center">
            <DocumentCheckIcon class="w-14 h-14 mx-auto mb-4 text-slate-200" />
            <p class="font-bold text-slate-400 uppercase tracking-widest text-xs">Belum ada raport yang dipublikasikan</p>
            <p class="text-slate-300 text-xs mt-2">Raport akan muncul di sini setelah guru mempublikasikannya.</p>
        </div>

        <!-- Daftar raport -->
        <div v-else class="space-y-6">
            <div v-for="r in raportList" :key="r.id" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <!-- Header -->
                <div class="px-8 py-5 border-b border-slate-50 bg-slate-50/20 flex items-center justify-between cursor-pointer hover:bg-slate-50 transition-colors" @click="toggleExpand(r.id)">
                    <div>
                        <h3 class="font-bold text-slate-700">Raport {{ r.tahun_ajaran?.nama }}</h3>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ r.kelas?.nama }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="bg-emerald-50 text-emerald-600 text-[9px] font-bold px-3 py-1.5 rounded-xl border border-emerald-100 uppercase tracking-widest">
                            ✓ Dipublikasikan
                        </span>
                        <svg :class="expandedRaportId === r.id ? 'rotate-180' : ''" class="w-4 h-4 text-slate-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>

                <!-- Detail raport (collapsible) -->
                <div v-if="expandedRaportId === r.id" class="p-8 space-y-8">
                    <!-- Rekap Presensi -->
                    <div>
                        <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">Kehadiran Semester</h4>
                        <div class="grid grid-cols-4 gap-3">
                            <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-3 text-center">
                                <div class="text-xl font-black text-emerald-600">{{ r.total_hadir }}</div>
                                <div class="text-[9px] font-bold text-emerald-500 uppercase tracking-widest">Hadir</div>
                            </div>
                            <div class="bg-orange-50 border border-orange-100 rounded-xl p-3 text-center">
                                <div class="text-xl font-black text-orange-600">{{ r.total_sakit }}</div>
                                <div class="text-[9px] font-bold text-orange-500 uppercase tracking-widest">Sakit</div>
                            </div>
                            <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-3 text-center">
                                <div class="text-xl font-black text-indigo-600">{{ r.total_izin }}</div>
                                <div class="text-[9px] font-bold text-indigo-500 uppercase tracking-widest">Izin</div>
                            </div>
                            <div class="bg-rose-50 border border-rose-100 rounded-xl p-3 text-center">
                                <div class="text-xl font-black text-rose-600">{{ r.total_alpha }}</div>
                                <div class="text-[9px] font-bold text-rose-500 uppercase tracking-widest">Alpha</div>
                            </div>
                        </div>
                    </div>

                    <!-- Penilaian per elemen -->
                    <div>
                        <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">Capaian Pembelajaran</h4>
                        <div class="space-y-4">
                            <template v-for="(tujuans, elemen) in r.data_nilai" :key="elemen">
                                <div class="space-y-2">
                                    <div class="flex items-center gap-2">
                                        <div class="w-1 h-4 bg-indigo-500 rounded-full"></div>
                                        <h5 class="text-[10px] font-bold text-slate-600 uppercase tracking-wider">{{ elemen }}</h5>
                                    </div>
                                    <div class="space-y-2">
                                        <div v-for="(nilai, tujuan) in tujuans" :key="tujuan" class="rounded-xl border border-slate-100 overflow-hidden">
                                            <div :class="[skalaColors[nilai] || 'bg-slate-50 text-slate-500', 'px-5 py-3 flex items-center justify-between']">
                                                <p class="text-[11px] font-bold flex-1">{{ tujuan }}</p>
                                                <span :class="[skalaColors[nilai] || 'bg-slate-100 text-slate-500', 'text-[9px] font-bold px-2.5 py-1 rounded-lg shrink-0']">
                                                    {{ skalaLabel[nilai] }}
                                                </span>
                                            </div>
                                            <!-- Narasi per tujuan -->
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Narasi per tujuan -->
                    <div v-if="Object.keys(r.narasi_per_tujuan || {}).length">
                        <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">Narasi Perkembangan</h4>
                        <div class="space-y-3">
                            <div v-for="(narasi, tujuanId) in r.narasi_per_tujuan" :key="tujuanId"
                                class="bg-emerald-50 border border-emerald-100 rounded-xl px-5 py-3">
                                <p class="text-[12px] font-medium text-emerald-700 leading-relaxed">{{ narasi }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Catatan Guru -->
                    <div v-if="r.catatan_guru">
                        <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">Catatan Guru</h4>
                        <div class="bg-slate-50 border border-slate-100 rounded-xl px-5 py-4">
                            <p class="text-[12px] font-medium text-slate-600 leading-relaxed">{{ r.catatan_guru }}</p>
                        </div>
                    </div>

                    <!-- Foto dokumentasi -->
                    <div v-if="r.fotos?.length">
                        <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">Foto Dokumentasi</h4>
                        <div class="grid grid-cols-3 md:grid-cols-5 gap-3">
                            <div v-for="(f, i) in r.fotos" :key="i" class="aspect-square rounded-xl overflow-hidden border border-slate-100">
                                <img :src="'/storage/' + f" class="w-full h-full object-cover" />
                            </div>
                        </div>
                    </div>

                    <!-- Tombol print -->
                    <div class="flex justify-end">
                        <button @click="printRaport"
                            class="flex items-center gap-2 bg-slate-800 text-white font-bold text-[10px] px-6 py-2.5 rounded-xl uppercase tracking-widest">
                            <PrinterIcon class="w-3.5 h-3.5" /> Cetak Raport
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </LayoutWali>
</template>

<style>
@media print {
    aside, header, button { display: none !important; }
    main { overflow: visible !important; }
}
</style>
