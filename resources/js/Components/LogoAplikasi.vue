<template>
    <img
        v-bind="$attrs"
        :src="logoSrc"
        alt="Logo"
        draggable="false"
        @error="onImageError"
    />
</template>

<script setup>
import { computed, ref } from 'vue';

const hasFallback = ref(false);

const logoSrc = computed(() => {
    if (hasFallback.value) {
        return '/images/logo_tk.png?v=1';
    }

    return '/images/logo_top_nav.png?v=1';
});

const onImageError = () => {
    hasFallback.value = true;
};
</script>

