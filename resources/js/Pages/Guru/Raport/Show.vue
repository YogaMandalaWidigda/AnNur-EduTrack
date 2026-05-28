<script setup>
import LayoutGuru from '@/Layouts/LayoutGuru.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { ArrowLeftIcon, PrinterIcon, CheckBadgeIcon, PencilSquareIcon, PhotoIcon, EyeIcon, XMarkIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    siswa: Object, kelas: Object, tahunAjaran: Object,
    raport: Object, raportDraft: Object, semesterPenilaian: Object,
    curriculumItems: Object, penilaianBulanan: Array, penilaianMingguan: Array,
    presensiRekap: Object, filters: Object,
});

const skalaLabel = { 1: 'BB', 2: 'MB', 3: 'BSH', 4: 'BSB', 5: '★' };
const editMode   = ref(!props.raport);
const showModal  = ref(false);

const form = useForm({
    siswa_id:          props.siswa?.id,
    kelas_id:          props.kelas?.id,
    tahun_ajaran_id:   props.tahunAjaran?.id,
    data_nilai:        props.raportDraft?.data_nilai ?? {},
    narasi_per_tujuan: props.raportDraft?.narasi_per_tujuan ?? {},
    catatan_guru:      props.raportDraft?.catatan_guru ?? '',
    status:            props.raport?.status ?? 'draft',
    fotos:             [],
});

const fotoFiles    = ref([]);
const fotoPreviews = ref([]);

const onFotoChange = (e) => {
    Array.from(e.target.files).forEach(f => {
        fotoFiles.value.push(f);
        fotoPreviews.value.push(URL.createObjectURL(f));
    });
};
const removeFotoPreview = (i) => { fotoFiles.value.splice(i, 1); fotoPreviews.value.splice(i, 1); };

const submit = (status = 'draft') => {
    form.status = status;
    form.fotos  = fotoFiles.value;
    form.post(route('guru.raport.store'), {
        forceFormData: true,
        onSuccess: () => { editMode.value = false; fotoFiles.value = []; fotoPreviews.value = []; },
    });
};

const publish = () => {
    if (!props.raport?.id) return;
    router.patch(route('guru.raport.publish', props.raport.id));
};

const getNilai  = (el, tj) => form.data_nilai?.[el]?.[tj] ?? null;
const getNarasi = (id)     => form.narasi_per_tujuan?.[id] ?? null;

// Narasi final untuk cetak
const narasiData = computed(() => {
    if (props.raport?.narasi_per_tujuan) return props.raport.narasi_per_tujuan;
    return props.semesterPenilaian?.narasi_per_tujuan ?? props.raportDraft?.narasi_per_tujuan ?? {};
});

// Semua foto: raport + mingguan
const allFotos = computed(() => [
    ...(props.raport?.fotos ?? []).map(f => ({ path: f, label: 'Raport' })),
    ...(props.penilaianMingguan ?? []).flatMap(p =>
        (p.fotos ?? []).map(f => ({
            path: f,
            label: new Date(p.tanggal).toLocaleDateString('id-ID', { day: '2-digit', month: 'short' }),
        }))
    ),
]);

const today    = new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
const namaGuru = computed(() => props.kelas?.guru?.name ?? '-');
const nip      = computed(() => props.kelas?.guru?.nip ?? '');

const backUrl = computed(() =>
    route('guru.raport.index') + '?kelas_id=' + props.kelas?.id + '&tahun_ajaran_id=' + props.tahunAjaran?.id
);
</script>

