<script setup>
import { Link } from '@inertiajs/vue3';
import Paginasi from '@/Components/Paginasi.vue';
import { EyeIcon, PencilIcon, TrashIcon, DocumentDuplicateIcon, DocumentTextIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    students: Object,
    activeYear: Object
});

const emit = defineEmits(['delete', 'view']);
</script>

<template>
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-4 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest w-10">No</th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Nama Lengkap</th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Nama Panggilan</th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">JK</th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Nomor Induk</th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Kelas</th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Tahun Ajaran</th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Wali Murid</th>
                        <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <tr
                        v-for="(item, index) in students.data"
                        :key="item.id"
                        class="hover:bg-slate-50/50 transition-colors"
                    >
                        <td class="px-4 py-3 text-xs text-slate-400 font-medium text-center">
                            {{ (students.current_page - 1) * students.per_page + index + 1 }}
                        </td>

                        <td class="px-6 py-3 text-sm font-bold text-slate-700">
                            {{ item.nama_lengkap }}
                        </td>

                        <td class="px-6 py-3 text-sm text-slate-600">
                            {{ item.nama_panggilan || '-' }}
                        </td>

                        <td class="px-6 py-3 text-sm font-medium text-slate-500">
                            {{ item.jenis_kelamin === 'Laki-laki' || item.jenis_kelamin === 'L' ? 'L' : 'P' }}
                        </td>

                        <td class="px-6 py-3 text-sm text-slate-500 font-medium">
                            {{ item.nomor_induk || '-' }}
                        </td>

                        <td class="px-6 py-3">
                            <div v-if="item.kelas && item.kelas.length > 0" class="flex flex-col gap-0.5">
                                <span class="inline-block bg-emerald-50 text-emerald-700 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider w-fit">
                                    {{ item.kelas[0].nama }}
                                </span>
                                <span v-if="item.kelas[0].fase" class="text-[9px] text-slate-400 font-medium pl-1">
                                    {{ item.kelas[0].fase }}
                                </span>
                            </div>
                            <span v-else class="text-[10px] text-slate-300 font-medium">—</span>
                        </td>

                        <td class="px-6 py-3 text-sm text-slate-500">
                            <span v-if="item.kelas && item.kelas.length > 0" class="bg-indigo-50 text-indigo-700 text-[10px] font-bold px-2.5 py-1 rounded-lg border border-indigo-100 uppercase tracking-wider">
                                {{ item.kelas[0].tahun_ajaran?.nama || '-' }}
                            </span>
                            <span v-else class="text-[10px] text-slate-300">—</span>
                        </td>

                        <td class="px-6 py-3 text-sm text-slate-600 font-medium">
                            {{ item.wali_murid?.name || '-' }}
                        </td>

                        <td class="px-6 py-3 text-right">
                            <div class="flex justify-end items-center gap-2">
                                <button
                                    @click="$emit('view', item)"
                                    class="p-2 text-slate-400 hover:bg-emerald-50 hover:text-emerald-600 rounded-lg transition-all"
                                    title="Detail Siswa"
                                >
                                    <EyeIcon class="w-4 h-4" />
                                </button>
                                <Link
                                    :href="route('admin.siswa.edit', item.id)"
                                    class="p-2 text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 rounded-lg transition-all"
                                    title="Edit Siswa"
                                >
                                    <PencilIcon class="w-4 h-4" />
                                </Link>
                                <Link
                                    :href="route('admin.siswa.duplicate', item.id)"
                                    class="p-2 text-slate-400 hover:bg-amber-50 hover:text-amber-600 rounded-lg transition-all"
                                    title="Duplikasi / Naik Kelas"
                                >
                                    <DocumentDuplicateIcon class="w-4 h-4" />
                                </Link>
                                <button
                                    @click="$emit('cetak', item)"
                                    class="p-2 text-slate-400 hover:bg-teal-50 hover:text-teal-600 rounded-lg transition-all"
                                    title="Cetak Identitas"
                                >
                                    <DocumentTextIcon class="w-4 h-4" />
                                </button>
                                <button
                                    @click="$emit('delete', item.id)"
                                    class="p-2 text-slate-400 hover:bg-rose-50 hover:text-rose-600 rounded-lg transition-all"
                                    title="Hapus Siswa"
                                >
                                    <TrashIcon class="w-4 h-4" />
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr v-if="students.data.length === 0">
                        <td colspan="9" class="px-8 py-12 text-center text-slate-400 font-medium text-[11px] uppercase tracking-widest">
                            Belum ada data siswa.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="px-6 py-6 bg-slate-50/30 border-t border-slate-50">
            <Paginasi :links="students.links" />
        </div>
    </div>
</template>
