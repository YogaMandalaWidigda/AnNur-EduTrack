<script setup>
import LayoutAdmin from '@/Layouts/LayoutAdmin.vue';
import { Head } from '@inertiajs/vue3';
import StatCards from './Components/StatCards.vue';
import KelasTimelineCards from './Components/KelasTimelineCards.vue';
import ProgressPenilaian from './Components/ProgressPenilaian.vue';

defineProps({
    stats: Object,
    kelasData: Array,
    presensiMonth: Object,
    recentTimeline: Array,
    kelasList: Array,
    progressData: Array,
    progress_filters: Object,
});
</script>

<template>
    <Head title="Dashboard Admin" />
    <LayoutAdmin>
        <template #title>Dashboard</template>

        <div class="space-y-7 pb-10">
            <!-- Statistik Utama -->
            <StatCards :stats="stats" />

            <!-- Kelas Aktif & Timeline Terbaru -->
            <KelasTimelineCards :kelasList="kelasList" :recentTimeline="recentTimeline" />

            <!-- Progress Penilaian -->
            <ProgressPenilaian :progressData="progressData" :progressFilters="progress_filters" />
        </div>
    </LayoutAdmin>
</template>
