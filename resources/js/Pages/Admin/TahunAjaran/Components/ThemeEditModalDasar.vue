<script setup>
import { useForm } from '@inertiajs/vue3';
import { watch } from 'vue';
import ModalDasar from '@/Components/ModalDasar.vue';
import InputTeks from '@/Components/InputTeks.vue';
import LabelInput from '@/Components/LabelInput.vue';
import PesanErrorInput from '@/Components/PesanErrorInput.vue';

const props = defineProps({
    show: Boolean,
    tema: Object
});

const emit = defineEmits(['close', 'success']);

const DEFAULT_FORM = {
    nama: '',
    jenis: 'Intrakurikuler',
    semester: 'Ganjil',
};

const form = useForm({ ...DEFAULT_FORM });

const fillForm = (tema) => {
    form.nama = tema.nama;
    form.jenis = tema.jenis;
    form.semester = tema.semester;
    form.clearErrors();
};

const resetForm = () => {
    form.reset();
    form.clearErrors();
    Object.assign(form, { ...DEFAULT_FORM });
};

watch(() => [props.show, props.tema], ([show]) => {
    if (!show) {
        resetForm();
        return;
    }

    if (props.tema) {
        fillForm(props.tema);
    } else {
        resetForm();
    }
});

const submit = () => {
    form.patch(route('admin.tahun-ajaran.temas.update', props.tema.id), {
        onSuccess: () => {
            emit('success');
            closeModalDasar();
        }
    });
};

const closeModalDasar = () => {
    emit('close');
    resetForm();
};
</script>

<template>
    <ModalDasar :show="show" @close="closeModalDasar" max-width="lg">
        <div class="p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-lg font-bold text-slate-800">Edit Tema Pembelajaran</h2>
                <button
                    type="button"
                    @click="closeModalDasar"
                    class="rounded-xl bg-slate-50 p-2 text-slate-400 transition-colors hover:bg-slate-100 hover:text-slate-600"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form @submit.prevent="submit" class="space-y-5">
                <div>
                    <LabelInput for="edit_nama" value="Nama Tema" class="text-xs font-semibold text-slate-600 mb-1" />
                    <InputTeks id="edit_nama" v-model="form.nama" type="text" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm transition-all focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20" required />
                    <PesanErrorInput :message="form.errors.nama" class="mt-1" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <LabelInput for="edit_jenis" value="Jenis" class="text-xs font-semibold text-slate-600 mb-1" />
                        <select id="edit_jenis" v-model="form.jenis" class="w-full border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 cursor-pointer bg-white">
                            <option value="Intrakurikuler">Intrakurikuler</option>
                            <option value="Kokurikuler">Kokurikuler (P5)</option>
                        </select>
                    </div>
                    <div>
                        <LabelInput for="edit_semester" value="Semester" class="text-xs font-semibold text-slate-600 mb-1" />
                        <select id="edit_semester" v-model="form.semester" class="w-full border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 cursor-pointer bg-white">
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>
                </div>

                <div class="flex gap-3 border-t border-slate-100 pt-4">
                    <button type="button" @click="closeModalDasar" class="flex-1 rounded-xl bg-slate-100 py-2.5 text-sm font-bold text-slate-600 transition-colors hover:bg-slate-200">Batal</button>
                    <button type="submit" :disabled="form.processing" class="flex-1 rounded-xl bg-emerald-600 py-2.5 text-sm font-bold text-white transition-colors hover:bg-emerald-700 disabled:opacity-60">{{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}</button>
                </div>
            </form>
        </div>
    </ModalDasar>
</template>

