<script setup>
import Notifikasi from '@/Components/Notifikasi.vue';
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 md:bg-gray-200 p-4 md:p-8 font-sans">
        <Notifikasi />
        <div class="w-full max-w-5xl bg-white rounded-[2rem] shadow-xl overflow-hidden flex flex-col md:flex-row min-h-0 md:min-h-[600px]">
            <!-- Side Image -->
            <div class="hidden md:flex flex-1 items-center justify-center p-8 bg-white">
                <img src="/images/login_icon.png" alt="icon_login" class="w-full max-w-[450px] object-contain "/>
            </div>
            
            <!-- Login Form -->
            <div class="flex-1 flex items-center justify-center p-8 md:p-12 bg-white">
                <div class="w-full max-w-md">
                    <!-- Mobile Logo/Icon -->
                    <div class="flex justify-center mb-8 md:hidden">
                        <img src="/images/logo_tk.png" alt="Logo" class="w-16 h-16 object-contain">
                    </div>
                    <slot />
                </div>
            </div>
        </div>
    </div>
</template>
