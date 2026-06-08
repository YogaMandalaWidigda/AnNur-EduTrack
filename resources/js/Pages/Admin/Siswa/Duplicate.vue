<script setup>
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import LayoutAdmin from '@/Layouts/LayoutAdmin.vue';
import Breadcrumb from '@/Components/Breadcrumb.vue';
import InputTeks from '@/Components/InputTeks.vue';
import LabelInput from '@/Components/LabelInput.vue';
import PesanErrorInput from '@/Components/PesanErrorInput.vue';

const props = defineProps({
    source: Object,   
    classes: Array,    
    activeYear: Object 
});


const form = useForm({
    nama_lengkap: props.source.nama_lengkap,
    nisn:         props.source.nisn || '',
    nomor_induk:  props.source.nomor_induk || '',
    bb:           '',
    tb:           '',
    lk:           '',
    kelas_id:     '',
});

const submit = () => {
    form.post(route('admin.siswa.store-duplicate', props.source.id), {
        preserveScroll: true,
    });
};

const sourceClass = computed(() => {
    if (props.source.kelas && props.source.kelas.length > 0) {
        return props.source.kelas[0].nama;
    }
    return 'Belum Ada Kelas';
});
</script>

<template>
    <Head title="Duplikasi / Naik Kelas Siswa" />

    <LayoutAdmin>
        <template #title>
            Naik Kelas Siswa
        </template>

        <Breadcrumb :items="[
            { label: 'Manajemen Siswa', href: route('admin.siswa.index') },
            { label: 'Naik Kelas / Duplikasi Data' }
        ]" />

        <!-- Form  -->
        <form @submit.prevent="submit" class="space-y-6 pb-12">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 space-y-8">

                <!-- Identitas Baru -->
                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-2">
                        Data perubahan
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <!-- Nama Lengkap -->
                        <div class="md:col-span-2">
                            <LabelInput for="nama_lengkap" value="Nama Lengkap" />
                            <InputTeks
                                id="nama_lengkap"
                                v-model="form.nama_lengkap"
                                type="text"
                                class="w-full mt-1"
                                required
                                placeholder="Nama lengkap siswa"
                                oninput="this.value = this.value.replace(/[^a-zA-Z\s\.,\']/g, '')"
                            />
                            <PesanErrorInput :message="form.errors.nama_lengkap" class="mt-1" />
                        </div>

                        <!-- NISN -->
                        <div>
                            <LabelInput for="nisn" value="NISN" />
                            <InputTeks
                                id="nisn"
                                v-model="form.nisn"
                                type="text"
                                class="w-full mt-1"
                                placeholder="10 Digit Angka"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                            />
                            <PesanErrorInput :message="form.errors.nisn" class="mt-1" />
                        </div>

                        <!-- Nomor Induk -->
                        <div>
                            <LabelInput for="nomor_induk" value="Nomor Induk Siswa (NIS / NIK Lokal)" />
                            <InputTeks
                                id="nomor_induk"
                                v-model="form.nomor_induk"
                                type="text"
                                class="w-full mt-1"
                                placeholder="10 Digit Angka"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                            />
                            <PesanErrorInput :message="form.errors.nomor_induk" class="mt-1" />
                        </div>

                        <!-- Kelas Tujuan -->
                        <div class="md:col-span-2">
                            <LabelInput for="kelas_id" value="Kelas Tujuan (Kelas Baru)" />
                            <select
                                id="kelas_id"
                                v-model="form.kelas_id"
                                class="w-full mt-1 border border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer bg-white max-h-60 overflow-y-auto"
                            >
                                <option value="">-- Belum Masuk Kelas --</option>
                                <option v-for="c in classes" :key="c.id" :value="c.id">{{ c.nama }} (Tahun: {{ c.tahun_ajaran?.nama || '-' }})</option>
                            </select>
                            <PesanErrorInput :message="form.errors.kelas_id" class="mt-1" />
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-2">
                        Data Tumbuh Kembang anak
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <LabelInput for="bb" value="Berat Badan (kg)" />
                            <InputTeks id="bb" v-model="form.bb" type="number" step="0.1" min="0" class="w-full mt-1" placeholder="Satuan Angka" />
                            <PesanErrorInput :message="form.errors.bb" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="tb" value="Tinggi Badan (cm)" />
                            <InputTeks id="tb" v-model="form.tb" type="number" step="0.1" min="0" class="w-full mt-1" placeholder="Satuan Angka" />
                            <PesanErrorInput :message="form.errors.tb" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="lk" value="Lingkar Kepala (cm)" />
                            <InputTeks id="lk" v-model="form.lk" type="number" step="0.1" min="0" class="w-full mt-1" placeholder="Satuan Angka" />
                            <PesanErrorInput :message="form.errors.lk" class="mt-1" />
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end gap-3 pt-6 border-t border-slate-100">
                    <Link
                        :href="route('admin.siswa.index')"
                        class="text-slate-500 px-4 py-2 rounded-lg text-sm font-medium hover:bg-slate-50 transition-colors flex items-center"
                    >
                        Batal
                    </Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="bg-emerald-500 hover:bg-emerald-600 text-white px-8 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2 disabled:opacity-60"
                    >
                        {{ form.processing ? 'Memproses...' : 'Duplikasi & Naik Kelas' }}
                    </button>
                </div>
            </div>
        </form>
    </LayoutAdmin>
</template>
