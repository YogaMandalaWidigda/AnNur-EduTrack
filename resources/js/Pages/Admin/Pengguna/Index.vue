<script setup>
import { ref, watch } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { debounce } from 'lodash';

import LayoutAdmin from '@/Layouts/LayoutAdmin.vue';
import DialogKonfirmasi from '@/Components/DialogKonfirmasi.vue';

// Import Partials
import TabelPengguna from './Partials/TabelPengguna.vue';
import FilterPengguna from './Partials/FilterPengguna.vue';
import FormPengguna from './Partials/FormPengguna.vue';

/**
 * Props & Data Initializer
 */
const props = defineProps({
    users: Object,
    roles: Array,
    filters: Object,
});

const DEFAULT_USER_FORM = {
    id: null,
    name: '',
    username: '',
    email: '',
    no_hp: '',
    password: '',
    role: '',
    profile_photo: null,
};

/**
 * Filter & Search Logic
 */
const search = ref(props.filters.search || '');
const role = ref(props.filters.role || '');

const submitFilters = debounce(() => {
    router.get(
        route('admin.pengguna.index'),
        { search: search.value, role: role.value },
        { preserveState: true, replace: true }
    );
}, 300);

watch([search, role], submitFilters);

/**
 * Form Management Logic
 */
const isFormOpen = ref(false);
const isEditing = ref(false);
const currentPhotoUrl = ref('');
const form = useForm({ ...DEFAULT_USER_FORM });

const openForm = (user = null) => {
    isEditing.value = Boolean(user);
    if (user) {
        form.id = user.id;
        form.name = user.name;
        form.username = user.username || '';
        form.email = user.email;
        form.no_hp = user.no_hp || '';
        form.password = '';
        form.role = user.roles?.[0]?.name || '';
        form.profile_photo = null;
        currentPhotoUrl.value = user.profile_photo_url || '';
    } else {
        form.reset();
        currentPhotoUrl.value = '';
    }
    form.clearErrors();
    isFormOpen.value = true;
};

const closeForm = () => {
    isFormOpen.value = false;
    form.reset();
};

const submitForm = () => {
    const options = {
        forceFormData: true,
        onSuccess: closeForm,
    };

    if (isEditing.value) {
        form.transform((data) => ({ ...data, _method: 'put' }))
            .post(route('admin.pengguna.update', form.id), options);
    } else {
        form.post(route('admin.pengguna.store'), options);
    }
};

/**
 * Delete Action Logic
 */
const isDeleteOpen = ref(false);
const userIdToDelete = ref(null);
const isDeleting = ref(false);

const confirmDelete = (id) => {
    userIdToDelete.value = id;
    isDeleteOpen.value = true;
};

const doDelete = () => {
    isDeleting.value = true;
    router.delete(route('admin.pengguna.destroy', userIdToDelete.value), {
        preserveScroll: true,
        onSuccess: () => {
            isDeleteOpen.value = false;
            userIdToDelete.value = null;
        },
        onFinish: () => {
            isDeleting.value = false;
        },
    });
};
</script>

<template>
    <Head title="Manajemen Pengguna" />

    <LayoutAdmin>
        <template #title>Manajemen Pengguna</template>

        <!-- Toolbars: Search, Filter, and Add Button -->
        <FilterPengguna 
            v-model:search="search"
            v-model:role="role"
            :roles="roles"
            @add="openForm()"
        />

        <!-- Data Table -->
        <TabelPengguna 
            :users="users"
            @edit="openForm"
            @delete="confirmDelete"
        />

        <!-- Form Modal (Create/Edit) -->
        <FormPengguna 
            :show="isFormOpen"
            :is-editing="isEditing"
            :form="form"
            :roles="roles"
            :current-photo-url="currentPhotoUrl"
            @close="closeForm"
            @submit="submitForm"
        />

        <!-- Delete Confirmation -->
        <DialogKonfirmasi
            :show="isDeleteOpen"
            title="Hapus Akun Pengguna?"
            message="Pengguna tidak akan bisa lagi mengakses aplikasi. Tindakan ini tidak dapat dibatalkan."
            confirm-label="Ya, Hapus"
            :processing="isDeleting"
            @close="isDeleteOpen = false"
            @confirm="doDelete"
        />
    </LayoutAdmin>
</template>
