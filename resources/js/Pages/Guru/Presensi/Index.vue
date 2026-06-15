<script setup>
import LayoutGuru from '@/Layouts/LayoutGuru.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { debounce } from 'lodash';
import { MagnifyingGlassIcon, CalendarDaysIcon, UsersIcon } from '@heroicons/vue/24/outline';
import Paginasi from '@/Components/Paginasi.vue';

const props = defineProps({
    kelasList: Array,
    selectedKelas: Object,
    siswas: Object,
    presensiHariIni: Object, 
    tanggal: String,
    kelasId: Number,
    filters: Object,
});

const selectedKelasId = ref(props.kelasId || props.kelasList[0]?.id);
const selectedTanggal = ref(props.tanggal);
const search = ref(props.filters?.search || '');

const buildRows = () => {
    return (props.siswas?.data || []).map(s => {
        const existing = props.presensiHariIni?.[s.id];
        return {
            siswa_id: s.id,
            nama: s.nama_lengkap,
            status: existing?.status ?? 'Alpha',
            keterangan: existing?.keterangan ?? '',
        };
    });
};

const rows = ref(buildRows());

watch(() => props.siswas, () => {
    rows.value = buildRows();
});

watch(search, debounce(() => {
    setFilter();
}, 500));

const statusColors = {
    Hadir: 'bg-emerald-600 text-white',
    Sakit: 'bg-orange-500 text-white',
    Izin:  'bg-indigo-600 text-white',
    Alpha: 'bg-rose-600 text-white',
};
const statusOptions = ['Hadir', 'Sakit', 'Izin', 'Alpha'];

const setFilter = () => {
    router.get(route('guru.presensi.index'), {
        kelas_id: selectedKelasId.value,
        tanggal: selectedTanggal.value,
        search: search.value,
    }, { preserveState: true, replace: true });
};


const form = useForm({ kelas_id: null, tanggal: null, presensi: [] });
const saving = ref(false);

const submit = () => {
    saving.value = true;
    form.kelas_id = selectedKelasId.value;
    form.tanggal = selectedTanggal.value;
    form.presensi = rows.value.map(r => ({
        siswa_id: r.siswa_id,
        status: r.status,
        keterangan: r.keterangan,
    }));
    form.post(route('guru.presensi.store'), {
        onFinish: () => { saving.value = false; },
    });
};

const hadir_all = () => rows.value.forEach(r => r.status = 'Hadir');
const alpha_all = () => rows.value.forEach(r => r.status = 'Alpha');

</script>

<template>
    <Head title="Presensi Siswa" />
    <LayoutGuru>
        <template #title>Presensi Siswa</template>

        <div class="mb-6 flex flex-col md:flex-row gap-4">
            <!-- Cari Siswa -->
            <div class="relative group w-full flex-1">
                <input type="text" v-model="search" placeholder="Cari Nama Siswa"
                class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400"/>
                <div class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                    <MagnifyingGlassIcon class="w-4 h-4" />
                </div>
            </div>

            <!-- Tanggal -->
            <div class="relative group w-full md:w-48">
                <input type="date" v-model="selectedTanggal" @change="setFilter"
                  class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400" />
                <div class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                    <CalendarDaysIcon class="w-4 h-4" />
                </div>
            </div>
        </div>

        <div v-if="kelasList.length === 0" class="bg-white rounded-2xl border border-slate-200 shadow-sm py-20 text-center">
            <p class="text-slate-400 font-medium italic">Anda belum ditugaskan ke kelas manapun.</p>
        </div>

        <div v-else>

            <!-- Main Content -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="px-8 py-5 border-b border-slate-50 bg-slate-50/20 flex items-center justify-between">
                    <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Daftar Kehadiran Siswa</h3>
                    <div class="flex gap-2">
                        <button @click="hadir_all" type="button"
                            class="text-[10px] font-bold uppercase tracking-widest bg-emerald-50 text-emerald-600 px-4 py-2 rounded-xl border border-emerald-100 transition-colors hover:bg-emerald-100">
                            Set Semua Hadir
                        </button>
                        <button @click="submit" :disabled="saving || rows.length === 0"
                            class="text-[10px] font-bold uppercase tracking-widest bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white px-5 py-2 rounded-xl transition-all shadow-sm flex items-center gap-2">
                            <svg v-if="saving" class="animate-spin h-3 w-3 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            {{ saving ? 'Menyimpan...' : 'Simpan Presensi' }}
                        </button>
                    </div>
                </div>

                <div v-if="rows.length === 0" class="text-center py-24 text-slate-400 border-dashed bg-slate-50/30">
                    <UsersIcon class="w-16 h-16 mx-auto mb-4 text-slate-200" />
                    <p class="font-bold text-slate-300 uppercase tracking-widest text-xs">Tidak ada data siswa ditemukan</p>
                    <p class="text-slate-300 text-xs mt-2">Pastikan siswa sudah didaftarkan ke kelas ini oleh admin</p>
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100 text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                                <th class="px-8 py-4 w-16">No</th>
                                <th class="px-8 py-4">Nama Siswa</th>
                                <th class="px-8 py-4 text-center">Status Kehadiran</th>
                                <th class="px-8 py-4">Catatan Harian (Opsional)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <tr v-for="(row, idx) in rows" :key="row.siswa_id" class="transition-colors hover:bg-slate-50/50">
                                <td class="px-8 py-5 text-slate-400 font-bold text-xs">{{ ((siswas.current_page - 1) * siswas.per_page) + idx + 1 }}</td>
                                <td class="px-8 py-5">
                                    <div class="font-bold text-slate-700 text-sm capitalize">{{ row.nama }}</div>
                                </td>
                                <td class="px-8 py-5">
                                    <div class="flex gap-1.5 justify-center">
                                        <button v-for="s in statusOptions" :key="s" type="button"
                                            @click="row.status = s"
                                            :class="[
                                                row.status === s 
                                                ? statusColors[s] + ' shadow-sm' 
                                                : 'bg-slate-100 text-slate-400', 
                                                'font-bold text-[9px] uppercase tracking-widest px-3 py-2 rounded-xl transition-all duration-200 min-w-[65px]'
                                            ]">
                                            {{ s }}
                                        </button>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    <input v-model="row.keterangan" type="text" placeholder="Masukkan Catatan Harian Anak"
                                        class="w-full border-slate-100 rounded-xl px-4 py-2 text-xs font-bold text-slate-600 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 bg-slate-50 placeholder:text-slate-300" />
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <Paginasi class="px-6 py-4 border-t border-slate-100 bg-slate-50/50" :links="siswas?.links || []" />
            </div>
        </div>
    </LayoutGuru>
</template>
