<script setup>
import { MagnifyingGlassIcon, PlusIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    search: String,
    role: String,
    roles: Array,
});

const emit = defineEmits(['update:search', 'update:role', 'add']);

const formatRoleName = (name) => {
    if (!name) return '-';
    return name.replace(/_/g, ' ').replace(/\b\w/g, (l) => l.toUpperCase());
};
</script>

<template>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
            <div class="relative">
                <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
                <input 
                    :value="search" 
                    @input="emit('update:search', $event.target.value)"
                    type="text" 
                    placeholder="Cari nama atau email..."
                    class="w-full sm:w-72 pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400"
                />
            </div>
            <select 
                :value="role" 
                @change="emit('update:role', $event.target.value)"
                class="w-full sm:w-44 bg-white border border-slate-200 rounded-xl py-2.5 px-4 text-sm font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer text-slate-600"
            >
                <option value="">Semua Role</option>
                <option v-for="r in roles" :key="r.id" :value="r.name">{{ formatRoleName(r.name) }}</option>
            </select>
        </div>

        <button @click="emit('add')"
            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-5 rounded-xl transition-colors text-sm shrink-0">
            <PlusIcon class="w-4 h-4" />
            Tambah Pengguna
        </button>
    </div>
</template>
