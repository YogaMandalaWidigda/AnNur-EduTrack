<script setup>
import LayoutWali from '@/Layouts/LayoutWali.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { CalendarDaysIcon, AcademicCapIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    anakList: Array, selectedAnak: Object, kelas: Object,
    penilaianMingguan: Array, curriculumItems: Object,
    activeYear: Object, filters: Object, bulan: String,
});

const selectedAnakId = ref(props.selectedAnak?.id || props.anakList[0]?.id);
const selectedBulan  = ref(props.bulan || new Date().toISOString().slice(0, 7));

const setFilter = () => {
    router.get(route('wali-murid.penilaian.index'), {
        anak_id: selectedAnakId.value,
        bulan: selectedBulan.value,
    }, { preserveState: false });
};

const skalaLabel = { 1: 'BB', 2: 'MB', 3: 'BSH', 4: 'BSB', 5: '★ Menonjol' };
const skalaDesc  = {
    1: 'Belum Berkembang',
    2: 'Mulai Berkembang',
    3: 'Berkembang Sesuai Harapan',
    4: 'Berkembang Sangat Baik',
    5: 'Sangat Menonjol',
};
const skalaColors = {
    1: { bg: 'bg-rose-50', text: 'text-rose-700', border: 'border-rose-200', badge: 'bg-rose-600' },
    2: { bg: 'bg-orange-50', text: 'text-orange-700', border: 'border-orange-200', badge: 'bg-orange-500' },
    3: { bg: 'bg-amber-50', text: 'text-amber-700', border: 'border-amber-200', badge: 'bg-amber-500' },
    4: { bg: 'bg-indigo-50', text: 'text-indigo-700', border: 'border-indigo-200', badge: 'bg-indigo-600' },
    5: { bg: 'bg-emerald-50', text: 'text-emerald-700', border: 'border-emerald-200', badge: 'bg-emerald-600' },
};

const getNilai = (penilaian, elemenNama, tujuanDeskripsi) => {
    return penilaian.data_nilai?.[elemenNama]?.[tujuanDeskripsi] ?? null;
};

const formatTanggal = (t) => {
    if (!t) return '-';
    return new Date(t).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
};

const namaBulan = computed(() => {
    const d = new Date(selectedBulan.value + '-01');
    return d.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
});
</script>

