<script setup>
import LayoutGuru from '@/Layouts/LayoutGuru.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import Breadcrumb from '@/Components/Breadcrumb.vue';
import { EyeIcon } from '@heroicons/vue/24/outline';
import IdentityModal from '@/Components/IdentityModal.vue';

const props = defineProps({
    kelas: Object,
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
</script>

<template>
    <Head :title="'Kelas ' + kelas.nama" />
    <LayoutGuru>
        <template #title>Data Kelas</template>

        <Breadcrumb :items="[
            { label: 'Kelas Saya', href: route('guru.kelas.index') },
            { label: 'Kelas ' + kelas.nama + ' – ' + (kelas.tahun_ajaran?.nama ?? '') }
        ]" />

        <div class="flex justify-end gap-3 mb-4">
            <Link :href="route('guru.presensi.index', { kelas_id: kelas.id })"
                class="bg-emerald-600 text-white font-bold px-6 py-2.5 rounded-xl text-[10px] uppercase tracking-widest shadow-sm flex items-center gap-2">
                Lakukan Presensi
            </Link>
            <Link :href="route('guru.penilaian.index', { kelas_id: kelas.id })"
                class="bg-slate-800 text-white font-bold px-6 py-2.5 rounded-xl text-[10px] uppercase tracking-widest shadow-sm flex items-center gap-2">
                Input Nilai
            </Link>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
            <div class="px-8 py-5 border-b border-slate-50 bg-slate-50/20 flex items-center justify-between">
                <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Daftar Lengkap Anak Didik</h3>
                <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full border border-indigo-100 uppercase tracking-widest">{{ kelas.siswas?.length ?? 0 }} Siswa Aktif</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-4 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest w-10 text-center">No</th>
                            <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Nama Lengkap</th>
                            <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Nama Panggilan</th>
                            <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">JK</th>
                            <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Nomor Induk</th>
                            <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">NISN / NIS</th>
                            <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Kelas</th>
                            <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Tahun Ajaran</th>
                            <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Wali Murid</th>
                            <th class="px-6 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <tr v-for="(siswa, idx) in kelas.siswas" :key="siswa.id" class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-4 py-3 text-xs text-slate-400 font-medium text-center">{{ idx + 1 }}</td>
                            <td class="px-6 py-3 text-sm font-bold text-slate-700 capitalize">
                                {{ siswa.nama_lengkap }}
                            </td>
                            <td class="px-6 py-3 text-sm text-slate-600">
                                {{ siswa.nama_panggilan || '-' }}
                            </td>
                            <td class="px-6 py-3 text-sm font-medium text-slate-500">
                                {{ siswa.jenis_kelamin === 'Laki-laki' || siswa.jenis_kelamin === 'L' ? 'L' : 'P' }}
                            </td>
                            <td class="px-6 py-3 text-sm text-slate-500 font-medium">
                                {{ siswa.nomor_induk || '-' }}
                            </td>
                            <td class="px-6 py-3 text-sm text-slate-500 font-medium">
                                {{ siswa.nisn || '-' }}
                            </td>
                            <td class="px-6 py-3">
                                <div class="flex flex-col gap-0.5">
                                    <span class="inline-block bg-emerald-50 text-emerald-700 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider w-fit">
                                        {{ kelas.nama }}
                                    </span>
                                    <span v-if="kelas.fase" class="text-[9px] text-slate-400 font-medium pl-1">
                                        {{ kelas.fase }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-3 text-sm text-slate-500">
                                <span class="bg-indigo-50 text-indigo-700 text-[10px] font-bold px-2.5 py-1 rounded-lg border border-indigo-100 uppercase tracking-wider">
                                    {{ kelas.tahun_ajaran?.nama || '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-sm text-slate-600 font-medium">
                                {{ siswa.wali_murid?.name || '-' }}
                            </td>
                            <td class="px-6 py-3 text-right">
                                <div class="flex justify-end items-center gap-2">
                                    <button @click="openDetail(siswa)" class="p-2 text-slate-400 hover:bg-emerald-50 hover:text-emerald-600 rounded-lg transition-all" title="Detail Siswa">
                                        <EyeIcon class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!kelas.siswas?.length">
                            <td colspan="10" class="px-8 py-12 text-center text-slate-400 font-medium text-[11px] uppercase tracking-widest">
                                Belum ada data siswa.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <IdentityModal
            :show="isModalOpen" 
            :anak="selectedSiswa" 
            @close="closeModalDasar" 
        />
    </LayoutGuru>
</template>


