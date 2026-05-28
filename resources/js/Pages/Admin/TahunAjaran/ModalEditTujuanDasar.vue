<script setup>
import { useForm } from '@inertiajs/vue3';
import { watch } from 'vue';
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

const form = useForm({
    elemen_id: null,
    kelas_id: null,
    deskripsi: ''
});

watch(() => props.objective, (newVal) => {
    if (newVal) {
        form.elemen_id = newVal.elemen_id;
        form.kelas_id = newVal.kelas_id;
        form.deskripsi = newVal.deskripsi;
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

