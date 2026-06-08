<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';

const page = usePage();

const props = defineProps({
    activeSiswa: Object,
    selectedJenis: String,
    selectedKelasId: [Number, String],
    tahunAjaranId: [Number, String],
    filters: Object,
    selectedBulan: String,
    selectedMinggu: [Number, String],
    selectedTanggal: String,
    curriculumItems: Object,
    penilaianData: Object,
    narasiMap: Object,
    weekRangeLabel: String,
    namaBulan: String,
    isNarasiOnlyMode: Boolean
});

const emit = defineEmits(['cancel', 'success']);

// Ambil narasi untuk tujuan+nilai tertentu
const getNarasi = (tujuanId, nilai) => {
    if (!nilai) return null;
    return props.narasiMap?.[tujuanId]?.[nilai] ?? null;
};

const buildNilai = (siswaId) => {
    const existing = props.penilaianData?.[siswaId]?.data_nilai ?? {};
    const result = {};
    Object.keys(props.curriculumItems || {}).forEach(elemen => {
        result[elemen] = {};
        (props.curriculumItems[elemen] || []).forEach(item => {
            const key = item.tujuan ?? item;
            result[elemen][key] = existing?.[elemen]?.[key] ?? null;
        });
    });
    return result;
};

const existing = props.penilaianData?.[props.activeSiswa.id];

const form = useForm({
    siswa_id:           props.activeSiswa.id,
    kelas_id:           props.selectedKelasId,
    tahun_ajaran_id:    props.tahunAjaranId,
    jenis:              props.selectedJenis,
    tanggal:            props.selectedJenis === 'Mingguan' ? props.filters.tanggal : (props.selectedJenis === 'Bulanan' ? (props.filters.tanggal || props.selectedTanggal) : null),
    tanggal_akhir:      props.selectedJenis === 'Mingguan' ? props.filters.tanggal_akhir : null,
    data_nilai:         buildNilai(props.activeSiswa.id),
    narasi_per_tujuan:  { ...(existing?.narasi_per_tujuan ?? {}) },
    catatan:            existing?.catatan ?? '',
    bulan:              props.selectedBulan,
    minggu:             props.selectedMinggu,
    fotos:              [],
});

// Generate local draft key
const localDraftKey = computed(() => {
    return `draft_penilaian_${props.activeSiswa.id}_${props.selectedKelasId}_${props.selectedJenis}_${props.selectedBulan}_${props.selectedMinggu}_${props.filters.tanggal || ''}`;
});

// Watch for changes to autosave to local storage
watch(() => form.data_nilai, (newVal) => {
    localStorage.setItem(localDraftKey.value + '_data_nilai', JSON.stringify(newVal));
}, { deep: true });
watch(() => form.narasi_per_tujuan, (newVal) => {
    localStorage.setItem(localDraftKey.value + '_narasi', JSON.stringify(newVal));
}, { deep: true });
watch(() => form.catatan, (newVal) => {
    localStorage.setItem(localDraftKey.value + '_catatan', newVal);
});

// Load draft from local storage on mount
onMounted(() => {
    const draftNilai = localStorage.getItem(localDraftKey.value + '_data_nilai');
    const draftNarasi = localStorage.getItem(localDraftKey.value + '_narasi');
    const draftCatatan = localStorage.getItem(localDraftKey.value + '_catatan');
    
    if (draftNilai) {
        const parsed = JSON.parse(draftNilai);
        Object.keys(parsed).forEach(elemen => {
            if (!form.data_nilai[elemen]) form.data_nilai[elemen] = {};
            Object.keys(parsed[elemen]).forEach(tujuan => {
                form.data_nilai[elemen][tujuan] = parsed[elemen][tujuan];
            });
        });
    }
    if (draftNarasi) {
        const parsedNarasi = JSON.parse(draftNarasi);
        Object.keys(parsedNarasi).forEach(id => {
            form.narasi_per_tujuan[id] = parsedNarasi[id];
        });
    }
    if (draftCatatan) {
        form.catatan = draftCatatan;
    }
});

const clearDraft = () => {
    localStorage.removeItem(localDraftKey.value + '_data_nilai');
    localStorage.removeItem(localDraftKey.value + '_narasi');
    localStorage.removeItem(localDraftKey.value + '_catatan');
};

