<script setup>
const props = defineProps({
    search: String,
    tipe: String,
    kelasId: [String, Number],
    kelasList: Array,
});

const emit = defineEmits(['update:search', 'update:tipe', 'update:kelasId', 'add']);
</script>

<template>
    <div class="mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-col md:flex-row gap-3 w-full lg:w-auto">
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
                </svg>
                <input 
                    :value="search"
                    @input="emit('update:search', $event.target.value)"
                    type="text" 
                    placeholder="Cari judul atau konten..."
                    class="w-full md:w-72 pl-10 pr-4 bg-white border border-slate-200 rounded-xl py-2.5 text-sm font-medium shadow-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400" 
                />
            </div>
            <select 
                :value="tipe"
                @change="emit('update:tipe', $event.target.value)"
                class="w-full md:w-44 bg-white border-slate-200 rounded-xl py-2.5 px-4 text-sm font-medium shadow-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer text-slate-600"
            >
                <option value="">Semua Tipe</option>
                <option value="sekolah">Sekolah</option>
                <option value="kelas">Kelas</option>
            </select>
            <select 
                v-if="tipe === 'kelas'"
                :value="kelasId"
                @change="emit('update:kelasId', $event.target.value)"
                class="w-full md:w-44 bg-white border-slate-200 rounded-xl py-2.5 px-4 text-sm font-medium shadow-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer text-slate-600"
            >
                <option value="">Semua Kelas</option>
                <option v-for="k in kelasList" :key="k.id" :value="k.id">{{ k.nama }}</option>
            </select>
        </div>
        <button @click="emit('add')"
            class="w-full lg:w-auto bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-6 rounded-xl transition-all flex items-center justify-center gap-2 text-xs uppercase tracking-widest shadow-sm shadow-emerald-600/15">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Buat Postingan
        </button>
    </div>
</template>
