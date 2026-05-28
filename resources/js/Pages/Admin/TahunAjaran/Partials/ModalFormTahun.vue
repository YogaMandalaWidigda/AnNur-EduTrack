<script setup>
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

import PesanErrorInput from '@/Components/PesanErrorInput.vue';
import ModalDasar from '@/Components/ModalDasar.vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    year: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(['close', 'success']);

const DEFAULT_FORM = {
    id: null,
    nama: '',
    nama_kurikulum: '',
    is_active: false,
};

const form = useForm({
    ...DEFAULT_FORM,
});

const isEditing = computed(() => Boolean(props.year));

const fillForm = (year) => {
    form.id = year.id;
    form.nama = year.nama;
    form.nama_kurikulum = year.nama_kurikulum || '';
    form.is_active = year.is_active;
};

const resetForm = () => {
    form.reset();
    form.clearErrors();
};

watch(
    () => [props.show, props.year],
    ([show]) => {
        if (!show) {
            resetForm();
            return;
        }

        if (props.year) {
            fillForm(props.year);
        } else {
            resetForm();
        }
    },
);

const closeModalDasar = () => {
    emit('close');
    resetForm();
};

const submit = () => {
    const options = {
        onSuccess: () => {
            emit('success');
            closeModalDasar();
        },
    };

    if (isEditing.value) {
        form.put(route('admin.tahun-ajaran.update', form.id), options);
        return;
    }

    form.post(route('admin.tahun-ajaran.store'), options);
};
</script>

<template>
    <ModalDasar :show="show" @close="closeModalDasar" max-width="md">
        <div class="p-6">
            <div class="mb-5 flex items-center justify-between">
                <h2 class="text-lg font-bold text-slate-800">
                    {{ isEditing ? 'Edit Tahun Ajaran' : 'Tambah Tahun Ajaran' }}
                </h2>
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
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-widest text-slate-500">
                        Nama Tahun Ajaran
                    </label>
                    <input
                        id="nama"
                        v-model="form.nama"
                        type="text"
                        required
                        placeholder="Contoh: 2024/2025"
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm transition-all focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                    />
                    <p class="mt-1.5 text-[10px] font-medium italic text-slate-400">* Gunakan format Tahun/Tahun</p>
                    <PesanErrorInput :message="form.errors.nama" class="mt-1" />
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-widest text-slate-500">
                        Nama Kurikulum (Opsional)
                    </label>
                    <input
                        id="nama_kurikulum"
                        v-model="form.nama_kurikulum"
                        type="text"
                        placeholder="Contoh: Kurikulum Merdeka PAUD"
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm transition-all focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                    />
                    <PesanErrorInput :message="form.errors.nama_kurikulum" class="mt-1" />
                </div>

                <div class="flex items-center gap-2">
                    <input
                        id="is_active"
                        v-model="form.is_active"
                        type="checkbox"
                        class="h-4 w-4 cursor-pointer rounded border-slate-300 bg-white text-emerald-600 transition-all focus:ring-2 focus:ring-emerald-500"
                    />
                    <label for="is_active" class="cursor-pointer text-sm font-medium text-slate-600">
                        Jadikan Tahun Ajaran Aktif
                    </label>
                </div>

                <div class="flex gap-3 border-t border-slate-100 pt-4">
                    <button
                        type="button"
                        @click="closeModalDasar"
                        class="flex-1 rounded-xl bg-slate-100 py-2.5 text-sm font-bold text-slate-600 transition-colors hover:bg-slate-200"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="flex-1 rounded-xl bg-emerald-600 py-2.5 text-sm font-bold text-white transition-colors hover:bg-emerald-700 disabled:opacity-60"
                    >
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                    </button>
                </div>
            </form>
        </div>
    </ModalDasar>
</template>

