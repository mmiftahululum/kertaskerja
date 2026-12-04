<script setup>
import { reactive, ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';

defineProps({
    headStatuses: {
        type: Array,
        required: true,
    },
});

const openRows = reactive({});
const deleteHeadTarget = ref(null);
const deleteChildTarget = ref(null);
const deleting = ref(false);

const toggleRow = (id) => {
    openRows[id] = !openRows[id];
};

const confirmDeleteHead = () => {
    if (!deleteHeadTarget.value) return;
    deleting.value = true;
    router.delete(route('head-statuses.destroy', deleteHeadTarget.value.id), {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            deleteHeadTarget.value = null;
        },
    });
};

const confirmDeleteChild = () => {
    if (!deleteChildTarget.value) return;
    deleting.value = true;
    router.delete(route('child-statuses.destroy', deleteChildTarget.value.id), {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            deleteChildTarget.value = null;
        },
    });
};
</script>

<template>
    <Head title="Head Status" />

    <AppLayout>
        <template #header>
            <h2 class="text-lg font-semibold text-gray-900">Head Status</h2>
        </template>

        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg">
                <div class="p-4 sm:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-base font-medium text-gray-900">Daftar Head Status</h3>
                        <Link
                            :href="route('head-statuses.create')"
                            class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-sm font-medium rounded hover:bg-indigo-700"
                        >
                            Buat Head Status
                        </Link>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 60px">#</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Head</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 140px">Jumlah Child</th>
                                    <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 320px">Aksi</th>
                                </tr>
                            </thead>

                            <template v-if="headStatuses.length">
                                <tbody v-for="(head, index) in headStatuses" :key="head.id" class="bg-white divide-y divide-gray-200">
                                    <tr class="group">
                                        <td class="px-3 py-3 text-sm text-gray-700 align-top">{{ index + 1 }}</td>
                                        <td class="px-3 py-3 text-sm text-gray-700 align-top">{{ head.head_status_name }}</td>
                                        <td class="px-3 py-3 text-sm text-gray-700 align-top">{{ head.child_statuses?.length ?? 0 }}</td>
                                        <td class="px-3 py-3 text-sm text-gray-700 text-right align-top">
                                            <div class="inline-flex items-center space-x-2">
                                                <Link
                                                    :href="route('child-statuses.create', { head_status_id: head.id })"
                                                    class="inline-flex items-center px-2 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700"
                                                >
                                                    Tambah Child
                                                </Link>

                                                <button
                                                    type="button"
                                                    @click="toggleRow(head.id)"
                                                    class="inline-flex items-center px-2 py-1 bg-slate-100 text-slate-700 text-xs rounded hover:bg-slate-200"
                                                >
                                                    Lihat Child
                                                    <svg
                                                        :class="openRows[head.id] ? 'rotate-180' : ''"
                                                        class="ml-1 h-3 w-3 text-slate-500 transition-transform"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        viewBox="0 0 24 24"
                                                    >
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                    </svg>
                                                </button>

                                                <Link
                                                    :href="route('head-statuses.edit', head.id)"
                                                    class="inline-flex items-center px-2 py-1 bg-yellow-400 text-white text-xs rounded hover:bg-yellow-500"
                                                >
                                                    Edit
                                                </Link>

                                                <button
                                                    type="button"
                                                    @click="deleteHeadTarget = head"
                                                    class="inline-flex items-center px-2 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700"
                                                >
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr v-show="openRows[head.id]" class="bg-gray-50">
                                        <td colspan="4" class="p-0">
                                            <div class="px-4 py-4 border-t border-gray-200">
                                                <div v-if="!head.child_statuses?.length" class="text-sm text-gray-500">
                                                    Belum ada child untuk head ini.
                                                </div>
                                                <div v-else class="overflow-x-auto">
                                                    <table class="w-full text-sm">
                                                        <thead>
                                                            <tr class="text-left text-xs text-gray-500 uppercase tracking-wider">
                                                                <th class="px-2 py-2" style="width: 60px">#</th>
                                                                <th class="px-2 py-2">Nama Child</th>
                                                                <th class="px-2 py-2">Keterangan</th>
                                                                <th class="px-2 py-2 text-right" style="width: 180px">Aksi</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="divide-y divide-gray-200 bg-white">
                                                            <tr v-for="(child, ci) in head.child_statuses" :key="child.id">
                                                                <td class="px-2 py-2 align-top">{{ ci + 1 }}</td>
                                                                <td class="px-2 py-2 align-top">
                                                                    <span
                                                                        class="inline-block w-3 h-3 rounded-full mr-2 align-middle"
                                                                        :style="{ backgroundColor: child.status_color }"
                                                                    ></span>
                                                                    {{ child.status_name || '-' }}
                                                                </td>
                                                                <td class="px-2 py-2 align-top">{{ child.status_code || '-' }}</td>
                                                                <td class="px-2 py-2 text-right align-top">
                                                                    <Link
                                                                        :href="route('child-statuses.edit', child.id)"
                                                                        class="inline-flex items-center px-2 py-1 border border-yellow-300 text-yellow-700 text-xs rounded hover:bg-yellow-50 mr-1"
                                                                    >
                                                                        Edit
                                                                    </Link>
                                                                    <button
                                                                        type="button"
                                                                        @click="deleteChildTarget = child"
                                                                        class="inline-flex items-center px-2 py-1 border border-red-300 text-red-700 text-xs rounded hover:bg-red-50"
                                                                    >
                                                                        Hapus
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </template>

                            <tbody v-else>
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">
                                        Belum ada Head Status.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <ConfirmModal
            :show="!!deleteHeadTarget"
            title="Hapus Head Status"
            :message="`Hapus Head Status '${deleteHeadTarget?.head_status_name || ''}' beserta semua child-nya?`"
            :processing="deleting"
            @close="deleteHeadTarget = null"
            @confirm="confirmDeleteHead"
        />

        <ConfirmModal
            :show="!!deleteChildTarget"
            title="Hapus Child Status"
            :message="`Hapus Child Status '${deleteChildTarget?.status_name || ''}'?`"
            :processing="deleting"
            @close="deleteChildTarget = null"
            @confirm="confirmDeleteChild"
        />
    </AppLayout>
</template>
