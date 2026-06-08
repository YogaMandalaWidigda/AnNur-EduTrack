<script setup>
import { CalendarDaysIcon } from '@heroicons/vue/24/outline';

defineProps({
    selectedAnak: { type: Object, required: true },
    selectedBulan: { type: String, required: true },
    hitungUmur: { type: Function, required: true },
});

defineEmits(['update:selectedBulan']);
</script>

<template>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="p-6 rounded-2xl bg-white border border-slate-100 shadow-sm flex items-center gap-4">
            <div>
                <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-0.5">Pengukuran Fisik</p>
                <span class="text-base font-extrabold text-slate-700">
                    BB: {{ selectedAnak.bb || '-' }} kg / TB: {{ selectedAnak.tb || '-' }} cm
                </span>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-white border border-slate-100 shadow-sm flex items-center gap-4">
            <div>
                <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-0.5">Usia Saat Ini</p>
                <span class="text-base font-extrabold text-slate-700">{{ hitungUmur(selectedAnak.tanggal_lahir) }}</span>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-white border border-slate-100 shadow-sm flex items-center gap-4">
            <div>
                <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-0.5">Status Kehadiran</p>
                <span class="text-base font-extrabold text-slate-700">
                    {{ selectedAnak.total_alpha == 0 ? 'Sangat Baik' : 'Normal' }}
                </span>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-white border border-slate-100 shadow-sm flex flex-col justify-center">
            <label class="block text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-2">Bulan Penilaian</label>
            <div class="relative w-full">
                <input type="month" :value="selectedBulan" @input="$emit('update:selectedBulan', $event.target.value)"
                    class="w-full border-slate-200 rounded-xl pl-11 pr-4 py-2.5 text-xs font-bold text-slate-700 bg-slate-50 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all" />
                <div class="absolute left-3 top-1/2 -translate-y-1/2 text-emerald-400">
                    <CalendarDaysIcon class="w-4 h-4" />
                </div>
            </div>
        </div>
    </div>
</template>
