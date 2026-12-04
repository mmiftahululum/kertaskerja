<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <div v-if="links && links.length > 3" class="flex flex-wrap items-center gap-1 mt-4">
        <template v-for="(link, idx) in links" :key="idx">
            <span
                v-if="!link.url"
                class="px-3 py-1.5 text-sm text-gray-400 border rounded bg-white"
                v-html="link.label"
            />
            <Link
                v-else
                :href="link.url"
                preserve-scroll
                preserve-state
                class="px-3 py-1.5 text-sm border rounded transition"
                :class="
                    link.active
                        ? 'bg-indigo-600 text-white border-indigo-600'
                        : 'bg-white text-gray-700 hover:bg-gray-50 border-gray-300'
                "
                v-html="link.label"
            />
        </template>
    </div>
</template>
