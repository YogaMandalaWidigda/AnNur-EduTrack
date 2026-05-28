<script setup>
import { XMarkIcon } from '@heroicons/vue/24/outline';
import ModalDasar from '@/Components/ModalDasar.vue';

const props = defineProps({
    show: Boolean,
    student: Object
});

const emit = defineEmits(['close']);

const closeModalDasar = () => {
    emit('close');
};

const formatDate = (dateString) => {
    if (!dateString) return '-';
    try {
        const date = new Date(dateString);
        return new Intl.DateTimeFormat('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(date);
    } catch (e) {
        return dateString;
    }
};
</script>

<template>
    <ModalDasar :show="show" @close="closeModalDasar" maxWidth="lg">
        <div class="p-6">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-slate-900">Detail Informasi Siswa</h2>
                <button @click="closeModalDasar" class="p-1 text-slate-400 hover:text-slate-600 transition-colors">
                    <XMarkIcon class="w-6 h-6" />
                </button>
            </div>

            <div v-if="student" class="space-y-4">
                <!-- Row 1: Nama Lengkap -->
                <div class="border-b border-slate-200 pb-4">
                    <p class="text-xs font-semibold text-slate-500 uppercase mb-1">Nama Lengkap</p>
                    <p class="text-sm font-semibold text-slate-800">{{ student.nama_lengkap }}</p>
                </div>

                <!-- Row 2: NI/NIK & Jenis Kelamin -->
                <div class="grid grid-cols-2 gap-4 border-b border-slate-200 pb-4">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase mb-1">NI / NIK</p>
                        <p class="text-sm font-semibold text-slate-800">{{ student.nomor_induk || '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase mb-1">Jenis Kelamin</p>
                        <p class="text-sm font-semibold text-slate-800">{{ student.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                    </div>
                </div>

                <!-- Row 3: Tempat, Tanggal Lahir -->
                <div class="border-b border-slate-200 pb-4">
                    <p class="text-xs font-semibold text-slate-500 uppercase mb-1">Tempat, Tanggal Lahir</p>
                    <p class="text-sm font-semibold text-slate-800">{{ student.tempat_lahir }}, {{ formatDate(student.tanggal_lahir) }}</p>
                </div>

                <!-- Row 4: Nama Ayah & Nama Ibu -->
                <div class="grid grid-cols-2 gap-4 border-b border-slate-200 pb-4">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase mb-1">Nama Ayah</p>
                        <p class="text-sm font-semibold text-slate-800">{{ student.nama_ayah || '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase mb-1">Nama Ibu</p>
                        <p class="text-sm font-semibold text-slate-800">{{ student.nama_ibu || '-' }}</p>
                    </div>
                </div>

                <!-- Row 5: Telepon -->
                <div class="border-b border-slate-200 pb-4">
                    <p class="text-xs font-semibold text-slate-500 uppercase mb-1">Telepon</p>
                    <p class="text-sm font-semibold text-teal-600">{{ student.no_hp || '-' }}</p>
                </div>

                <!-- Row 6: Alamat -->
                <div class="border-b border-slate-200 pb-4">
                    <p class="text-xs font-semibold text-slate-500 uppercase mb-1">Alamat</p>
                    <p class="text-sm text-slate-700">{{ student.alamat_jalan || '-' }}</p>
                </div>

                <!-- Row 7: Berat, Tinggi, Kepala -->
                <div class="grid grid-cols-3 gap-4 pb-4">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase mb-1">Berat</p>
                        <p class="text-sm font-semibold text-slate-800">{{ student.bb || '-' }} kg</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase mb-1">Tinggi</p>
                        <p class="text-sm font-semibold text-slate-800">{{ student.tb || '-' }} cm</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase mb-1">Kepala</p>
                        <p class="text-sm font-semibold text-slate-800">{{ student.lk || '-' }} cm</p>
                    </div>
                </div>
            </div>

            <!-- Footer: Tutup Button -->
            <div class="mt-6 flex justify-end">
                <button @click="closeModalDasar" class="bg-slate-200 text-slate-700 px-5 py-2 rounded-lg text-xs font-bold uppercase tracking-wide hover:bg-slate-300 transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </ModalDasar>
</template>

