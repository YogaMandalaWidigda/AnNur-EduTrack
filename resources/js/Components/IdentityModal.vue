<script setup>

defineProps({
    show: Boolean,
    anak: Object
});

defineEmits(['close']);

const hitungUmur = (tglLahir) => {
    if (!tglLahir) return '-';
    const birth = new Date(tglLahir);
    const now = new Date();
    const tahun = now.getFullYear() - birth.getFullYear();
    const bulan = now.getMonth() - birth.getMonth();
    const totalBulan = tahun * 12 + bulan;
    return `${Math.floor(totalBulan/12)} th ${totalBulan % 12} bln`;
};
</script>

<template>
    <transition
        enter-active-class="ease-out duration-300"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="ease-in duration-200"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div v-if="anak && show" class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            <!-- Overlay background -->
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="$emit('close')"></div>

            <!-- Panel container -->
            <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
                <transition
                    enter-active-class="ease-out duration-300"
                    enter-from-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    enter-to-class="opacity-100 translate-y-0 sm:scale-100"
                    leave-active-class="ease-in duration-200"
                    leave-from-class="opacity-100 translate-y-0 sm:scale-100"
                    leave-to-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                >
                    <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-slate-100">
                        <!-- Header -->
                        <div class="px-6 py-5 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <h3 class="text-sm font-black text-slate-800 uppercase tracking-wider">Identitas Lengkap Anak</h3>
                            </div>
                            <button @click="$emit('close')" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-all">
                                <XMarkIcon class="w-5 h-5" />
                            </button>
                        </div>

                        <!-- Body -->
                        <div class="px-8 py-6 max-h-[70vh] overflow-y-auto space-y-6 text-sm">
                            <!-- Grid Details -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
                                <!-- Data Personal -->
                                <div class="space-y-3.5">
                                    <h4 class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-1.5">Data Diri</h4>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400 font-medium">Nama Lengkap</span>
                                        <span class="font-bold text-slate-700 capitalize">{{ anak.nama_lengkap }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400 font-medium">Panggilan</span>
                                        <span class="font-bold text-slate-700 capitalize">{{ anak.nama_panggilan || '-' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400 font-medium">NISN</span>
                                        <span class="font-bold text-slate-700">{{ anak.nisn || '-' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400 font-medium">No. Induk (NIK)</span>
                                        <span class="font-bold text-slate-700">{{ anak.nomor_induk || '-' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400 font-medium">Jenis Kelamin</span>
                                        <span class="font-bold text-slate-700">{{ anak.jenis_kelamin }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400 font-medium">Tempat Lahir</span>
                                        <span class="font-bold text-slate-700 capitalize">{{ anak.tempat_lahir || '-' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400 font-medium">Tanggal Lahir</span>
                                        <span class="font-bold text-slate-700">{{ anak.tanggal_lahir || '-' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400 font-medium">Usia Saat Ini</span>
                                        <span class="font-bold text-slate-700">{{ hitungUmur(anak.tanggal_lahir) }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400 font-medium">Agama</span>
                                        <span class="font-bold text-slate-700 capitalize">{{ anak.agama || '-' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400 font-medium">Anak Ke-</span>
                                        <span class="font-bold text-slate-700">{{ anak.anak_ke || '-' }}</span>
                                    </div>
                                </div>

                                <!-- Orang Tua & Alamat -->
                                <div class="space-y-3.5">
                                    <h4 class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-1.5">Orang Tua & Alamat</h4>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400 font-medium">Nama Ayah</span>
                                        <span class="font-bold text-slate-700 capitalize">{{ anak.nama_ayah || '-' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400 font-medium">Pekerjaan Ayah</span>
                                        <span class="font-bold text-slate-700 capitalize">{{ anak.pekerjaan_ayah || '-' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400 font-medium">Nama Ibu</span>
                                        <span class="font-bold text-slate-700 capitalize">{{ anak.nama_ibu || '-' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400 font-medium">Pekerjaan Ibu</span>
                                        <span class="font-bold text-slate-700 capitalize">{{ anak.pekerjaan_ibu || '-' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400 font-medium">No. Telepon / HP</span>
                                        <span class="font-bold text-slate-700">{{ anak.no_hp || '-' }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Alamat Lengkap -->
                            <div class="space-y-2.5">
                                <h4 class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-1.5">Alamat Tempat Tinggal</h4>
                                <div class="capitalize">
                                    {{ anak.alamat_jalan || 'Jl. -' }}, Kec. {{ anak.alamat_kecamatan || '-' }}, {{ anak.alamat_kabupaten || '-' }}, Prov. {{ anak.alamat_provinsi || '-' }}
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 text-right">
                            <button @click="$emit('close')" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-2.5 rounded-xl transition-all text-xs uppercase tracking-widest shadow-md shadow-emerald-500/10">
                                Tutup
                            </button>
                        </div>
                    </div>
                </transition>
            </div>
        </div>
    </transition>
</template>
