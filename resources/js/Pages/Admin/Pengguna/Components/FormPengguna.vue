<script setup>
import { ref, onUnmounted } from 'vue';
import ModalDasar from '@/Components/ModalDasar.vue';
import PesanErrorInput from '@/Components/PesanErrorInput.vue';
import { XMarkIcon } from '@heroicons/vue/24/outline';
import { UserCircleIcon } from '@heroicons/vue/24/solid';

const props = defineProps({
    show: Boolean,
    isEditing: Boolean,
    form: Object,
    roles: Array,
    currentPhotoUrl: String,
});

const emit = defineEmits(['close', 'submit']);

const profilePhotoInput = ref(null);
const photoPreviewUrl = ref('');

const formatRoleName = (name) => {
    if (!name) return '-';
    return name.replace(/_/g, ' ').replace(/\b\w/g, (l) => l.toUpperCase());
};

const clearPhotoSelection = () => {
    if (photoPreviewUrl.value) {
        URL.revokeObjectURL(photoPreviewUrl.value);
    }
    photoPreviewUrl.value = '';
    props.form.profile_photo = null;
    if (profilePhotoInput.value) {
        profilePhotoInput.value.value = '';
    }
};

const onPhotoChange = (event) => {
    const file = event.target.files?.[0] || null;
    clearPhotoSelection();
    if (file) {
        props.form.profile_photo = file;
        photoPreviewUrl.value = URL.createObjectURL(file);
    }
};

onUnmounted(() => {
    if (photoPreviewUrl.value) {
        URL.revokeObjectURL(photoPreviewUrl.value);
    }
});
</script>

<template>
    <ModalDasar :show="show" @close="emit('close')" max-width="md">
        <div class="p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-lg font-bold text-slate-800">{{ isEditing ? 'Edit Pengguna' : 'Tambah Pengguna Baru' }}</h2>
                <button @click="emit('close')" class="p-2 text-slate-400 hover:text-slate-600 bg-slate-50 hover:bg-slate-100 rounded-xl transition-colors">
                    <XMarkIcon class="w-5 h-5" />
                </button>
            </div>
            
            <form @submit.prevent="emit('submit')" class="space-y-5">
                <!-- Foto Profil -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Foto Profil</label>
                    <div class="flex flex-col sm:flex-row gap-4 sm:items-center">
                        <img
                            v-if="photoPreviewUrl || currentPhotoUrl"
                            :src="photoPreviewUrl || currentPhotoUrl"
                            alt="Preview foto profil"
                            class="w-24 h-24 rounded-2xl object-cover border border-slate-200 bg-slate-50 shadow-sm"
                        />
                        <UserCircleIcon
                            v-else
                            class="w-24 h-24 rounded-2xl text-slate-300 bg-white border border-slate-200 shadow-sm"
                        />
                        <div class="flex-1 space-y-2">
                            <input
                                ref="profilePhotoInput"
                                type="file"
                                accept="image/png, image/jpeg"
                                class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer"
                                @change="onPhotoChange"
                            />
                            <p class="text-xs text-slate-400">JPG, PNG, atau WEBP maksimal 2MB.</p>
                        </div>
                    </div>
                    <PesanErrorInput :message="form.errors.profile_photo" class="mt-1"/>
                </div>

                <!-- Nama -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Nama Lengkap</label>
                    <input v-model="form.name" type="text" required
                        oninput="this.value = this.value.replace(/[^a-zA-Z\s\.,]/g, '')"
                        class="w-full border border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                        placeholder="Masukkan nama lengkap..."/>
                    <PesanErrorInput :message="form.errors.name" class="mt-1"/>
                </div>

                <!-- Username & Email -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Username</label>
                        <input v-model="form.username" type="text" required
                            class="w-full border border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                            placeholder="Contoh: guru_siti"/>
                        <PesanErrorInput :message="form.errors.username" class="mt-1"/>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Alamat Email</label>
                        <input v-model="form.email" type="email" required
                            class="w-full border border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                            placeholder="contoh@email.com"/>
                        <PesanErrorInput :message="form.errors.email" class="mt-1"/>
                    </div>
                </div>

                <!-- No. HP -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">No. Handphone (diawali 08)</label>
                    <input v-model="form.no_hp" type="text"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        class="w-full border border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                        placeholder="Contoh: 08123456789"/>
                    <PesanErrorInput :message="form.errors.no_hp" class="mt-1"/>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">
                        {{ isEditing ? 'Password Baru (opsional)' : 'Password' }}
                    </label>
                    <input v-model="form.password" type="password" :required="!isEditing"
                        class="w-full border border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                        :placeholder="isEditing ? 'Kosongkan jika tidak ingin mengubah' : 'Min. 8 karakter'"/>
                    <PesanErrorInput :message="form.errors.password" class="mt-1"/>
                </div>

                <!-- Role -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5">Role / Jabatan</label>
                    <select v-model="form.role" required
                        class="w-full border border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                        <option value="" disabled>-- Pilih Role --</option>
                        <option v-for="r in roles" :key="r.id" :value="r.name">{{ formatRoleName(r.name) }}</option>
                    </select>
                    <PesanErrorInput :message="form.errors.role" class="mt-1"/>
                </div>

                <!-- Actions -->
                <div class="pt-4 flex gap-3">
                    <button type="button" @click="emit('close')"
                        class="flex-1 py-2.5 text-sm font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
                        Batal
                    </button>
                    <button type="submit" :disabled="form.processing"
                        class="flex-1 py-2.5 text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-colors disabled:opacity-60 flex items-center justify-center gap-2">
                        <svg v-if="form.processing" class="animate-spin w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                        {{ form.processing ? 'Menyimpan...' : (isEditing ? 'Simpan Perubahan' : 'Buat Pengguna') }}
                    </button>
                </div>
            </form>
        </div>
    </ModalDasar>
</template>
