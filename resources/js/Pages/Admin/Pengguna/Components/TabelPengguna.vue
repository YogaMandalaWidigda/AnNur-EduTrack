<script setup>
import { Link } from '@inertiajs/vue3';
import Paginasi from '@/Components/Paginasi.vue';
import { PencilIcon, TrashIcon, UserGroupIcon } from '@heroicons/vue/24/outline';
import { UserCircleIcon } from '@heroicons/vue/24/solid';

const props = defineProps({
    users: Object,
});

const emit = defineEmits(['edit', 'delete']);

const formatRoleName = (name) => {
    if (!name) return '-';
    return name.replace(/_/g, ' ').replace(/\b\w/g, (l) => l.toUpperCase());
};

const roleColor = (name) => ({
    admin: 'bg-violet-50 text-violet-700 border-violet-100',
    guru: 'bg-emerald-50 text-emerald-700 border-emerald-100',
    wali_murid: 'bg-sky-50 text-sky-700 border-sky-100',
}[name] || 'bg-slate-50 text-slate-600 border-slate-100');
</script>

<template>
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100">
                        <th class="px-4 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest w-12 text-center">No</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest w-20">Foto</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Nama Lengkap</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Username</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Email</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest">No. HP</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Role</th>
                        <th class="px-5 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <tr v-for="(user, index) in users.data" :key="user.id"
                        class="hover:bg-slate-50/60 transition-colors group">
                        <!-- No -->
                        <td class="px-4 py-3.5 text-xs text-slate-400 font-medium text-center">
                            {{ (users.current_page - 1) * users.per_page + index + 1 }}
                        </td>

                        <!-- Foto -->
                        <td class="px-5 py-3.5">
                            <img
                                v-if="user.profile_photo_url"
                                :src="user.profile_photo_url"
                                alt="Foto profil"
                                class="w-9 h-9 rounded-xl object-cover border border-slate-100 bg-slate-50"
                            />
                            <UserCircleIcon
                                v-else
                                class="w-9 h-9 rounded-xl text-slate-300 bg-white border border-slate-100"
                            />
                        </td>

                        <!-- Nama -->
                        <td class="px-5 py-3.5">
                            <p class="font-bold text-slate-700 text-sm">{{ user.name }}</p>
                        </td>

                        <!-- Username -->
                        <td class="px-5 py-3.5">
                            <p class="text-xs text-slate-500 font-medium">{{ user.username || '-' }}</p>
                        </td>

                        <!-- Email -->
                        <td class="px-5 py-3.5">
                            <p class="text-xs text-slate-500 font-medium">{{ user.email }}</p>
                        </td>

                        <!-- No HP -->
                        <td class="px-5 py-3.5">
                            <p class="text-xs text-slate-500 font-medium">{{ user.no_hp || '-' }}</p>
                        </td>

                        <!-- Role -->
                        <td class="px-5 py-3.5">
                            <span class="text-[10px] font-bold px-2.5 py-1 rounded-lg border uppercase tracking-wider"
                                :class="roleColor(user.roles?.[0]?.name)">
                                {{ formatRoleName(user.roles?.[0]?.name) }}
                            </span>
                        </td>

                        <!-- Aksi -->
                        <td class="px-5 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button @click="emit('edit', user)"
                                    class="p-2 text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 rounded-lg transition-all" title="Edit Pengguna">
                                    <PencilIcon class="w-4 h-4" />
                                </button>
                                <button @click="emit('delete', user.id)"
                                    class="p-2 text-slate-400 hover:bg-rose-50 hover:text-rose-600 rounded-lg transition-all" title="Hapus Pengguna">
                                    <TrashIcon class="w-4 h-4" />
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Empty state -->
                    <tr v-if="!users.data.length">
                        <td colspan="8" class="py-16 text-center">
                            <div class="w-14 h-14 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                <UserGroupIcon class="w-7 h-7 text-slate-300" />
                            </div>
                            <p class="font-bold text-slate-500">Tidak ada pengguna ditemukan</p>
                            <p class="text-sm text-slate-400 mt-1">Coba ubah kata kunci pencarian atau tambahkan pengguna baru.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="px-6 py-5 bg-slate-50/30 border-t border-slate-100">
            <Paginasi :links="users.links" />
        </div>
    </div>
</template>
