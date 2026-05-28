<script setup>
import { ref } from 'vue';
import ModalDasar from '@/Components/ModalDasar.vue';

const props = defineProps({
    show: Boolean,
    isEditing: Boolean,
    form: Object,
    kelasList: Array,
});

const emit = defineEmits(['close', 'submit']);

const mediaPreview = ref([]);

// We need to manage mediaPreview based on form data initialization in parent or here.
// For simplicity, I'll pass it from parent or handle it with a watcher.
// But for now, let's assume the parent handles the preview array updates.
</script>

<template>
    <ModalDasar :show="show" @close="emit('close')" max-width="2xl">
        <div class="p-6">
            <h2 class="text-lg font-bold text-slate-800 mb-6">{{ isEditing ? 'Edit Postingan' : 'Buat Postingan Baru' }}</h2>
            <form @submit.prevent="emit('submit')" class="space-y-4">
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Judul</label>
                    <input v-model="form.judul" type="text" required class="w-full border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500" placeholder="Judul kegiatan..." />
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Deskripsi</label>
                    <textarea v-model="form.konten" rows="4" required class="w-full border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500" placeholder="Ceritakan kegiatan..."></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Tipe</label>
                        <select v-model="form.tipe" class="w-full border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 cursor-pointer">
                            <option value="sekolah">Sekolah</option>
                            <option value="kelas">Kelas</option>
                        </select>
                    </div>
                    <div v-if="form.tipe === 'kelas'">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Pilih Kelas</label>
                        <select v-model="form.kelas_id" required class="w-full border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 cursor-pointer">
                            <option value="">-- Pilih Kelas --</option>
                            <option v-for="k in kelasList" :key="k.id" :value="k.id">{{ k.nama }}</option>
                        </select>
                    </div>
                </div>
                
                <!-- Media Upload Slot/Section -->
                <slot name="media-upload" />

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="emit('close')" class="px-5 py-2.5 text-sm font-bold text-slate-500 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">Batal</button>
                    <button type="submit" :disabled="form.processing" class="px-5 py-2.5 text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-colors disabled:opacity-50">
                        {{ isEditing ? 'Simpan Perubahan' : 'Posting' }}
                    </button>
                </div>
            </form>
        </div>
    </ModalDasar>
</template>
