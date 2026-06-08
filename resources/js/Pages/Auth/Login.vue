<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import LayoutLogin from '@/Layouts/LayoutLogin.vue';
import { DevicePhoneMobileIcon, UserIcon } from '@heroicons/vue/24/outline';
import UsernameForm from './Components/UsernameForm.vue';
import WhatsappForm from './Components/WhatsappForm.vue';

const loginMethod = ref('username'); 
</script>

<template>
    <LayoutLogin>
        <Head title="Masuk Siakad">
            <link rel="icon" type="image/png" href="/images/logo_tk.png" />
        </Head>

        <div class="w-full max-w-md mx-auto space-y-6">
            
            <!-- Header Logo & Title -->
            <div class="text-center font-poppins">
                <h1 class="text-3xl font-extrabold text-gray-950">
                    <!-- SIMPAUD -->
                    <span class="text-emerald-600"> AN NUR </span>
                    <span class="text-yellow-500"> EDUTRACT</span>
                </h1>

                <p class="text-sm text-gray-400 mt-2">
                    SISTEM PENILAIAN & MONITORING SISWA TK ISLAM AN NUR
                </p>
            </div>

            <!-- Toggle Login Method -->
            <div class="flex p-1 bg-gray-100 rounded-xl relative overflow-hidden">
                <button
                    @click="loginMethod = 'username'"
                    class="flex-1 flex items-center justify-center gap-2 py-2.5 text-sm font-medium rounded-lg transition-all duration-300 z-10"
                    :class="loginMethod === 'username' ? 'text-emerald-700' : 'text-gray-500 hover:text-gray-700'"
                >
                    <UserIcon class="w-4 h-4" />
                    Username
                </button>
                
                <button
                    @click="loginMethod = 'whatsapp'"
                    class="flex-1 flex items-center justify-center gap-2 py-2.5 text-sm font-medium rounded-lg transition-all duration-300 z-10"
                    :class="loginMethod === 'whatsapp' ? 'text-emerald-700' : 'text-gray-500 hover:text-gray-700'"
                >
                    <DevicePhoneMobileIcon class="w-4 h-4" />
                    WhatsApp
                </button>

                <!-- Animated Background Pill -->
                <div 
                    class="absolute top-1 bottom-1 w-[calc(50%-0.25rem)] bg-white rounded-lg shadow-sm transition-transform duration-300 ease-in-out"
                    :class="loginMethod === 'username' ? 'translate-x-0' : 'translate-x-full'"
                ></div>
            </div>

            <!-- Formulir Login dengan Transisi -->
            <div class="relative">
                <Transition name="fade" mode="out-in">
                    <UsernameForm v-if="loginMethod === 'username'" />
                    <WhatsappForm v-else />
                </Transition>
            </div>

        </div>
    </LayoutLogin>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.2s ease, transform 0.2s ease;
}

.fade-enter-from {
    opacity: 0;
    transform: translateY(10px);
}

.fade-leave-to {
    opacity: 0;
    transform: translateY(-10px);
}
</style>

