<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: Array,
});
</script>

<template>
    <div v-if="links && links.length > 3" class="flex flex-wrap justify-center gap-1 w-full">
        <template v-for="(link, key) in links" :key="key">
            <div 
                v-if="link.url === null" 
                class="px-4 py-2 text-sm text-gray-400 border border-gray-200 rounded-lg bg-gray-50 bg-opacity-50" 
                v-html="link.label" 
            />
            <Link 
                v-else 
                :href="link.url" 
                class="px-4 py-2 text-sm border rounded-lg transition-colors hover:bg-green-500 hover:text-white" 
                :class="link.active ? 'bg-green-600 text-white border-green-600 font-bold' : 'bg-white text-gray-700 border-gray-200'"
                v-html="link.label" 
            />
        </template>
    </div>
</template>

