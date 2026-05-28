<script setup>
import { watch } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import LayoutAdmin from '@/Layouts/LayoutAdmin.vue';
import { ArrowLeftIcon } from '@heroicons/vue/24/outline';
import InputTeks from '@/Components/InputTeks.vue';
import LabelInput from '@/Components/LabelInput.vue';
import PesanErrorInput from '@/Components/PesanErrorInput.vue';

const props = defineProps({
    guardians: Array,
    classes: Array
});

const form = useForm({
    nama_lengkap: '',
    nama_panggilan: '',
    nomor_induk_siswa: '',
    jenis_kelamin: 'L',
    tempat_lahir: '',
    tanggal_lahir: '',
    agama: 'Islam',
    nama_ayah: '',
    nama_ibu: '',
    no_hp: '',
    alamat_jalan: '',
    alamat_kecamatan: '',
    alamat_kabupaten: '',
    alamat_provinsi: '',
    bb: '',
    tb: '',
    lk: '',
    total_alpha: 0,
    total_izin: 0,
    total_sakit: 0,
    wali_murid_id: '',
    kelas_id: ''
});

watch(() => form.wali_murid_id, (newId) => {
    if (newId) {
        const guardian = props.guardians.find(g => g.id === newId);
        if (guardian && guardian.no_hp && !form.no_hp) {
            form.no_hp = guardian.no_hp;
        }
    }
});

const submit = () => {
    form.post(route('admin.siswa.store'), {
        preserveScroll: true,
        onError: () => {
             console.log(form.errors);
        }
    });
};
</script>

