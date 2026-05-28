<script setup>
import PesanErrorInput from '@/Components/PesanErrorInput.vue';
import LabelInput from '@/Components/LabelInput.vue';
import InputTeks from '@/Components/InputTeks.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { CheckIcon } from '@heroicons/vue/24/outline';

const passwordInput = ref(null);
const currentPasswordInput = ref(null);

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const updatePassword = () => {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation');
                passwordInput.value.focus();
            }
            if (form.errors.current_password) {
                form.reset('current_password');
                currentPasswordInput.value.focus();
            }
        },
    });
};
</script>

<template>
    <section>
        <form @submit.prevent="updatePassword" class="space-y-6">
            <div>
                <LabelInput for="current_password" value="Kata Sandi Saat Ini" class="text-xs font-semibold text-slate-600 mb-1" />

                <InputTeks
                    id="current_password"
                    ref="currentPasswordInput"
                    v-model="form.current_password"
                    type="password"
                    class="block w-full"
                    autocomplete="current-password"
                />

                <PesanErrorInput
                    :message="form.errors.current_password"
                    class="mt-1"
                />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <LabelInput for="password" value="Kata Sandi Baru" class="text-xs font-semibold text-slate-600 mb-1" />

                    <InputTeks
                        id="password"
                        ref="passwordInput"
                        v-model="form.password"
                        type="password"
                        class="block w-full"
                        autocomplete="new-password"
                    />

                    <PesanErrorInput :message="form.errors.password" class="mt-1" />
                </div>

                <div>
                    <LabelInput
                        for="password_confirmation"
                        value="Konfirmasi Kata Sandi"
                        class="text-xs font-semibold text-slate-600 mb-1"
                    />

                    <InputTeks
                        id="password_confirmation"
                        v-model="form.password_confirmation"
                        type="password"
                        class="block w-full"
                        autocomplete="new-password"
                    />

                    <PesanErrorInput
                        :message="form.errors.password_confirmation"
                        class="mt-1"
                    />
                </div>
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button 
                    type="submit"
                    :disabled="form.processing" 
                    class="bg-orange-600 hover:bg-orange-700 text-white font-bold px-8 py-3 rounded-xl text-sm transition-all shadow-lg shadow-orange-50 active:scale-95 disabled:opacity-50"
                >
                    Perbarui Kata Sandi
                </button>

                <Transition
                    enter-active-class="transition ease-in-out duration-300"
                    enter-from-class="opacity-0 translate-x-2"
                    leave-active-class="transition ease-in-out duration-300"
                    leave-to-class="opacity-0 translate-x-2"
                >
                    <p
                        v-if="form.recentlySuccessful"
                        class="text-xs font-bold text-orange-600 flex items-center gap-2"
                    >
                        <CheckIcon class="w-4 h-4" />
                        Berhasil diperbarui!
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>