// Manajemen foto
const fotoFiles = ref([]);
const fotoPreviews = ref([]);
const existingFotos = ref(existing?.fotos ?? []);
const fotoSizeAlert = ref(false);
const fotoSizeAlertFiles = ref([]);

const onFotoChange = (e) => {
    const files = Array.from(e.target.files);
    const MAX_SIZE = 5 * 1024 * 1024;
    const tooLarge = files.filter(f => f.size > MAX_SIZE);
    const valid    = files.filter(f => f.size <= MAX_SIZE);

    if (tooLarge.length > 0) {
        fotoSizeAlertFiles.value = tooLarge.map(f => f.name);
        fotoSizeAlert.value = true;
        setTimeout(() => { fotoSizeAlert.value = false; fotoSizeAlertFiles.value = []; }, 5000);
    }

    valid.forEach(f => {
        fotoFiles.value.push(f);
        fotoPreviews.value.push(URL.createObjectURL(f));
    });
    e.target.value = '';
};

const removeFotoPreview = (idx) => {
    fotoFiles.value.splice(idx, 1);
    fotoPreviews.value.splice(idx, 1);
};

const skala = [1, 2, 3, 4, 5];
const getSkalaColor = (val, selected) => {
    if (val !== selected) return 'bg-white text-slate-400 hover:bg-slate-50 border-transparent';
    const colors = {
        1: 'bg-rose-500 text-white shadow-rose-200 border-rose-600',
        2: 'bg-orange-500 text-white shadow-orange-200 border-orange-600',
        3: 'bg-amber-500 text-white shadow-amber-200 border-amber-600',
        4: 'bg-emerald-500 text-white shadow-emerald-200 border-emerald-600',
        5: 'bg-indigo-500 text-white shadow-indigo-200 border-indigo-600',
    };
    return colors[val] + ' shadow-md';
};

const isAllFilled = computed(() => {
    if (props.isNarasiOnlyMode) return true;
    let allFilled = true;
    Object.keys(props.curriculumItems || {}).forEach(elemen => {
        (props.curriculumItems[elemen] || []).forEach(item => {
            const key = item.tujuan ?? item;
            if (form.data_nilai[elemen]?.[key] == null) {
                allFilled = false;
            }
        });
    });
    return allFilled;
});

const validationError = ref(false);

const submit = (isDraft = false) => {
    if (!isDraft && !props.isNarasiOnlyMode && !isAllFilled.value) {
        validationError.value = true;
        setTimeout(() => validationError.value = false, 5000);
        
        if (!page.props.flash) page.props.flash = {};
        page.props.flash.error = 'Harap isi semua nilai sebelum menyimpannya secara final!';
        page.props.flash = { ...page.props.flash };
        
        return;
    }

    const postOptions = {
        onSuccess: () => {
            clearDraft();
            emit('success');
        },
    };

    const hasFotos = fotoFiles.value.length > 0;
    if (!hasFotos) {
        form.fotos = [];
        form.post(route('guru.penilaian.store'), postOptions);
    } else {
        form.fotos = fotoFiles.value;
        postOptions.forceFormData = true;
        form.post(route('guru.penilaian.store'), postOptions);
    }
};
</script>