<template>
    <Head title="Penilaian Perkembangan Anak" />
    <LayoutWali>
        <template #title>Penilaian Perkembangan</template>

        <!-- Filter Anak & Bulan -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-6">
            <div class="flex flex-col md:flex-row gap-4">
                <!-- Pilih Anak -->
                <div class="flex-1" v-if="anakList?.length > 1">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Nama Anak</label>
                    <select v-model="selectedAnakId" @change="setFilter"
                        class="w-full border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 bg-slate-50 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                        <option v-for="a in anakList" :key="a.id" :value="a.id">{{ a.nama_lengkap }}</option>
                    </select>
                </div>
                <!-- Pilih Bulan -->
                <div class="w-full md:w-48">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Pilih Bulan</label>
                    <div class="relative group">
                        <input type="month" v-model="selectedBulan" @change="setFilter"
                            class="w-full border-slate-200 rounded-xl pl-11 pr-4 py-3 text-sm font-bold text-slate-700 bg-slate-50 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all" />
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <CalendarDaysIcon class="w-4 h-4" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info anak -->
        <div v-if="selectedAnak" class="bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-2xl p-6 mb-6 text-white shadow-lg shadow-emerald-200">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center">
                    <AcademicCapIcon class="w-6 h-6 text-white" />
                </div>
                <div>
                    <h2 class="text-lg font-black capitalize">{{ selectedAnak.nama_lengkap }}</h2>
                    <p class="text-emerald-100 text-[11px] font-bold uppercase tracking-widest">
                        {{ kelas?.nama ?? 'Belum ada kelas' }} • {{ namaBulan }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Tidak ada data -->
        <div v-if="!penilaianMingguan?.length" class="bg-white rounded-2xl border border-slate-200 shadow-sm py-20 text-center">
            <CalendarDaysIcon class="w-14 h-14 mx-auto mb-4 text-slate-200" />
            <p class="font-bold text-slate-400 uppercase tracking-widest text-xs">Belum ada penilaian untuk bulan ini</p>
            <p class="text-slate-300 text-xs mt-2">Coba pilih bulan lain untuk melihat penilaian.</p>
        </div>

        <!-- Kartu penilaian per minggu -->
        <div v-else class="space-y-6">
            <div v-for="p in penilaianMingguan" :key="p.id"
                class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <!-- Header minggu -->
                <div class="px-8 py-4 border-b border-slate-50 bg-slate-50/30 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-700 text-sm">
                            Minggu {{ formatTanggal(p.tanggal) }} – {{ formatTanggal(p.tanggal_akhir) }}
                        </h3>
                    </div>
                    <span class="bg-indigo-50 text-indigo-600 text-[9px] font-bold px-3 py-1.5 rounded-xl border border-indigo-100 uppercase tracking-widest">Mingguan</span>
                </div>

                <!-- Penilaian per elemen -->
                <div class="p-6 space-y-6">
                    <div v-for="(tujuans, elemen) in curriculumItems" :key="elemen" class="space-y-3">
                        <div class="flex items-center gap-2">
                            <div class="w-1 h-4 bg-indigo-500 rounded-full"></div>
                            <h4 class="text-[10px] font-bold text-slate-600 uppercase tracking-wider">{{ elemen }}</h4>
                        </div>
                        <div class="space-y-3">
                            <div v-for="item in tujuans" :key="item.id" class="rounded-xl border border-slate-100 overflow-hidden">
                                <div v-if="getNilai(p, elemen, item.tujuan) != null">
                                    <!-- Nilai badge -->
                                    <div :class="[skalaColors[getNilai(p, elemen, item.tujuan)]?.bg, skalaColors[getNilai(p, elemen, item.tujuan)]?.border, 'border-b px-5 py-3 flex items-center justify-between']">
                                        <p class="text-[12px] font-bold text-slate-700 flex-1">{{ item.tujuan }}</p>
                                        <div class="flex items-center gap-2 shrink-0">
                                            <span :class="[skalaColors[getNilai(p, elemen, item.tujuan)]?.badge, 'text-white text-[9px] font-bold px-2.5 py-1 rounded-lg']">
                                                {{ skalaLabel[getNilai(p, elemen, item.tujuan)] }}
                                            </span>
                                            <span :class="[skalaColors[getNilai(p, elemen, item.tujuan)]?.text, 'text-[9px] font-bold uppercase tracking-widest hidden md:block']">
                                                {{ skalaDesc[getNilai(p, elemen, item.tujuan)] }}
                                            </span>
                                        </div>
                                    </div>
                                    <!-- Narasi -->
                                    <div v-if="p.narasi_detail?.[item.id]?.narasi"
                                        :class="[skalaColors[getNilai(p, elemen, item.tujuan)]?.bg, 'px-5 py-3']">
                                        <p :class="[skalaColors[getNilai(p, elemen, item.tujuan)]?.text, 'text-[11px] font-medium leading-relaxed']">
                                            {{ p.narasi_detail[item.id].narasi }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Catatan guru -->
                    <div v-if="p.catatan" class="bg-slate-50 rounded-xl px-5 py-4 border border-slate-100">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Catatan Guru</p>
                        <p class="text-[12px] font-medium text-slate-600 leading-relaxed">{{ p.catatan }}</p>
                    </div>

                    <!-- Foto dokumentasi -->
                    <div v-if="p.fotos?.length" class="space-y-2">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Foto Kegiatan</p>
                        <div class="grid grid-cols-3 md:grid-cols-5 gap-3">
                            <div v-for="(f, i) in p.fotos" :key="i" class="aspect-square rounded-xl overflow-hidden border border-slate-100">
                                <img :src="'/storage/' + f" class="w-full h-full object-cover" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </LayoutWali>
</template>
