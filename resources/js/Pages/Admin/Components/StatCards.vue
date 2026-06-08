<script setup>
import { Link } from '@inertiajs/vue3';
import {
   ArrowRightIcon
} from '@heroicons/vue/24/outline';

defineProps({ stats: Object });
</script>

<template>
    <div class="grid grid-cols-2 lg:grid-cols-3 2xl:grid-cols-6 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Tahun Aktif</span>
            </div>
            <p class="text-xl font-extrabold text-slate-800 line-clamp-1" :title="stats.active_year">{{ stats.active_year }}</p>
            <Link :href="route('admin.tahun-ajaran.index')" class="text-xs text-blue-600 font-semibold flex items-center gap-1 mt-auto">
                Kelola Tahun <ArrowRightIcon class="w-3 h-3" />
            </Link>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Siswa Aktif</span>
            </div>
            <p class="text-4xl font-extrabold text-slate-800">{{ stats.siswa_aktif }}</p>
            <Link :href="route('admin.kelas.index')" class="text-xs text-teal-600 font-semibold flex items-center gap-1 mt-auto">
                Lihat Data <ArrowRightIcon class="w-3 h-3" />
            </Link>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Siswa</span>
            </div>
            <p class="text-4xl font-extrabold text-slate-800">{{ stats.total_siswa }}</p>
            <Link :href="route('admin.siswa.index')" class="text-xs text-emerald-600 font-semibold flex items-center gap-1">
                Lihat data <ArrowRightIcon class="w-3 h-3" />
            </Link>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Guru</span>
            </div>
            <p class="text-4xl font-extrabold text-slate-800">{{ stats.total_guru }}</p>
            <Link :href="route('admin.pengguna.index')" class="text-xs text-indigo-600 font-semibold flex items-center gap-1">
                Lihat data <ArrowRightIcon class="w-3 h-3" />
            </Link>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Kelas Aktif</span>
            </div>
            <p class="text-4xl font-extrabold text-slate-800">{{ stats.total_kelas }}</p>
            <Link :href="route('admin.kelas.index')" class="text-xs text-amber-600 font-semibold flex items-center gap-1">
                Lihat data <ArrowRightIcon class="w-3 h-3" />
            </Link>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Wali Murid</span>
            </div>
            <p class="text-4xl font-extrabold text-slate-800">{{ stats.total_wali }}</p>
            <Link :href="route('admin.pengguna.index')" class="text-xs text-purple-600 font-semibold flex items-center gap-1">
                Lihat data <ArrowRightIcon class="w-3 h-3" />
            </Link>
        </div>
    </div>
</template>
