<script setup>
import { computed, ref, onUnmounted } from 'vue';
import PesanErrorInput from '@/Components/PesanErrorInput.vue';
import LabelInput from '@/Components/LabelInput.vue';
import InputTeks from '@/Components/InputTeks.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { CheckIcon, XMarkIcon } from '@heroicons/vue/24/outline';
import { UserCircleIcon } from '@heroicons/vue/24/solid';

const props = defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
    prefix: String,
});

const page = usePage();
const user = computed(() => page.props.auth?.user ?? {});

const form = useForm({
    _method: 'patch',
    name: user.value.name,
    username: user.value.username,
    email: user.value.email,
    no_hp: user.value.no_hp || '',
    profile_photo: null,
    remove_profile_photo: false,
});

const profilePhotoInput = ref(null);
const previewUrl = ref(null);
const isRemovingPhoto = ref(false);
const avatarHasError = ref(false);

const onFileChange = (e) => {
    const f = e.target.files && e.target.files[0] ? e.target.files[0] : null;
    if (previewUrl.value) {
        try { URL.revokeObjectURL(previewUrl.value); } catch (e) {}
        previewUrl.value = null;
    }

    form.remove_profile_photo = false;
    isRemovingPhoto.value = false;

    if (f) {
        previewUrl.value = URL.createObjectURL(f);
    }

    form.profile_photo = f;
    avatarHasError.value = false;
};

onUnmounted(() => {
    if (previewUrl.value) {
        try { URL.revokeObjectURL(previewUrl.value); } catch (e) {}
    }
});

const clearSelectedPhoto = () => {
    form.profile_photo = null;
    form.remove_profile_photo = false;
    if (previewUrl.value) {
        try { URL.revokeObjectURL(previewUrl.value); } catch (e) {}
        previewUrl.value = null;
    }
    if (profilePhotoInput.value) profilePhotoInput.value.value = null;
    avatarHasError.value = false;
};

const removeCurrentPhoto = () => {
    clearSelectedPhoto();
    form.remove_profile_photo = true;
    isRemovingPhoto.value = true;
    avatarHasError.value = false;
};

const getAvatarSrc = () => {
    if (previewUrl.value) return previewUrl.value;
    if (isRemovingPhoto.value) {
        return null;
    }

    return user.value.profile_photo_url || null;
};

const handleAvatarError = (event) => {
    if (avatarHasError.value) return;
    avatarHasError.value = true;
};

const submit = () => {
    form.post(route(props.prefix + '.profil.update'), {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
            form.profile_photo = null;
            form.remove_profile_photo = false;
            if (profilePhotoInput.value) profilePhotoInput.value.value = null;
            if (previewUrl.value) {
                try { URL.revokeObjectURL(previewUrl.value); } catch (e) {}
                previewUrl.value = null;
            }
            isRemovingPhoto.value = false;
            avatarHasError.value = false;
        }
    });
};
</script>

