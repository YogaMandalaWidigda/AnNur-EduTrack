<script setup>
import { useForm } from '@inertiajs/vue3';
import { watch } from 'vue';
import ModalDasar from '@/Components/ModalDasar.vue';
import InputTeks from '@/Components/InputTeks.vue';
import LabelInput from '@/Components/LabelInput.vue';
import PesanErrorInput from '@/Components/PesanErrorInput.vue';

const props = defineProps({
    show: Boolean,
    element: Object
});

const emit = defineEmits(['close']);

const form = useForm({
    nama: ''
});

watch(() => props.element, (newVal) => {
    if (newVal) {
        form.nama = newVal.nama;
    }
}, { immediate: true });

const submit = () => {
    form.clearErrors();
    form.patch(route('admin.tahun-ajaran.elemen.update', props.element.id), {
        onSuccess: () => closeModalDasar(),
        preserveScroll: true
    });
};

const closeModalDasar = () => {
    form.reset();
    form.clearErrors();
    emit('close');
};
</script>

<template>
    <ModalDasar :show="show" @close="closeModalDasar" max-width="md">
        <div class="p-8" v-if="element">
            <h2 class="text-lg font-bold text-slate-800 mb-6 font-bold">Edit Elemen Kurikulum</h2>

            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <LabelInput for="edit_nama" value="Nama Elemen" class="text-xs font-semibold text-slate-600 mb-1" />
                    <InputTeks id="edit_nama" v-model="form.nama" type="text" class="w-full" :class="{'border-rose-500': form.errors.nama}" required />
                    <PesanErrorInput :message="form.errors.nama" class="mt-1" />
                </div>

                <div class="flex justify-end gap-3 pt-6">
                    <button type="button" @click="closeModalDasar" class="text-slate-500 px-4 py-2 text-sm font-medium hover:bg-slate-50 rounded-lg">Batal</button>
                    <button type="submit" :disabled="form.processing" class="bg-indigo-600 text-white px-6 py-2 rounded-lg text-sm font-bold shadow-lg shadow-indigo-50 hover:bg-indigo-700 disabled:opacity-50">
                        {{ form.processing ? 'Menyimpan...' : 'Update Elemen' }}
                    </button>
                </div>
            </form>
        </div>
    </ModalDasar>
</template>

