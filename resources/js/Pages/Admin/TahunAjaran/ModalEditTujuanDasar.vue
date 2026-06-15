<script setup>
import { watch } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import ModalDasar from '@/Components/ModalDasar.vue';
import InputTeks from '@/Components/InputTeks.vue';
import LabelInput from '@/Components/LabelInput.vue';
import PesanErrorInput from '@/Components/PesanErrorInput.vue';

const props = defineProps({
    show: Boolean,
    objective: Object,
    elements: Array,
    classes: Array
});

const emit = defineEmits(['close']);

const narasiSkala = [1, 2, 3, 4, 5];

const form = useForm({
    elemen_id: null,
    kelas_id: null,
    deskripsi: ''
});

const narasiForm = useForm({
    narasi: ''
});

const getNarasiByNilai = (nilai) => {
    return props.objective?.narasis?.find((item) => Number(item.nilai) === Number(nilai)) ?? null;
};

watch(() => props.objective, (newVal) => {
    if (newVal) {
        form.elemen_id = newVal.elemen_id;
        form.kelas_id = newVal.kelas_id;
        form.deskripsi = newVal.deskripsi;

        narasiSkala.forEach((nilai) => {
            const narasi = getNarasiByNilai(nilai);
            narasiForm[`narasi_${nilai}`] = narasi?.narasi || '';
        });
    }
}, { immediate: true });

const submit = () => {
    form.patch(route('admin.tahun-ajaran.tujuans.update', props.objective.id), {
        onSuccess: () => closeModalDasar(),
        preserveScroll: true
    });
};

const closeModalDasar = () => {
    emit('close');
};

const saveNarasi = (nilai) => {
    const narasi = (narasiForm[`narasi_${nilai}`] || '').trim();

    if (!narasi || !props.objective) return;

    const existingNarasi = getNarasiByNilai(nilai);

    narasiForm.narasi = narasi;

    if (existingNarasi) {
        router.patch(route('admin.narasi-penilaian.update', existingNarasi.id), {
            narasi,
        }, {
            preserveScroll: true,
            onSuccess: () => {
                narasiForm.reset('narasi');
            }
        });
        return;
    }

    router.post(route('admin.narasi-penilaian.store'), {
        tujuan_pembelajaran_id: props.objective.id,
        nilai,
        narasi,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            narasiForm.reset('narasi');
        }
    });
};
</script>

<template>
    <ModalDasar :show="show" @close="closeModalDasar" max-width="lg">
        <div class="p-8" v-if="objective">
            <h2 class="text-lg font-bold text-slate-800 mb-6 font-bold">Edit Tujuan Pembelajaran</h2>

            <form @submit.prevent="submit" class="space-y-5">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <LabelInput value="Elemen Master" class="text-xs font-semibold text-slate-600 mb-1" />
                        <select v-model="form.elemen_id" class="w-full border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 cursor-pointer bg-white">
                            <option :value="null">Umum (Tanpa Elemen)</option>
                            <option v-for="el in elements" :key="el.id" :value="el.id">{{ el.nama }}</option>
                        </select>
                        <PesanErrorInput :message="form.errors.elemen_id" class="mt-1" />
                    </div>
                    <div>
                        <LabelInput value="Target Kelas" class="text-xs font-semibold text-slate-600 mb-1" />
                        <select v-model="form.kelas_id" class="w-full border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 cursor-pointer bg-white">
                            <option :value="null">Semua Kelas</option>
                            <option v-for="kls in classes" :key="kls.id" :value="kls.id">Kelas {{ kls.nama }}</option>
                        </select>
                        <PesanErrorInput :message="form.errors.kelas_id" class="mt-1" />
                    </div>
                </div>

                <div>
                    <LabelInput value="Deskripsi Tujuan" class="text-xs font-semibold text-slate-600 mb-1" />
                    <textarea 
                        v-model="form.deskripsi" 
                        rows="5" 
                        class="w-full border-slate-200 rounded-xl py-3 px-4 text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all placeholder:text-slate-300 resize-none" 
                        required
                    ></textarea>
                    <PesanErrorInput :message="form.errors.deskripsi" class="mt-1" />
                </div>

                <div class="rounded-2xl border border-slate-100 bg-slate-50/60 p-5 space-y-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Narasi Penilaian Langsung</h3>
                        <p class="text-[11px] text-slate-400 font-medium mt-1 leading-relaxed">
                            Narasi di bawah ini disimpan langsung ke website untuk skala 1-5, tanpa perlu edit file Excel.
                        </p>
                    </div>

                    <div v-for="nilai in narasiSkala" :key="nilai" class="space-y-2">
                        <LabelInput :value="`Nilai ${nilai}`" class="text-xs font-semibold text-slate-600 mb-1" />
                        <textarea
                            v-model="narasiForm[`narasi_${nilai}`]"
                            rows="3"
                            class="w-full border-slate-200 rounded-xl py-3 px-4 text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all resize-none bg-white"
                            placeholder="Tulis narasi penilaian untuk skala ini"
                        ></textarea>
                        <div class="flex justify-end">
                            <button
                                type="button"
                                @click="saveNarasi(nilai)"
                                class="text-[10px] font-bold uppercase tracking-widest text-indigo-600 hover:text-indigo-800"
                                :disabled="narasiForm.processing"
                            >
                                Simpan Nilai {{ nilai }}
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-6">
                    <button type="button" @click="closeModalDasar" class="text-slate-500 px-4 py-2 text-sm font-medium hover:bg-slate-50 rounded-lg">Batal</button>
                    <button type="submit" :disabled="form.processing" class="bg-indigo-600 text-white px-6 py-2 rounded-lg text-sm font-bold shadow-lg shadow-indigo-50 hover:bg-indigo-700 disabled:opacity-50">
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                    </button>
                </div>
            </form>
        </div>
    </ModalDasar>
</template>

