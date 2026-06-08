<script setup>
import { ref } from 'vue';
import { CalendarDaysIcon, PhotoIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    penilaianMingguan: {
        type: Array,
        default: () => []
    },
    namaBulan: {
        type: String,
        default: ''
    },
    curriculumItems: {
        type: Object,
        default: () => ({})
    },
    formatTanggal: {
        type: Function,
        required: true
    },
    getNilai: {
        type: Function,
        required: true
    },
    skalaColors: {
        type: Object,
        required: true
    },
    skalaLabel: {
        type: Object,
        required: true
    }
});

const activeWeekId = ref(props.penilaianMingguan?.[0]?.id || null);

const toggleWeek = (id) => {
    activeWeekId.value = activeWeekId.value === id ? null : id;
};
</script>

<template>
    <div class="space-y-6">
        <div class="flex items-center gap-2 mb-2">
            <h3 class="font-bold text-slate-700 text-sm uppercase">Rincian Penilaian Mingguan (Bulan {{ namaBulan }})</h3>
        </div>

        <div v-if="!penilaianMingguan?.length" class="bg-white rounded-3xl border border-slate-200 shadow-sm py-20 text-center">
            <p class="font-bold text-slate-400 uppercase tracking-widest text-xs">Belum ada catatan penilaian untuk bulan ini</p>
            <p class="text-slate-300 text-xs mt-2">Coba pilih bulan lain pada filter di atas.</p>
        </div>

        <div v-else class="space-y-4">
            <div v-for="(p, index) in penilaianMingguan" :key="p.id"
                class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden transition-all duration-300 hover:shadow-md">
                
                <!-- Header minggu (Toggle Button) -->
                <button @click="toggleWeek(p.id)"
                    class="w-full text-left px-6 py-4 border-b border-slate-50 bg-slate-50/30 hover:bg-slate-50/80 transition-all flex items-center justify-between focus:outline-none">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                            <CalendarDaysIcon class="w-5 h-5" />
                        </div>
                        <div>
                            <h3 class="font-extrabold text-slate-800 text-xs uppercase tracking-wider">
                                Minggu {{ index + 1 }}: {{ formatTanggal(p.tanggal) }} – {{ formatTanggal(p.tanggal_akhir) }}
                            </h3>
                            <p class="text-[10px] text-slate-400 font-bold mt-0.5">
                                Klik untuk melihat rincian penilaian dan catatan perkembangan
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="bg-indigo-50 text-indigo-600 text-[9px] font-bold px-2.5 py-1 rounded-lg border border-indigo-100 uppercase tracking-widest">Mingguan</span>
                        <svg :class="['w-4 h-4 text-slate-400 transition-transform duration-300', activeWeekId === p.id ? 'rotate-180' : '']" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </button>

                <!-- Konten Penilaian (Hanya tampil jika activeWeekId === p.id) -->
                <div v-show="activeWeekId === p.id" class="p-6 space-y-6 bg-white border-t border-slate-50 transition-all">
                    
                    <!-- Grid Kolom Penilaian Elemen -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div v-for="(tujuans, elemen) in curriculumItems" :key="elemen" 
                            class="bg-slate-50/50 rounded-2xl p-5 border border-slate-100 space-y-3.5 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-2 border-b border-slate-200/60 pb-2 mb-3">
                                    <div class="w-1.5 h-4 bg-emerald-500 rounded-full"></div>
                                    <h4 class="text-xs font-black text-slate-700 uppercase tracking-wider">{{ elemen }}</h4>
                                </div>
                                
                                <div class="divide-y divide-slate-100">
                                    <template v-for="item in tujuans" :key="item.id">
                                        <div v-if="getNilai(p, elemen, item.tujuan) != null" class="py-3.5 first:pt-0 last:pb-0">
                                            <div class="flex items-start justify-between gap-4">
                                                <div class="space-y-1 flex-1">
                                                    <p class="text-xs font-bold text-slate-700 leading-relaxed">{{ item.tujuan }}</p>
                                                    
                                                    <!-- Narasi Detail (jika ada) -->
                                                    <p v-if="p.narasi_detail?.[item.id]?.narasi" class="text-slate-500 text-[11px] pl-3 border-l-2 border-slate-200 mt-1.5 italic font-medium leading-relaxed">
                                                        "{{ p.narasi_detail[item.id].narasi }}"
                                                    </p>
                                                </div>
                                                <div class="shrink-0 flex items-center gap-1.5">
                                                    <span :class="[skalaColors[getNilai(p, elemen, item.tujuan)]?.bg, skalaColors[getNilai(p, elemen, item.tujuan)]?.text, skalaColors[getNilai(p, elemen, item.tujuan)]?.border, 'text-[10px] font-black px-2.5 py-1 rounded-lg border uppercase tracking-wider']">
                                                        {{ skalaLabel[getNilai(p, elemen, item.tujuan)] }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Baris Catatan & Foto (Grid agar compact) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-slate-100">
                        <!-- Catatan guru -->
                        <div v-if="p.catatan" class="bg-slate-50 rounded-2xl px-5 py-4 border border-slate-100 flex flex-col justify-center">
                            <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1.5">Catatan Guru</p>
                            <p class="text-[11px] font-medium text-slate-600 leading-relaxed">{{ p.catatan }}</p>
                        </div>

                        <!-- Foto dokumentasi -->
                        <div v-if="p.fotos?.length" class="space-y-3">
                            <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest flex items-center gap-1">
                                <PhotoIcon class="w-4 h-4 text-slate-400" />
                                Foto Kegiatan
                            </p>
                            <div class="grid grid-cols-3 gap-3">
                                <div v-for="(f, i) in p.fotos" :key="i" class="aspect-square rounded-2xl overflow-hidden border border-slate-150 shadow-sm relative group cursor-pointer">
                                    <img :src="'/storage/' + f" class="w-full h-full object-cover transition-all group-hover:scale-105" />
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</template>
