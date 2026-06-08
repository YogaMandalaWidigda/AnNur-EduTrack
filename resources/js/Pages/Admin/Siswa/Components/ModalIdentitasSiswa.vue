<script setup>
import { XMarkIcon, PrinterIcon } from '@heroicons/vue/24/outline';
import ModalDasar from '@/Components/ModalDasar.vue';

const props = defineProps({
    show: Boolean,
    student: Object
});

const emit = defineEmits(['close']);

const close = () => {
    emit('close');
};

const print = () => {
    const printContent = document.getElementById('print-area').innerHTML;
    const styles = Array.from(document.querySelectorAll('style, link[rel="stylesheet"]'))
        .map(style => style.outerHTML)
        .join('');

    const printWindow = window.open('', '_blank');
    if (printWindow) {
        printWindow.document.write(`
            <html>
                <head>
                    <title>Cetak Identitas Siswa</title>
                    ${styles}
                    <style>
                        @page { size: A4; margin: 2cm; }
                        body { background: white !important; margin: 0; padding: 0; font-family: 'Times New Roman', Times, serif; color: black; }
                    </style>
                </head>
                <body>
                    ${printContent}
                </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.focus();
        // Beri sedikit jeda agar stylesheet selesai dimuat
        setTimeout(() => {
            printWindow.print();
            printWindow.close();
        }, 500);
    } else {
        alert('Tolong izinkan popup untuk mencetak dokumen.');
    }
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

const getTanggalSekarang = () => {
    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const date = new Date();
    return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
};
</script>

<template>
    <ModalDasar :show="show" @close="close" maxWidth="2xl">
        <div class="print-container">
            <!-- Header (Hanya tampil di layar) -->
            <div class="flex items-center justify-between p-4 border-b border-slate-100 print:hidden">
                <h2 class="text-lg font-bold text-slate-800">Unduh Identitas Siswa</h2>
                <div class="flex items-center gap-2">
                    <button @click="print" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2">
                        <PrinterIcon class="w-4 h-4" /> Cetak
                    </button>
                    <button @click="close" class="p-2 text-slate-400 hover:bg-slate-50 hover:text-slate-600 rounded-xl transition-all">
                        <XMarkIcon class="w-5 h-5" />
                    </button>
                </div>
            </div>

            <!-- Konten yang Dicetak -->
            <div id="print-area" class="p-8 bg-white min-h-[800px] relative font-serif text-[15px] leading-relaxed text-black" style="font-family: 'Times New Roman', Times, serif;">
                <!-- Watermark Logo -->
                <div class="absolute inset-0 flex items-center justify-center opacity-10 pointer-events-none">
                    <img src="/images/TK_REMOVE.png" alt="Logo" class="w-4/5 max-w-lg grayscale" />
                </div>

                <div class="text-center font-bold text-lg mb-8 tracking-wide">
                    IDENTITAS PESERTA DIDIK
                </div>

                <div v-if="student" class="space-y-1 pl-4 z-10 relative">
                    <!-- 1. Nama Peserta Didik -->
                    <div class="flex items-start">
                        <div class="w-8">1.</div>
                        <div class="w-48">Nama Peserta Didik</div>
                        <div>:</div>
                    </div>
                    <div class="flex items-start pl-8">
                        <div class="w-48">- Nama Lengkap</div>
                        <div class="uppercase">: {{ student.nama_lengkap || '-' }}</div>
                    </div>
                    <div class="flex items-start pl-8 mb-2">
                        <div class="w-48">- Nama Panggilan</div>
                        <div class="uppercase">: {{ student.nama_panggilan || '-' }}</div>
                    </div>

                    <!-- 2. Nomor Induk -->
                    <div class="flex items-start">
                        <div class="w-8">2.</div>
                        <div class="w-48">Nomor Induk</div>
                        <div>: {{ student.nomor_induk || '-' }}</div>
                    </div>

                    <!-- 3. NISN -->
                    <div class="flex items-start">
                        <div class="w-8">3.</div>
                        <div class="w-48">NISN</div>
                        <div>: {{ student.nisn || '-' }}</div>
                    </div>

                    <!-- 4. Tempat, Tanggal Lahir -->
                    <div class="flex items-start">
                        <div class="w-8">4.</div>
                        <div class="w-48">Tempat,Tanggal Lahir</div>
                        <div>: {{ student.tempat_lahir || '-' }}, {{ formatDate(student.tanggal_lahir) }}</div>
                    </div>

                    <!-- 5. Jenis Kelamin -->
                    <div class="flex items-start">
                        <div class="w-8">5.</div>
                        <div class="w-48">Jenis Kelamin</div>
                        <div>: {{ student.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                    </div>

                    <!-- 6. Anak ke -->
                    <div class="flex items-start">
                        <div class="w-8">6.</div>
                        <div class="w-48">Anak ke</div>
                        <div>: {{ student.anak_ke || '-' }}</div>
                    </div>

                    <!-- 7. Agama -->
                    <div class="flex items-start">
                        <div class="w-8">7.</div>
                        <div class="w-48">Agama</div>
                        <div>: {{ student.agama || '-' }}</div>
                    </div>

                    <!-- 8. Alamat Rumah -->
                    <div class="flex items-start mb-2">
                        <div class="w-8">8.</div>
                        <div class="w-48">Alamat Rumah</div>
                        <div class="flex-1">
                            <div>: {{ student.alamat_jalan || '-' }}</div>
                            <div class="pl-2">Kec. {{ student.alamat_kecamatan || '-' }}, Kab. {{ student.alamat_kabupaten || 'Tulungagung' }}</div>
                        </div>
                    </div>

                    <!-- 9. Orang Tua -->
                    <div class="flex items-start">
                        <div class="w-8">9.</div>
                        <div class="w-48">Orang Tua</div>
                        <div>:</div>
                    </div>
                    <div class="flex items-start pl-8">
                        <div class="w-48">- Ayah</div>
                        <div class="uppercase">: {{ student.nama_ayah || '-' }}</div>
                    </div>
                    <div class="flex items-start pl-8 mb-2">
                        <div class="w-48">- Ibu</div>
                        <div class="uppercase">: {{ student.nama_ibu || '-' }}</div>
                    </div>

                    <!-- 10. Pekerjaan Orang Tua -->
                    <div class="flex items-start">
                        <div class="w-8">10.</div>
                        <div class="w-48">Pekerjaan Orang Tua</div>
                        <div>:</div>
                    </div>
                    <div class="flex items-start pl-8">
                        <div class="w-48">- Ayah</div>
                        <div>: {{ student.pekerjaan_ayah || '-' }}</div>
                    </div>
                    <div class="flex items-start pl-8 mb-8">
                        <div class="w-48">- Ibu</div>
                        <div>: {{ student.pekerjaan_ibu || '-' }}</div>
                    </div>
                </div>

                <!-- Footer (Foto & Tanda Tangan) -->
                <div class="flex justify-between items-end mt-12 px-8 z-10 relative">
                    <!-- Area Foto 3x4 -->
                    <div class="w-[3cm] h-[4cm] border-2 border-black flex items-center justify-center bg-gray-100 text-gray-400 text-sm">
                        Foto 3x4
                    </div>

                    <!-- Tanda Tangan -->
                    <div class="text-center w-64">
                        <p class="mb-1">Tulungagung, {{ getTanggalSekarang() }}</p>
                        <p class="mb-20">Kepala TK ISLAM AN-NUR Bungur</p>
                        
                        <p class="font-bold underline">SITI MALIKAH</p>
                        <p class="font-bold">NIGTY. 19670526 200106 2 001</p>
                    </div>
                </div>
            </div>
        </div>
    </ModalDasar>
</template>


