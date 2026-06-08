<script setup>
import Paginasi from '@/Components/Paginasi.vue';
import { PencilIcon, TrashIcon, UserGroupIcon, BuildingOffice2Icon } from '@heroicons/vue/24/outline';

const props = defineProps({ classes: Object });
const emit  = defineEmits(['edit', 'delete', 'viewStudents']);
</script>

<template>
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100">
                        <th class="px-4 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest w-12">No</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Kelas</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Fase</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Semester</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Tahun Ajaran</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Guru Wali</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Guru Pendamping</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-center">Peserta Didik</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <tr v-for="(item, index) in classes.data" :key="item.id"
                        class="hover:bg-slate-50/60 transition-colors group">
                        <td class="px-4 py-3.5 text-xs text-slate-400 font-medium text-center">
                            {{ (classes.current_page - 1) * classes.per_page + index + 1 }}
                        </td>
                        <td class="px-5 py-3.5 font-bold text-slate-700">{{ item.nama }}</td>
                        <td class="px-5 py-3.5">
                            <span v-if="item.fase" class="bg-teal-50 text-teal-700 text-[10px] font-bold px-2.5 py-1 rounded-lg border border-teal-100 whitespace-nowrap">
                                {{ item.fase }}
                            </span>
                            <span v-else class="text-[10px] text-slate-300">—</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span :class="item.semester === 2 
                                ? 'bg-purple-50 text-purple-700 border-purple-100' 
                                : 'bg-sky-50 text-sky-700 border-sky-100'"
                                class="text-[10px] font-bold px-2.5 py-1 rounded-lg border uppercase tracking-wider">
                                {{ item.semester === 2 ? 'Sem. 2 (Genap)' : 'Sem. 1 (Ganjil)' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="bg-indigo-50 text-indigo-700 text-[10px] font-bold px-2.5 py-1 rounded-lg border border-indigo-100 uppercase tracking-wider">
                                {{ item.tahun_ajaran?.nama || '-' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600 text-sm">{{ item.guru?.name || '—' }}</td>
                        <td class="px-5 py-3.5 text-slate-600 text-sm">{{ item.guru_pendamping?.name || '—' }}</td>
                        <td class="px-5 py-3.5 text-center">
                            <button @click="$emit('viewStudents', item)"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 hover:bg-emerald-600 hover:text-white hover:border-emerald-600 rounded-lg transition-all">
                                <UserGroupIcon class="w-3.5 h-3.5" />
                                {{ item.siswas?.length || 0 }} Siswa
                            </button>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button @click="$emit('edit', item)"
                                    class="p-2 text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 rounded-lg transition-all" title="Edit Kelas">
                                    <PencilIcon class="w-4 h-4" />
                                </button>
                                <button @click="$emit('delete', item.id)"
                                    class="p-2 text-slate-400 hover:bg-rose-50 hover:text-rose-600 rounded-lg transition-all" title="Hapus Kelas">
                                    <TrashIcon class="w-4 h-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                    <!-- Empty state -->
                    <tr v-if="!classes.data.length">
                        <td colspan="9" class="py-16 text-center">
                            <div class="w-14 h-14 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                <BuildingOffice2Icon class="w-7 h-7 text-slate-300" />
                            </div>
                            <p class="font-bold text-slate-500">Belum ada kelas terdaftar</p>
                            <p class="text-sm text-slate-400 mt-1">Klik tombol "Tambah Kelas" untuk mulai membuat kelas baru.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="px-6 py-5 bg-slate-50/30 border-t border-slate-100">
            <Paginasi :links="classes.links"/>
        </div>
    </div>
</template>

