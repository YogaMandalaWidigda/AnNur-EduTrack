<script setup>
import LayoutGuru from '@/Layouts/LayoutGuru.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { UsersIcon, ClipboardDocumentCheckIcon, CheckCircleIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({
            total_siswa: 0,
            presensi_hari_ini: 0,
            penilaian_selesai: 0,
            total_alpa_bulan_ini: 0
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
                     <div class="flex items-center gap-3 mb-6">
                        <div class="w-1.5 h-6 bg-emerald-500 rounded-full"></div>
                        <h3 class="font-bold text-slate-800 text-base uppercase tracking-wider">Statistik Kelas</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                            <div>
                                <p class="text-slate-400 text-[11px] font-bold uppercase tracking-widest mb-1">Anak Didik</p>
                                <h4 class="text-slate-800 font-bold text-2xl tracking-tight">{{ stats.total_siswa }}</h4>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600">
                                <UsersIcon class="w-6 h-6" />
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                            <div>
                                <p class="text-slate-400 text-[11px] font-bold uppercase tracking-widest mb-1">Presensi Hari Ini</p>
                                <h4 class="text-slate-800 font-bold text-2xl tracking-tight">{{ stats.presensi_hari_ini }}</h4>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600">
                                <ClipboardDocumentCheckIcon class="w-6 h-6" />
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                            <div>
                                <p class="text-slate-400 text-[11px] font-bold uppercase tracking-widest mb-1">Penilaian Selesai</p>
                                <h4 class="text-slate-800 font-bold text-2xl tracking-tight">{{ stats.penilaian_selesai }}</h4>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-orange-50 border border-orange-100 flex items-center justify-center text-orange-600">
                                <CheckCircleIcon class="w-6 h-6" />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <div class="lg:col-span-8">
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col h-full">
                            <div class="px-8 py-5 border-b border-slate-50 flex items-center justify-between bg-slate-50/20">
                                <h3 class="text-[11px] font-bold text-slate-800 uppercase tracking-widest">Daftar Anak Didik ({{ kelas?.nama || '-' }})</h3>
                                <Link v-if="kelas" :href="route('guru.kelas.show', kelas.id)" class="text-[10px] font-bold text-emerald-600 hover:text-emerald-700 uppercase tracking-widest">Detail &rarr;</Link>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-xs">
                                    <thead>
                                        <tr class="bg-slate-50/50 border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                            <th class="px-8 py-3">Nama Siswa</th>
                                            <th class="px-8 py-3">NIK</th>
                                            <th class="px-8 py-3 text-right">Gender</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-50">
                                        <tr v-for="siswa in (kelas?.siswas || []).slice(0, 5)" :key="siswa.id">
                                            <td class="px-8 py-4 font-bold text-slate-700 capitalize">{{ siswa.nama_lengkap }}</td>
                                            <td class="px-8 py-4 text-slate-400">{{ siswa.nomor_induk || '-' }}</td>
                                            <td class="px-8 py-4 text-right">
                                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border" :class="siswa.jenis_kelamin === 'Laki-laki' ? 'bg-indigo-50 text-indigo-600 border-indigo-100' : 'bg-pink-50 text-pink-600 border-pink-100'">
                                                    {{ siswa.jenis_kelamin === 'Laki-laki' ? 'L' : 'P' }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr v-if="!kelas?.siswas?.length">
                                            <td colspan="3" class="px-8 py-10 text-center text-slate-300 font-bold uppercase text-[10px]">Data tidak tersedia</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="lg:col-span-4 space-y-6">
                        <div class="bg-emerald-600 p-8 rounded-2xl shadow-sm text-white relative overflow-hidden h-full flex flex-col justify-between">
                            <div class="absolute -bottom-10 -right-10 opacity-10">
                                <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L1 21h22L12 2z"></path></svg>
                            </div>
                            <div class="relative z-10">
                                <h3 class="text-lg font-bold mb-2">Semangat Mengajar Hari Ini! 🌟</h3>
                                <p class="text-xs text-white/80 leading-relaxed font-medium">Jangan lupa untuk melakukan presensi setiap pagi dan menginput penilaian harian siswa.</p>
                                
                                <Link 
                                    v-if="kelas"
                                    :href="route('guru.presensi.index', { kelas_id: kelas.id })" 
                                    class="mt-6 inline-flex items-center gap-2 bg-white/20 hover:bg-white/30 backdrop-blur-sm px-4 py-2.5 rounded-xl border border-white/20 text-[10px] font-bold uppercase tracking-widest transition-all"
                                >
                                    Mulai Presensi
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                                </Link>
                            </div>
                            <div class="relative z-10 bg-white/10 p-4 rounded-xl border border-white/20 mt-8">
                                <p class="text-[9px] font-bold uppercase tracking-widest text-white/60 mb-1">Hari Ini</p>
                                <p class="text-xs font-bold">{{ dateNow }}</p>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
        </template>
    </LayoutGuru>
</template>


