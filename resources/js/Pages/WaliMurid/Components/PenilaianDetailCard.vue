<script setup>
import { ChatBubbleLeftRightIcon, DocumentCheckIcon, PhotoIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    penilaian: {
        type: Object,
        default: null
    },
    title: {
        type: String,
        default: 'Detail Penilaian'
    },
    subtitle: {
        type: String,
        default: ''
    },
    curriculumItems: {
        type: Object,
        default: () => ({})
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

const getNilai = (p, elemen, tujuan) => {
    return p.data_nilai?.[elemen]?.[tujuan] ?? null;
};
</script>

<template>
    <div class="space-y-6">
        <div class="flex items-center gap-2 mb-2">
            <DocumentCheckIcon class="w-5 h-5 text-indigo-600" />
            <h3 class="font-bold text-slate-700 text-sm">{{ title }} <span v-if="subtitle">({{ subtitle }})</span></h3>
        </div>

        <div v-if="!penilaian" class="bg-white rounded-3xl border border-slate-200 shadow-sm py-20 text-center">
            <DocumentCheckIcon class="w-14 h-14 mx-auto mb-4 text-slate-200" />
            <p class="font-bold text-slate-400 uppercase tracking-widest text-xs">Belum ada catatan penilaian</p>
        </div>

        <div v-else class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden p-6 space-y-6">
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
                                <div v-if="getNilai(penilaian, elemen, item.tujuan) != null || penilaian.narasi_per_tujuan?.[item.id]" class="py-3.5 first:pt-0 last:pb-0">
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="space-y-1 flex-1">
                                            <p class="text-xs font-bold text-slate-700 leading-relaxed">{{ item.tujuan }}</p>
                                            
                                            <!-- Narasi Detail -->
                                            <p v-if="penilaian.narasi_per_tujuan?.[item.id] || penilaian.narasi_detail?.[item.id]?.narasi" class="text-slate-500 text-[11px] pl-3 border-l-2 border-slate-200 mt-1.5 italic font-medium leading-relaxed">
                                                "{{ penilaian.narasi_per_tujuan?.[item.id] || penilaian.narasi_detail?.[item.id]?.narasi }}"
                                            </p>
                                        </div>
                                        <div v-if="getNilai(penilaian, elemen, item.tujuan) != null" class="shrink-0 flex items-center gap-1.5">
                                            <span :class="[skalaColors[getNilai(penilaian, elemen, item.tujuan)]?.bg, skalaColors[getNilai(penilaian, elemen, item.tujuan)]?.text, skalaColors[getNilai(penilaian, elemen, item.tujuan)]?.border, 'text-[10px] font-black px-2.5 py-1 rounded-lg border uppercase tracking-wider']">
                                                {{ skalaLabel[getNilai(penilaian, elemen, item.tujuan)] }}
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
                <div v-if="penilaian.catatan || penilaian.catatan_guru" class="bg-slate-50 rounded-2xl px-5 py-4 border border-slate-100 flex flex-col justify-center">
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1.5">Catatan Guru</p>
                    <p class="text-[11px] font-medium text-slate-600 leading-relaxed">{{ penilaian.catatan || penilaian.catatan_guru }}</p>
                </div>

                <!-- Foto dokumentasi -->
                <div v-if="penilaian.fotos?.length" class="space-y-3">
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest flex items-center gap-1">
                        <PhotoIcon class="w-4 h-4 text-slate-400" />
                        Foto Kegiatan
                    </p>
                    <div class="grid grid-cols-3 gap-3">
                        <div v-for="(f, i) in penilaian.fotos" :key="i" class="aspect-square rounded-2xl overflow-hidden border border-slate-150 shadow-sm relative group cursor-pointer">
                            <img :src="'/storage/' + f" class="w-full h-full object-cover transition-all group-hover:scale-105" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
