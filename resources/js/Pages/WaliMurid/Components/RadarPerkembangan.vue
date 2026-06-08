<script setup>
import { ref, computed } from 'vue';
import { Chart as ChartJS, Title, Tooltip, Legend, PointElement, LineElement, RadialLinearScale, Filler } from 'chart.js';
import { Radar } from 'vue-chartjs';
import { InboxIcon } from '@heroicons/vue/24/outline';

ChartJS.register(Title, Tooltip, Legend, PointElement, LineElement, RadialLinearScale, Filler);

const props = defineProps({
    grafikData: {
        type: Array,
        default: () => []
    },
    selectedBulan: {
        type: String,
        default: ''
    },
    formatTanggal: {
        type: Function,
        required: true
    }
});

const chartMode = ref('weekly');

const colors = [
    { border: '#6366f1', bg: 'rgba(99, 102, 241, 0.15)' },
    { border: '#10b981', bg: 'rgba(16, 185, 129, 0.15)' },
    { border: '#f59e0b', bg: 'rgba(245, 158, 11, 0.15)' },
    { border: '#ec4899', bg: 'rgba(236, 72, 153, 0.15)' },
    { border: '#3b82f6', bg: 'rgba(59, 130, 246, 0.15)' },
    { border: '#8b5cf6', bg: 'rgba(139, 92, 246, 0.15)' },
];

const makeDataset = (label, data, color) => ({
    label,
    data,
    borderColor: color.border,
    backgroundColor: color.bg,
    borderWidth: 2,
    pointRadius: 4,
    pointBackgroundColor: color.border,
    pointBorderColor: '#ffffff',
    pointBorderWidth: 1.5,
    fill: true
});

const buildWeekly = (allHistory) => {
    const history = allHistory.slice().sort((a, b) => new Date(a.tanggal) - new Date(b.tanggal));
    if (!history.length) return { labels: ['Belum Ada Data Mingguan'], datasets: [] };

    const elements = new Set();
    history.forEach(h => { if (h.elemen_rata_rata) Object.keys(h.elemen_rata_rata).forEach(el => elements.add(el)); });
    const labels = Array.from(elements);

    const datasets = history.map((h, i) =>
        makeDataset(`Minggu ${props.formatTanggal(h.tanggal)}`, labels.map(el => h.elemen_rata_rata?.[el] ?? 0), colors[i % colors.length])
    );
    return { labels: labels.length ? labels : ['-'], datasets };
};

const buildMonthly = (allHistory) => {
    const [yearStr, monthStr] = (props.selectedBulan || new Date().toISOString().slice(0, 7)).split('-');
    const month = parseInt(monthStr, 10) - 1;
    const year = parseInt(yearStr, 10);
    const history = allHistory.filter(h => {
        if (!h.tanggal) return false;
        const d = new Date(h.tanggal);
        return d.getMonth() === month && d.getFullYear() === year;
    }).sort((a, b) => new Date(a.tanggal) - new Date(b.tanggal));

    if (!history.length) return { labels: ['Belum Ada Data Bulan Ini'], datasets: [] };

    const elements = new Set();
    history.forEach(h => { if (h.elemen_rata_rata) Object.keys(h.elemen_rata_rata).forEach(el => elements.add(el)); });
    const elementList = Array.from(elements);
    const labels = history.map(h => new Date(h.tanggal).toLocaleDateString('id-ID', { day: '2-digit', month: 'short' }));

    const datasets = elementList.map((el, idx) =>
        makeDataset(el, history.map(h => h.elemen_rata_rata?.[el] ?? 0), colors[idx % colors.length])
    );
    return { labels: labels.length ? labels : ['-'], datasets };
};

