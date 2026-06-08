<script setup>
import { Link } from '@inertiajs/vue3';
import {
    BuildingLibraryIcon, BellAlertIcon, ArrowRightIcon,
    CheckCircleIcon, XCircleIcon, RectangleStackIcon
} from '@heroicons/vue/24/outline';
import { ref } from 'vue';
import ModalDasar from '@/Components/ModalDasar.vue';

defineProps({
    kelasList: Array,
    recentTimeline: Array,
});

const showDetailModal = ref(false);
const selectedKelas = ref(null);

const openDetail = (kelas) => {
    selectedKelas.value = kelas;
    showDetailModal.value = true;
};

const closeDetail = () => {
    showDetailModal.value = false;
    setTimeout(() => { selectedKelas.value = null; }, 300);
};

const tipeColor = {
    pengumuman: 'bg-blue-100 text-blue-700',
    kegiatan: 'bg-emerald-100 text-emerald-700',
    dokumentasi: 'bg-purple-100 text-purple-700',
};
const tipeBadge = (t) => tipeColor[t] || 'bg-slate-100 text-slate-600';
</script>

<template>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Kelas Aktif -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <BuildingLibraryIcon class="w-5 h-5 text-amber-500" />
                    <h3 class="font-bold text-slate-700 text-sm">Kelas Aktif Tahun Ini</h3>
                </div>
                <Link :href="route('admin.kelas.index')" class="text-xs text-emerald-600 font-semibold flex items-center gap-1">
                    Semua kelas <ArrowRightIcon class="w-3 h-3" />
                </Link>
            </div>
            <div v-if="kelasList && kelasList.length" class="space-y-2">
                <button
                    v-for="kelas in kelasList" :key="kelas.id"
                    @click="openDetail(kelas)"
                    class="w-full text-left flex items-center justify-between px-4 py-3 rounded-xl bg-slate-50 hover:bg-emerald-50 focus:bg-emerald-50 focus:ring-2 focus:ring-emerald-200 outline-none transition-colors group cursor-pointer"
                >
                    <div>
                        <p class="font-semibold text-slate-700 text-sm group-hover:text-emerald-800 transition-colors">{{ kelas.nama }}</p>
                        <p class="text-xs text-slate-400 group-hover:text-emerald-600 transition-colors">Guru: {{ kelas.guru }}</p>
                    </div>
                    <span class="text-xs font-bold bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full group-hover:bg-emerald-200 transition-colors">
                        {{ kelas.siswa }} siswa
                    </span>
                </button>
            </div>
            <div v-else class="flex flex-col items-center py-8 text-slate-400">
                <BuildingLibraryIcon class="w-10 h-10 mb-2 opacity-40" />
                <p class="text-sm">Belum ada kelas untuk tahun ini</p>
            </div>
        </div>

        <!-- Aktivitas Terbaru -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <BellAlertIcon class="w-5 h-5 text-indigo-500" />
                    <h3 class="font-bold text-slate-700 text-sm">Aktivitas Timeline Terbaru</h3>
                </div>
                <Link :href="route('admin.timeline.index')" class="text-xs text-emerald-600 font-semibold flex items-center gap-1">
                    Semua <ArrowRightIcon class="w-3 h-3" />
                </Link>
            </div>
            <div v-if="recentTimeline && recentTimeline.length" class="space-y-2">
                <div
                    v-for="post in recentTimeline" :key="post.id"
                    class="flex items-start gap-3 px-4 py-3 rounded-xl bg-slate-50 hover:bg-indigo-50 transition-colors"
                >
                    <div class="pt-0.5">
                        <CheckCircleIcon v-if="post.published" class="w-4 h-4 text-emerald-500" />
                        <XCircleIcon v-else class="w-4 h-4 text-slate-300" />
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-slate-700 text-sm truncate">{{ post.judul }}</p>
                        <div class="flex items-center flex-wrap gap-1.5 mt-1">
                            <span :class="tipeBadge(post.tipe)" class="text-[10px] font-bold px-2 py-0.5 rounded-full capitalize">{{ post.tipe }}</span>
                            <span class="text-xs text-slate-400">{{ post.kelas }}</span>
                        </div>
                    </div>
                    <span class="text-[10px] text-slate-400 shrink-0 pt-0.5">{{ post.created_at }}</span>
                </div>
            </div>
            <div v-else class="flex flex-col items-center py-8 text-slate-400">
                <RectangleStackIcon class="w-10 h-10 mb-2 opacity-40" />
                <p class="text-sm">Belum ada aktivitas timeline</p>
            </div>
        </div>
    </div>

    <!-- Modal Detail Siswa dan Absensi -->
    <ModalDasar :show="showDetailModal" maxWidth="4xl" @close="closeDetail">
        <div class="p-6">
            <div class="flex items-center justify-between mb-5 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Daftar Siswa & Absensi</h3>
                    <p class="text-sm text-slate-500 mt-0.5" v-if="selectedKelas">
                        Kelas: <span class="font-semibold">{{ selectedKelas.nama }}</span>
                    </p>
                </div>
            </div>

            <div v-if="selectedKelas && selectedKelas.siswas_list && selectedKelas.siswas_list.length" class="max-h-[60vh] overflow-y-auto custom-scrollbar border border-slate-200 rounded-2xl overflow-hidden">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-widest text-[10px]">
                        <tr>
                            <th class="px-5 py-4 border-b border-slate-200 w-10 text-center">No</th>
                            <th class="px-5 py-4 border-b border-slate-200">Nama Lengkap</th>
                            <th class="px-5 py-4 border-b border-slate-200">Panggilan</th>
                            <th class="px-4 py-4 border-b border-slate-200 text-center text-emerald-600">Hadir</th>
                            <th class="px-4 py-4 border-b border-slate-200 text-center text-amber-600">Sakit</th>
                            <th class="px-4 py-4 border-b border-slate-200 text-center text-blue-600">Izin</th>
                            <th class="px-4 py-4 border-b border-slate-200 text-center text-red-600">Alpha</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <tr v-for="(siswa, idx) in selectedKelas.siswas_list" :key="idx" class="hover:bg-slate-50 transition-colors">
                            <td class="px-5 py-3 text-center text-slate-400 font-semibold text-xs">{{ idx + 1 }}</td>
                            <td class="px-5 py-3">
                                <p class="font-bold text-slate-800 text-sm max-w-[200px] truncate" :title="siswa.nama_lengkap">{{ siswa.nama_lengkap }}</p>
                            </td>
                            <td class="px-5 py-3">
                                <span class="text-xs font-semibold text-slate-500">{{ siswa.nama_panggilan }}</span>
                            </td>
                            <td class="px-4 py-3 text-center text-emerald-600 font-bold text-xs bg-emerald-50/50">{{ siswa.total_hadir ?? 0 }}</td>
                            <td class="px-4 py-3 text-center text-amber-600 font-bold text-xs bg-amber-50/50">{{ siswa.total_sakit ?? 0 }}</td>
                            <td class="px-4 py-3 text-center text-blue-600 font-bold text-xs bg-blue-50/50">{{ siswa.total_izin ?? 0 }}</td>
                            <td class="px-4 py-3 text-center text-red-600 font-bold text-xs bg-red-50/50">{{ siswa.total_alpha ?? 0 }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-else-if="selectedKelas" class="py-12 flex flex-col items-center justify-center text-slate-400 bg-slate-50 rounded-2xl border border-slate-100">
                <p class="text-sm font-medium">Belum ada siswa di kelas ini</p>
            </div>

            <div class="mt-6 pt-5 border-t border-slate-100 flex justify-end">
                <button @click="closeDetail" class="bg-slate-800 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-700 transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </ModalDasar>
</template>
