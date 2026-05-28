<script setup>
import LayoutWali from '@/Layouts/LayoutWali.vue';
import { Head } from '@inertiajs/vue3';
import { PresentationChartLineIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    anak: Array
});

const hitungUmur = (tglLahir) => {
    if (!tglLahir) return '-';
    const birth = new Date(tglLahir);
    const now = new Date();
    const tahun = now.getFullYear() - birth.getFullYear();
    const bulan = now.getMonth() - birth.getMonth();
    const totalBulan = tahun * 12 + bulan;
    return `${Math.floor(totalBulan/12)} th ${totalBulan % 12} bln`;
};
</script>

<template>
    <Head title="Perkembangan Anak" />

    <LayoutWali>
        <template #title>Perkembangan Anak</template>
        
        <div class="space-y-8">
            <div v-for="a in anak" :key="a.id" class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-8 border-b border-gray-50 bg-gray-50/20 md:flex items-center justify-between gap-6">
                    <div class="flex items-center gap-6">
                        <div class="w-16 h-16 rounded-[1.5rem] bg-white border border-gray-100 flex items-center justify-center font-extrabold text-green-600 shadow-sm">
                            {{ a.nama_lengkap.charAt(0) }}
                        </div>
                        <div>
                            <h3 class="text-xl font-extrabold text-gray-800">{{ a.nama_lengkap }}</h3>
                            <p class="text-xs font-bold text-gray-400 mt-1 uppercase tracking-widest">{{ a.kelas?.[0]?.nama || 'Belum Ada Kelas' }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
                        <div class="p-6 rounded-[2rem] bg-green-50/50 border border-green-100">
                             <p class="text-[10px] font-extrabold text-green-600 uppercase tracking-widest mb-2">Terakhir Diukur</p>
                             <div class="flex gap-4">
                                 <div>
                                     <span class="text-[10px] text-gray-400 font-bold block">BB</span>
                                     <span class="text-lg font-extrabold text-gray-800">{{ a.bb || '-' }} kg</span>
                                 </div>
                                 <div class="w-px h-10 bg-green-200 opacity-50"></div>
                                 <div>
                                     <span class="text-[10px] text-gray-400 font-bold block">TB</span>
                                     <span class="text-lg font-extrabold text-gray-800">{{ a.tb || '-' }} cm</span>
                                 </div>
                             </div>
                        </div>
                        <div class="p-6 rounded-[2rem] bg-blue-50/50 border border-blue-100">
                            <p class="text-[10px] font-extrabold text-blue-600 uppercase tracking-widest mb-2">Usia Saat Ini</p>
                            <span class="text-lg font-extrabold text-gray-800">{{ hitungUmur(a.tanggal_lahir) }}</span>
                        </div>
                        <div class="p-6 rounded-[2rem] bg-amber-50/50 border border-amber-100">
                            <p class="text-[10px] font-extrabold text-amber-600 uppercase tracking-widest mb-2">Status Kehadiran</p>
                            <span class="text-lg font-extrabold text-gray-800">{{ a.total_alpha == 0 ? 'Sangat Baik' : 'Normal' }}</span>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-[2rem] p-8 text-center border-2 border-dashed border-gray-200">
                        <PresentationChartLineIcon class="w-12 h-12 text-gray-200 mx-auto mb-4" />
                        <p class="text-gray-400 font-extrabold uppercase tracking-widest text-xs">Visualisasi Grafik Sedang Disiapkan</p>
                        <p class="text-[10px] text-gray-400 mt-1 uppercase">Data sedang dikumpulkan untuk menyusun tren perkembangan anak</p>
                    </div>
                </div>
            </div>
            
            <div v-if="anak.length === 0" class="bg-white rounded-[2.5rem] p-16 text-center border border-gray-100 shadow-sm">
                <p class="text-gray-300 font-extrabold uppercase tracking-widest">Tidak ada data perkembangan ditemukan</p>
            </div>
        </div>
    </LayoutWali>
</template>


