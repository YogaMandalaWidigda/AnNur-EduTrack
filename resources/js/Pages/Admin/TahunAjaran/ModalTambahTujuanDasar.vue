<script setup>
import { useForm } from '@inertiajs/vue3';
import { watch } from 'vue';
import { PlusIcon } from '@heroicons/vue/24/outline';
import ModalDasar from '@/Components/ModalDasar.vue';
import LabelInput from '@/Components/LabelInput.vue';
import PesanErrorInput from '@/Components/PesanErrorInput.vue';

const props = defineProps({
    show: Boolean,
    temaId: [Number, String],
    elemen: Object,
    classes: Array
});

const emit = defineEmits(['close']);

const form = useForm({
    elemen_id: null,
    kelas_id: null,
    deskripsi: ''
});

watch(() => props.elemen, (newVal) => {
    if (newVal) {
        form.elemen_id = newVal.id;
    }
}, { immediate: true });

const submit = () => {
    form.post(route('admin.tahun-ajaran.tujuans.store', props.temaId), {
        onSuccess: () => {
            closeModalDasar();
            form.reset();
        },
        preserveScroll: true
    });
};

const closeModalDasar = () => {
    emit('close');
};
</script>

<template>
    <ModalDasar :show="show" @close="closeModalDasar" max-width="lg">
        <div class="p-10" v-if="elemen">
            <h2 class="text-xl font-black text-gray-900 tracking-tight mb-10 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-green-50 flex items-center justify-center text-green-600 shadow-sm">
                    <PlusIcon class="w-6 h-6" />
                </div>
                <div>
                    Tambah Tujuan Pembelajaran
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">Elemen: {{ elemen.nama }}</p>
                </div>
            </h2>

            <form @submit.prevent="submit" class="space-y-8">
                <div>
                    <LabelInput value="Pilih Target Kelas (Opsional)" class="text-[10px] uppercase font-black text-gray-400 tracking-widest ml-1 mb-2" />
                    <select v-model="form.kelas_id" class="w-full border-gray-100 bg-gray-50 rounded-xl text-xs font-semibold py-4 px-5 focus:ring-4 focus:ring-green-100 focus:border-green-600 transition-all outline-none">
                        <option :value="null">Semua Kelas</option>
                        <option v-for="kls in classes" :key="kls.id" :value="kls.id">Kelas {{ kls.nama }}</option>
                    </select>
                    <PesanErrorInput :message="form.errors.kelas_id" class="mt-2" />
                </div>

                <div>
                    <LabelInput value="Deskripsi Tujuan Pembelajaran" class="text-[10px] uppercase font-black text-gray-400 tracking-widest ml-1 mb-2" />
                    <textarea 
                        v-model="form.deskripsi" 
                        rows="5" 
                        class="w-full border-gray-100 bg-gray-50 rounded-xl text-xs font-semibold py-4 px-5 focus:ring-4 focus:ring-green-100 focus:border-green-600 transition-all outline-none resize-none" 
                        placeholder="Masukkan tujuan pembelajaran... Gunakan Enter untuk menambah lebih dari satu sekaligus."
                        required
                    ></textarea>
                    <p class="text-[9px] text-gray-400 italic mt-2 ml-1">* Anda bisa memasukkan beberapa tujuan sekaligus dengan memisahkan baris.</p>
                    <PesanErrorInput :message="form.errors.deskripsi" class="mt-2" />
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="button" @click="closeModalDasar" class="flex-1 px-8 py-4 bg-gray-100 text-gray-400 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-gray-200 transition-all">
                        Batal
                    </button>
                    <button type="submit" :disabled="form.processing" class="flex-1 px-8 py-4 bg-green-600 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-green-700 transition-all shadow-xl shadow-green-100">
                        {{ form.processing ? 'Menyimpan...' : 'Tambah Tujuan' }}
                    </button>
                </div>
            </form>
        </div>
    </ModalDasar>
</template>

