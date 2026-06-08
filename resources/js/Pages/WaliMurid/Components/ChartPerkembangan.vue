<script setup>
import { computed } from 'vue';
import { PresentationChartLineIcon } from '@heroicons/vue/24/outline';
import { Radar } from 'vue-chartjs';
import { Chart as ChartJS, Title, Tooltip, Legend, PointElement, LineElement, RadialLinearScale, Filler } from 'chart.js';

ChartJS.register(Title, Tooltip, Legend, PointElement, LineElement, RadialLinearScale, Filler);

const props = defineProps({
    chartMode: {
        type: String,
        default: 'weekly'
    },
    grafikData: {
        type: Array,
        default: () => []
    },
    formatTanggal: {
        type: Function,
        required: true
    }
});

const emit = defineEmits(['update:chartMode']);

const devChartData = computed(() => {
    const allHistory = props.grafikData || [];
    const colors = [
        { border: '#6366f1', bg: 'rgba(99, 102, 241, 0.15)' },
        { border: '#10b981', bg: 'rgba(16, 185, 129, 0.15)' },
        { border: '#f59e0b', bg: 'rgba(245, 158, 11, 0.15)' },
        { border: '#ec4899', bg: 'rgba(236, 72, 153, 0.15)' },
        { border: '#3b82f6', bg: 'rgba(59, 130, 246, 0.15)' },
        { border: '#8b5cf6', bg: 'rgba(139, 92, 246, 0.15)' },
    ];

    if (props.chartMode === 'weekly') {
        const history = allHistory.slice().sort((a,b) => new Date(a.tanggal) - new Date(b.tanggal));
        if (!history.length) return { labels: ['Belum Ada Data Mingguan'], datasets: [] };

        const elements = new Set();
        history.forEach(h => { if (h.elemen_rata_rata) Object.keys(h.elemen_rata_rata).forEach(el => elements.add(el)); });
        const labels = Array.from(elements);

        const datasets = history.map((h, i) => {
            const color = colors[i % colors.length];
            return {
                label: `Minggu ${props.formatTanggal(h.tanggal)}`,
                data: labels.map(el => h.elemen_rata_rata?.[el] ?? 0),
                borderColor: color.border,
                backgroundColor: color.bg,
                borderWidth: 2,
                pointRadius: 4,
                pointBackgroundColor: color.border,
                pointBorderColor: '#ffffff',
                pointBorderWidth: 1.5,
                fill: true
            };
        });

        return { labels: labels.length ? labels : ['-'], datasets };
    }

    if (props.chartMode === 'monthly') {
        const now = new Date();
        const currentMonth = now.getMonth();
        const currentYear = now.getFullYear();
        const history = allHistory.filter(h => {
            if (!h.tanggal) return false;
            const d = new Date(h.tanggal);
            return d.getMonth() === currentMonth && d.getFullYear() === currentYear;
        }).sort((a,b) => new Date(a.tanggal) - new Date(b.tanggal));

        if (!history.length) return { labels: ['Belum Ada Data Bulan Ini'], datasets: [] };

        const elements = new Set();
        history.forEach(h => { if (h.elemen_rata_rata) Object.keys(h.elemen_rata_rata).forEach(el => elements.add(el)); });
        const elementList = Array.from(elements);
        const labels = history.map(h => new Date(h.tanggal).toLocaleDateString('id-ID', { day: '2-digit', month: 'short' }));

        const datasets = elementList.map((el, idx) => {
            const color = colors[idx % colors.length];
            return {
                label: el,
                data: history.map(h => h.elemen_rata_rata?.[el] ?? 0),
                borderColor: color.border,
                backgroundColor: color.bg,
                borderWidth: 2,
                pointRadius: 4,
                pointBackgroundColor: color.border,
                pointBorderColor: '#ffffff',
                pointBorderWidth: 1.5,
                fill: true
            };
        });

        return { labels: labels.length ? labels : ['-'], datasets };
    }

    if (props.chartMode === 'semester') {
        const now = new Date();
        const m = now.getMonth();
        let startMonth, endMonth, yearStart, yearEnd;
        if (m >= 6) { startMonth = 6; endMonth = 11; yearStart = yearEnd = now.getFullYear(); }
        else { startMonth = 0; endMonth = 5; yearStart = yearEnd = now.getFullYear(); }

        const history = allHistory.filter(h => {
            if (!h.tanggal) return false;
            const d = new Date(h.tanggal);
            return d.getFullYear() >= yearStart && d.getMonth() >= startMonth && d.getMonth() <= endMonth;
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

        const color = colors[0];
        const datasets = [{
            label: `Rekap Semester`,
            data: averages,
            borderColor: color.border,
            backgroundColor: color.bg,
            borderWidth: 2,
            pointRadius: 4,
            pointBackgroundColor: color.border,
            pointBorderColor: '#ffffff',
            pointBorderWidth: 1.5,
            fill: true
        }];

        return { labels: elementList.length ? elementList : ['-'], datasets };
    }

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
                label: function(context) {
                    const score = context.raw;
                    if (score === null || score === undefined) return null;
                    let label = `${context.dataset.label} (${context.label}): ${score}`;
                    if (score >= 5) label += ' (Sangat Menonjol)';
                    else if (score >= 4) label += ' (BSB)';
                    else if (score >= 3) label += ' (BSH)';
                    else if (score >= 2) label += ' (MB)';
                    else if (score >= 1) label += ' (BB)';
                    return label;
                }
            }
        }
    },
    scales: {
        r: {
            min: 0, max: 5,
            ticks: {
                stepSize: 1,
                callback: function(value) {
                    const labels = { 0: '', 1: 'BB', 2: 'MB', 3: 'BSH', 4: 'BSB', 5: 'SM' };
                    return labels[value] || value;
                },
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
</script>

<template>
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
        <div class="flex items-center gap-2 mb-6 justify-between">
            <div class="flex items-center gap-2">
                <h3 class="font-bold text-slate-700 text-sm uppercase">Grafik Perkembangan Belajar</h3>
            </div>

            <div class="flex items-center gap-2">
                <button @click="$emit('update:chartMode', 'weekly')" :class="[chartMode === 'weekly' ? 'bg-emerald-600 text-white' : 'bg-slate-50 text-slate-600', 'text-xs font-bold px-3 py-1 rounded-full transition-colors']">Mingguan</button>
                <button @click="$emit('update:chartMode', 'monthly')" :class="[chartMode === 'monthly' ? 'bg-emerald-600 text-white' : 'bg-slate-50 text-slate-600', 'text-xs font-bold px-3 py-1 rounded-full transition-colors']">Bulanan</button>
                <button @click="$emit('update:chartMode', 'semester')" :class="[chartMode === 'semester' ? 'bg-emerald-600 text-white' : 'bg-slate-50 text-slate-600', 'text-xs font-bold px-3 py-1 rounded-full transition-colors']">Semester</button>
            </div>
        </div>
        <div class="h-72 relative">
            <Radar 
                v-if="devChartData.datasets && devChartData.datasets.length > 0"
                :data="devChartData" 
                :options="devChartOptions" 
            />
            <div v-else class="text-center text-slate-400 py-20 flex flex-col items-center justify-center h-full">
                <PresentationChartLineIcon class="w-12 h-12 text-slate-200 mb-2" />
                <p class="text-xs font-bold uppercase tracking-widest">
                    {{ chartMode === 'weekly' ? 'Belum Ada Riwayat Penilaian Mingguan' : (chartMode === 'monthly' ? 'Belum Ada Riwayat Penilaian Bulan Ini' : 'Belum Ada Data Semester Ini') }}
                </p>
            </div>
        </div>
    </div>
</template>
