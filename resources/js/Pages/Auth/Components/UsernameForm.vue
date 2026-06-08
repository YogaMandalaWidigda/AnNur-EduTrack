<script setup>
import { ref, onMounted } from 'vue';
import { useForm } from '@inertiajs/vue3';
import PesanErrorInput from '@/Components/PesanErrorInput.vue';
import { EyeIcon, EyeSlashIcon } from '@heroicons/vue/24/outline';

const showPassword = ref(false);

const form = useForm({
    username: '',
    password: '',
    remember: false,
});

onMounted(() => {
    const savedUsername = localStorage.getItem('remember_username');
    if (savedUsername) {
        form.username = savedUsername;
        form.remember = true;
    }
});

const submit = () => {
    if (form.remember) {
        localStorage.setItem('remember_username', form.username);
    } else {
        localStorage.removeItem('remember_username');
    }

    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <form @submit.prevent="submit" class="space-y-5">
        <!-- Input Username/Email/No.HP -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                Username / Email / No. HP <span class="text-red-700">*</span>
            </label>

            <input
                type="text"
                v-model="form.username"
                placeholder="Masukkan username, email, atau No. HP Anda"
                class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 outline-none transition"
                :class="{ 'border-red-500': form.errors.username }"
                required
                autofocus
            />

            <PesanErrorInput :message="form.errors.username" class="text-xs mt-1" />
        </div>

        <!-- Input Password -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                Password <span class="text-red-700">*</span>
            </label>

            <div class="relative">
                <input
                    :type="showPassword ? 'text' : 'password'"
                    v-model="form.password"
                    placeholder="Masukkan password Anda"
                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 outline-none transition pr-10"
                    :class="{ 'border-red-500': form.errors.password }"
                    required
                />
                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-emerald-600 transition"
                >
                    <EyeIcon v-if="!showPassword" class="w-5 h-5"/>
                    <EyeSlashIcon v-else class="w-5 h-5"/>
                </button>
            </div>

            <PesanErrorInput :message="form.errors.password" class="text-xs mt-1" />
        </div>

        <!-- Options: Remember Me & Forgot Password -->
        <div class="flex items-center justify-between text-sm">
            <label class="flex items-center gap-2 text-gray-600 cursor-pointer">
                <input
                    type="checkbox"
                    v-model="form.remember"
                    class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-600"
                />
                Ingat Saya
            </label>

            <a href="https://wa.me/628123456789" class="text-gray-400 hover:text-emerald-600 transition underline">
                Lupa Password? Hub Admin
            </a>
        </div>

        <!-- Submit Button -->
        <button
            type="submit"
            :disabled="form.processing"
            class="w-full py-3 rounded-full font-semibold text-white bg-emerald-600 hover:bg-emerald-700 transition disabled:opacity-70 flex items-center justify-center gap-2"
        >
            <svg v-if="form.processing" class="animate-spin w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span v-if="!form.processing">Masuk</span>
            <span v-else>Memproses...</span>
        </button>
    </form>
</template>

