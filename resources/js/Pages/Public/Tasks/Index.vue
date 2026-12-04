<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import TaskBoard from '@/Components/Tasks/TaskBoard.vue';

defineProps({
    tasks: { type: Object, required: true },
    employees: { type: Array, default: () => [] },
    childStatuses: { type: Array, default: () => [] },
    headStatuses: { type: Array, default: () => [] },
    searchableTasks: { type: Array, default: () => [] },
    currentKaryawanId: { type: [Number, String, null], default: null },
    filters: { type: Object, default: () => ({}) },
});
</script>

<template>
    <Head title="Daftar Task Publik" />

    <PublicLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Daftar Task
            </h2>
        </template>

        <TaskBoard
            :is-public="true"
            :tasks="tasks"
            :employees="employees"
            :child-statuses="childStatuses"
            :head-statuses="headStatuses"
            :searchable-tasks="searchableTasks"
            :current-karyawan-id="currentKaryawanId"
            :filters="filters"
        />
    </PublicLayout>
</template>
