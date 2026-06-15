<script setup>
import LayoutGuru from '@/Layouts/LayoutGuru.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
const props = defineProps({
    stats: {
        type: Object,
        default: () => ({
            total_siswa: 0,
            presensi_hari_ini: 0,
            penilaian_selesai: 0,
            total_alpa_bulan_ini: 0,
            active_year: '-',
            kelas_nama: '-',
        })
    },
    kelas: {
        type: Object,
        default: null
    },
});

const page = usePage();
const user = page.props.auth?.user;

const dateNow = new Date().toLocaleDateString('id-ID', {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
    year: 'numeric'
});
</script>

<template>
    <Head title="Beranda Guru" />
    <LayoutGuru>
        <template #title>Beranda Dashboard</template>

        <div v-if="!stats" class="flex items-center justify-center min-h-[400px]">
             <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-emerald-500"></div>
        </div>

        <template v-else>
            <div class="space-y-8 pb-10">
                <div>
                    <div class="grid grid-cols-2 lg:grid-cols-3 2xl:grid-cols-5 gap-4">
                        <!-- Tahun Aktif -->
                        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Tahun Aktif</span>
                            </div>
                            <p class="text-xl font-extrabold text-slate-800 line-clamp-1" :title="stats.active_year">{{ stats.active_year }}</p>
                        </div>

                        <!-- Kelas Diajar -->
                        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Kelas Diajar</span>
                            </div>
                            <p class="text-xl font-extrabold text-slate-800 line-clamp-1" :title="stats.kelas_nama">{{ stats.kelas_nama }}</p>
                        </div>

                        <!-- Total Siswa -->
                        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Anak Didik</span>
                            </div>
                            <p class="text-2xl font-extrabold text-slate-800">{{ stats.total_siswa }}</p>
                        </div>

                        <!-- Presensi Hari Ini -->
                        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Presensi Hari Ini</span>
                            </div>
                            <p class="text-2xl font-extrabold text-slate-800">{{ stats.presensi_hari_ini }}</p>
                        </div>

                        <!-- Penilaian Selesai -->
                        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Penilaian Selesai</span>
                            </div>
                            <p class="text-2xl font-extrabold text-slate-800">{{ stats.penilaian_selesai }}</p>
                        </div>
                    </div>
                </div>

                <div class="max-h-[300px]">
                    <div class="lg:col-span-8">
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col h-full">
                            <div class="px-8 py-5 border-b border-slate-50 flex items-center justify-between bg-slate-50/20">
                                <h3 class="text-[11px] font-bold text-slate-800 uppercase tracking-widest">Daftar Anak Didik ({{ kelas?.nama || '-' }})</h3>
                                <Link v-if="kelas" :href="route('guru.kelas.show', kelas.id)" class="text-[10px] font-bold text-emerald-600 hover:text-emerald-700 uppercase tracking-widest">Detail &rarr;</Link>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-xs relative">
                                    <thead class="bg-white border-b border-slate-100">
                                        <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-widest bg-slate-50/50">
                                            <th class="px-8 py-3">Nama Siswa</th>
                                            <th class="px-8 py-3">Gender</th>
                                            <th class="px-8 py-3 text-center">Mingguan Ini</th>
                                            <th class="px-8 py-3 text-center">Bulanan Ini</th>
                                            <th class="px-8 py-3 text-center">Semester</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-50">
                                        <tr v-for="siswa in (kelas?.siswas?.slice(0, 5) || [])" :key="siswa.id">
                                            <td class="px-8 py-4 font-bold text-slate-700 capitalize">{{ siswa.nama_lengkap }}</td>
                                            <td class="px-8 py-4">
                                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border" :class="siswa.jenis_kelamin === 'Laki-laki' ? 'bg-indigo-50 text-indigo-600 border-indigo-100' : 'bg-pink-50 text-pink-600 border-pink-100'">
                                                    {{ siswa.jenis_kelamin === 'Laki-laki' ? 'L' : 'P' }}
                                                </span>
                                            </td>
                                            <td class="px-8 py-4 text-center">
                                                <span v-if="siswa.status_mingguan" class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg border border-emerald-100"> Selesai</span>
                                                <span v-else class="text-xs font-bold text-amber-500 bg-amber-50 px-2 py-1 rounded-lg border border-amber-100">Belum</span>
                                            </td>
                                            <td class="px-8 py-4 text-center">
                                                <span v-if="siswa.status_bulanan" class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg border border-emerald-100"> Selesai</span>
                                                <span v-else class="text-xs font-bold text-amber-500 bg-amber-50 px-2 py-1 rounded-lg border border-amber-100">Belum</span>
                                            </td>
                                            <td class="px-8 py-4 text-center">
                                                <span v-if="siswa.status_semester === 'published'" class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-lg border border-blue-100">Publik</span>
                                                <span v-else-if="siswa.status_semester === 'final'" class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg border border-emerald-100">Final</span>
                                                <span v-else-if="siswa.status_semester === 'draft'" class="text-xs font-bold text-slate-600 bg-slate-50 px-2 py-1 rounded-lg border border-slate-200">Draft</span>
                                                <span v-else class="text-xs font-bold text-amber-500 bg-amber-50 px-2 py-1 rounded-lg border border-amber-100">Belum</span>
                                            </td>
                                        </tr>
                                        <tr v-if="!kelas?.siswas?.length">
                                            <td colspan="5" class="px-8 py-10 text-center text-slate-300 font-bold uppercase text-[10px]">Data tidak tersedia</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </template>
    </LayoutGuru>
</template>


