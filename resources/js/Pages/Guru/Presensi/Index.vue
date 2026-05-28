<script setup>
import LayoutGuru from '@/Layouts/LayoutGuru.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { debounce } from 'lodash';
import { MagnifyingGlassIcon, CalendarDaysIcon, UsersIcon, AcademicCapIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    kelasList: Array,
    selectedKelas: Object,
    siswas: Array,
    presensiHariIni: Object, 
    tanggal: String,
    kelasId: Number,
    filters: Object,
});

const selectedKelasId = ref(props.kelasId || props.kelasList[0]?.id);
const selectedTanggal = ref(props.tanggal);
const search = ref(props.filters?.search || '');

const buildRows = () => {
    return (props.siswas || []).map(s => {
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

const onKelasChange = () => {
    router.get(route('guru.presensi.index'), {
        kelas_id: selectedKelasId.value,
        tanggal: selectedTanggal.value,
        search: '',
    }, { preserveState: false });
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

const selectedKelasObj = () => props.kelasList.find(k => k.id === Number(selectedKelasId.value));
</script>

<template>
    <Head title="Presensi Siswa" />
    <LayoutGuru>
        <template #title>Presensi Siswa</template>

        <!-- Filter Bar (Kelas, Tanggal, Cari) -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-6">
            <div class="flex flex-col gap-5">
                <!-- Row 1: Pilih Kelas -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Pilih Kelas</label>
                    <div class="flex flex-wrap gap-2">
                        <button v-for="k in kelasList" :key="k.id"
                            @click="selectedKelasId = k.id; onKelasChange()"
                            :class="[
                                Number(selectedKelasId) === k.id
                                    ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-500/20 border-emerald-600'
                                    : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50',
                                'font-bold px-5 py-2.5 rounded-xl text-[10px] uppercase tracking-widest border transition-all active:scale-95 flex items-center gap-2'
                            ]">
                            <AcademicCapIcon class="w-3.5 h-3.5" />
                            {{ k.nama }}
                        </button>
                        <div v-if="kelasList.length === 0" class="text-[11px] text-slate-400 italic py-2">
                            Anda belum ditugaskan ke kelas manapun.
                        </div>
                    </div>
                </div>

                <!-- Row 2: Tanggal + Cari -->
                <div class="flex flex-col md:flex-row items-end gap-4">
                    <!-- Cari Siswa -->
                    <div class="w-full flex-1">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Cari Nama Siswa</label>
                        <div class="relative group">
                            <input type="text" v-model="search" placeholder="Ketik nama siswa..."
                                class="w-full border-slate-200 rounded-xl pl-12 pr-4 py-3 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 bg-slate-50 transition-all placeholder:text-slate-300" />
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                                <MagnifyingGlassIcon class="w-4 h-4" />
                            </div>
                        </div>
                    </div>

                    <!-- Tanggal -->
                    <div class="w-full md:w-64">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Pilih Tanggal Presensi</label>
                        <div class="relative group">
                            <input type="date" v-model="selectedTanggal" @change="setFilter"
                                class="w-full border-slate-200 rounded-xl pl-11 pr-4 py-3 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 bg-slate-50 transition-all" />
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                                <CalendarDaysIcon class="w-4 h-4" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jika belum pilih kelas / tidak ada kelas -->
        <div v-if="kelasList.length === 0" class="bg-white rounded-2xl border border-slate-200 shadow-sm py-20 text-center">
            <UsersIcon class="w-16 h-16 mx-auto mb-4 text-slate-200" />
            <p class="text-slate-400 font-medium italic">Anda belum ditugaskan ke kelas manapun.</p>
        </div>

        <template v-else>
            <!-- Top Actions -->
            <div class="mb-4 flex items-center justify-between flex-wrap gap-4">
                <div>
                    <h2 class="text-base font-bold text-slate-800">
                        {{ selectedKelasObj()?.nama || 'Pilih Kelas' }}
                    </h2>
                    <p class="text-[11px] text-slate-400 font-bold uppercase tracking-widest leading-none">
                        {{ selectedTanggal }} • {{ rows.length }} Siswa Terdaftar
                    </p>
                </div>
                <div class="flex gap-2">
                    <button @click="hadir_all" type="button"
                        class="text-[10px] font-bold uppercase tracking-widest bg-emerald-50 text-emerald-600 px-5 py-2.5 rounded-xl border border-emerald-100 transition-colors hover:bg-emerald-100">
                        Set Semua Hadir
                    </button>
                    <button @click="submit" :disabled="saving || rows.length === 0"
                        class="text-[10px] font-bold uppercase tracking-widest bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white px-6 py-2.5 rounded-xl transition-all shadow-lg shadow-emerald-50 flex items-center gap-2">
                        <svg v-if="saving" class="animate-spin h-3 w-3 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        {{ saving ? 'Menyimpan...' : 'Simpan Presensi' }}
                    </button>
                </div>
            </div>

            <!-- Main Content -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="px-8 py-5 border-b border-slate-50 bg-slate-50/20">
                    <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Daftar Kehadiran Siswa</h3>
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
                                <th class="px-8 py-4">Catatan Harian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <tr v-for="(row, idx) in rows" :key="row.siswa_id" class="transition-colors hover:bg-slate-50/50">
                                <td class="px-8 py-5 text-slate-400 font-bold text-xs">{{ idx + 1 }}</td>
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
                                    <input v-model="row.keterangan" type="text" placeholder="Catatan opsional..."
                                        class="w-full border-slate-100 rounded-xl px-4 py-2 text-xs font-bold text-slate-600 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 bg-slate-50 placeholder:text-slate-300" />
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>
    </LayoutGuru>
</template>
