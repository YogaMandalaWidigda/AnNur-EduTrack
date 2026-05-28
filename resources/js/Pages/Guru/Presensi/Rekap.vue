<script setup>
import LayoutGuru from '@/Layouts/LayoutGuru.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, computed, watch } from 'vue';
import { debounce } from 'lodash';
import { MagnifyingGlassIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    kelasList: Array,
    kelasId:   Number,
    bulan:     String,
    rekap:     Array,
    filters:   Object,
});

const search          = ref(props.filters?.search || '');
const selectedKelasId = ref(props.kelasId || props.kelasList[0]?.id);
const selectedBulan   = ref(props.bulan);

const selectedKelas = computed(() => props.kelasList.find(k => k.id === Number(selectedKelasId.value)));

const setFilter = () => {
    router.get(route('guru.presensi.rekap'), {
        search: search.value,
        kelas_id: selectedKelasId.value,
        bulan: selectedBulan.value,
    }, { preserveState: true, replace: true });
};

watch(search, debounce(setFilter, 300));
</script>

<template>
    <Head title="Rekap Presensi" />
    <LayoutGuru>
        <template #title>Rekap Presensi</template>

        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
            <div class="flex flex-col md:flex-row gap-4 w-full">
                
                <!-- Search Input -->
                <div class="relative">
                    <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
                    <input v-model="search" type="text" placeholder="Cari nama siswa..."
                        class="w-full md:w-72 bg-white border border-slate-200 rounded-xl py-2.5 pl-10 pr-4 text-sm font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400" />
                </div>
                <!-- Bulan Selection -->
                <input type="month" v-model="selectedBulan" @change="setFilter"
                    class="w-full md:w-48 bg-white border-slate-200 rounded-xl py-2.5 px-4 text-sm font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all text-slate-600" />
            </div>
        </div>

        <div class="space-y-6 pb-10">

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="px-8 py-5 border-b border-slate-50 bg-slate-50/20 flex items-center justify-between">
                    <div>
                        <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Ringkasan Kehadiran Bulanan</h3>
                        <p class="text-xs font-bold text-slate-700 mt-2">Periode: <span class="text-emerald-600">{{ bulan }}</span></p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100 text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                                <th class="px-8 py-4 w-16">No</th>
                                <th class="px-8 py-4">Nama Siswa</th>
                                <th class="px-8 py-4 text-center">Hadir</th>
                                <th class="px-8 py-4 text-center">Sakit</th>
                                <th class="px-8 py-4 text-center">Izin</th>
                                <th class="px-8 py-4 text-center">Alpha</th>
                                <th class="px-8 py-4 text-center">Efektif</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <tr v-for="(r, idx) in rekap" :key="r.id" class="transition-colors">
                                <td class="px-8 py-5 text-slate-400 font-bold text-xs">{{ idx + 1 }}</td>
                                <td class="px-8 py-5 font-bold text-slate-700 capitalize">{{ r.nama }}</td>
                                <td class="px-8 py-5 text-center">
                                    <span class="bg-emerald-50 text-emerald-700 font-bold px-3 py-1.5 rounded-lg text-[10px] border border-emerald-100">{{ r.hadir }}</span>
                                </td>
                                <td class="px-8 py-5 text-center">
                                    <span class="bg-orange-50 text-orange-700 font-bold px-3 py-1.5 rounded-lg text-[10px] border border-orange-100">{{ r.sakit }}</span>
                                </td>
                                <td class="px-8 py-5 text-center">
                                    <span class="bg-indigo-50 text-indigo-700 font-bold px-3 py-1.5 rounded-lg text-[10px] border border-indigo-100">{{ r.izin }}</span>
                                </td>
                                <td class="px-8 py-5 text-center">
                                    <span class="bg-rose-50 text-rose-700 font-bold px-3 py-1.5 rounded-lg text-[10px] border border-rose-100">{{ r.alpha }}</span>
                                </td>
                                <td class="px-8 py-5 text-center">
                                    <span class="text-slate-400 font-bold text-[10px] uppercase tracking-wider">{{ r.total }} Hari</span>
                                </td>
                            </tr>
                            <tr v-if="!rekap?.length">
                                <td colspan="7" class="px-8 py-16 text-center text-slate-400 italic font-medium">Belum ada data presensi periode ini.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </LayoutGuru>
</template>