<template>
    <section>
        <form @submit.prevent="submit" class="space-y-8">
            <div class="space-y-6">
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-[220px_minmax(0,1fr)] lg:items-start">
                    <div class="relative mx-auto w-fit shrink-0 lg:mx-0">
                        <img
                            v-if="getAvatarSrc() && !avatarHasError"
                            :src="getAvatarSrc()"
                            @error="handleAvatarError"
                            class="w-28 h-28 rounded-2xl object-cover object-center border-4 border-slate-50 shadow-md"
                        />
                        <UserCircleIcon
                            v-else
                            class="w-28 h-28 rounded-2xl text-slate-300 bg-white border-4 border-slate-50 shadow-md"
                        />
                    </div>

                    <div class="space-y-4 text-center lg:text-left">
                        <div>
                            <h4 class="text-sm font-bold text-slate-800">Foto Profil</h4>
                            <p class="text-xs text-slate-500 mt-1">Upload JPG atau PNG maksimal 2MB. Foto ini akan tampil di dashboard dan laporan.</p>
                        </div>

                        <input
                            id="profile_photo"
                            ref="profilePhotoInput"
                            type="file"
                            class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer"
                            @change="onFileChange"
                            accept="image/png, image/jpeg"
                        />

                        <div class="flex flex-wrap justify-center lg:justify-start items-center gap-2 text-xs font-semibold">
                            <button
                                v-if="form.profile_photo || user.profile_photo"
                                type="button"
                                @click="removeCurrentPhoto"
                                class="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 transition-colors"
                            >
                                Hapus Foto 
                            </button>
                            <button
                                v-if="form.profile_photo || isRemovingPhoto"
                                type="button"
                                @click="clearSelectedPhoto"
                                class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors"
                            >
                                Batalkan
                            </button>
                        </div>

                        <div v-if="form.profile_photo" class="text-[10px] font-bold text-emerald-600 flex items-center justify-center lg:justify-start gap-1">
                            <CheckIcon class="w-3 h-3" />
                            File dipilih: {{ form.profile_photo.name }}
                        </div>
                        <div v-else-if="isRemovingPhoto" class="text-[10px] font-bold text-rose-600 flex items-center justify-center lg:justify-start gap-1">
                            <XMarkIcon class="w-3 h-3" />
                            Foto profil akan dihapus saat disimpan.
                        </div>

                        <PesanErrorInput class="mt-1" :message="form.errors.profile_photo" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <LabelInput for="name" value="Nama Lengkap" class="text-xs font-semibold text-slate-600 mb-1" />
                        <InputTeks
                            id="name"
                            type="text"
                            class="block w-full"
                            v-model="form.name"
                            required
                            oninput="this.value = this.value.replace(/[^a-zA-Z\s\.,]/g, '')"
                            autocomplete="name"
                        />
                        <PesanErrorInput class="mt-1" :message="form.errors.name" />
                    </div>

                    <div>
                        <LabelInput for="username" value="Username" class="text-xs font-semibold text-slate-600 mb-1" />
                        <InputTeks
                            id="username"
                            type="text"
                            class="block w-full"
                            v-model="form.username"
                            required
                            autocomplete="username"
                        />
                        <PesanErrorInput class="mt-1" :message="form.errors.username" />
                    </div>

                    <div>
                        <LabelInput for="email" value="Alamat Email" class="text-xs font-semibold text-slate-600 mb-1" />
                        <InputTeks
                            id="email"
                            type="email"
                            class="block w-full"
                            v-model="form.email"
                            required
                            autocomplete="email"
                        />
                        <PesanErrorInput class="mt-1" :message="form.errors.email" />
                    </div>

                    <div>
                        <LabelInput for="no_hp" value="Nomor WhatsApp (diawali 08)" class="text-xs font-semibold text-slate-600 mb-1" />
                        <InputTeks
                            id="no_hp"
                            type="text"
                            class="block w-full"
                            v-model="form.no_hp"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                            placeholder="Contoh: 08123456789"
                        />
                        <PesanErrorInput class="mt-1" :message="form.errors.no_hp" />
                    </div>
                </div>
            </div>

            <div v-if="mustVerifyEmail && user.email_verified_at === null">
                <p class="mt-2 text-sm text-slate-600 font-medium">
                    Email Anda belum diverifikasi.
                    <Link
                        :href="route('verification.send')"
                        method="post"
                        as="button"
                        class="text-emerald-600 hover:text-emerald-700 underline font-bold"
                    >
                        Klik di sini untuk kirim ulang email verifikasi.
                    </Link>
                </p>

                <div
                    v-show="status === 'verification-link-sent'"
                    class="mt-2 text-sm font-bold text-emerald-600"
                >
                    Link verifikasi baru telah dikirim ke email Anda.
                </div>
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-slate-50">
                <button 
                    type="submit"
                    :disabled="form.processing" 
                    class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-8 py-3 rounded-xl text-sm transition-all shadow-lg shadow-emerald-50 active:scale-95 disabled:opacity-50"
                >
                    {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                </button>

                <Transition
                    enter-active-class="transition ease-in-out duration-300"
                    enter-from-class="opacity-0 translate-x-2"
                    leave-active-class="transition ease-in-out duration-300"
                    leave-to-class="opacity-0 translate-x-2"
                >
                    <p
                        v-if="form.recentlySuccessful"
                        class="text-xs font-bold text-emerald-600 flex items-center gap-2"
                    >
                        <CheckIcon class="w-4 h-4" />
                        Tersimpan!
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>

