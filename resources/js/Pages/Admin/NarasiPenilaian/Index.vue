<script setup>
import LayoutAdmin from '@/Layouts/LayoutAdmin.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import Breadcrumb from '@/Components/Breadcrumb.vue';
import { ref } from 'vue';
import { PencilSquareIcon, TrashIcon, PlusIcon, CheckIcon, XMarkIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    tujuanList: Object, // { elemenNama: [{ id, tujuan, narasis: {1: {id,nilai,narasi}, ...} }] }
});

const skala = [1, 2, 3, 4, 5];
const skalaColors = {
    1: { bg: 'bg-rose-100', text: 'text-rose-700', border: 'border-rose-200', badge: 'bg-rose-600' },
    2: { bg: 'bg-orange-100', text: 'text-orange-700', border: 'border-orange-200', badge: 'bg-orange-500' },
    3: { bg: 'bg-amber-100', text: 'text-amber-700', border: 'border-amber-200', badge: 'bg-amber-500' },
    4: { bg: 'bg-indigo-100', text: 'text-indigo-700', border: 'border-indigo-200', badge: 'bg-indigo-600' },
    5: { bg: 'bg-emerald-100', text: 'text-emerald-700', border: 'border-emerald-200', badge: 'bg-emerald-600' },
};

const editingCell = ref(null); // { tujuanId, nilai }
const editText = ref('');

const form = useForm({
    tujuan_pembelajaran_id: null,
    nilai: null,
    narasi: '',
});

const updateForm = useForm({
    narasi: '',
});

const startEdit = (tujuanId, nilai, existingNarasi) => {
    editingCell.value = { tujuanId, nilai };
    editText.value = existingNarasi || '';
};

const cancelEdit = () => {
    editingCell.value = null;
    editText.value = '';
};

const saveNarasi = (tujuanId, nilai, existingId) => {
    if (!editText.value.trim()) return;

    if (existingId) {
        // Update
        updateForm.narasi = editText.value.trim();
        updateForm.patch(route('admin.narasi-penilaian.update', existingId), {
            onSuccess: () => {
                editingCell.value = null;
                editText.value = '';
            },
        });
    } else {
        // Create
        form.tujuan_pembelajaran_id = tujuanId;
        form.nilai = nilai;
        form.narasi = editText.value.trim();
        form.post(route('admin.narasi-penilaian.store'), {
            onSuccess: () => {
                editingCell.value = null;
                editText.value = '';
            },
        });
    }
};

const deleteNarasi = (id) => {
    if (!confirm('Hapus narasi ini?')) return;
    router.delete(route('admin.narasi-penilaian.destroy', id), {
        preserveScroll: true,
    });
};

const isEditing = (tujuanId, nilai) => {
    return editingCell.value?.tujuanId === tujuanId && editingCell.value?.nilai === nilai;
};

const getNarasi = (tujuanItem, nilai) => {
    return tujuanItem.narasis?.[nilai] ?? null;
};
</script>

