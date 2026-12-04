<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';

defineProps({
    childStatuses: {
        type: Array,
        required: true,
    },
});

const deleteTarget = ref(null);
const deleting = ref(false);

const confirmDelete = () => {
    if (!deleteTarget.value) return;
    deleting.value = true;
    router.delete(route('child-statuses.destroy', deleteTarget.value.id), {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            deleteTarget.value = null;
        },
    });
};
</script>

<template>
    <Head title="Child Status" />

    <AppLayout>
        <template #header>
            <h2 class="text-lg font-semibold text-gray-900">Child Status</h2>
        </template>

        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-medium text-gray-900">Daftar Child Status</h3>
                    <div class="flex gap-2">
                        <Link :href="route('head-statuses.index')" class="px-3 py-1.5 bg-gray-100 text-gray-700 text-sm rounded hover:bg-gray-200">
                            Kembali ke Head Status
                        </Link>
                        <Link :href="route('child-statuses.create')" class="px-3 py-1.5 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                            Tambah Child Status
                        </Link>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Head Status</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Warna</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="child in childStatuses" :key="child.id">
                                <td class="px-4 py-3 text-sm text-gray-700">{{ child.head_status?.head_status_name || '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 font-medium">{{ child.status_name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ child.status_code }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">
                                    <span class="inline-flex items-center gap-2">
                                        <span class="w-4 h-4 rounded-full border" :style="{ backgroundColor: child.status_color }"></span>
                                        <span>{{ child.status_color }}</span>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-right space-x-2">
                                    <Link :href="route('child-statuses.edit', child.id)" class="text-indigo-600 hover:underline">Edit</Link>
                                    <button type="button" @click="deleteTarget = child" class="text-red-600 hover:underline">Hapus</button>
                                </td>
                            </tr>
                            <tr v-if="!childStatuses.length">
                                <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">Belum ada Child Status.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <ConfirmModal
            :show="!!deleteTarget"
            title="Hapus Child Status"
            :message="`Hapus Child Status '${deleteTarget?.status_name || ''}'?`"
            :processing="deleting"
            @close="deleteTarget = null"
            @confirm="confirmDelete"
        />
    </AppLayout>
</template>
