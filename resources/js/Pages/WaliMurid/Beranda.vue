<script setup>
import LayoutWali from '@/Layouts/LayoutWali.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { 
    ClipboardDocumentCheckIcon,
    IdentificationIcon, ArrowRightIcon, 
    InboxIcon, EyeIcon, DocumentTextIcon
} from '@heroicons/vue/24/outline';
import { Chart as ChartJS, Title, Tooltip, Legend, ArcElement, RadialLinearScale, PointElement, LineElement, Filler } from 'chart.js';
import { Doughnut } from 'vue-chartjs';

import IdentityModal from '@/Components/IdentityModal.vue';
import ChartPerkembangan from './Components/ChartPerkembangan.vue';

ChartJS.register(Title, Tooltip, Legend, ArcElement, RadialLinearScale, PointElement, LineElement, Filler);

const props = defineProps({
    anak: {
        type: Array,
        default: () => []
    },
    activeYearName: {
        type: String,
        default: '-'
    }
});

const page = usePage();
const user = page.props.auth?.user;

const selectedAnakId = computed(() => page.props.auth?.selected_anak_id);
const selectedAnak = computed(() => props.anak.find(a => String(a.id) === String(selectedAnakId.value)) || null);

const showIdentityModal = ref(false);

const chartMode = ref('monthly');

const hitungUmur = (tglLahir) => {
    if (!tglLahir) return '-';
    const birth = new Date(tglLahir);
    const now = new Date();
    const tahun = now.getFullYear() - birth.getFullYear();
    const bulan = now.getMonth() - birth.getMonth();
    const totalBulan = tahun * 12 + bulan;
    return `${Math.floor(totalBulan/12)} th ${totalBulan % 12} bln`;
};

const presenceChartData = computed(() => {
    const stats = selectedAnak.value?.presensi_stats || { Hadir: 0, Sakit: 0, Izin: 0, Alpha: 0 };
    const hasData = stats.Hadir > 0 || stats.Sakit > 0 || stats.Izin > 0 || stats.Alpha > 0;
    
    return {
        labels: ['Hadir', 'Sakit', 'Izin', 'Alpha'],
        datasets: [{
            data: hasData ? [stats.Hadir, stats.Sakit, stats.Izin, stats.Alpha] : [0, 0, 0, 0],
            backgroundColor: ['#10b981', '#f59e0b', '#3b82f6', '#ef4444'],
            hoverOffset: 4,
            borderWidth: 0
        }]
    };
});

const presenceChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'bottom',
            labels: {
                boxWidth: 12,
                font: {
                    family: 'Outfit, Inter, sans-serif',
                    weight: 'bold',
                    size: 11
                },
                color: '#64748b'
            }
        }
    }
};

const formatTanggal = (dateString) => {
    if (!dateString) return '-';
    const date = new Date(dateString);
    const options = { day: '2-digit', month: 'short' };
    return date.toLocaleDateString('id-ID', options);
};

const grafikData = computed(() => selectedAnak.value?.perkembangan_history || []);
</script>

