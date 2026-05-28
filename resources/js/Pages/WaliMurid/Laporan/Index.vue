<script setup>
import LayoutWali from '@/Layouts/LayoutWali.vue';
import { Head, Link } from '@inertiajs/vue3';
import { DocumentTextIcon, EyeIcon, ArrowDownTrayIcon, InboxIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    laporan: Array
});

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
};
</script>

<template>
    <Head title="E-Raport Digital" />

    <LayoutWali>
        <template #title>E-Raport Digital</template>
        
        <div class="space-y-6">
            <div v-for="rep in laporan" :key="rep.id" class="bg-white rounded-[2rem] p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6 hover:shadow-md transition-all">
                <div class="flex items-center gap-6">
                    <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <DocumentTextIcon class="w-7 h-7" />
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-gray-800 uppercase tracking-wide">Raport {{ rep.siswa?.nama_lengkap }}</h3>
                        <p class="text-[11px] font-bold text-gray-400 mt-1 uppercase tracking-widest">
                            Semester {{ rep.tahun_ajaran?.nama }} • {{ rep.kurikulum?.nama }}
                        </p>
                        <p class="text-[10px] font-bold text-green-500 mt-1 uppercase tracking-widest">Diterbitkan: {{ formatDate(rep.created_at) }}</p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button class="flex-1 md:flex-none bg-green-500 hover:bg-green-600 text-white font-extrabold px-6 py-3 rounded-xl text-xs transition-all uppercase tracking-widest flex items-center justify-center gap-2">
                        <EyeIcon class="w-4 h-4" />
                        Pratinjau
                    </button>
                    <button class="flex-1 md:flex-none border border-gray-200 hover:bg-gray-50 text-gray-600 font-extrabold px-6 py-3 rounded-xl text-xs transition-all uppercase tracking-widest flex items-center justify-center gap-2">
                        <ArrowDownTrayIcon class="w-4 h-4" />
                        Unduh PDF
                    </button>
                </div>
            </div>

            <div v-if="laporan.length === 0" class="bg-white rounded-[2.5rem] p-16 text-center border-2 border-dashed border-gray-100">
                <div class="w-20 h-20 rounded-[2.5rem] bg-gray-50 flex items-center justify-center mx-auto mb-6 text-gray-200">
                    <InboxIcon class="w-10 h-10" />
                </div>
                <p class="text-gray-400 font-extrabold uppercase tracking-widest text-sm">Belum ada raport tersedia</p>
                <p class="text-[10px] text-gray-400 mt-2 uppercase">Laporan akan muncul di sini setelah guru mengesahkan penilaian semester</p>
            </div>
        </div>
    </LayoutWali>
</template>


