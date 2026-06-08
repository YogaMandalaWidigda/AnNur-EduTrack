<script setup>
import LayoutGuru from '@/Layouts/LayoutGuru.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref, computed, watch, onMounted } from 'vue';
import Breadcrumb from '@/Components/Breadcrumb.vue';
import { CheckBadgeIcon, PencilSquareIcon, PhotoIcon, EyeIcon } from '@heroicons/vue/24/outline';
import PrintRaportModal from './Components/PrintRaportModal.vue';

const props = defineProps({
    siswa: Object, kelas: Object, tahunAjaran: Object,
    raport: Object, raportDraft: Object, semesterPenilaian: Object,
    curriculumItems: Object, penilaianBulanan: Array, penilaianMingguan: Array,
    curriculumSections: Object, presensiRekap: Object, filters: Object,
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

// Draft lokal menggunakan Local Storage
const localDraftKey = computed(() => `draft_raport_${props.siswa?.id}_${props.kelas?.id}_${props.tahunAjaran?.id}`);

watch(() => form.narasi_per_tujuan, (newVal) => {
    localStorage.setItem(localDraftKey.value + '_narasi', JSON.stringify(newVal));
}, { deep: true });
watch(() => form.catatan_guru, (newVal) => {
    localStorage.setItem(localDraftKey.value + '_catatan', newVal);
});

onMounted(() => {
    const draftNarasi = localStorage.getItem(localDraftKey.value + '_narasi');
    const draftCatatan = localStorage.getItem(localDraftKey.value + '_catatan');
    
    if (draftNarasi) {
        const parsed = JSON.parse(draftNarasi);
        Object.keys(parsed).forEach(id => {
            form.narasi_per_tujuan[id] = parsed[id];
        });
    }
    if (draftCatatan) {
        form.catatan_guru = draftCatatan;
    }
});

const clearDraft = () => {
    localStorage.removeItem(localDraftKey.value + '_narasi');
    localStorage.removeItem(localDraftKey.value + '_catatan');
};

const isAllFilled = computed(() => {
    let allFilled = true;
    if (!form.catatan_guru || form.catatan_guru.trim() === '') allFilled = false;
    
    Object.keys(props.curriculumItems || {}).forEach(elemen => {
        (props.curriculumItems[elemen] || []).forEach(item => {
            if (!form.narasi_per_tujuan[item.id] || form.narasi_per_tujuan[item.id].trim() === '') {
                allFilled = false;
            }
        });
    });
    return allFilled;
});

const validationError = ref(false);

const submit = (status = 'draft') => {
    if (status === 'final' && !isAllFilled.value) {
        validationError.value = true;
        setTimeout(() => validationError.value = false, 5000);
        return;
    }

    form.status = status;
    form.fotos  = fotoFiles.value;
    form.post(route('guru.raport.store'), {
        forceFormData: true,
        onSuccess: () => { 
            clearDraft();
            editMode.value = false; 
            fotoFiles.value = []; 
            fotoPreviews.value = []; 
        },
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
            Raport Siswa
        </template>

        <Breadcrumb :items="[
            { label: 'Raport Siswa', href: backUrl },
            { label: siswa?.nama_lengkap ?? 'Detail Raport' }
        ]" />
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
                <button v-if="semesterPenilaian" @click="showModal = true"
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
            <div v-if="validationError" class="bg-rose-50 border border-rose-200 rounded-xl px-4 py-3 text-[11px] font-medium text-rose-700 flex items-start gap-2 mb-4">
                <span class="font-extrabold shrink-0">⚠</span>
                <div>
                    <p class="font-bold">Raport belum lengkap!</p>
                    <p class="mt-1 text-rose-600">Anda harus mengisi semua narasi dan catatan guru sebelum menyimpannya secara final. Jika ingin menyimpan sementara, gunakan tombol <strong>Draft</strong>.</p>
                </div>
            </div>
            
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
    <PrintRaportModal
        :show="showModal"
        :siswa="siswa"
        :kelas="kelas"
        :tahunAjaran="tahunAjaran"
        :raport="raport"
        :curriculumItems="curriculumItems"
        :curriculumSections="curriculumSections"
        :narasiData="narasiData"
        :presensiRekap="presensiRekap"
        :allFotos="allFotos"
        :today="today"
        :namaGuru="namaGuru"
        :nip="nip"
        @close="showModal = false"
    />
</template>