<template>
    <Head title="Beranda Orang Tua" />
    <LayoutWali>
        <template #title>Beranda Dashboard</template>

        <div v-if="anak.length === 0" class="bg-white rounded-2xl p-16 text-center border border-slate-100 shadow-sm">
            <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <InboxIcon class="w-8 h-8 text-slate-300" />
            </div>
            <h3 class="font-bold text-slate-600 mb-1">Data Anak Belum Tertaut</h3>
            <p class="text-sm text-slate-400">Silakan hubungi administrator sekolah untuk menautkan data siswa dengan akun Anda.</p>
        </div>

        <div v-else class="space-y-8 pb-10">

            <div v-if="selectedAnak" class="grid grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4 gap-4">
                <!-- Tahun Ajaran -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Tahun Aktif</span>
                    </div>
                    <p class="text-xl font-extrabold text-slate-800 line-clamp-1" :title="selectedAnak.tahun_ajaran_nama">
                        {{ selectedAnak.tahun_ajaran_nama }}
                    </p>
                </div>

                <!-- Kelas Anak -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Kelas Aktif</span>
                    </div>
                    <p class="text-xl font-extrabold text-slate-800 line-clamp-1" :title="selectedAnak.kelas_nama">
                        {{ selectedAnak.kelas_nama }}
                    </p>
                </div>

                <!-- Kehadiran (Hadir) -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Kehadiran (Hadir)</span>
                    </div>
                    <p class="text-3xl font-extrabold text-slate-800">
                        {{ selectedAnak.presensi_stats.Hadir }} <span class="text-xs text-slate-400 font-bold">Hari</span>
                    </p>
                </div>

                <!-- Pertumbuhan Fisik -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Berat / Tinggi</span>
                    </div>
                    <p class="text-md font-extrabold text-slate-800">
                        BB: {{ selectedAnak.bb || '-' }} kg / TB: {{ selectedAnak.tb || '-' }} cm
                    </p>
                </div>
            </div>

            <!-- GRAFIK / CHARTS BARIS KEDUA -->
            <div v-if="selectedAnak" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 flex flex-col">
                    <div class="flex items-center gap-2 mb-6">
                        <h3 class="font-bold text-slate-700 text-sm uppercase">Grafik Kehadiran Anak</h3>
                    </div>
                    <div class="h-64 relative flex items-center justify-center">
                        <Doughnut 
                            v-if="selectedAnak.presensi_stats.Hadir > 0 || selectedAnak.presensi_stats.Sakit > 0 || selectedAnak.presensi_stats.Izin > 0 || selectedAnak.presensi_stats.Alpha > 0"
                            :data="presenceChartData" 
                            :options="presenceChartOptions" 
                        />
                        <div v-else class="text-center text-slate-400 py-10 flex flex-col items-center">
                            <ClipboardDocumentCheckIcon class="w-12 h-12 text-slate-200 mb-2" />
                            <p class="text-xs font-bold uppercase tracking-widest">Belum Ada Riwayat Presensi</p>
                        </div>
                    </div>
                </div>

                <ChartPerkembangan 
                    :chartMode="chartMode" 
                    @update:chartMode="chartMode = $event" 
                    :grafikData="grafikData" 
                    :formatTanggal="formatTanggal" 
                />
            </div>

            <!-- DETAIL IDENTITAS & AKSI CEPAT BARIS KETIGA -->
            <div v-if="selectedAnak" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Data Detail Anak -->
                <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-2">
                            <h3 class="font-bold text-slate-700 text-sm uppercase">Identitas Anak</h3>
                        </div>
                        <button @click="showIdentityModal = true" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1 transition-colors">
                            Lihat Detail Lengkap <ArrowRightIcon class="w-3 h-3" />
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                        <div class="space-y-3">
                            <div class="flex justify-between border-b border-slate-50 pb-2">
                                <span class="text-slate-400 font-medium">Nama Lengkap</span>
                                <span class="font-bold text-slate-700 capitalize">{{ selectedAnak.nama_lengkap }}</span>
                            </div>
                            <div class="flex justify-between border-b border-slate-50 pb-2">
                                <span class="text-slate-400 font-medium">Nama Panggilan</span>
                                <span class="font-bold text-slate-700 capitalize">{{ selectedAnak.nama_panggilan || '-' }}</span>
                            </div>
                            <div class="flex justify-between border-b border-slate-50 pb-2">
                                <span class="text-slate-400 font-medium">Nomor Induk</span>
                                <span class="font-bold text-slate-700">{{ selectedAnak.nomor_induk || '-' }}</span>
                            </div>
                            <div class="flex justify-between border-b border-slate-50 pb-2">
                                <span class="text-slate-400 font-medium">NISN</span>
                                <span class="font-bold text-slate-700">{{ selectedAnak.nisn || '-' }}</span>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div class="flex justify-between border-b border-slate-50 pb-2">
                                <span class="text-slate-400 font-medium">Jenis Kelamin</span>
                                <span class="font-bold text-slate-700">{{ selectedAnak.jenis_kelamin }}</span>
                            </div>
                            <div class="flex justify-between border-b border-slate-50 pb-2">
                                <span class="text-slate-400 font-medium">Tanggal Lahir</span>
                                <span class="font-bold text-slate-700">{{ selectedAnak.tanggal_lahir || '-' }}</span>
                            </div>
                            <div class="flex justify-between border-b border-slate-50 pb-2">
                                <span class="text-slate-400 font-medium">Usia Saat Ini</span>
                                <span class="font-bold text-slate-700">{{ hitungUmur(selectedAnak.tanggal_lahir) }}</span>
                            </div>
                            <div class="flex justify-between border-b border-slate-50 pb-2">
                                <span class="text-slate-400 font-medium">Lingkar Kepala</span>
                                <span class="font-bold text-slate-700">{{ selectedAnak.lk || '-' }} cm</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Aksi Cepat / Menu Pintasan -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 flex flex-col justify-between">
                    <div class="mb-4">
                        <h3 class="font-bold text-slate-700 text-sm mb-4 uppercase">Akses Cepat Laporan</h3>
                        <p class="text-xs text-slate-400 leading-relaxed mb-6">
                            Pantau riwayat rekapitulasi kehadiran, narasi penilaian guru mingguan, serta lihat dan cetak dokumen raport semester siswa secara langsung.
                        </p>
                    </div>

                    <div class="space-y-3">
                        <Link :href="route('wali-murid.anak.index')" class="flex items-center justify-between px-4 py-3.5 bg-slate-50 hover:bg-emerald-50 rounded-xl transition-all group">
                            <div class="flex items-center gap-3">
                                <EyeIcon class="w-4 h-4 text-emerald-600" />
                                <span class="text-xs font-bold text-slate-600 group-hover:text-emerald-700">Lihat Catatan Guru</span>
                            </div>
                            <ArrowRightIcon class="w-3.5 h-3.5 text-slate-400 group-hover:text-emerald-600 transition-all" />
                        </Link>

                        <Link :href="route('wali-murid.raport.index')" class="flex items-center justify-between px-4 py-3.5 bg-slate-50 hover:bg-emerald-50 rounded-xl transition-all group">
                            <div class="flex items-center gap-3">
                                <DocumentTextIcon class="w-4 h-4 text-emerald-600" />
                                <span class="text-xs font-bold text-slate-600 group-hover:text-emerald-700">Lihat Laporan Raport</span>
                            </div>
                            <ArrowRightIcon class="w-3.5 h-3.5 text-slate-400 group-hover:text-emerald-600 transition-all" />
                        </Link>
                    </div>
                </div>
            </div>

            <!-- MODAL DETAIL LENGKAP IDENTITAS ANAK -->
            <IdentityModal :show="showIdentityModal" :anak="selectedAnak" @close="showIdentityModal = false" />
        </div>
    </LayoutWali>
</template>
