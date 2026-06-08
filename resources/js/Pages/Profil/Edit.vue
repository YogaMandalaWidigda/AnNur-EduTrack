<script setup>
import { computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import LayoutAdmin from '@/Layouts/LayoutAdmin.vue';
import LayoutGuru from '@/Layouts/LayoutGuru.vue';
import LayoutWali from '@/Layouts/LayoutWali.vue';
import UpdateProfileInformationForm from './Components/UpdateProfileInformationForm.vue';
import UpdatePasswordForm from './Components/UpdatePasswordForm.vue';

const props = defineProps({
    mustVerifyEmail: Boolean,
    status: String,
});

const page = usePage();
const roles = computed(() => {
    const roleData = page.props.auth?.roles;
    return Array.isArray(roleData) ? roleData : [];
});

const Layout = computed(() => {
    if (roles.value.includes('admin')) return LayoutAdmin;
    if (roles.value.includes('guru')) return LayoutGuru;
    if (roles.value.includes('wali_murid')) return LayoutWali;
    return LayoutAdmin; 
});

const prefix = computed(() => {
    if (roles.value.includes('admin')) return 'admin';
    if (roles.value.includes('guru')) return 'guru';
    if (roles.value.includes('wali_murid')) return 'wali-murid';
    return '';
});
</script>

<template>
    <Head title="Profil Saya" />

    <component :is="Layout">
        <template #title>Profil Saya</template>

        <div class="mx-auto w-full max-w-4xl space-y-6 pb-10 pt-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
                <div class="flex items-start gap-3 mb-6">
                    <div>
                        <h3 class="font-bold text-slate-800 text-base uppercase tracking-wider">Informasi Profil</h3>
                        <p class="text-slate-500 text-xs leading-relaxed mt-1">
                            Perbarui informasi profil akun Anda, foto profil, dan alamat email untuk memastikan data tetap valid.
                        </p>
                    </div>
                </div>

                <UpdateProfileInformationForm
                    :must-verify-email="mustVerifyEmail"
                    :status="status"
                    :prefix="prefix"
                />

                <div class="flex items-start gap-3 mb-6 mt-10">
                    <div>
                        <h3 class="font-bold text-slate-800 text-base uppercase tracking-wider">Ganti Kata Sandi</h3>
                        <p class="text-slate-500 text-xs leading-relaxed mt-1">
                            Pastikan akun Anda menggunakan kata sandi yang panjang dan acak untuk menjaga keamanan data.
                        </p>
                    </div>
                </div>
                <UpdatePasswordForm :prefix="prefix" />
            </div>
        </div>
    </component>
</template>



