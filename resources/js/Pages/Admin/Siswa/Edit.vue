<script setup>
import { computed, watch } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import LayoutAdmin from '@/Layouts/LayoutAdmin.vue';
import Breadcrumb from '@/Components/Breadcrumb.vue';
import InputTeks from '@/Components/InputTeks.vue';
import LabelInput from '@/Components/LabelInput.vue';
import PesanErrorInput from '@/Components/PesanErrorInput.vue';

const props = defineProps({
    student: Object,
    guardians: Array,
    classes: Array
});

const form = useForm({
    nama_lengkap: props.student.nama_lengkap,
    nama_panggilan: props.student.nama_panggilan,
    nisn: props.student.nisn || '',
    nomor_induk: props.student.nomor_induk,
    jenis_kelamin: props.student.jenis_kelamin,
    tempat_lahir: props.student.tempat_lahir,
    tanggal_lahir: props.student.tanggal_lahir
        ? props.student.tanggal_lahir.substring(0, 10)
        : '',
    agama: props.student.agama,
    anak_ke: props.student.anak_ke,
    nama_ayah: props.student.nama_ayah,
    pekerjaan_ayah: props.student.pekerjaan_ayah,
    nama_ibu: props.student.nama_ibu,
    pekerjaan_ibu: props.student.pekerjaan_ibu,
    no_hp: props.student.no_hp,
    alamat_jalan: props.student.alamat_jalan,
    alamat_kecamatan: props.student.alamat_kecamatan || '',
    alamat_kabupaten: 'Tulungagung',
    alamat_provinsi: 'Jawa Timur',
    bb: props.student.bb,
    tb: props.student.tb,
    lk: props.student.lk,
    total_hadir: props.student.total_hadir,
    total_alpha: props.student.total_alpha,
    total_izin: props.student.total_izin,
    total_sakit: props.student.total_sakit,
    wali_murid_id: props.student.wali_murid_id || '',
    kelas_id: props.student.kelas && props.student.kelas.length > 0 ? props.student.kelas[0].id : ''
});

const listKecamatan = [
    'Bandung', 'Besuki', 'Boyolangu', 'Campurdarat', 'Gondang',
    'Kalidawir', 'Karangrejo', 'Kauman', 'Kedungwaru', 'Ngantru',
    'Ngunut', 'Pagerwojo', 'Pakel', 'Pucanglaban', 'Rejotangan',
    'Sendang', 'Sumbergempol', 'Tanggunggunung', 'Tulungagung'
];

watch(() => form.wali_murid_id, (newId) => {
    if (newId) {
        const guardian = props.guardians.find(g => g.id === newId);
        if (guardian && guardian.no_hp && !form.no_hp) {
            form.no_hp = guardian.no_hp;
        }
    }
});



