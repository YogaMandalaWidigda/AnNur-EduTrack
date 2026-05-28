<script setup>
import { ref, watch } from 'vue';
import LayoutAdmin from '@/Layouts/LayoutAdmin.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { debounce } from 'lodash';
import { MagnifyingGlassIcon, EyeIcon, ArchiveBoxIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    years: Array,
    filters: Object
});

const search = ref(props.filters?.search || '');
const kurikulum = ref(props.filters?.kurikulum || '');

watch([search, kurikulum], debounce(() => {
    router.get(route('admin.arsip.index'), {
        search: search.value,
        kurikulum: kurikulum.value
    }, { preserveState: true, replace: true });
}, 300));
</script>

<template>
    <Head title="Arsip Data" />

    <LayoutAdmin>
        <template #title>Arsip Data</template>

        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
            <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto">
                <div class="relative">
                    <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
                    <input v-model="search" type="text" placeholder="Cari tahun ajaran..."
                        class="w-full md:w-72 pl-10 pr-4 bg-white border border-slate-200 rounded-xl py-2.5 text-sm font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400" />
                </div>
                
                <select v-model="kurikulum" class="w-full md:w-48 bg-white border-slate-200 rounded-xl py-2.5 px-4 text-sm font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer text-slate-600">
                    <option value="">Semua Kurikulum</option>
                    <option value="Kurikulum Merdeka">Kurikulum Merdeka</option>
                    <option value="Kurikulum K13 PAUD">Kurikulum K13 PAUD</option>
                </select>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-0">
                    <div v-if="years.length > 0" class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-widest border-b border-slate-100">
                                    <th class="px-8 py-4 w-16 text-center">No.</th>
                                    <th class="px-8 py-4">Tahun Ajaran</th>
                                    <th class="px-8 py-4">Kurikulum</th>
                                    <th class="px-8 py-4 text-center">Status</th>
                                    <th class="px-8 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <tr v-for="(year, index) in years" :key="year.id" class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-8 py-5 text-center text-slate-500 font-medium">{{ index + 1 }}</td>
                                    <td class="px-8 py-5">
                                        <div class="font-bold text-slate-700">{{ year.nama }}</div>
                                    </td>
                                    <td class="px-8 py-5">
                                        <div class="text-slate-600 font-medium">{{ year.nama_kurikulum || 'K13' }}</div>
                                    </td>
                                    <td class="px-8 py-5 text-center">
                                        <span class="bg-slate-100 text-slate-500 text-[10px] font-bold px-3 py-1 rounded-lg uppercase tracking-widest border border-slate-200">Arsip</span>
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <Link :href="route('admin.arsip.show', year.id)"
                                                class="p-2 text-slate-400 hover:bg-emerald-50 hover:text-emerald-600 rounded-lg transition-all" title="Lihat Data">
                                                    <EyeIcon class="w-4 h-4" />
                                            </Link>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div v-else class="flex flex-col items-center justify-center py-20 text-center">
                        <div class="bg-slate-50 w-16 h-16 rounded-2xl border border-slate-100 flex items-center justify-center mb-4">
                            <ArchiveBoxIcon class="w-8 h-8 text-slate-300" />
                        </div>
                        <h4 class="font-bold text-slate-800 text-lg">Belum Ada Arsip</h4>
                        <p class="text-sm text-slate-400 mt-2 max-w-xs">Saat ini belum ada tahun ajaran yang diarsipkan. Semua tahun ajaran yang tidak aktif akan muncul di sini.</p>
                    </div>
                </div>
            </div>
        </div>
    </LayoutAdmin>
</template>


