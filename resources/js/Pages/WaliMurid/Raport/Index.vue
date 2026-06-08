<script setup>
import LayoutWali from '@/Layouts/LayoutWali.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed, nextTick, ref } from 'vue';
import { PrinterIcon, DocumentCheckIcon, CheckBadgeIcon, AcademicCapIcon, PhotoIcon, ChatBubbleLeftRightIcon, EyeIcon } from '@heroicons/vue/24/outline';
import PrintRaportDocument from '../Components/PrintRaportDocument.vue';

const props = defineProps({
    anakList: { type: Array, default: () => [] },
    selectedAnak: { type: Object, default: null },
    raportList: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
});

const selectedAnakId = ref(props.selectedAnak?.id || null);
const expandedRaportId = ref(props.raportList?.[0]?.id ?? null);

const setFilter = () => {
    if (!selectedAnakId.value) return;
    router.get(route('wali-murid.raport.index'), { anak_id: selectedAnakId.value });
};

const toggleExpand = (id) => {
    expandedRaportId.value = expandedRaportId.value === id ? null : id;
};

const skalaLabel = { 1: 'BB', 2: 'MB', 3: 'BSH', 4: 'BSB', 5: '★' };
const skalaColors = {
    1: 'bg-rose-50 text-rose-700 border-rose-200',
    2: 'bg-orange-50 text-orange-700 border-orange-200',
    3: 'bg-amber-50 text-amber-700 border-amber-200',
    4: 'bg-indigo-50 text-indigo-700 border-indigo-200',
    5: 'bg-emerald-50 text-emerald-700 border-emerald-200',
};

const semesterLabel = (tahunAjaran) => {
    if (!tahunAjaran?.semester) return '-';
    return tahunAjaran.semester === 'Ganjil' ? 'I (Ganjil)' : 'II (Genap)';
};

const activeStudentName = computed(() => props.selectedAnak?.nama_lengkap ?? '-');
const activeClassName = computed(() => props.selectedAnak?.kelas?.nama ?? props.selectedAnak?.kelas_nama ?? '-');
const activeYearName = computed(() => props.selectedAnak?.kelas?.tahun_ajaran?.nama ?? props.selectedAnak?.tahun_ajaran_nama ?? '-');
const selectedRaport = computed(() => {
    const raportArray = Array.isArray(props.raportList) ? props.raportList : [];
    return raportArray.find(r => r.id === expandedRaportId.value) || raportArray[0] || null;
});
const narasiData = computed(() => selectedRaport.value?.narasi_per_tujuan ?? {});

const tujuansToArray = (tujuans) => {
    if (!tujuans) return [];
    if (Array.isArray(tujuans)) return tujuans;
    return Object.entries(tujuans).map(([key, val]) => {
        if (val && typeof val === 'object') {
            return {
                id: val.id ?? key,
                nama: val.nama ?? key,
                nilai: val.nilai ?? val,
            };
        }
        return { id: key, nama: key, nilai: val };
    });
};

const hasAnyNarasi = (tujuans) => {
    const arr = tujuansToArray(tujuans);
    return arr.some(t => Boolean(narasiData.value?.[t.id] ?? narasiData.value?.[t.nama]));
};

const printRaport = (id) => {
    expandedRaportId.value = id;
    nextTick(() => {
        if (selectedRaport.value) {
            window.print();
        }
    });
};

const formatToday = () => new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
</script>

