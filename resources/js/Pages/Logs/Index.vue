<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Pagination from '@/Components/Pagination.vue';

defineProps({
    activities: {
        type: Object,
        required: true,
    },
});

const formatTitleCase = (key) =>
    String(key)
        .replace(/_/g, ' ')
        .replace(/\b\w/g, (l) => l.toUpperCase());

const truncateVal = (val, limit = 30) => {
    if (val === null || val === undefined) return '';
    const str = typeof val === 'object' ? JSON.stringify(val) : String(val);
    return str.length > limit ? `${str.slice(0, limit)}...` : str;
};

const formatDateTime = (iso) => {
    if (!iso) return '-';
    const d = new Date(iso);
    return d.toLocaleString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <Head title="Log Aktivitas Pengguna" />

    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Log Aktivitas Pengguna
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pengguna</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aktivitas</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Detail Perubahan</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="activity in activities.data" :key="activity.id">
                                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ formatDateTime(activity.created_at) }}
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-800">
                                            {{ activity.causer?.name || 'Sistem' }}
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-600">
                                            <p class="font-semibold">{{ activity.description }}</p>
                                            <p class="text-xs">
                                                <span class="font-medium">{{ activity.log_name }}</span>:
                                                <span class="text-gray-800">
                                                    {{ activity.subject?.title || activity.subject?.name || '' }}
                                                </span>
                                            </p>
                                        </td>
                                        <td class="px-4 py-4 whitespace-normal text-xs text-gray-700">
                                            <ul
                                                v-if="
                                                    activity.event === 'updated' &&
                                                    activity.properties?.old &&
                                                    activity.properties?.attributes
                                                "
                                                class="space-y-1"
                                            >
                                                <template v-for="(val, key) in activity.properties.old" :key="key">
                                                    <li v-if="Object.prototype.hasOwnProperty.call(activity.properties.attributes, key)">
                                                        <strong class="font-semibold">{{ formatTitleCase(key) }}:</strong>
                                                        <span class="text-red-600 line-through ms-1">{{ truncateVal(val, 30) }}</span>
                                                        →
                                                        <span class="text-green-600">{{ truncateVal(activity.properties.attributes[key], 30) }}</span>
                                                    </li>
                                                </template>
                                            </ul>
                                            <ul
                                                v-else-if="
                                                    (activity.event === 'created' || activity.event === 'deleted') &&
                                                    activity.properties?.attributes
                                                "
                                                class="space-y-1"
                                            >
                                                <li v-for="(val, key) in activity.properties.attributes" :key="key">
                                                    <strong class="font-semibold">{{ formatTitleCase(key) }}:</strong>
                                                    <span class="ms-1">{{ truncateVal(val, 50) }}</span>
                                                </li>
                                            </ul>
                                            <span v-else class="text-gray-400">-</span>
                                        </td>
                                    </tr>
                                    <tr v-if="!activities.data.length">
                                        <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                            Belum ada aktivitas yang tercatat.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <Pagination :links="activities.links" />
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
