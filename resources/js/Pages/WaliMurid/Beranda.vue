<script setup>
import LayoutWali from '@/Layouts/LayoutWali.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    anak: {
        type: Array,
        default: () => []
    }
});
</script>

<template>
    <Head title="Halaman Utama Wali Murid" />

    <LayoutWali>
        <template #title>Beranda Orang Tua</template>
        
        <div class="space-y-8">
            <!-- Daftar Anak -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div v-for="a in anak" :key="a.id" class="bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm hover:shadow-md transition-all group">
                    <div class="flex items-center gap-6 mb-6">
                        <div class="w-16 h-16 rounded-[1.5rem] bg-green-100 flex items-center justify-center font-extrabold text-green-600 text-xl group-hover:bg-green-500 group-hover:text-white transition-all">
                            {{ a.nama_lengkap.charAt(0) }}
                        </div>
                        <div>
                            <h3 class="text-xl font-extrabold text-gray-800">{{ a.nama_lengkap }}</h3>
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mt-1">
                                {{ a.kelas?.[0]?.nama || 'Belum Ada Kelas' }} • {{ a.kelas?.[0]?.tahun_ajaran?.nama || '-' }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="bg-gray-50 rounded-2xl p-4">
                            <p class="text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-1">Status Kehadiran</p>
                            <p class="text-sm font-extrabold text-green-600">Teratur</p>
                        </div>
                        <div class="bg-gray-50 rounded-2xl p-4">
                            <p class="text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-1">Perkembangan</p>
                            <p class="text-sm font-extrabold text-blue-600">Sangat Baik</p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <Link :href="route('wali-murid.anak.index')" class="flex-1 bg-green-500 hover:bg-green-600 text-white text-center font-extrabold py-3.5 rounded-2xl text-xs transition-all uppercase tracking-widest">
                            Detail Grafik
                        </Link>
                        <Link :href="route('wali-murid.laporan.index')" class="flex-1 border border-gray-200 hover:bg-gray-50 text-gray-600 text-center font-extrabold py-3.5 rounded-2xl text-xs transition-all uppercase tracking-widest">
                            Lihat Raport
                        </Link>
                    </div>
                </div>

                <div v-if="anak.length === 0" class="md:col-span-2 bg-gray-50 border-2 border-dashed border-gray-200 rounded-[2.5rem] p-16 text-center">
                    <p class="text-gray-400 font-extrabold uppercase tracking-widest">Data anak belum tertaut</p>
                    <p class="text-xs text-gray-400 mt-2">Silakan hubungi admin untuk menautkan data siswa dengan akun Anda.</p>
                </div>
            </div>
        </div>
    </LayoutWali>
</template>