<template>
    <Head :title="'Raport – ' + siswa?.nama_lengkap" />
    <LayoutGuru>
        <template #title>
            <div class="flex items-center gap-2">
                <Link :href="backUrl" class="text-slate-400 hover:text-slate-600">
                    <ArrowLeftIcon class="w-5 h-5" />
                </Link>
                Raport Siswa
            </div>
        </template>

        <!-- TOOLBAR -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 mb-6 flex flex-wrap gap-3 items-center justify-between">
            <div>
                <h2 class="text-lg font-black text-slate-800 capitalize">{{ siswa?.nama_lengkap }}</h2>
                <div class="flex items-center gap-2 mt-1">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ kelas?.nama }} · {{ tahunAjaran?.nama }}</p>
                    <span :class="[
                        raport?.status === 'published' ? 'bg-emerald-50 text-emerald-600 border-emerald-200' :
                        raport?.status === 'final'     ? 'bg-amber-50 text-amber-600 border-amber-200' :
                        'bg-slate-50 text-slate-400 border-slate-200',
                        'text-[9px] font-bold px-2.5 py-1 rounded-lg border uppercase tracking-widest'
                    ]">{{ raport?.status === 'published' ? '✓ Publik' : raport?.status === 'final' ? 'Final' : raport ? 'Draft' : 'Belum Disimpan' }}</span>
                </div>
            </div>
            <div class="flex flex-wrap gap-2">
                <button @click="showModal = true"
                    class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-[10px] px-5 py-2.5 rounded-xl uppercase tracking-widest transition-all">
                    <EyeIcon class="w-3.5 h-3.5" /> Preview Cetak
                </button>
                <button @click="editMode = !editMode"
                    :class="editMode ? 'bg-slate-100 text-slate-600' : 'bg-amber-500 text-white'"
                    class="flex items-center gap-2 font-bold text-[10px] px-5 py-2.5 rounded-xl uppercase tracking-widest transition-all">
                    <PencilSquareIcon class="w-3.5 h-3.5" /> {{ editMode ? 'Batal Edit' : 'Edit' }}
                </button>
                <button v-if="editMode" @click="submit('draft')" :disabled="form.processing"
                    class="bg-slate-600 text-white font-bold text-[10px] px-5 py-2.5 rounded-xl uppercase tracking-widest disabled:opacity-50">
                    Draft
                </button>
                <button v-if="editMode" @click="submit('final')" :disabled="form.processing"
                    class="bg-emerald-600 text-white font-bold text-[10px] px-5 py-2.5 rounded-xl uppercase tracking-widest disabled:opacity-50">
                    {{ form.processing ? 'Menyimpan…' : 'Finalisasi' }}
                </button>
                <button v-if="raport && raport.status !== 'published'" @click="publish"
                    class="bg-emerald-600 text-white font-bold text-[10px] px-5 py-2.5 rounded-xl uppercase tracking-widest flex items-center gap-2">
                    <CheckBadgeIcon class="w-3.5 h-3.5" /> Publikasikan
                </button>
            </div>
        </div>

        <!-- FORM EDIT -->
        <div v-if="editMode" class="space-y-6 mb-6">
            <!-- Narasi Per Tujuan -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-8 py-5 border-b border-slate-50 bg-slate-50/20">
                    <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Edit Narasi Per Tujuan</h3>
                    <p class="text-[10px] text-slate-400 mt-1">Nilai dihitung otomatis. Hanya narasi yang dapat diedit.</p>
                </div>
                <div class="p-8 space-y-8">
                    <div v-for="(tujuans, elemen) in curriculumItems" :key="elemen" class="space-y-4">
                        <div class="flex items-center gap-2">
                            <div class="w-1 h-5 bg-indigo-600 rounded-full"></div>
                            <h4 class="text-[11px] font-bold text-slate-700 uppercase tracking-wider">{{ elemen }}</h4>
                        </div>
                        <div class="space-y-3">
                            <div v-for="item in tujuans" :key="item.id" class="rounded-xl border border-slate-100 overflow-hidden">
                                <div class="px-5 py-3 bg-slate-50/50 flex items-center justify-between gap-4">
                                    <p class="text-[12px] font-bold text-slate-700 flex-1">{{ item.tujuan }}</p>
                                    <span v-if="getNilai(elemen, item.tujuan)"
                                        class="text-[10px] font-bold bg-indigo-100 text-indigo-700 px-3 py-1 rounded-lg shrink-0">
                                        {{ skalaLabel[getNilai(elemen, item.tujuan)] }}
                                    </span>
                                    <span v-else class="text-[10px] text-slate-300 italic">Belum dinilai</span>
                                </div>
                                <div class="px-5 py-3">
                                    <textarea v-model="form.narasi_per_tujuan[item.id]" rows="3"
                                        :placeholder="'Narasi untuk ' + item.tujuan + '…'"
                                        class="w-full border-slate-200 rounded-xl px-4 py-2.5 text-[12px] text-slate-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 resize-none bg-white placeholder:text-slate-300 transition-all">
                                    </textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Catatan Guru -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">Catatan Guru</label>
                <textarea v-model="form.catatan_guru" rows="4"
                    placeholder="Catatan perkembangan umum anak selama satu semester…"
                    class="w-full border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 resize-none bg-slate-50 placeholder:text-slate-300 transition-all">
                </textarea>
            </div>

            <!-- Upload Foto -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">Foto Dokumentasi</label>
                <!-- Foto tersimpan -->
                <div v-if="raport?.fotos?.length" class="grid grid-cols-4 md:grid-cols-6 gap-3 mb-4">
                    <div v-for="(f, i) in raport.fotos" :key="i" class="aspect-square rounded-xl overflow-hidden border border-slate-200">
                        <img :src="'/storage/' + f" class="w-full h-full object-cover" />
                    </div>
                </div>
                <!-- Preview baru -->
                <div v-if="fotoPreviews.length" class="grid grid-cols-4 md:grid-cols-6 gap-3 mb-4">
                    <div v-for="(p, i) in fotoPreviews" :key="i"
                        class="relative group aspect-square rounded-xl overflow-hidden border-2 border-dashed border-emerald-300">
                        <img :src="p" class="w-full h-full object-cover" />
                        <button @click="removeFotoPreview(i)" type="button"
                            class="absolute top-1 right-1 bg-rose-600 text-white rounded-full w-5 h-5 text-xs font-bold opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">&times;</button>
                    </div>
                </div>
                <label class="flex flex-col items-center justify-center w-full h-24 border-2 border-dashed border-slate-200 rounded-xl cursor-pointer bg-slate-50 hover:bg-slate-100 transition-colors">
                    <PhotoIcon class="w-7 h-7 text-slate-300 mb-1" />
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Upload Foto</p>
                    <input type="file" multiple accept="image/*" class="hidden" @change="onFotoChange" />
                </label>
            </div>

            <!-- Tombol simpan bawah -->
            <div class="flex justify-end gap-3 pb-6">
                <button @click="submit('draft')" :disabled="form.processing"
                    class="bg-slate-600 hover:bg-slate-700 text-white font-bold text-[10px] px-8 py-3 rounded-xl uppercase tracking-widest disabled:opacity-50">
                    Simpan Draft
                </button>
                <button @click="submit('final')" :disabled="form.processing"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[10px] px-8 py-3 rounded-xl uppercase tracking-widest disabled:opacity-50">
                    {{ form.processing ? 'Menyimpan…' : 'Simpan & Finalisasi' }}
                </button>
            </div>
        </div>

        <!-- Jika belum ada data -->
        <div v-if="!editMode && !raport" class="bg-white rounded-2xl border border-slate-200 shadow-sm py-16 text-center">
            <p class="text-slate-400 italic text-sm">Raport belum dibuat. Klik <strong>Edit</strong> untuk memulai.</p>
        </div>

    </LayoutGuru>

    <!-- ============ MODAL PREVIEW CETAK ============ -->
    <Teleport to="body">
        <Transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0">
            <div v-if="showModal" class="raport-print-overlay fixed inset-0 z-[9999] flex items-start justify-center bg-black/70 backdrop-blur-sm overflow-y-auto py-8">

                <!-- Tombol Tutup & Cetak -->
                <div class="fixed top-4 right-4 flex gap-2 z-[10000] print-hide">
                    <button onclick="window.print()"
                        class="flex items-center gap-2 bg-slate-800 hover:bg-slate-900 text-white font-bold text-[10px] px-5 py-2.5 rounded-xl uppercase tracking-widest shadow-lg transition-all">
                        <PrinterIcon class="w-4 h-4" /> Cetak / PDF
                    </button>
                    <button @click="showModal = false"
                        class="flex items-center gap-2 bg-white text-slate-700 hover:bg-slate-100 font-bold text-[10px] px-5 py-2.5 rounded-xl uppercase tracking-widest shadow-lg transition-all">
                        <XMarkIcon class="w-4 h-4" /> Tutup
                    </button>
                </div>

                <!-- DOKUMEN RAPORT -->
                <div class="raport-print bg-white shadow-2xl mx-auto mt-12"
                    style="width: 794px; font-family: 'Times New Roman', Times, serif; font-size: 11pt; line-height: 1.5; padding: 48px 56px;">

                    <!-- KOP -->
                    <div style="text-align:center; margin-bottom: 12px;">
                        <div style="font-size:14pt; font-weight:900; text-transform:uppercase; letter-spacing:0.5px;">LAPORAN HASIL PERKEMBANGAN PESERTA DIDIK</div>
                        <div style="font-size:13pt; font-weight:900; text-transform:uppercase;">TK ISLAM AN-NUR BUNGUR</div>
                        <div style="border-top: 4px solid black; margin-top: 10px;"></div>
                        <div style="border-top: 1px solid black; margin-top: 2px;"></div>
                    </div>

                    <!-- INFO SISWA -->
                    <table style="width:100%; margin-bottom:14px; font-size:11pt;">
                        <tr>
                            <td style="width:46%; vertical-align:top; padding-right:16px;">
                                <table>
                                    <tr>
                                        <td style="white-space:nowrap; padding-right:6px;">Nama Peserta didik</td>
                                        <td style="padding-right:6px;">:</td>
                                        <td style="font-weight:900; text-transform:uppercase;">{{ siswa?.nama_lengkap }}</td>
                                    </tr>
                                    <tr>
                                        <td style="text-decoration:underline; white-space:nowrap;">Nomor induk</td>
                                        <td style="padding-right:6px;">:</td>
                                        <td>{{ siswa?.nomor_induk }}</td>
                                    </tr>
                                    <tr>
                                        <td>NISN</td>
                                        <td style="padding-right:6px;">:</td>
                                        <td>{{ siswa?.nisn }}</td>
                                    </tr>
                                </table>
                            </td>
                            <td style="vertical-align:top;">
                                <table>
                                    <tr><td style="padding-right:6px; white-space:nowrap;">Kelompok</td><td style="padding-right:6px;">:</td><td>{{ kelas?.nama }}</td></tr>
                                    <tr><td style="padding-right:6px;">Semester</td><td style="padding-right:6px;">:</td><td>{{ tahunAjaran?.semester ?? 'GANJIL' }}</td></tr>
                                    <tr><td style="padding-right:6px; white-space:nowrap;">Tahun Pelajaran</td><td style="padding-right:6px;">:</td><td>{{ tahunAjaran?.nama }}</td></tr>
                                </table>
                            </td>
                        </tr>
                    </table>

                    <!-- A. PERKEMBANGAN ANAK -->
                    <div style="font-weight:700; text-decoration:underline; margin-bottom:6px;">A.&nbsp;&nbsp; Perkembangan Anak</div>
                    <table style="width:100%; border-collapse:collapse; margin-bottom:14px; font-size:10.5pt;">
                        <tbody>
                            <tr v-for="(tujuans, elemen, idx) in curriculumItems" :key="elemen">
                                <td style="border:1px solid black; text-align:center; vertical-align:middle; width:32px; padding:6px 4px; font-weight:700;">
                                    {{ Object.keys(curriculumItems).indexOf(String(elemen)) + 1 }}
                                </td>
                                <td style="border:1px solid black; text-align:center; vertical-align:middle; width:110px; padding:6px 8px; font-weight:900; text-transform:uppercase; line-height:1.3;">
                                    {{ elemen }}
                                </td>
                                <td style="border:1px solid black; vertical-align:top; padding:8px 12px; text-align:justify; line-height:1.7;">
                                    <template v-for="item in tujuans" :key="item.id">
                                        <p v-if="narasiData[item.id]" style="margin-bottom:4px;">
                                            {{ narasiData[item.id] }}
                                        </p>
                                    </template>
                                    <p v-if="!tujuans.some(t => narasiData[t.id])" style="color:#aaa; font-style:italic; font-size:9pt;">
                                        Narasi belum diisi.
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- B. PERTUMBUHAN ANAK -->
                    <div style="font-weight:700; text-decoration:underline; margin-bottom:6px;">B.&nbsp;&nbsp; Pertumbuhan Anak</div>
                    <table style="margin-bottom:14px; font-size:10.5pt;">
                        <tr><td style="padding-left:16px; padding-right:32px;">Berat Badan</td><td>:</td><td style="text-decoration:underline; padding-left:8px;">{{ siswa?.bb ?? '____' }} kg</td></tr>
                        <tr><td style="padding-left:16px;">Tinggi Badan</td><td>:</td><td style="text-decoration:underline; padding-left:8px;">{{ siswa?.tb ?? '____' }} cm</td></tr>
                        <tr><td style="padding-left:16px;">Lingkar kepala</td><td style="text-decoration:underline;">:</td><td style="text-decoration:underline; padding-left:8px;">{{ siswa?.lk ?? '____' }} cm</td></tr>
                    </table>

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
                    <template v-if="allFotos.length > 0">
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
    }

    /* Izinkan tabel menyambung antar halaman */
    table { page-break-inside: auto; }
    tr    { page-break-inside: avoid; }

    /* Sembunyikan tombol */
    .print-hide { display: none !important; }
}
</style>
