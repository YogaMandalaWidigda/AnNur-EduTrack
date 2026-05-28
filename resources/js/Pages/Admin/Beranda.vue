<script setup>
import LayoutAdmin from '@/Layouts/LayoutAdmin.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import {
    UsersIcon, AcademicCapIcon, BuildingLibraryIcon,
    CalendarIcon, ChartBarIcon, ClockIcon,
    UserGroupIcon, RectangleStackIcon, ArchiveBoxIcon,
    ArrowRightIcon, CheckCircleIcon, XCircleIcon,
    ArrowTrendingUpIcon, BellAlertIcon
} from '@heroicons/vue/24/outline';
import { Doughnut, Bar, Line } from 'vue-chartjs';
import {
    Chart as ChartJS,
    Title, Tooltip, Legend,
    ArcElement, BarElement, LineElement,
    CategoryScale, LinearScale, PointElement, Filler
} from 'chart.js';

ChartJS.register(Title, Tooltip, Legend, ArcElement, BarElement, LineElement,
    CategoryScale, LinearScale, PointElement, Filler);

const props = defineProps({
    stats: Object,
    genderDist: Object,
    kelasData: Array,
    presensiMonth: Object,
    tren7Hari: Array,
    penilaianJenis: Object,
    recentTimeline: Array,
    kelasList: Array,
});

