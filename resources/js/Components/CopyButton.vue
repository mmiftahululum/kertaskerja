<script setup>
import { ref } from 'vue';

const props = defineProps({
    text: {
        type: String,
        default: '',
    },
});

const copied = ref(false);

const copy = async () => {
    if (!props.text) return;
    try {
        await navigator.clipboard.writeText(props.text);
        copied.value = true;
        setTimeout(() => {
            copied.value = false;
        }, 1500);
    } catch {
        // Ignore clipboard errors on restricted contexts
    }
};
</script>

<template>
    <button
        v-if="text"
        type="button"
        @click="copy"
        :title="copied ? 'Tersalin!' : 'Salin'"
        class="p-1 text-gray-400 hover:text-gray-800 rounded-md transition"
    >
        <svg
            v-if="copied"
            xmlns="http://www.w3.org/2000/svg"
            class="h-4 w-4 text-green-600"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
        >
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
        </svg>
        <svg
            v-else
            xmlns="http://www.w3.org/2000/svg"
            class="h-4 w-4"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"
            />
        </svg>
    </button>
</template>
