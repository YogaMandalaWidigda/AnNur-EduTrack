<script setup>
import Paginasi from '@/Components/Paginasi.vue';
import { PencilIcon, TrashIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    gurus: Object,
});

const emit = defineEmits(['edit', 'delete', 'add']);
</script>

<template>
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-4 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest w-10">No</th>
                        <th class="px-8 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Nama Lengkap</th>
                        <th class="px-8 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Username</th>
                        <th class="px-8 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">No. WhatsApp</th>
                        <th class="px-8 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Email</th>
                        <th class="px-8 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <tr v-for="(guru, index) in gurus.data" :key="guru.id" class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-4 py-3 text-xs text-slate-400 font-medium text-center">
                            {{ (gurus.current_page - 1) * gurus.per_page + index + 1 }}
                        </td>
                        <td class="px-8 py-3 font-bold text-slate-700">{{ guru.name }}</td>
                        <td class="px-8 py-3 text-slate-600 font-bold">{{ guru.username || '-' }}</td>
                        <td class="px-8 py-3">
                            <span class="text-slate-600 font-bold text-xs font-mono">{{ guru.no_hp || '-' }}</span>
                        </td>
                        <td class="px-8 py-3">
                            <span class="text-slate-600 font-medium text-xs">{{ guru.email }}</span>
                        </td>
                        <td class="px-8 py-3 text-right">
                            <div class="flex justify-end gap-3">
                                <button @click="$emit('edit', guru)" class="p-2 text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 rounded-lg transition-all" title="Edit Guru">
                                    <PencilIcon class="w-4 h-4" />
                                </button>
                                <button @click="$emit('delete', guru.id)" class="p-2 text-slate-400 hover:bg-rose-50 hover:text-rose-600 rounded-lg transition-all" title="Hapus Guru">
                                    <TrashIcon class="w-4 h-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="gurus.data.length === 0">
                        <td colspan="6" class="px-8 py-10 text-center text-slate-400 font-medium">Belum ada data guru.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="px-8 py-6 bg-slate-50/30 border-t border-slate-50">
            <Paginasi :links="gurus.links" />
        </div>
    </div>
</template>

