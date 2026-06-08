<script setup>
import { Link } from '@inertiajs/vue3';
import { ChevronRightIcon } from '@heroicons/vue/24/outline';

defineProps({
    /**
     * Array of breadcrumb items.
     * Each item: { label: string, href?: string }
     * The last item is considered "current" (no link).
     */
    items: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <nav class="flex items-center gap-1.5 mb-6 text-[11px] font-bold flex-wrap">
        <template v-for="(item, idx) in items" :key="idx">
            <Link
                v-if="item.href"
                :href="item.href"
                class="text-slate-400 hover:text-emerald-600 transition-colors uppercase tracking-widest"
            >
                {{ item.label }}
            </Link>
            <span
                v-else
                class="text-slate-700 uppercase tracking-widest"
            >
                {{ item.label }}
            </span>
            <ChevronRightIcon
                v-if="idx < items.length - 1"
                class="w-3 h-3 text-slate-300 shrink-0"
            />
        </template>
    </nav>
</template>