const buildSemester = (allHistory) => {
    const [yStr, mStr] = (props.selectedBulan || new Date().toISOString().slice(0, 7)).split('-');
    const m = parseInt(mStr, 10) - 1;
    const y = parseInt(yStr, 10);
    const [startMonth, endMonth] = m >= 6 ? [6, 11] : [0, 5];

    const history = allHistory.filter(h => {
        if (!h.tanggal) return false;
        const d = new Date(h.tanggal);
        return d.getFullYear() === y && d.getMonth() >= startMonth && d.getMonth() <= endMonth;
    });

    if (!history.length) return { labels: ['Belum Ada Data Semester Ini'], datasets: [] };

    const elements = new Set();
    history.forEach(h => { if (h.elemen_rata_rata) Object.keys(h.elemen_rata_rata).forEach(el => elements.add(el)); });
    const elementList = Array.from(elements);

    const averages = elementList.map(el => {
        let sum = 0, count = 0;
        history.forEach(h => {
            const v = h.elemen_rata_rata?.[el];
            if (v !== undefined && v !== null) { sum += v; count++; }
        });
        return count ? +(sum / count).toFixed(2) : 0;
    });

    const datasets = [makeDataset('Rekap Semester', averages, colors[0])];
    return { labels: elementList.length ? elementList : ['-'], datasets };
};

const devChartData = computed(() => {
    const allHistory = props.grafikData || [];
    if (chartMode.value === 'weekly') return buildWeekly(allHistory);
    if (chartMode.value === 'monthly') return buildMonthly(allHistory);
    if (chartMode.value === 'semester') return buildSemester(allHistory);
    return { labels: ['Belum Ada Data'], datasets: [] };
});

const devChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: true,
            position: 'bottom',
            labels: {
                boxWidth: 10,
                padding: 12,
                font: { family: 'Outfit, Inter, sans-serif', weight: 'bold', size: 9 },
                color: '#64748b'
            }
        },
        tooltip: {
            callbacks: {
                label(context) {
                    const score = context.raw;
                    if (score === null || score === undefined) return null;
                    const tags = { 5: 'Sangat Menonjol', 4: 'BSB', 3: 'BSH', 2: 'MB', 1: 'BB' };
                    const tag = Object.entries(tags).find(([v]) => score >= Number(v))?.[1] || '';
                    return `${context.dataset.label} (${context.label}): ${score}${tag ? ` (${tag})` : ''}`;
                }
            }
        }
    },
    scales: {
        r: {
            min: 0,
            max: 5,
            ticks: {
                stepSize: 1,
                callback: (v) => ({ 0: '', 1: 'BB', 2: 'MB', 3: 'BSH', 4: 'BSB', 5: 'SM' }[v] || v),
                font: { weight: 'bold', size: 8 },
                color: '#94a3b8',
                showLabelBackdrop: false
            },
            grid: { color: 'rgba(148, 163, 184, 0.1)' },
            angleLines: { color: 'rgba(148, 163, 184, 0.1)' },
            pointLabels: {
                font: { family: 'Outfit, Inter, sans-serif', weight: 'bold', size: 9 },
                color: '#64748b'
            }
        }
    }
};

const emptyLabel = computed(() => {
    const map = { weekly: 'Belum Ada Riwayat Penilaian Mingguan', monthly: 'Belum Ada Riwayat Penilaian Bulan Ini', semester: 'Belum Ada Data Semester Ini' };
    return map[chartMode.value] || 'Belum Ada Data';
});
</script>

<template>
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
        <div class="flex items-center gap-2 mb-6 justify-between">
            <h3 class="font-bold text-slate-700 text-sm uppercase">Grafik Perkembangan Belajar</h3>
            <div class="flex items-center gap-2">
                <button v-for="mode in [{ key: 'weekly', label: 'Mingguan' }, { key: 'monthly', label: 'Bulanan' }, { key: 'semester', label: 'Semester' }]"
                    :key="mode.key"
                    @click="chartMode = mode.key"
                    :class="[chartMode === mode.key ? 'bg-emerald-600 text-white' : 'bg-slate-50 text-slate-600', 'text-xs font-bold px-3 py-1 rounded-full transition-colors']">
                    {{ mode.label }}
                </button>
            </div>
        </div>
        <div class="h-72 relative">
            <Radar 
                v-if="devChartData.datasets && devChartData.datasets.length > 0"
                :data="devChartData" 
                :options="devChartOptions" 
            />
            <div v-else class="text-center text-slate-400 py-20 flex flex-col items-center justify-center h-full">
                <InboxIcon class="w-12 h-12 text-slate-200 mb-2" />
                <p class="text-xs font-bold uppercase tracking-widest">{{ emptyLabel }}</p>
            </div>
        </div>
    </div>
</template>