<template>
    <Head title="E-Raport" />
    <LayoutWali>
        <template #title>E-Raport</template>

        <div v-if="!selectedAnak" class="bg-white rounded-3xl border border-slate-200 shadow-sm py-20 text-center">
            <DocumentCheckIcon class="w-14 h-14 mx-auto mb-4 text-slate-200" />
            <p class="font-bold text-slate-400 uppercase tracking-widest text-xs">Data anak belum tertaut</p>
            <p class="text-slate-300 text-xs mt-2">Silakan pilih akun anak terlebih dahulu.</p>
        </div>

        <div v-else class="space-y-8 pb-12">
            <div v-if="raportList?.length" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                        <AcademicCapIcon class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-0.5">Tahun Ajaran</p>
                        <span class="text-base font-extrabold text-slate-700">{{ activeYearName }}</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                        <EyeIcon class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-0.5">Total Raport</p>
                        <span class="text-base font-extrabold text-slate-700">{{ raportList.length }}</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                        <CheckBadgeIcon class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-0.5">Status</p>
                        <span class="text-base font-extrabold text-slate-700">Dipublikasikan</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                        <ChatBubbleLeftRightIcon class="w-6 h-6" />
                    </div>
                    <div>
                        <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-0.5">Semester</p>
                        <span class="text-base font-extrabold text-slate-700">{{ semesterLabel(raportList[0]?.tahun_ajaran) }}</span>
                    </div>
                </div>
            </div>

            <div v-if="!raportList?.length" class="bg-white rounded-3xl border border-slate-200 shadow-sm py-20 text-center">
                <DocumentCheckIcon class="w-14 h-14 mx-auto mb-4 text-slate-200" />
                <p class="font-bold text-slate-400 uppercase tracking-widest text-xs">Belum ada raport yang dipublikasikan</p>
                <p class="text-slate-300 text-xs mt-2">Raport akan muncul di sini setelah guru mempublikasikannya.</p>
            </div>

            <div v-else class="space-y-6">
                <div v-for="r in raportList" :key="r.id" class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                    <button @click="toggleExpand(r.id)" class="w-full px-6 md:px-8 py-5 border-b border-slate-100 bg-slate-50/40 hover:bg-slate-50 transition-all flex items-center justify-between text-left">
                        <div>
                            <h3 class="font-black text-slate-800 text-base md:text-lg">Raport {{ r.tahun_ajaran?.nama }}</h3>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">{{ r.kelas?.nama }} · Semester {{ semesterLabel(r.tahun_ajaran) }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="bg-emerald-50 text-emerald-600 text-[9px] font-bold px-3 py-1.5 rounded-xl border border-emerald-100 uppercase tracking-widest">
                                ✓ Dipublikasikan
                            </span>
                            <svg :class="expandedRaportId === r.id ? 'rotate-180' : ''" class="w-4 h-4 text-slate-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </button>

                    <div v-if="expandedRaportId === r.id" class="p-6 md:p-8 space-y-8">
                        <div>
                            <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">Kehadiran Semester</h4>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-4 text-center">
                                    <div class="text-xl font-black text-emerald-600">{{ r.total_hadir }}</div>
                                    <div class="text-[9px] font-bold text-emerald-500 uppercase tracking-widest">Hadir</div>
                                </div>
                                <div class="bg-orange-50 border border-orange-100 rounded-2xl p-4 text-center">
                                    <div class="text-xl font-black text-orange-600">{{ r.total_sakit }}</div>
                                    <div class="text-[9px] font-bold text-orange-500 uppercase tracking-widest">Sakit</div>
                                </div>
                                <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-4 text-center">
                                    <div class="text-xl font-black text-indigo-600">{{ r.total_izin }}</div>
                                    <div class="text-[9px] font-bold text-indigo-500 uppercase tracking-widest">Izin</div>
                                </div>
                                <div class="bg-rose-50 border border-rose-100 rounded-2xl p-4 text-center">
                                    <div class="text-xl font-black text-rose-600">{{ r.total_alpha }}</div>
                                    <div class="text-[9px] font-bold text-rose-500 uppercase tracking-widest">Alpha</div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">Capaian Pembelajaran</h4>
                            <div class="space-y-4">
                                <template v-for="(tujuans, elemen) in r.data_nilai" :key="elemen">
                                    <div class="space-y-2">
                                        <div class="flex items-center gap-2">
                                            <div class="w-1 h-4 bg-emerald-500 rounded-full"></div>
                                            <h5 class="text-[10px] font-bold text-slate-600 uppercase tracking-wider">{{ elemen }}</h5>
                                        </div>
                                        <div class="space-y-2">
                                            <div v-for="(nilai, tujuan) in tujuans" :key="tujuan" class="rounded-xl border border-slate-100 overflow-hidden">
                                                <div :class="[skalaColors[nilai] || 'bg-slate-50 text-slate-500 border-slate-200', 'px-5 py-3 flex items-center justify-between']">
                                                    <p class="text-[11px] font-bold flex-1">{{ tujuan }}</p>
                                                    <span :class="[skalaColors[nilai] || 'bg-slate-100 text-slate-500 border-slate-200', 'text-[9px] font-bold px-2.5 py-1 rounded-lg shrink-0 border']">
                                                        {{ skalaLabel[nilai] }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                        <div v-if="r.catatan_guru">
                            <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">Catatan Guru</h4>
                            <div class="bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4">
                                <p class="text-[12px] font-medium text-slate-600 leading-relaxed">{{ r.catatan_guru }}</p>
                            </div>
                        </div>

                        <div v-if="r.fotos?.length">
                            <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                                <PhotoIcon class="w-4 h-4 text-slate-400" /> Foto Dokumentasi
                            </h4>
                            <div class="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-5 gap-3">
                                <div v-for="(f, i) in r.fotos" :key="i" class="aspect-square rounded-2xl overflow-hidden border border-slate-100 shadow-sm">
                                    <img :src="'/storage/' + f" class="w-full h-full object-cover" />
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button @click="printRaport(r.id)" class="flex items-center gap-2 bg-slate-800 hover:bg-slate-900 text-white font-bold text-[10px] px-6 py-2.5 rounded-xl uppercase tracking-widest transition-all">
                                <PrinterIcon class="w-3.5 h-3.5" /> Cetak Raport
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </LayoutWali>

    <Teleport to="body">
        <PrintRaportDocument
            :selectedRaport="selectedRaport"
            :selectedAnak="selectedAnak"
            :semesterLabel="semesterLabel"
            :tujuansToArray="tujuansToArray"
            :narasiData="narasiData"
            :hasAnyNarasi="hasAnyNarasi"
        />
    </Teleport>
</template>