// ── Donut: Gender ─────────────────────────────────────────────────────────────
const genderChartData = computed(() => ({
    labels: Object.keys(props.genderDist || {}),
    datasets: [{
        data: Object.values(props.genderDist || {}),
        backgroundColor: ['#6366f1', '#f59e0b'],
        borderColor: ['#fff', '#fff'],
        borderWidth: 3,
        hoverOffset: 6,
    }]
}));
const donutOptions = {
    responsive: true, maintainAspectRatio: false, cutout: '72%',
    plugins: { legend: { position: 'bottom', labels: { padding: 16, font: { size: 12 } } }, tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.raw} siswa` } } }
};

// ── Donut: Presensi Bulan Ini ─────────────────────────────────────────────────
const presensiChartData = computed(() => {
    const d = props.presensiMonth || {};
    return {
        labels: Object.keys(d).length ? Object.keys(d) : ['Belum ada data'],
        datasets: [{
            data: Object.values(d).length ? Object.values(d) : [1],
            backgroundColor: ['#10b981', '#f59e0b', '#ef4444', '#94a3b8'],
            borderColor: ['#fff'],
            borderWidth: 3, hoverOffset: 6,
        }]
    };
});

// ── Bar: Siswa Per Kelas ───────────────────────────────────────────────────────
const kelasChartData = computed(() => ({
    labels: (props.kelasData || []).map(k => k.nama),
    datasets: [{
        label: 'Jumlah Siswa',
        data: (props.kelasData || []).map(k => k.jumlah),
        backgroundColor: '#10b981',
        borderRadius: 8,
        barThickness: 36,
    }]
}));
const barOptions = {
    responsive: true, maintainAspectRatio: false, indexAxis: 'y',
    plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => ` ${ctx.raw} siswa` } } },
    scales: { x: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } }, y: { grid: { display: false } } }
};

// ── Line: Tren Presensi 7 Hari ────────────────────────────────────────────────
const trenChartData = computed(() => ({
    labels: (props.tren7Hari || []).map(d => d.label),
    datasets: [
        {
            label: 'Hadir',
            data: (props.tren7Hari || []).map(d => d.hadir),
            borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,0.1)',
            fill: true, tension: 0.4, pointRadius: 4, pointBackgroundColor: '#10b981',
        },
        {
            label: 'Alpha',
            data: (props.tren7Hari || []).map(d => d.alpha),
            borderColor: '#ef4444', backgroundColor: 'rgba(239,68,68,0.08)',
            fill: true, tension: 0.4, pointRadius: 4, pointBackgroundColor: '#ef4444',
        }
    ]
}));
const lineOptions = {
    responsive: true, maintainAspectRatio: false,
    plugins: { legend: { position: 'top', labels: { padding: 12, font: { size: 12 } } } },
    scales: {
        x: { grid: { color: '#f1f5f9' }, ticks: { font: { size: 11 } } },
        y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } }
    }
};

// ── Bar: Penilaian Per Jenis ──────────────────────────────────────────────────
const penilaianChartData = computed(() => ({
    labels: Object.keys(props.penilaianJenis || {}),
    datasets: [{
        label: 'Total Penilaian',
        data: Object.values(props.penilaianJenis || {}),
        backgroundColor: ['#6366f1', '#f59e0b', '#3b82f6', '#8b5cf6'],
        borderRadius: 8,
        barThickness: 40,
    }]
}));
const barVertOptions = {
    responsive: true, maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
        x: { grid: { display: false } },
        y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } }
    }
};

const tipeColor = {
    pengumuman: 'bg-blue-100 text-blue-700',
    kegiatan: 'bg-emerald-100 text-emerald-700',
    dokumentasi: 'bg-purple-100 text-purple-700',
};
const tipeBadge = (t) => tipeColor[t] || 'bg-slate-100 text-slate-600';

const today = new Date();
const greeting = computed(() => {
    const h = today.getHours();
    if (h < 11) return 'Selamat Pagi';
    if (h < 15) return 'Selamat Siang';
    if (h < 18) return 'Selamat Sore';
    return 'Selamat Malam';
});
const dateStr = today.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
</script>

<template>
    <Head title="Dashboard Admin" />
    <LayoutAdmin>
        <template #title>Dashboard</template>

        <div class="space-y-7 pb-10">

            <!-- ── Selamat Datang Banner ─────────────────────────────── -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-600 via-emerald-500 to-teal-400 p-6 md:p-8 text-white shadow-lg">
                <div class="absolute -top-8 -right-8 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
                <div class="absolute -bottom-10 right-20 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <p class="text-emerald-100 text-sm font-medium">{{ dateStr }}</p>
                        <h2 class="text-2xl md:text-3xl font-extrabold mt-1">{{ greeting }}, Admin! 👋</h2>
                        <p class="text-emerald-100 mt-1 text-sm">Tahun Ajaran Aktif: <span class="font-bold text-white">{{ stats.active_year }}</span></p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <Link :href="route('admin.siswa.create')" class="flex items-center gap-2 bg-white/20 hover:bg-white/30 backdrop-blur px-4 py-2.5 rounded-xl text-sm font-semibold transition-all">
                            <AcademicCapIcon class="w-4 h-4" /> Tambah Siswa
                        </Link>
                        <Link :href="route('admin.pengguna.index')" class="flex items-center gap-2 bg-white/20 hover:bg-white/30 backdrop-blur px-4 py-2.5 rounded-xl text-sm font-semibold transition-all">
                            <UserGroupIcon class="w-4 h-4" /> Kelola Pengguna
                        </Link>
                    </div>
                </div>
            </div>

            <!-- ── Stat Cards ────────────────────────────────────────── -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Siswa -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-3 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Siswa</span>
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center">
                            <AcademicCapIcon class="w-5 h-5 text-emerald-600" />
                        </div>
                    </div>
                    <p class="text-4xl font-extrabold text-slate-800">{{ stats.total_siswa }}</p>
                    <Link :href="route('admin.siswa.index')" class="text-xs text-emerald-600 font-semibold flex items-center gap-1 hover:gap-2 transition-all">
                        Lihat data <ArrowRightIcon class="w-3 h-3" />
                    </Link>
                </div>
                <!-- Guru -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-3 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Guru</span>
                        <div class="w-9 h-9 rounded-xl bg-indigo-50 flex items-center justify-center">
                            <UsersIcon class="w-5 h-5 text-indigo-600" />
                        </div>
                    </div>
                    <p class="text-4xl font-extrabold text-slate-800">{{ stats.total_guru }}</p>
                    <Link :href="route('admin.pengguna.index')" class="text-xs text-indigo-600 font-semibold flex items-center gap-1 hover:gap-2 transition-all">
                        Lihat data <ArrowRightIcon class="w-3 h-3" />
                    </Link>
                </div>
                <!-- Kelas -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-3 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Kelas</span>
                        <div class="w-9 h-9 rounded-xl bg-amber-50 flex items-center justify-center">
                            <BuildingLibraryIcon class="w-5 h-5 text-amber-600" />
                        </div>
                    </div>
                    <p class="text-4xl font-extrabold text-slate-800">{{ stats.total_kelas }}</p>
                    <Link :href="route('admin.kelas.index')" class="text-xs text-amber-600 font-semibold flex items-center gap-1 hover:gap-2 transition-all">
                        Lihat data <ArrowRightIcon class="w-3 h-3" />
                    </Link>
                </div>
                <!-- Wali -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-3 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Wali</span>
                        <div class="w-9 h-9 rounded-xl bg-purple-50 flex items-center justify-center">
                            <UserGroupIcon class="w-5 h-5 text-purple-600" />
                        </div>
                    </div>
                    <p class="text-4xl font-extrabold text-slate-800">{{ stats.total_wali }}</p>
                    <Link :href="route('admin.pengguna.index')" class="text-xs text-purple-600 font-semibold flex items-center gap-1 hover:gap-2 transition-all">
                        Lihat data <ArrowRightIcon class="w-3 h-3" />
                    </Link>
                </div>
            </div>

            <!-- ── Grafik Baris 1: Tren Presensi + Siswa Per Kelas ──── -->
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-5">
                <!-- Tren Presensi 7 Hari (lebih lebar) -->
                <div class="lg:col-span-3 bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <ArrowTrendingUpIcon class="w-5 h-5 text-emerald-500" />
                        <h3 class="font-bold text-slate-700 text-sm">Tren Presensi 7 Hari Terakhir</h3>
                    </div>
                    <div style="height: 220px;">
                        <Line :data="trenChartData" :options="lineOptions" />
                    </div>
                </div>

                <!-- Siswa Per Kelas -->
                <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <ChartBarIcon class="w-5 h-5 text-amber-500" />
                        <h3 class="font-bold text-slate-700 text-sm">Siswa per Kelas</h3>
                    </div>
                    <div style="height: 220px;">
                        <Bar :data="kelasChartData" :options="barOptions" />
                    </div>
                </div>
            </div>

            <!-- ── Grafik Baris 2: Donut Gender + Donut Presensi + Bar Penilaian ── -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- Gender -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <UsersIcon class="w-5 h-5 text-indigo-500" />
                        <h3 class="font-bold text-slate-700 text-sm">Jenis Kelamin Siswa</h3>
                    </div>
                    <div style="height: 200px;">
                        <Doughnut :data="genderChartData" :options="donutOptions" />
                    </div>
                </div>

                <!-- Presensi Bulan Ini -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <CalendarIcon class="w-5 h-5 text-emerald-500" />
                        <h3 class="font-bold text-slate-700 text-sm">Kehadiran Bulan Ini</h3>
                    </div>
                    <div style="height: 200px;">
                        <Doughnut :data="presensiChartData" :options="donutOptions" />
                    </div>
                </div>

                <!-- Penilaian Per Jenis -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <ChartBarIcon class="w-5 h-5 text-purple-500" />
                        <h3 class="font-bold text-slate-700 text-sm">Penilaian per Jenis</h3>
                    </div>
                    <div style="height: 200px;">
                        <Bar :data="penilaianChartData" :options="barVertOptions" />
                    </div>
                </div>
            </div>

            <!-- ── Baris 3: Daftar Kelas + Aktivitas Terbaru ─────────── -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                <!-- Daftar Kelas Aktif -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <BuildingLibraryIcon class="w-5 h-5 text-amber-500" />
                            <h3 class="font-bold text-slate-700 text-sm">Kelas Aktif Tahun Ini</h3>
                        </div>
                        <Link :href="route('admin.kelas.index')" class="text-xs text-emerald-600 font-semibold flex items-center gap-1 hover:gap-2 transition-all">
                            Semua kelas <ArrowRightIcon class="w-3 h-3" />
                        </Link>
                    </div>
                    <div v-if="kelasList && kelasList.length" class="space-y-2">
                        <div
                            v-for="kelas in kelasList" :key="kelas.id"
                            class="flex items-center justify-between px-4 py-3 rounded-xl bg-slate-50 hover:bg-emerald-50 transition-colors group"
                        >
                            <div>
                                <p class="font-semibold text-slate-700 text-sm">{{ kelas.nama }}</p>
                                <p class="text-xs text-slate-400">Guru: {{ kelas.guru }}</p>
                            </div>
                            <span class="text-xs font-bold bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full">
                                {{ kelas.siswa }} siswa
                            </span>
                        </div>
                    </div>
                    <div v-else class="flex flex-col items-center py-8 text-slate-400">
                        <BuildingLibraryIcon class="w-10 h-10 mb-2 opacity-40" />
                        <p class="text-sm">Belum ada kelas untuk tahun ini</p>
                    </div>
                </div>

                <!-- Aktivitas Terbaru -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <BellAlertIcon class="w-5 h-5 text-indigo-500" />
                            <h3 class="font-bold text-slate-700 text-sm">Aktivitas Timeline Terbaru</h3>
                        </div>
                        <Link :href="route('admin.timeline.index')" class="text-xs text-emerald-600 font-semibold flex items-center gap-1 hover:gap-2 transition-all">
                            Semua <ArrowRightIcon class="w-3 h-3" />
                        </Link>
                    </div>
                    <div v-if="recentTimeline && recentTimeline.length" class="space-y-2">
                        <div
                            v-for="post in recentTimeline" :key="post.id"
                            class="flex items-start gap-3 px-4 py-3 rounded-xl bg-slate-50 hover:bg-indigo-50 transition-colors"
                        >
                            <div class="pt-0.5">
                                <CheckCircleIcon v-if="post.published" class="w-4 h-4 text-emerald-500" />
                                <XCircleIcon v-else class="w-4 h-4 text-slate-300" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-slate-700 text-sm truncate">{{ post.judul }}</p>
                                <div class="flex items-center flex-wrap gap-1.5 mt-1">
                                    <span :class="tipeBadge(post.tipe)" class="text-[10px] font-bold px-2 py-0.5 rounded-full capitalize">{{ post.tipe }}</span>
                                    <span class="text-xs text-slate-400">{{ post.kelas }}</span>
                                </div>
                            </div>
                            <span class="text-[10px] text-slate-400 shrink-0 pt-0.5">{{ post.created_at }}</span>
                        </div>
                    </div>
                    <div v-else class="flex flex-col items-center py-8 text-slate-400">
                        <RectangleStackIcon class="w-10 h-10 mb-2 opacity-40" />
                        <p class="text-sm">Belum ada aktivitas timeline</p>
                    </div>
                </div>
            </div>

            <!-- ── Menu Shortcut ──────────────────────────────────────── -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-1.5 h-5 bg-emerald-500 rounded-full"></div>
                    <h3 class="font-bold text-slate-700 text-sm">Menu Cepat</h3>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
                    <Link :href="route('admin.siswa.index')" class="flex flex-col items-center gap-2 p-4 rounded-2xl bg-emerald-50 hover:bg-emerald-100 transition-colors group text-center">
                        <AcademicCapIcon class="w-8 h-8 text-emerald-600 group-hover:scale-110 transition-transform" />
                        <span class="text-xs font-semibold text-emerald-700">Data Siswa</span>
                    </Link>
                    <Link :href="route('admin.pengguna.index')" class="flex flex-col items-center gap-2 p-4 rounded-2xl bg-indigo-50 hover:bg-indigo-100 transition-colors group text-center">
                        <UserGroupIcon class="w-8 h-8 text-indigo-600 group-hover:scale-110 transition-transform" />
                        <span class="text-xs font-semibold text-indigo-700">Pengguna</span>
                    </Link>
                    <Link :href="route('admin.kelas.index')" class="flex flex-col items-center gap-2 p-4 rounded-2xl bg-amber-50 hover:bg-amber-100 transition-colors group text-center">
                        <BuildingLibraryIcon class="w-8 h-8 text-amber-600 group-hover:scale-110 transition-transform" />
                        <span class="text-xs font-semibold text-amber-700">Kelas</span>
                    </Link>
                    <Link :href="route('admin.tahun-ajaran.index')" class="flex flex-col items-center gap-2 p-4 rounded-2xl bg-cyan-50 hover:bg-cyan-100 transition-colors group text-center">
                        <CalendarIcon class="w-8 h-8 text-cyan-600 group-hover:scale-110 transition-transform" />
                        <span class="text-xs font-semibold text-cyan-700">Tahun Ajaran</span>
                    </Link>
                    <Link :href="route('admin.timeline.index')" class="flex flex-col items-center gap-2 p-4 rounded-2xl bg-purple-50 hover:bg-purple-100 transition-colors group text-center">
                        <RectangleStackIcon class="w-8 h-8 text-purple-600 group-hover:scale-110 transition-transform" />
                        <span class="text-xs font-semibold text-purple-700">Timeline</span>
                    </Link>
                    <Link :href="route('admin.arsip.index')" class="flex flex-col items-center gap-2 p-4 rounded-2xl bg-rose-50 hover:bg-rose-100 transition-colors group text-center">
                        <ArchiveBoxIcon class="w-8 h-8 text-rose-600 group-hover:scale-110 transition-transform" />
                        <span class="text-xs font-semibold text-rose-700">Arsip Data</span>
                    </Link>
                </div>
            </div>

        </div>
    </LayoutAdmin>
</template>