<template>
    <Head title="Narasi Penilaian" />
    <LayoutAdmin>
        <template #title>Narasi Penilaian</template>

        <Breadcrumb :items="[
            { label: 'Tahun Ajaran', href: route('admin.tahun-ajaran.index') },
            { label: 'Narasi Penilaian' }
        ]" />
        <div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-lg font-bold text-slate-800">Template Narasi Penilaian</h1>
                <p class="text-[11px] text-slate-400 font-bold uppercase tracking-widest leading-none mt-1">
                    Atur output narasi deskripsi capaian untuk setiap tujuan pembelajaran (skala 1-5)
                </p>
            </div>
            <!-- Legenda skala -->
            <div class="flex flex-wrap gap-2">
                <span v-for="s in skala" :key="s"
                    :class="[skalaColors[s].badge, 'text-white text-[9px] font-bold px-3 py-1.5 rounded-lg tracking-widest uppercase flex items-center gap-1.5']">
                    Nilai {{ s }} = {{ ['Belum Berkembang','Mulai Berkembang','Berkembang Sesuai Harapan','Berkembang Sangat Baik','Sangat Menonjol'][s-1] }}
                </span>
            </div>
        </div>

        <!-- Peringatan jika belum ada tujuan -->
        <div v-if="Object.keys(tujuanList).length === 0"
            class="bg-amber-50 border border-amber-200 rounded-2xl p-8 text-amber-700 text-center font-medium">
            Belum ada tujuan pembelajaran yang tersedia. Silakan buat terlebih dahulu di menu Tujuan Pembelajaran.
        </div>

        <!-- Tabel per elemen -->
        <div v-for="(tujuans, elemen) in tujuanList" :key="elemen" class="mb-10">
            <!-- Elemen header -->
            <div class="flex items-center gap-3 mb-4">
                <div class="w-1 h-6 bg-indigo-600 rounded-full"></div>
                <h2 class="text-[11px] font-bold text-slate-800 uppercase tracking-wider">Elemen: {{ elemen }}</h2>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100 text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                                <th class="px-6 py-4 w-72">Tujuan Pembelajaran</th>
                                <th v-for="s in skala" :key="s" class="px-4 py-4 text-center min-w-[180px]">
                                    <span :class="[skalaColors[s].badge, 'text-white px-2.5 py-1 rounded-lg text-[9px] font-bold tracking-widest']">
                                        Nilai {{ s }}
                                    </span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <tr v-for="item in tujuans" :key="item.id" class="group hover:bg-slate-50/50 transition-colors">
                                <!-- Kolom tujuan -->
                                <td class="px-6 py-5 align-top">
                                    <p class="text-xs font-bold text-slate-700 leading-relaxed line-clamp-3">
                                        {{ item.tujuan }}
                                    </p>
                                </td>
                                <!-- Kolom narasi per nilai -->
                                <td v-for="s in skala" :key="s" class="px-4 py-4 align-top">
                                    <div v-if="isEditing(item.id, s)">
                                        <textarea v-model="editText" rows="3"
                                            :class="[skalaColors[s].border, 'w-full text-xs font-medium text-slate-700 border rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 resize-none bg-white']"
                                            placeholder="Tulis narasi deskripsi..."
                                            @keydown.escape="cancelEdit"
                                        ></textarea>
                                        <div class="flex gap-1.5 mt-2">
                                            <button @click="saveNarasi(item.id, s, getNarasi(item, s)?.id)"
                                                :disabled="form.processing || updateForm.processing"
                                                class="flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white text-[9px] font-bold px-3 py-1.5 rounded-lg transition-colors disabled:opacity-50 uppercase tracking-widest">
                                                <CheckIcon class="w-3 h-3" /> Simpan
                                            </button>
                                            <button @click="cancelEdit"
                                                class="flex items-center gap-1 bg-slate-100 hover:bg-slate-200 text-slate-600 text-[9px] font-bold px-3 py-1.5 rounded-lg transition-colors uppercase tracking-widest">
                                                <XMarkIcon class="w-3 h-3" /> Batal
                                            </button>
                                        </div>
                                    </div>
                                    <div v-else>
                                        <div v-if="getNarasi(item, s)">
                                            <p :class="[skalaColors[s].bg, skalaColors[s].text, skalaColors[s].border, 'text-[11px] font-medium leading-relaxed px-3 py-2 rounded-xl border mb-2']">
                                                {{ getNarasi(item, s).narasi }}
                                            </p>
                                            <div class="flex gap-1.5">
                                                <button @click="startEdit(item.id, s, getNarasi(item, s).narasi)"
                                                    class="flex items-center gap-1 text-[9px] font-bold text-indigo-600 hover:text-indigo-800 uppercase tracking-widest transition-colors">
                                                    <PencilSquareIcon class="w-3 h-3" /> Edit
                                                </button>
                                                <span class="text-slate-200">|</span>
                                                <button @click="deleteNarasi(getNarasi(item, s).id)"
                                                    class="flex items-center gap-1 text-[9px] font-bold text-rose-500 hover:text-rose-700 uppercase tracking-widest transition-colors">
                                                    <TrashIcon class="w-3 h-3" /> Hapus
                                                </button>
                                            </div>
                                        </div>
                                        <button v-else @click="startEdit(item.id, s, '')"
                                            :class="[skalaColors[s].text, 'flex items-center gap-1.5 text-[9px] font-bold uppercase tracking-widest border border-dashed rounded-xl px-3 py-2 w-full hover:opacity-80 transition-opacity', skalaColors[s].border, 'bg-slate-50/50']">
                                            <PlusIcon class="w-3 h-3" /> Tambah Narasi
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </LayoutAdmin>
</template>
