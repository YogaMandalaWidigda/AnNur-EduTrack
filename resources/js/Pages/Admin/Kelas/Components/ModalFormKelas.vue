<script setup>
import { ref, computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { XMarkIcon } from '@heroicons/vue/24/outline';
import ModalDasar from '@/Components/ModalDasar.vue';
import PesanErrorInput from '@/Components/PesanErrorInput.vue';
import LabelInput from '@/Components/LabelInput.vue';

const props = defineProps({
    show: Boolean,
    academicYears: Array,
    teachers: Array,
    kelas: Object,
});

const emit = defineEmits(['close', 'success']);

const isEditing = ref(false);

const availableTeachers = computed(() => {
    const list = [...props.teachers];
    if (props.kelas) {
        if (props.kelas.guru && !list.find(t => t.id === props.kelas.guru_id)) list.push(props.kelas.guru);
        if (props.kelas.guru_pendamping && !list.find(t => t.id === props.kelas.guru_pendamping_id)) list.push(props.kelas.guru_pendamping);
    }
    return list;
});

const mainTeacherOptions      = computed(() => availableTeachers.value.filter(t => t.id !== form.guru_pendamping_id));
const assistantTeacherOptions = computed(() => availableTeachers.value.filter(t => t.id !== form.guru_id));

const form = useForm({ id: null, nama: '', fase: '', semester: 1, tahun_ajaran_id: '', guru_id: '', guru_pendamping_id: '' });

watch(() => props.show, (v) => {
    if (!v) return;
    form.clearErrors();
    if (props.kelas) {
        isEditing.value = true;
        form.id                 = props.kelas.id;
        form.nama               = props.kelas.nama;
        form.fase               = props.kelas.fase || '';
        form.semester           = props.kelas.semester ?? 1;
        form.tahun_ajaran_id    = props.kelas.tahun_ajaran_id;
        form.guru_id            = props.kelas.guru_id || '';
        form.guru_pendamping_id = props.kelas.guru_pendamping_id || '';
    } else {
        isEditing.value = false;
        form.reset();
        if (props.academicYears.length) form.tahun_ajaran_id = props.academicYears[0].id;
    }
});

const close = () => { emit('close'); form.reset(); };

const submit = () => {
    const opts = { onSuccess: () => { emit('success'); close(); } };
    if (isEditing.value) form.put(route('admin.kelas.update', form.id), opts);
    else                 form.post(route('admin.kelas.store'), opts);
};
</script>

<template>
    <ModalDasar :show="show" @close="close" max-width="md">
        <div class="p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-lg font-bold text-slate-800">{{ isEditing ? 'Edit Kelas' : 'Tambah Kelas Baru' }}</h2>
                <button @click="close" class="p-2 text-slate-400 hover:text-slate-600 bg-slate-50 hover:bg-slate-100 rounded-xl transition-colors">
                    <XMarkIcon class="w-5 h-5" />
                </button>
            </div>
            
            <form @submit.prevent="submit" class="space-y-5">
                <!-- Nama Kelas -->
                <div>
                    <LabelInput value="Nama Kelas" class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5"/>
                    <input v-model="form.nama" type="text" required
                        class="w-full border border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                        placeholder="Contoh: A1, B2..."/>
                    <PesanErrorInput :message="form.errors.nama" class="mt-1"/>
                </div>

                <!-- Fase (manual) -->
                <div>
                    <LabelInput value="Fase Kurikulum" class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5"/>
                    <input v-model="form.fase" type="text"
                        class="w-full border border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                        placeholder="Contoh: Fase Fondasi, Fase A..."/>
                    <PesanErrorInput :message="form.errors.fase" class="mt-1"/>
                </div>

                <!-- Tahun Ajaran -->
                <div>
                    <LabelInput value="Tahun Ajaran" class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5"/>
                    <select v-model="form.tahun_ajaran_id" required
                        class="w-full border border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                        <option value="" disabled>-- Pilih Tahun Ajaran --</option>
                        <option v-for="y in academicYears" :key="y.id" :value="y.id">{{ y.nama }}</option>
                    </select>
                    <PesanErrorInput :message="form.errors.tahun_ajaran_id" class="mt-1"/>
                </div>

                <!-- Semester -->
                <div>
                    <LabelInput value="Semester" class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5"/>
                    <select v-model="form.semester" required
                        class="w-full border border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                        <option :value="1">Semester 1 (Ganjil)</option>
                        <option :value="2">Semester 2 (Genap)</option>
                    </select>
                    <PesanErrorInput :message="form.errors.semester" class="mt-1"/>
                </div>

                <!-- Guru Wali -->
                <div>
                    <LabelInput value="Guru Wali (Utama)" class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5"/>
                    <select v-model="form.guru_id"
                        class="w-full border border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                        <option value="">-- Belum Ditugaskan --</option>
                        <option v-for="t in mainTeacherOptions" :key="t.id" :value="t.id">{{ t.name }}</option>
                    </select>
                </div>

                <!-- Guru Pendamping -->
                <div>
                    <LabelInput value="Guru Pendamping" class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5"/>
                    <select v-model="form.guru_pendamping_id"
                        class="w-full border border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                        <option value="">-- Belum Ditugaskan --</option>
                        <option v-for="t in assistantTeacherOptions" :key="t.id" :value="t.id">{{ t.name }}</option>
                    </select>
                </div>

                <!-- Actions -->
                <div class="pt-4 flex gap-3">
                    <button type="button" @click="close"
                        class="flex-1 py-2.5 text-sm font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
                        Batal
                    </button>
                    <button type="submit" :disabled="form.processing"
                        class="flex-1 py-2.5 text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-colors disabled:opacity-60 flex items-center justify-center gap-2">
                        <svg v-if="form.processing" class="animate-spin w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                        {{ form.processing ? 'Menyimpan...' : (isEditing ? 'Simpan Perubahan' : 'Buat Kelas') }}
                    </button>
                </div>
            </form>
        </div>
    </ModalDasar>
</template>

