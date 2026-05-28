<script setup>
import { ref, watch } from 'vue';
import LayoutAdmin from '@/Layouts/LayoutAdmin.vue';
import { ArrowLeftIcon, MagnifyingGlassIcon, PrinterIcon } from '@heroicons/vue/24/outline';
import { Head, Link, router } from '@inertiajs/vue3';
import { debounce } from 'lodash';

const props = defineProps({
    year: Object,
    kelas: Object,
    penilaian: Object,
    filters: Object
});

const search = ref(props.filters?.search || '');

watch(search, debounce(() => {
    router.get(route('admin.arsip.kelas.detail', { yearId: props.year.id, kelasId: props.kelas.id }), {
        search: search.value
    }, { preserveState: true, replace: true });
}, 300));
</script>

<template>
    <Head :title="`Detail Arsip ${kelas.nama} - ${year.nama}`" />

    <LayoutAdmin>
        <template #title>
            <div class="flex items-center gap-4">
                <Link :href="route('admin.arsip.show', year.id)" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <ArrowLeftIcon class="w-6 h-6" />
                </Link>
                <span>{{ kelas.nama }} ({{ year.nama }})</span>
            </div>
        </template>

        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
            <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto">
                <div class="relative">
                    <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
                    <input v-model="search" type="text" placeholder="Cari nama siswa..."
                        class="w-full md:w-72 pl-10 pr-4 bg-white border border-slate-200 rounded-xl py-2.5 text-sm font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400" />
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="bg-slate-50/50 text-slate-500 text-[10px] font-bold uppercase tracking-widest border-b border-slate-100">
                                <th class="px-8 py-4 w-16 text-center">No.</th>
                                <th class="px-8 py-4">Peserta Didik</th>
                                <th class="px-8 py-4">Nomor Induk</th>
                                <th class="px-8 py-4 text-center">Status Rapor</th>
                                <th class="px-8 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <tr v-for="(siswa, index) in kelas.siswas" :key="siswa.id" class="transition-colors hover:bg-slate-50/30">
                                <td class="px-8 py-5 text-center text-slate-500 font-medium">{{ index + 1 }}</td>
                                <td class="px-8 py-5">
                                    <div class="font-bold text-slate-700 capitalize">{{ siswa.nama_lengkap }}</div>
                                </td>
                                <td class="px-8 py-5">
                                    <div class="text-slate-500 font-medium">{{ siswa.nomor_induk || '-' }}</div>
                                </td>
                                <td class="px-8 py-5 text-center">
                                    <span v-if="penilaian[siswa.id]" class="bg-emerald-50 text-emerald-600 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest border border-emerald-100">
                                        Data Tersedia
                                    </span>
                                    <span v-else class="bg-slate-50 text-slate-400 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest border border-slate-100">
                                        Tidak Ada Data
                                    </span>
                                </td>
                                <td class="px-8 py-5 text-right">
                                    <button 
                                        class="inline-flex items-center gap-2 bg-slate-800 text-white font-bold text-[10px] px-5 py-2.5 rounded-xl transition-all uppercase tracking-widest shadow-sm active:scale-95 disabled:opacity-30 disabled:cursor-not-allowed"
                                        :disabled="!penilaian[siswa.id]"
                                    >
                                        <PrinterIcon class="w-4 h-4" />
                                        Cetak Rapor
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="kelas.siswas.length === 0">
                                <td colspan="5" class="px-8 py-16 text-center text-slate-400 italic font-medium">Tidak ada data siswa ditemukan</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </LayoutAdmin>
</template>