<template>
    <Head title="Pendaftaran Siswa Baru" />

    <LayoutAdmin>
        <template #title>
            Tambah Siswa
        </template>

        <div class="mb-6 flex items-center gap-3">
            <Link :href="route('admin.siswa.index')" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <ArrowLeftIcon class="w-5 h-5" />
            </Link>
            <h1 class="text-lg font-bold text-slate-800">Tambah Siswa Baru</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-6 pb-12">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 space-y-8">
                
                <!-- Identitas -->
                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-50 pb-2">Informasi Pribadi</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <LabelInput for="nama_lengkap" value="Nama Lengkap" />
                            <InputTeks id="nama_lengkap" v-model="form.nama_lengkap" type="text" class="w-full mt-1" required placeholder="Nama lengkap siswa"
                                oninput="this.value = this.value.replace(/[^a-zA-Z\s\.,]/g, '')" />
                            <PesanErrorInput :message="form.errors.nama_lengkap" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="nama_panggilan" value="Nama Panggilan" />
                            <InputTeks id="nama_panggilan" v-model="form.nama_panggilan" type="text" class="w-full mt-1" placeholder="Panggilan"
                                oninput="this.value = this.value.replace(/[^a-zA-Z\s\.,]/g, '')" />
                        </div>
                        <div>
                            <LabelInput for="nomor_induk_siswa" value="Nomor Induk Siswa" />
                            <InputTeks id="nomor_induk_siswa" v-model="form.nomor_induk_siswa" type="text" class="w-full mt-1" placeholder="Nomor induk siswa"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
                        </div>
                        <div>
                            <LabelInput for="jenis_kelamin" value="Jenis Kelamin" />
                            <select id="jenis_kelamin" v-model="form.jenis_kelamin" class="w-full mt-1 border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer bg-white">
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <LabelInput for="agama" value="Agama" />
                            <InputTeks id="agama" v-model="form.agama" type="text" class="w-full mt-1" required />
                        </div>
                        <div>
                            <LabelInput for="tempat_lahir" value="Tempat Lahir" />
                            <InputTeks id="tempat_lahir" v-model="form.tempat_lahir" type="text" class="w-full mt-1" required placeholder="Contoh: Jakarta" />
                        </div>
                        <div>
                            <LabelInput for="tanggal_lahir" value="Tanggal Lahir" />
                            <InputTeks id="tanggal_lahir" v-model="form.tanggal_lahir" type="date" class="w-full mt-1" required />
                        </div>
                        <div class="md:col-span-2">
                            <LabelInput for="kelas_id" value="Daftarkan Ke Kelas" />
                            <select id="kelas_id" v-model="form.kelas_id" class="w-full mt-1 border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer bg-white">
                                <option value="">-- Belum Masuk Kelas --</option>
                                <option v-for="c in classes" :key="c.id" :value="c.id">{{ c.nama }} (Tahun: {{ c.tahun_ajaran?.nama || '-' }})</option>
                            </select>
                            <PesanErrorInput :message="form.errors.kelas_id" class="mt-1" />
                        </div>
                    </div>
                </div>

                <!-- Kontak -->
                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-50 pb-2">Orang Tua & Kontak</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <LabelInput for="nama_ayah" value="Nama Ayah" />
                            <InputTeks id="nama_ayah" v-model="form.nama_ayah" type="text" class="w-full mt-1" placeholder="Nama ayah"
                                oninput="this.value = this.value.replace(/[^a-zA-Z\s\.,]/g, '')" />
                        </div>
                        <div>
                            <LabelInput for="nama_ibu" value="Nama Ibu" />
                            <InputTeks id="nama_ibu" v-model="form.nama_ibu" type="text" class="w-full mt-1" placeholder="Nama ibu"
                                oninput="this.value = this.value.replace(/[^a-zA-Z\s\.,]/g, '')" />
                        </div>
                        <div>
                            <LabelInput for="no_hp" value="Nomor Telepon / WA (diawali 08)" />
                            <InputTeks id="no_hp" v-model="form.no_hp" type="text" class="w-full mt-1" placeholder="Contoh: 0812..."
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
                        </div>
                        <div>
                            <LabelInput for="wali_murid_id" value="Tautkan Akun Wali" />
                            <select id="wali_murid_id" v-model="form.wali_murid_id" class="w-full mt-1 border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer bg-white">
                                <option value="">-- Pilih Akun Wali --</option>
                                <option v-for="w in guardians" :key="w.id" :value="w.id">{{ w.name }}</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <LabelInput for="alamat_jalan" value="Alamat Lengkap" />
                            <textarea id="alamat_jalan" v-model="form.alamat_jalan" rows="2" class="w-full mt-1 border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all resize-none" placeholder="Jalan, Dusun, RT/RW"></textarea>
                        </div>
                        <div>
                            <LabelInput for="alamat_kecamatan" value="Kecamatan" />
                            <InputTeks id="alamat_kecamatan" v-model="form.alamat_kecamatan" type="text" class="w-full mt-1" />
                        </div>
                        <div>
                            <LabelInput for="alamat_kabupaten" value="Kabupaten / Kota" />
                            <InputTeks id="alamat_kabupaten" v-model="form.alamat_kabupaten" type="text" class="w-full mt-1" />
                        </div>
                    </div>
                </div>

                <!-- Fisik -->
                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-50 pb-2">Catatan Kesehatan</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <LabelInput for="bb" value="Berat Badan (kg)" />
                            <InputTeks id="bb" v-model="form.bb" type="number" step="0.1" class="w-full mt-1" />
                        </div>
                        <div>
                            <LabelInput for="tb" value="Tinggi Badan (cm)" />
                            <InputTeks id="tb" v-model="form.tb" type="number" step="0.1" class="w-full mt-1" />
                        </div>
                        <div>
                            <LabelInput for="lk" value="Lingkar Kepala (cm)" />
                            <InputTeks id="lk" v-model="form.lk" type="number" step="0.1" class="w-full mt-1" />
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-6 border-t border-slate-50">
                    <Link :href="route('admin.siswa.index')" class="text-slate-500 px-4 py-2 rounded-lg text-sm font-medium hover:bg-slate-50 transition-colors">
                        Batal
                    </Link>
                    <button type="submit" class="bg-emerald-600 text-white px-8 py-2.5 rounded-xl text-sm font-bold hover:bg-emerald-700 transition-all" :disabled="form.processing">
                        Simpan Data Siswa
                    </button>
                </div>
            </div>
        </form>
    </LayoutAdmin>
</template>


