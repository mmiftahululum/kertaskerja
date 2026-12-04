<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import TaskDetailView from '@/Components/Tasks/TaskDetailView.vue';

defineProps({
    task: {
        type: Object,
        required: true,
    },
    breadcrumbs: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Head :title="`Detail Tugas - ${task.title}`" />

    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Tugas
            </h2>
        </template>

        <TaskDetailView :task="task" :breadcrumbs="breadcrumbs" :is-public="false" />
    </AppLayout>
</template>
