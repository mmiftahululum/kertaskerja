<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Pagination from '@/Components/Pagination.vue';

defineProps({
    timesheets: {
        type: Object,
        required: true,
    },
    karyawan: {
        type: Object,
        required: true,
    },
});

const formatDate = (val) => {
    if (!val) return '-';
    return new Date(val).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    });
};

const formatTime = (val) => (val ? String(val).slice(0, 5) : '-');
</script>

<template>
    <Head title="Timesheet Saya" />

    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Timesheet Saya
            </h2>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg">Timesheet: {{ karyawan.nama_karyawan }}</h3>
                        <Link :href="route('timesheets.create')" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            Isi Timesheet
                        </Link>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Tanggal</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Tugas</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Waktu</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="ts in timesheets.data" :key="ts.id">
                                    <td class="px-4 py-3 text-sm">{{ formatDate(ts.tanggal) }}</td>
                                    <td class="px-4 py-3 text-sm">{{ ts.task?.title || '-' }}</td>
                                    <td class="px-4 py-3 text-sm">{{ formatTime(ts.jam_mulai) }} - {{ formatTime(ts.jam_selesai) }}</td>
                                    <td class="px-4 py-3 text-sm">{{ ts.keterangan || '-' }}</td>
                                </tr>
                                <tr v-if="!timesheets.data.length">
                                    <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                        Anda belum memiliki data timesheet.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <Pagination :links="timesheets.links" />
                </div>
            </div>
        </div>
    </AppLayout>
</template>
