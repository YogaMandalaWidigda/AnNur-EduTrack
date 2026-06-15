<script setup>
import { computed } from 'vue';
import { PrinterIcon, XMarkIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    show: Boolean,
    siswa: Object,
    kelas: Object,
    tahunAjaran: Object,
    raport: Object,
    curriculumItems: Object,
    curriculumSections: Object,
    narasiData: Object,
    presensiRekap: Object,
    allFotos: Array,
    today: String,
    namaGuru: String,
    nip: String
});

defineEmits(['close']);

const curriculumSections = computed(() => {
    const source = props.raport?.curriculum_sections || {};
    const order = [
        { key: 'Intrakurikuler', label: 'Intrakurikuler' },
        { key: 'Kokurikuler', label: 'Kokurikuler' },
    ];

    return order.map(section => ({
        ...section,
        groups: source[section.key] || {},
    }));
});

const getNarasiText = (item) => props.narasiData?.[item.id] ?? props.narasiData?.[item.tujuan] ?? props.narasiData?.[item.nama] ?? '';

const buildRecapText = (tujuans) => {
    const items = Array.isArray(tujuans) ? tujuans : [];
    return items
        .map(getNarasiText)
        .filter(Boolean)
        .join(' ')
        .trim();
};
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0">
            <div v-if="show" class="raport-print-overlay fixed inset-0 z-[9999] flex items-start justify-center bg-black/70 backdrop-blur-sm overflow-y-auto py-8">

                <!-- Tombol Tutup & Cetak -->
                <div class="fixed top-4 right-4 flex gap-2 z-[10000] print-hide">
                    <button onclick="window.print()"
                        class="flex items-center gap-2 bg-slate-800 hover:bg-slate-900 text-white font-bold text-[10px] px-5 py-2.5 rounded-xl uppercase tracking-widest shadow-lg transition-all">
                        <PrinterIcon class="w-4 h-4" /> Cetak / PDF
                    </button>
                    <button @click="$emit('close')"
                        class="flex items-center gap-2 bg-white text-slate-700 hover:bg-slate-100 font-bold text-[10px] px-5 py-2.5 rounded-xl uppercase tracking-widest shadow-lg transition-all">
                        <XMarkIcon class="w-4 h-4" /> Tutup
                    </button>
                </div>

                <!-- DOKUMEN RAPORT -->
                <div class="raport-print bg-white shadow-2xl mx-auto mt-12"
                    style="position: relative; width: 794px; font-family: 'Times New Roman', Times, serif; font-size: 11pt; line-height: 1.5; padding: 48px 56px;">

                    <!-- WATERMARK -->
                    <div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); pointer-events: none; z-index: 0;">
                        <img src="/images/TK_REMOVE.png" alt="Watermark" style="width: 450px; opacity: 0.1; filter: grayscale(100%);" />
                    </div>

                    <!-- KOP -->
                    <div style="position: relative; z-index: 1; display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; border-bottom: 3px double black; padding-bottom: 10px;">
                        <img src="/images/TK_REMOVE.png" alt="Logo TK" style="width: 80px; height: auto;" />
                        <div style="text-align:center; flex: 1;">
                            <div style="font-size:14pt; font-weight:900; text-transform:uppercase; letter-spacing:0.5px;">TAMAN KANAK-KANAK ISLAM AN-NUR</div>
                            <div style="font-size:10pt;">Desa Bungur, Kecamatan Karangrejo, Kabupaten Tulungagung</div>
                            <div style="font-size:10pt; margin-bottom: 4px;">NSS : 002052618032 &nbsp;&nbsp;&nbsp;&nbsp; NPSN : 69838650 &nbsp;&nbsp;&nbsp;&nbsp; Kode Pos : 66253</div>
                        </div>
                        <div style="width: 80px;"></div>
                    </div>

                    <!-- CAPAIAN HASIL BELAJAR HEADER -->
                    <div style="font-weight:900; text-align:center; font-size:12pt; margin-bottom:14px; text-transform:uppercase;">CAPAIAN HASIL BELAJAR</div>

                    <!-- INFO SISWA (TABEL) -->
                    <table style="width:100%; border-collapse:collapse; margin-bottom:20px; font-size:10pt; border: 1px solid black;">
                        <tr>
                            <td style="border:1px solid black; padding: 4px 8px; width:20%;">Nama siswa</td>
                            <td style="border:1px solid black; padding: 4px 8px; width:30%; font-weight:900; text-transform:uppercase;">{{ siswa?.nama_lengkap }}</td>
                            <td style="border:1px solid black; padding: 4px 8px; width:20%;">Semester</td>
                            <td style="border:1px solid black; padding: 4px 8px; width:30%;">{{ tahunAjaran?.semester === 'Ganjil' ? 'I (Ganjil)' : 'II (Genap)' }}</td>
                        </tr>
                        <tr>
                            <td style="border:1px solid black; padding: 4px 8px;">Kelompok/Fase</td>
                            <td style="border:1px solid black; padding: 4px 8px;">{{ kelas?.nama }} / Pondasi</td>
                            <td style="border:1px solid black; padding: 4px 8px;">Tinggi badan</td>
                            <td style="border:1px solid black; padding: 4px 8px;">{{ siswa?.tb ?? '____' }} cm</td>
                        </tr>
                        <tr>
                            <td style="border:1px solid black; padding: 4px 8px;">Tahun pelajaran</td>
                            <td style="border:1px solid black; padding: 4px 8px;">{{ tahunAjaran?.nama }}</td>
                            <td style="border:1px solid black; padding: 4px 8px;">Berat badan</td>
                            <td style="border:1px solid black; padding: 4px 8px;">{{ siswa?.bb ?? '____' }} kg</td>
                        </tr>
                        <tr>
                            <td style="border:1px solid black; padding: 4px 8px;">NISN</td>
                            <td style="border:1px solid black; padding: 4px 8px;">{{ siswa?.nisn ?? '-' }}</td>
                            <td style="border:1px solid black; padding: 4px 8px;">Nomor Induk</td>
                            <td style="border:1px solid black; padding: 4px 8px;">{{ siswa?.nomor_induk ?? '-' }}</td>
                        </tr>
                    </table>

                    <!-- A. PERKEMBANGAN ANAK (HASIL BELAJAR) -->
                    <template v-for="section in curriculumSections" :key="section.key">
                        <div :style="section.key === 'Kokurikuler' ? 'page-break-before: always; margin-top: 8px;' : 'margin-top: 2px;'">
                            <div v-if="section.key === 'Intrakurikuler'" style="font-weight:700; text-decoration:underline; margin-bottom:6px;">
                                {{ section.label }}
                            </div>
                            <template v-if="section.key === 'Intrakurikuler'">
                                <table style="width:100%; border-collapse:collapse; margin-bottom:20px; font-size:10.5pt;">
                                    <tbody>
                                        <template v-for="(tujuans, elemen) in section.groups" :key="elemen">
                                            <tr>
                                                <td style="border:1px solid black; text-align:center; background-color:#fce4d6; font-weight:900; text-transform:uppercase; padding:6px 8px; font-size: 11pt;">
                                                    {{ elemen }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="border:1px solid black; vertical-align:top; padding:12px 16px; text-align:justify; line-height:1.7;">
                                                    <template v-for="item in tujuans" :key="item.id">
                                                        <p v-if="getNarasiText(item)" style="margin-bottom:12px; text-indent: 30px;">
                                                            {{ getNarasiText(item) }}
                                                        </p>
                                                    </template>
                                                    <p v-if="!tujuans.some(t => getNarasiText(t))" style="color:#aaa; font-style:italic; font-size:9pt; text-align:center;">
                                                        Narasi belum diisi.
                                                    </p>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr v-if="Object.keys(section.groups || {}).length === 0">
                                            <td style="border:1px solid black; vertical-align:top; padding:12px 16px; text-align:center; color:#aaa; font-style:italic; font-size:9pt;">
                                                Belum ada tujuan pembelajaran untuk bagian ini.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </template>

                            <template v-else>
                                <table style="width:100%; border-collapse:collapse; margin-bottom:20px; font-size:10.5pt;">
                                    <tbody>
                                        <tr>
                                            <td style="border:1px solid black; text-align:center; background-color:#dfa9b9; font-weight:900; text-transform:uppercase; padding:6px 8px; font-size: 11pt;">
                                                KOKURIKULER
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="border:1px solid black; vertical-align:top; padding:12px 16px; text-align:justify; line-height:1.7;">
                                                <template v-for="(tujuans, elemen) in section.groups" :key="elemen">
                                                    <template v-for="item in tujuans" :key="item.id">
                                                        <p v-if="getNarasiText(item)" style="margin-bottom:12px; text-indent: 30px;">
                                                            {{ getNarasiText(item) }}
                                                        </p>
                                                    </template>
                                                </template>
                                                <p v-if="Object.keys(section.groups || {}).length === 0" style="color:#aaa; font-style:italic; font-size:9pt; text-align:center;">
                                                    Belum ada tujuan pembelajaran untuk bagian ini.
                                                </p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </template>
                        </div>
                    </template>

                    <!-- C. KEHADIRAN -->
                    <div style="font-weight:700; text-decoration:underline; margin-bottom:6px;">C.&nbsp;&nbsp; Kehadiran</div>
                    <table style="margin-bottom:14px; font-size:10.5pt;">
                        <tr><td style="padding-left:16px; padding-right:32px;">Sakit</td><td style="text-decoration:underline;">:</td><td style="text-decoration:underline; padding-left:8px;">{{ presensiRekap?.sakit ?? 0 }} Hari</td></tr>
                        <tr><td style="padding-left:16px;">Ijin</td><td style="text-decoration:underline;">:</td><td style="text-decoration:underline; padding-left:8px;">{{ presensiRekap?.izin ?? 0 }} Hari</td></tr>
                        <tr><td style="padding-left:16px; white-space:nowrap;">Tanpa Keterangan</td><td style="text-decoration:underline;">:</td><td style="text-decoration:underline; padding-left:8px;">{{ (presensiRekap?.alpha ?? 0) > 0 ? presensiRekap.alpha + ' Hari' : '-' }}</td></tr>
                    </table>

                    <!-- D. KOMENTAR ORANG TUA -->
                    <div style="font-weight:700; text-decoration:underline; margin-bottom:6px;">D.&nbsp;&nbsp; Komentar Orang Tua</div>
                    <div style="border:1px solid black; min-height:80px; padding:8px 12px; margin-bottom:14px; font-size:10.5pt;">
                        {{ raport?.catatan_guru ?? '' }}
                    </div>

                    <!-- E. FOTO DOKUMENTASI -->
                    <template v-if="allFotos && allFotos.length > 0">
                        <div style="font-weight:700; text-decoration:underline; margin-bottom:8px;">E.&nbsp;&nbsp; Foto Dokumentasi</div>
                        <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:10px; margin-bottom:16px;">
                            <div v-for="(f, i) in allFotos.slice(0, 8)" :key="i" style="text-align:center;">
                                <div style="aspect-ratio:1; overflow:hidden; border:1px solid #ccc; border-radius:6px;">
                                    <img :src="'/storage/' + f.path" style="width:100%; height:100%; object-fit:cover;" />
                                </div>
                                <div style="font-size:8pt; color:#777; margin-top:3px;">{{ f.label }}</div>
                            </div>
                        </div>
                    </template>

                    <!-- TANDA TANGAN -->
                    <div style="display:flex; justify-content:space-between; margin-top:24px; font-size:10.5pt;">
                        <div style="text-align:center; width:220px;">
                            <div>Mengetahui</div>
                            <div style="text-decoration:underline;">Kepala TK ISLAM AN – NUR Bungur</div>
                            <div style="height:70px;"></div>
                            <div style="font-weight:900; text-decoration:underline;">SITI MALIKAH</div>
                            <div>NIGTY. 19670526 200106 2 001</div>
                        </div>
                        <div style="text-align:center; width:220px;">
                            <div>Tulungagung, {{ today }}</div>
                            <div>Guru Kelompok {{ kelas?.nama }}</div>
                            <div style="height:70px;"></div>
                            <div style="font-weight:900; text-decoration:underline; text-transform:uppercase;">{{ namaGuru }}</div>
                            <div v-if="nip">NIP. {{ nip }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<style>
@media print {
    /* Hide the entire app layout completely during print to prevent it from taking up empty space */
    #app {
        display: none !important;
    }

    /* Reset scroll and overflow for body and html during print */
    html, body {
        height: auto !important;
        overflow: visible !important;
        background: white !important;
    }

    /* Force the fixed modal backdrop container to be static and fully visible so children flow across pages */
    .raport-print-overlay {
        position: static !important;
        overflow: visible !important;
        height: auto !important;
        width: 100% !important;
        background: transparent !important;
        backdrop-filter: none !important;
        padding: 0 !important;
        margin: 0 !important;
        display: block !important;
    }

    /* Hapus header/footer browser (waktu, judul tab, URL, nomor halaman) */
    @page {
        size: A4;
        margin: 15mm 15mm;
    }

    /* Ensure the print overlay and its children are fully visible */
    .raport-print-overlay,
    .raport-print-overlay *,
    .raport-print,
    .raport-print * { 
        visibility: visible !important; 
    }

    /* PENTING: gunakan relative bukan fixed agar konten multi-halaman */
    .raport-print {
        position: relative !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 auto !important;
        box-shadow: none !important;
        background: white !important;
        overflow: visible !important;
        height: auto !important;
        font-size: 10pt !important;
        page-break-after: always !important;
    }

    /* Izinkan tabel menyambung antar halaman */
    table { page-break-inside: auto; }
    tr    { page-break-inside: avoid; }

    /* Sembunyikan tombol */
    .print-hide { display: none !important; }
}
</style>
