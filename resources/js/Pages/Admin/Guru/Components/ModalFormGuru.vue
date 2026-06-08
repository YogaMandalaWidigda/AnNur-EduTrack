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
    teacher: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(['close', 'success']);

const DEFAULT_FORM = {
    id: null,
    name: '',
    username: '',
    email: '',
    no_hp: '',
    password: '',
};

const form = useForm({ ...DEFAULT_FORM });

const isEditing = computed(() => Boolean(props.teacher));

const fillForm = (teacher) => {
    form.id = teacher.id;
    form.name = teacher.name;
    form.username = teacher.username || '';
    form.email = teacher.email;
    form.no_hp = teacher.no_hp || '';
    form.password = '';
};

const resetForm = () => {
    form.reset();
    form.clearErrors();
};

watch(
    () => [props.show, props.teacher],
    ([show]) => {
        if (!show) {
            resetForm();
            return;
        }

        if (props.teacher) {
            fillForm(props.teacher);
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
        form.put(route('admin.guru.update', form.id), options);
        return;
    }

    form.post(route('admin.guru.store'), options);
};
</script>

<template>
    <ModalDasar :show="show" @close="closeModalDasar" max-width="md">
        <div class="p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-lg font-bold text-slate-800">
                    {{ isEditing ? 'Edit Informasi Guru' : 'Tambah Guru Baru' }}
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
                        Nama Lengkap
                    </label>
                    <input
                        id="name"
                        v-model="form.name"
                        type="text"
                        required
                        placeholder="Contoh: John Doe, S.Pd"
                        oninput="this.value = this.value.replace(/[^a-zA-Z\s\.,]/g, '')"
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm transition-all focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                    />
                    <PesanErrorInput :message="form.errors.name" class="mt-1" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold uppercase tracking-widest text-slate-500">
                            Username
                        </label>
                        <input
                            v-model="form.username"
                            type="text"
                            required
                            placeholder="username_guru"
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm transition-all focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                        />
                        <PesanErrorInput :message="form.errors.username" class="mt-1" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold uppercase tracking-widest text-slate-500">
                            Alamat Email
                        </label>
                        <input
                            v-model="form.email"
                            type="email"
                            required
                            placeholder="email@contoh.com"
                            class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm transition-all focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                        />
                        <PesanErrorInput :message="form.errors.email" class="mt-1" />
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-widest text-slate-500">
                        No. WhatsApp (diawali 08)
                    </label>
                    <input
                        v-model="form.no_hp"
                        type="text"
                        placeholder="08123456789"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm transition-all focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                    />
                    <PesanErrorInput :message="form.errors.no_hp" class="mt-1" />
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-widest text-slate-500">
                        {{ isEditing ? 'Password Baru (Opsional)' : 'Password' }}
                    </label>
                    <input
                        id="password"
                        v-model="form.password"
                        type="password"
                        :required="!isEditing"
                        placeholder="Min. 8 karakter"
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm transition-all focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                    />
                    <PesanErrorInput :message="form.errors.password" class="mt-1" />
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
                        {{ form.processing ? 'Menyimpan...' : (isEditing ? 'Simpan Perubahan' : 'Buat Guru') }}
                    </button>
                </div>
            </form>
        </div>
    </ModalDasar>
</template>

