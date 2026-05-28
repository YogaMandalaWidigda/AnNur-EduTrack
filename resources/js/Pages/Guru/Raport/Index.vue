<script setup>
import LayoutGuru from '@/Layouts/LayoutGuru.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { AcademicCapIcon, DocumentCheckIcon, ClockIcon, CheckBadgeIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    kelasList: Array, kelas: Object, kelasId: Number,
    tahunAjaran: Object, activeYear: Object, years: Array,
    siswas: Array, raportData: Object, filters: Object,
});

const selectedKelasId = ref(props.kelasId || props.kelasList[0]?.id);
const selectedYearId  = ref(props.tahunAjaran?.id || props.activeYear?.id);

const setFilter = () => {
    router.get(route('guru.raport.index'), {
        kelas_id: selectedKelasId.value,
        tahun_ajaran_id: selectedYearId.value,
    }, { preserveState: false });
};

const onKelasChange = () => setFilter();

const statusConfig = {
    draft:     { label: 'Draft', cls: 'bg-slate-100 text-slate-500 border-slate-200' },
    final:     { label: 'Final', cls: 'bg-amber-50 text-amber-600 border-amber-200' },
    published: { label: 'Dipublikasikan', cls: 'bg-emerald-50 text-emerald-600 border-emerald-200' },
};

const getStatus = (siswaId) => {
    const r = props.raportData?.[siswaId];
    if (!r) return { label: 'Belum Ada', cls: 'bg-slate-50 text-slate-400 border-slate-100' };
    return statusConfig[r.status] ?? statusConfig.draft;
};
</script>

<template>
    <Head title="Raport Siswa" />
    <LayoutGuru>
        <template #title>Raport Siswa</template>

        <!-- Filter Kelas -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-6">
            <div class="flex flex-col gap-4">
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Pilih Kelas</label>
                    <div class="flex flex-wrap gap-2">
                        <button v-for="k in kelasList" :key="k.id" @click="selectedKelasId = k.id; onKelasChange()"
                            :class="[Number(selectedKelasId) === k.id ? 'bg-emerald-600 text-white border-emerald-600 shadow-md' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50',
                                'font-bold px-5 py-2.5 rounded-xl text-[10px] uppercase tracking-widest border transition-all flex items-center gap-2']">
                            <AcademicCapIcon class="w-3.5 h-3.5" />{{ k.nama }}
                        </button>
                        <p v-if="!kelasList?.length" class="text-[11px] text-slate-400 italic py-2">Belum ada kelas.</p>
                    </div>
                </div>
                <!-- Tahun ajaran -->
                <div class="w-full md:w-56">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Tahun Ajaran</label>
                    <select v-model="selectedYearId" @change="setFilter"
                        class="w-full border-slate-200 rounded-xl px-4 py-2.5 text-sm font-bold text-slate-700 bg-slate-50 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                        <option v-for="y in years" :key="y.id" :value="y.id">{{ y.nama }}</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Tabel Daftar Siswa -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-8 py-5 border-b border-slate-50 bg-slate-50/20 flex items-center justify-between">
                <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Daftar Siswa & Status Raport</h3>
                <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full border border-indigo-100 uppercase tracking-widest">
                    {{ siswas?.length ?? 0 }} Siswa
                </span>
            </div>
            <div v-if="!siswas?.length" class="py-20 text-center text-slate-400 italic">
                Pilih kelas untuk melihat daftar siswa.
            </div>
            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100 text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                            <th class="px-8 py-4 w-12">No</th>
                            <th class="px-8 py-4">Nama Siswa</th>
                            <th class="px-8 py-4 text-center">Status Raport</th>
                            <th class="px-8 py-4 text-center">Presensi (H/S/I/A)</th>
                            <th class="px-8 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <tr v-for="(siswa, idx) in siswas" :key="siswa.id" class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-8 py-5 text-slate-400 font-bold text-xs">{{ idx + 1 }}</td>
                            <td class="px-8 py-5">
                                <div class="font-bold text-slate-700 capitalize">{{ siswa.nama_lengkap }}</div>
                                <div class="text-[10px] text-slate-400 uppercase tracking-wider">{{ siswa.nomor_induk || '-' }}</div>
                            </td>
                            <td class="px-8 py-5 text-center">
                                <span :class="[getStatus(siswa.id).cls, 'text-[9px] font-bold px-3 py-1.5 rounded-xl border uppercase tracking-widest']">
                                    {{ getStatus(siswa.id).label }}
                                </span>
                            </td>
                            <td class="px-8 py-5 text-center text-xs font-bold text-slate-600">
                                <span v-if="raportData?.[siswa.id]">
                                    {{ raportData[siswa.id].total_hadir }}/{{ raportData[siswa.id].total_sakit }}/{{ raportData[siswa.id].total_izin }}/{{ raportData[siswa.id].total_alpha }}
                                </span>
                                <span v-else class="text-slate-300">-</span>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <Link :href="route('guru.raport.show', siswa.id) + '?kelas_id=' + kelasId + '&tahun_ajaran_id=' + tahunAjaran?.id"
                                    class="bg-slate-800 hover:bg-slate-900 text-white font-bold text-[9px] px-5 py-2.5 rounded-xl transition-all uppercase tracking-widest">
                                    {{ raportData?.[siswa.id] ? 'Edit Raport' : 'Buat Raport' }}
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </LayoutGuru>
</template>