const submit = () => {
    form.patch(route('admin.siswa.update', props.student.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Edit Data Siswa" />

    <LayoutAdmin>
        <template #title>
            Edit Data Siswa
        </template>

        <Breadcrumb :items="[
            { label: 'Manajemen Siswa', href: route('admin.siswa.index') },
            { label: 'Edit Data Siswa' }
        ]" />

        <form @submit.prevent="submit" class="space-y-6 pb-12">



            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 space-y-8">
                
                <!-- Identitas -->
                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-50 pb-2">Informasi Pribadi</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <LabelInput for="nama_lengkap" value="Nama Lengkap" />
                            <InputTeks id="nama_lengkap" v-model="form.nama_lengkap" type="text" class="w-full mt-1" required
                                oninput="this.value = this.value.replace(/[^a-zA-Z\s\.,\']/g, '')" />
                            <PesanErrorInput :message="form.errors.nama_lengkap" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="nama_panggilan" value="Nama Panggilan" />
                            <InputTeks id="nama_panggilan" v-model="form.nama_panggilan" type="text" class="w-full mt-1"
                                oninput="this.value = this.value.replace(/[^a-zA-Z\s\.,\']/g, '')" />
                            <PesanErrorInput :message="form.errors.nama_panggilan" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="nisn" value="NISN" />
                            <InputTeks id="nisn" v-model="form.nisn" type="text" class="w-full mt-1" placeholder="10 digit NISN"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
                            <PesanErrorInput :message="form.errors.nisn" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="nomor_induk" value="NIK" />
                            <InputTeks id="nomor_induk" v-model="form.nomor_induk" type="text" class="w-full mt-1" placeholder="10 digit NIK"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
                            <PesanErrorInput :message="form.errors.nomor_induk" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="jenis_kelamin" value="Jenis Kelamin" />
                            <select id="jenis_kelamin" v-model="form.jenis_kelamin" class="w-full mt-1 border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer bg-white max-h-60 overflow-y-auto">
                                <option value="" disabled>Pilih Jenis Kelamin</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                            <PesanErrorInput :message="form.errors.jenis_kelamin" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="agama" value="Agama" />
                            <InputTeks id="agama" v-model="form.agama" type="text" class="w-full mt-1" required />
                            <PesanErrorInput :message="form.errors.agama" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="anak_ke" value="Anak Ke Berapa" />
                            <InputTeks id="anak_ke" v-model="form.anak_ke" type="text" class="w-full mt-1" placeholder="Contoh: 1 / Pertama" />
                            <PesanErrorInput :message="form.errors.anak_ke" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="tempat_lahir" value="Tempat Lahir" />
                            <InputTeks id="tempat_lahir" v-model="form.tempat_lahir" type="text" class="w-full mt-1" required />
                            <PesanErrorInput :message="form.errors.tempat_lahir" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="tanggal_lahir" value="Tanggal Lahir" />
                            <InputTeks id="tanggal_lahir" v-model="form.tanggal_lahir" type="date" class="w-full mt-1" required />
                            <PesanErrorInput :message="form.errors.tanggal_lahir" class="mt-1" />
                        </div>
                        <div class="md:col-span-2">
                            <LabelInput for="kelas_id" value="Pindah / Daftar Kelas" />
                            <select id="kelas_id" v-model="form.kelas_id" class="w-full mt-1 border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer bg-white max-h-60 overflow-y-auto">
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
                                oninput="this.value = this.value.replace(/[^a-zA-Z\s\.,\']/g, '')" />
                            <PesanErrorInput :message="form.errors.nama_ayah" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="pekerjaan_ayah" value="Pekerjaan Ayah" />
                            <InputTeks id="pekerjaan_ayah" v-model="form.pekerjaan_ayah" type="text" class="w-full mt-1" placeholder="Pekerjaan ayah" />
                            <PesanErrorInput :message="form.errors.pekerjaan_ayah" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="nama_ibu" value="Nama Ibu" />
                            <InputTeks id="nama_ibu" v-model="form.nama_ibu" type="text" class="w-full mt-1" placeholder="Nama ibu"
                                oninput="this.value = this.value.replace(/[^a-zA-Z\s\.,\']/g, '')" />
                            <PesanErrorInput :message="form.errors.nama_ibu" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="pekerjaan_ibu" value="Pekerjaan Ibu" />
                            <InputTeks id="pekerjaan_ibu" v-model="form.pekerjaan_ibu" type="text" class="w-full mt-1" placeholder="Pekerjaan ibu" />
                            <PesanErrorInput :message="form.errors.pekerjaan_ibu" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="no_hp" value="Nomor Telepon / WA (diawali 08)" />
                            <InputTeks id="no_hp" v-model="form.no_hp" type="text" class="w-full mt-1"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
                            <PesanErrorInput :message="form.errors.no_hp" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="wali_murid_id" value="Akun Wali" />
                            <select id="wali_murid_id" v-model="form.wali_murid_id" class="w-full mt-1 border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer bg-white max-h-60 overflow-y-auto">
                                <option value="">-- Pilih Akun Wali --</option>
                                <option v-for="w in guardians" :key="w.id" :value="w.id">{{ w.name }}</option>
                            </select>
                            <PesanErrorInput :message="form.errors.wali_murid_id" class="mt-1" />
                        </div>
                        <div class="md:col-span-2">
                            <LabelInput for="alamat_jalan" value="Alamat Lengkap" />
                            <textarea id="alamat_jalan" v-model="form.alamat_jalan" rows="2" class="w-full mt-1 border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all resize-none"></textarea>
                            <PesanErrorInput :message="form.errors.alamat_jalan" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="alamat_kecamatan" value="Kecamatan" />
                            <select id="alamat_kecamatan" v-model="form.alamat_kecamatan" class="w-full mt-1 border-slate-200 rounded-xl py-2.5 px-4 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer bg-white max-h-60 overflow-y-auto">
                                <option value="" disabled>Pilih Kecamatan</option>
                                <option v-for="kec in listKecamatan" :key="kec" :value="kec">{{ kec }}</option>
                            </select>
                            <PesanErrorInput :message="form.errors.alamat_kecamatan" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="alamat_kabupaten" value="Kabupaten / Kota" />
                            <InputTeks id="alamat_kabupaten" v-model="form.alamat_kabupaten" type="text" class="w-full mt-1 bg-slate-50 cursor-not-allowed text-slate-500" readonly />
                        </div>
                    </div>
                </div>

                <!-- Fisik -->
                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-50 pb-2">Catatan Kesehatan & Absensi</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="col-span-1 md:col-span-2 lg:col-span-1">
                            <LabelInput for="bb" value="Berat Badan (kg)" />
                            <InputTeks id="bb" v-model="form.bb" type="number" step="0.1" class="w-full mt-1" />
                            <PesanErrorInput :message="form.errors.bb" class="mt-1" />
                        </div>
                        <div class="col-span-1 md:col-span-2 lg:col-span-1">
                            <LabelInput for="tb" value="Tinggi Badan (cm)" />
                            <InputTeks id="tb" v-model="form.tb" type="number" step="0.1" class="w-full mt-1" />
                            <PesanErrorInput :message="form.errors.tb" class="mt-1" />
                        </div>
                        <div class="col-span-1 md:col-span-4 lg:col-span-2">
                            <LabelInput for="lk" value="Lingkar Kepala (cm)" />
                            <InputTeks id="lk" v-model="form.lk" type="number" step="0.1" class="w-full mt-1" />
                            <PesanErrorInput :message="form.errors.lk" class="mt-1" />
                        </div>
                        
                        <div>
                            <LabelInput for="total_hadir" value="Hadir / Masuk" />
                            <InputTeks id="total_hadir" v-model="form.total_hadir" type="number" class="w-full mt-1" />
                            <PesanErrorInput :message="form.errors.total_hadir" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="total_sakit" value="Sakit" />
                            <InputTeks id="total_sakit" v-model="form.total_sakit" type="number" class="w-full mt-1" />
                            <PesanErrorInput :message="form.errors.total_sakit" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="total_izin" value="Izin" />
                            <InputTeks id="total_izin" v-model="form.total_izin" type="number" class="w-full mt-1" />
                            <PesanErrorInput :message="form.errors.total_izin" class="mt-1" />
                        </div>
                        <div>
                            <LabelInput for="total_alpha" value="Alpha" />
                            <InputTeks id="total_alpha" v-model="form.total_alpha" type="number" class="w-full mt-1" />
                            <PesanErrorInput :message="form.errors.total_alpha" class="mt-1" />
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-6 border-t border-slate-50">
                    <Link :href="route('admin.siswa.index')" class="text-slate-500 px-4 py-2 rounded-lg text-sm font-medium hover:bg-slate-50 transition-colors">
                        Batal
                    </Link>
                    <button type="submit" class="bg-emerald-600 text-white px-8 py-2.5 rounded-xl text-sm font-bold hover:bg-emerald-700 transition-all" :disabled="form.processing">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </LayoutAdmin>
</template>


