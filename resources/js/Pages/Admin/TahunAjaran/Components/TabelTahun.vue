<script setup>
import { Link } from '@inertiajs/vue3';
import Paginasi from '@/Components/Paginasi.vue';
import { PencilIcon, TrashIcon } from '@heroicons/vue/24/outline';

const props = defineProps({ academicYears: Object });
const emit  = defineEmits(['edit', 'delete', 'add', 'toggle']);
</script>

<template>
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100">
                        <th class="px-5 py-4 w-12 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-center">No</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Tahun Ajaran</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-center">Kurikulum &amp; Tujuan</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-center">Status</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <tr v-for="(item, index) in academicYears.data" :key="item.id"
                        class="hover:bg-slate-50/60 transition-colors">
                        <td class="px-5 py-4 text-center">
                            <span class="text-xs font-semibold text-slate-500">{{ (academicYears.current_page - 1) * academicYears.per_page + index + 1 }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="font-bold text-slate-700">{{ item.nama }}</div>
                        </td>

                        <td class="px-5 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <Link :href="route('admin.tahun-ajaran.temas.create', item.id)"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100 hover:bg-emerald-600 hover:text-white hover:border-emerald-600 rounded-lg transition-all">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Tambah Tema
                                </Link>
                                <Link :href="route('admin.tahun-ajaran.temas.index', item.id)"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold rounded-lg transition-all border"
                                    :class="item.temas_count > 0
                                        ? 'bg-indigo-50 text-indigo-700 border-indigo-100 hover:bg-indigo-600 hover:text-white hover:border-indigo-600'
                                        : 'bg-slate-50 text-slate-300 border-slate-100 pointer-events-none cursor-default'">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ item.temas_count > 0 ? `${item.temas_count} Tujuan Pembelajaran` : 'Kosong' }}
                                </Link>
                            </div>
                        </td>

                        <td class="px-5 py-4 text-center">
                            <button @click="$emit('toggle', item.id)"
                                :title="item.is_active ? 'Klik untuk nonaktifkan' : 'Klik untuk aktifkan'"
                                class="transition-all active:scale-95">
                                <span v-if="item.is_active"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-600 hover:text-white rounded-full cursor-pointer transition-colors uppercase tracking-wider">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Aktif
                                </span>
                                <span v-else
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold bg-slate-50 text-slate-400 border border-slate-200 hover:bg-emerald-600 hover:text-white hover:border-emerald-600 rounded-full cursor-pointer transition-colors uppercase tracking-wider">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
                                    Non-Aktif
                                </span>
                            </button>
                        </td>

                        <td class="px-5 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button @click="$emit('edit', item)" class="p-2 text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 rounded-lg transition-all" title="Edit">
                                    <PencilIcon class="w-4 h-4" />
                                </button>
                                <button @click="$emit('delete', item.id)" class="p-2 text-slate-400 hover:bg-rose-50 hover:text-rose-600 rounded-lg transition-all" title="Hapus">
                                    <TrashIcon class="w-4 h-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!academicYears.data.length">
                        <td colspan="5" class="py-14 text-center">
                            <p class="font-bold text-slate-500">Belum ada tahun ajaran</p>
                            <p class="text-sm text-slate-400 mt-1">Klik "Tambah Tahun Ajaran" untuk memulai.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="px-6 py-5 bg-slate-50/30 border-t border-slate-100">
            <Paginasi :links="academicYears.links"/>
        </div>
    </div>
</template>

