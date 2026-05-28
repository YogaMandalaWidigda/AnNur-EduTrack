<script setup>
import { ref, watch } from 'vue';
import LayoutAdmin from '@/Layouts/LayoutAdmin.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { debounce } from 'lodash';
import { ArrowLeftIcon, MagnifyingGlassIcon, ChevronRightIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    year: Object,
    classes: Array,
    filters: Object
});

const search = ref(props.filters?.search || '');

watch(search, debounce(() => {
    router.get(route('admin.arsip.show', props.year.id), {
        search: search.value
    }, { preserveState: true, replace: true });
}, 300));
</script>

<template>
    <Head :title="`Arsip ${year.nama}`" />

    <LayoutAdmin>
        <template #title>
            <div class="flex items-center gap-4">
                <Link :href="route('admin.arsip.index')" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <ArrowLeftIcon class="w-6 h-6" />
                </Link>
                <span>Arsip {{ year.nama }}</span>
            </div>
        </template>

        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
            <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto">
                <div class="relative">
                    <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
                    <input v-model="search" type="text" placeholder="Cari nama kelas..."
                        class="w-full md:w-72 pl-10 pr-4 bg-white border border-slate-200 rounded-xl py-2.5 text-sm font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400" />
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-widest border-b border-slate-100">
                                <th class="px-8 py-4 w-16 text-center">No.</th>
                                <th class="px-8 py-4">Nama Kelas</th>
                                <th class="px-8 py-4">Guru Pengampu</th>
                                <th class="px-8 py-4 text-center">Total Siswa</th>
                                <th class="px-8 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <tr v-for="(kls, index) in classes" :key="kls.id" class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-8 py-5">
                                    <div class="font-bold text-slate-700">{{ kls.nama }}</div>
                                    <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mt-0.5">{{ year.nama_kurikulum || 'K13' }}</div>
                                </td>
                                <td class="px-8 py-5">
                                    <div class="text-slate-600 font-medium">{{ kls.guru?.name || '-' }}</div>
                                </td>
                                <td class="px-8 py-5 text-center">
                                    <span class="text-slate-600 font-medium">{{ kls.siswas_count ?? kls.siswas?.length ?? '-' }}</span>
                                </td>
                                <td class="px-8 py-5 text-right">
                                    <Link :href="route('admin.arsip.kelas.detail', { yearId: year.id, kelasId: kls.id })" 
                                        class="inline-flex items-center gap-2 text-emerald-600 font-bold text-[10px] uppercase tracking-widest hover:text-emerald-700 transition-colors">
                                        Lihat Rapor & Nilai
                                        <ChevronRightIcon class="w-4 h-4" />
                                    </Link>
                                </td>
                            </tr>
                            <tr v-if="classes.length === 0">
                                <td colspan="5" class="px-8 py-16 text-center text-slate-400 italic font-medium">Tidak ada data kelas pada tahun ajaran ini.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </LayoutAdmin>
</template>


