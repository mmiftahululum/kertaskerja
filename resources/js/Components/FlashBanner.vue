<script setup>
import { computed, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const dismissed = ref(false);

const flash = computed(() => page.props.flash || {});
const hasFlash = computed(() => !dismissed.value && (flash.value.success || flash.value.error || flash.value.status));

watch(
    () => [flash.value.success, flash.value.error, flash.value.status],
    () => {
        dismissed.value = false;
    }
);
</script>

<template>
    <div v-if="hasFlash" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
        <div
            v-if="flash.success"
            class="flex items-center justify-between rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800"
        >
            <span>{{ flash.success }}</span>
            <button type="button" class="text-green-600 hover:text-green-900 font-bold ms-4" @click="dismissed = true">
                &times;
            </button>
        </div>

        <div
            v-if="flash.error"
            class="flex items-center justify-between rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800"
        >
            <span>{{ flash.error }}</span>
            <button type="button" class="text-red-600 hover:text-red-900 font-bold ms-4" @click="dismissed = true">
                &times;
            </button>
        </div>

        <div
            v-if="flash.status && !flash.success && !flash.error"
            class="flex items-center justify-between rounded-md bg-blue-50 border border-blue-200 px-4 py-3 text-sm text-blue-800"
        >
            <span>{{ flash.status }}</span>
            <button type="button" class="text-blue-600 hover:text-blue-900 font-bold ms-4" @click="dismissed = true">
                &times;
            </button>
        </div>
    </div>
</template>
