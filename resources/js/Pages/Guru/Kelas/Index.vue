<script setup>
import LayoutGuru from '@/Layouts/LayoutGuru.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { MagnifyingGlassIcon } from '@heroicons/vue/24/outline';
import IdentityModal from '@/Components/IdentityModal.vue';

const props = defineProps({ kelas: Array });

const searchQuery = ref('');
const sortOrder = ref('asc');

const filteredKelas = computed(() => {
    return props.kelas.map(k => {
        let siswas = k.siswas || [];
        
        // Filter
        if (searchQuery.value) {
            const q = searchQuery.value.toLowerCase();
            siswas = siswas.filter(s => 
                (s.nama_lengkap && s.nama_lengkap.toLowerCase().includes(q)) || 
                (s.nomor_induk && s.nomor_induk.toLowerCase().includes(q))
            );
        }
        
        // Sort
        siswas = [...siswas].sort((a, b) => {
            const nameA = a.nama_lengkap ? a.nama_lengkap.toLowerCase() : '';
            const nameB = b.nama_lengkap ? b.nama_lengkap.toLowerCase() : '';
            if (nameA < nameB) return sortOrder.value === 'asc' ? -1 : 1;
            if (nameA > nameB) return sortOrder.value === 'asc' ? 1 : -1;
            return 0;
        });
        
        return {
            ...k,
            siswas
        };
    });
});

const selectedSiswa = ref(null);
const isModalOpen = ref(false);

const openDetail = (siswa) => {
    selectedSiswa.value = siswa;
    isModalOpen.value = true;
};

const closeModalDasar = () => {
    isModalOpen.value = false;
    selectedSiswa.value = null;
};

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
    <Head title="Kelas Saya" />
    <LayoutGuru>
        <template #title>Kelas Saya</template>

        <div class="mb-6 flex flex-col md:flex-row gap-4">
            <div class="relative w-full flex-1">
                <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" />
                <input 
                    v-model="searchQuery"
                    type="text" 
                    placeholder="Cari Nama Siswa atau Nomor Induk" 
                    class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400"
                >
            </div>
            
            <div class="w-full md:w-48">
                <select 
                    v-model="sortOrder"
                    class="w-full md:w-48 py-2.5 px-4 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all text-slate-600 cursor-pointer"
                >
                    <option value="asc">Urutkan: A - Z</option>
                    <option value="desc">Urutkan: Z - A</option>
                </select>
            </div>
        </div>

        <div v-for="k in filteredKelas" :key="k.id" class="mb-10">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="px-8 py-5 border-b border-slate-50 bg-slate-50/20 flex items-center justify-between">
                    <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Daftar Lengkap Anak Didik</h3>
                    <div class="flex flex-wrap gap-3">
                    <Link :href="route('guru.presensi.index', { kelas_id: k.id })"
                        class="bg-emerald-600 hover:bg-emerald-700 transition-colors text-white font-bold px-6 py-2.5 rounded-xl text-[10px] uppercase tracking-widest shadow-sm flex items-center gap-2">
                        Lakukan Presensi
                    </Link>
                    <Link :href="route('guru.penilaian.index', { kelas_id: k.id })"
                        class="bg-slate-800 hover:bg-slate-900 transition-colors text-white font-bold px-6 py-2.5 rounded-xl text-[10px] uppercase tracking-widest shadow-sm flex items-center gap-2">
                        Input Nilai
                    </Link>
                </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100 text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                                <th class="px-8 py-4 w-16">No</th>
                                <th class="px-8 py-4">Identitas Siswa</th>
                                <th class="px-8 py-4">Nomor Induk</th>
                                <th class="px-8 py-4">NIS</th>
                                <th class="px-8 py-4">Orang Tua / Wali</th>
                                <th class="px-8 py-4">No. HP</th>
                                <th class="px-8 py-4">Gender</th>
                                <th class="px-8 py-4">Keterangan Usia</th>
                                <th class="px-8 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <tr v-for="(siswa, idx) in k.siswas" :key="siswa.id" class="transition-colors hover:bg-slate-50/50">
                                <td class="px-8 py-5 text-slate-400 font-bold text-xs">{{ idx + 1 }}</td>
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-3">
                                       <div>
                                           <div class="font-bold text-slate-700 text-sm capitalize">{{ siswa.nama_lengkap }}</div>
                                           <div v-if="siswa.nama_panggilan" class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Panggilan: {{ siswa.nama_panggilan }}</div>
                                       </div>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    <span class="text-[10px] font-bold text-slate-600 bg-slate-50 px-2 py-1 rounded border border-slate-100">{{ siswa.nomor_induk || '-' }}</span>
                                </td>
                                <td class="px-8 py-5">
                                    <span class="text-xs font-medium text-slate-500">{{ siswa.nisn || '-' }}</span>
                                </td>
                                <td class="px-8 py-5">
                                    <span class="text-xs font-medium text-slate-600">{{ siswa.wali_murid?.name || '-' }}</span>
                                </td>
                                <td class="px-8 py-5">
                                    <span class="text-xs font-medium text-slate-500">{{ siswa.no_hp || siswa.wali_murid?.no_hp || '-' }}</span>
                                </td>
                                <td class="px-8 py-5">
                                    <span :class="siswa.jenis_kelamin === 'Laki-laki' ? 'bg-indigo-50 text-indigo-700' : 'bg-pink-50 text-pink-700'"
                                        class="text-[10px] font-bold uppercase tracking-widest px-3 py-1.5 rounded-xl">
                                        {{ siswa.jenis_kelamin == 'Laki-laki' ? 'L' : 'P' }}
                                    </span>
                                </td>
                                <td class="px-8 py-5">
                                    <span class="text-xs font-bold text-slate-500">{{ hitungUmur(siswa.tanggal_lahir) }}</span>
                                </td>
                                <td class="px-8 py-5 text-right">
                                    <button @click="openDetail(siswa)" class="text-[10px] font-bold text-emerald-600 hover:text-emerald-700 uppercase tracking-widest">
                                        Detail Data
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="!k.siswas?.length">
                                <td colspan="9" class="px-8 py-16 text-center text-slate-400 italic font-medium">
                                    Belum ada siswa terdaftar di kelompok belajar ini.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div v-if="kelas.length === 0" class="bg-white rounded-2xl border border-slate-200 shadow-sm py-20 text-center">
            <p class="text-slate-400 font-medium italic">Anda belum ditugaskan ke kelas manapun.</p>
        </div>

        <IdentityModal
            :show="isModalOpen"
            :anak="selectedSiswa"
            @close="closeModalDasar"
        />
    </LayoutGuru>
</template>