<template>
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col">
            <div class="px-8 py-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-slate-50/10">
                <div>
                    <h2 class="font-bold text-slate-800 text-xl tracking-tight leading-none capitalize">{{ activeSiswa.nama_lengkap }}</h2>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-2">
                        Penilaian {{ selectedJenis }}
                        <template v-if="selectedJenis === 'Mingguan'"> &bull; {{ weekRangeLabel }}</template>
                        <template v-if="selectedJenis === 'Bulanan'"> &bull; {{ namaBulan }}</template>
                        <template v-if="!isNarasiOnlyMode"> &bull; Skala 1 - 5</template>
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <button @click="$emit('cancel')" class="px-5 py-2.5 text-[10px] font-bold text-slate-500 hover:text-slate-800 uppercase tracking-widest transition-colors mb-0">Batal</button>
                    <button @click="submit(true)" :disabled="form.processing"
                        class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-[10px] px-6 py-2.5 rounded-xl transition-all active:scale-95 disabled:opacity-50 tracking-widest uppercase mb-0 border border-slate-200">
                        Simpan Draft
                    </button>
                    <button @click="submit(false)" :disabled="form.processing"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[10px] px-8 py-2.5 rounded-xl transition-all shadow-lg shadow-emerald-50 active:scale-95 disabled:opacity-50 tracking-widest uppercase mb-0">
                        {{ form.processing ? 'Menyimpan...' : (isNarasiOnlyMode ? 'Simpan Narasi' : 'Simpan Final') }}
                    </button>
                </div>
            </div>

            <div class="p-8 space-y-10">
                <div v-if="validationError" class="bg-rose-50 border border-rose-200 rounded-xl px-4 py-3 text-[11px] font-medium text-rose-700 flex items-start gap-2 mb-4">
                    <div>
                        <p class="font-bold">Penilaian belum lengkap!</p>
                        <p class="mt-1 text-rose-600">Anda harus mengisi nilai untuk semua tujuan pembelajaran sebelum menyimpannya secara final. Jika ingin menyimpan sementara, gunakan tombol <strong>Simpan Draft</strong>.</p>
                    </div>
                </div>
                <div v-for="(tujuans, elemen) in curriculumItems" :key="elemen" class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-1 h-5 bg-indigo-600 rounded-full"></div>
                        <h4 class="text-[11px] font-bold text-slate-800 uppercase tracking-wider">Elemen: {{ elemen }}</h4>
                    </div>
                    
                    <div class="space-y-3">
                        <div v-for="item in tujuans" :key="item.id ?? item"
                            class="flex flex-col gap-3 p-5 rounded-xl bg-slate-50/50 border border-slate-100">
                            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                <p class="text-[13px] font-bold text-slate-600 leading-relaxed flex-1">{{ item.tujuan ?? item }}</p>
                                <div v-if="!isNarasiOnlyMode" class="flex gap-1 shrink-0 bg-white p-1 rounded-xl border border-slate-100 shadow-sm">
                                    <button v-for="s in skala" :key="s" type="button"
                                        @click="form.data_nilai[elemen][item.tujuan ?? item] = s"
                                        :class="['text-[11px] font-bold px-4 py-2 rounded-lg transition-all duration-200 min-w-[3rem] active:scale-95 border', getSkalaColor(s, form.data_nilai[elemen]?.[item.tujuan ?? item])]">{{ s }}</button>
                                </div>
                                <div v-else class="shrink-0">
                                    <span v-if="form.data_nilai[elemen]?.[item.tujuan ?? item] != null"
                                        :class="['text-[12px] font-extrabold px-5 py-2 rounded-xl border', getSkalaColor(form.data_nilai[elemen]?.[item.tujuan ?? item], form.data_nilai[elemen]?.[item.tujuan ?? item])]">
                                        Nilai: {{ form.data_nilai[elemen]?.[item.tujuan ?? item] }}
                                    </span>
                                    <span v-else class="text-[10px] font-bold text-slate-400 bg-slate-100 px-4 py-2 rounded-xl border border-slate-200">Belum Ada Nilai</span>
                                </div>
                            </div>
                            <div v-if="item.id && !isNarasiOnlyMode && form.data_nilai[elemen]?.[item.tujuan] != null" class="space-y-1">
                                <label class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block">Narasi</label>
                                <textarea
                                    :value="form.narasi_per_tujuan[item.id] !== undefined ? form.narasi_per_tujuan[item.id] : (getNarasi(item.id, form.data_nilai[elemen]?.[item.tujuan]) ?? '')"
                                    @input="form.narasi_per_tujuan[item.id] = $event.target.value"
                                    rows="2"
                                    :placeholder="getNarasi(item.id, form.data_nilai[elemen]?.[item.tujuan]) || 'Narasi belum tersedia untuk nilai ini'"
                                    class="w-full border-slate-200 rounded-xl px-3 py-2 text-xs font-medium text-slate-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 resize-none bg-white placeholder:text-slate-300 transition-all">
                                </textarea>
                            </div>
                            <div v-if="item.id && isNarasiOnlyMode" class="space-y-2">
                                <div v-if="form.narasi_per_tujuan[item.id]" class="bg-slate-50 border border-slate-100 rounded-xl px-4 py-2.5 text-[11px] text-slate-600">
                                    <span class="text-[9px] font-bold uppercase tracking-widest text-slate-400">Narasi Saat Ini:</span>
                                    <p class="mt-1">{{ form.narasi_per_tujuan[item.id] }}</p>
                                </div>
                                <label class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block mb-1">Edit Narasi</label>
                                <textarea v-model="form.narasi_per_tujuan[item.id]" rows="3" placeholder="Tulis atau edit narasi..." class="w-full border-slate-200 rounded-xl px-3 py-2 text-xs font-medium text-slate-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 resize-none bg-white placeholder:text-slate-300 transition-all"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="Object.keys(curriculumItems || {}).length === 0" class="py-10 text-center text-slate-400 font-medium">
                    Tidak ada poin penilaian yang tersedia.
                </div>

                <div class="pt-8 border-t border-slate-100 space-y-3">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Catatan Perkembangan</label>
                    <textarea v-model="form.catatan" rows="4" placeholder="Tuliskan catatan perkembangan anak di sini..."
                        class="w-full border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 resize-none bg-slate-50 placeholder:text-slate-300 transition-all"></textarea>
                </div>

                <div v-if="!isNarasiOnlyMode" class="pt-6 border-t border-slate-100 space-y-4">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Dokumentasi Foto</label>

                    <div v-if="existingFotos.length" class="grid grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
                        <div v-for="(f, i) in existingFotos" :key="i"
                            class="relative group aspect-square rounded-xl overflow-hidden border border-slate-200 bg-slate-100">
                            <img :src="'/storage/' + f" class="w-full h-full object-cover" />
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span class="text-[9px] text-white font-bold uppercase tracking-widest">Tersimpan</span>
                            </div>
                        </div>
                    </div>

                    <div v-if="fotoPreviews.length" class="grid grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
                        <div v-for="(prev, i) in fotoPreviews" :key="i"
                            class="relative group aspect-square rounded-xl overflow-hidden border-2 border-dashed border-emerald-300 bg-emerald-50">
                            <img :src="prev" class="w-full h-full object-cover" />
                            <button @click="removeFotoPreview(i)" type="button"
                                class="absolute top-1 right-1 bg-rose-600 text-white rounded-full w-5 h-5 text-xs font-bold shadow-sm opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                &times;
                            </button>
                        </div>
                    </div>

                    <div v-if="fotoSizeAlert" class="bg-rose-50 border border-rose-200 rounded-xl px-4 py-3 text-[11px] font-medium text-rose-700 flex items-start gap-2">
                        <span class="font-extrabold shrink-0">⚠</span>
                        <div>
                            <p class="font-bold">File berikut melebihi batas 5MB dan tidak dapat diupload:</p>
                            <ul class="list-disc list-inside mt-1 text-rose-600">
                                <li v-for="name in fotoSizeAlertFiles" :key="name">{{ name }}</li>
                            </ul>
                            <p class="mt-1 text-rose-500">Harap kompres atau pilih gambar berukuran kurang dari 5MB.</p>
                        </div>
                    </div>

                    <label class="flex flex-col items-center justify-center w-full h-28 border-2 border-dashed border-slate-200 rounded-xl cursor-pointer bg-slate-50 hover:bg-slate-100 transition-colors">
                        <svg class="w-7 h-7 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Klik untuk upload foto</p>
                        <p class="text-[9px] text-slate-300 mt-1">JPG, PNG, WEBP • Maks. 5MB per file</p>
                        <input type="file" multiple accept="image/*" class="hidden" @change="onFotoChange" />
                    </label>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button @click="submit(true)" :disabled="form.processing"
                        class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-[10px] px-8 py-3 rounded-xl transition-all active:scale-95 disabled:opacity-50 tracking-widest uppercase w-full md:w-auto border border-slate-200">
                        Simpan Draft
                    </button>
                    <button @click="submit(false)" :disabled="form.processing"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[10px] px-10 py-3 rounded-xl transition-all shadow-lg shadow-emerald-50 active:scale-95 disabled:opacity-50 tracking-widest uppercase w-full md:w-auto">
                        {{ form.processing ? 'Menyimpan...' : (isNarasiOnlyMode ? 'Simpan Narasi' : 'Simpan Final') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
