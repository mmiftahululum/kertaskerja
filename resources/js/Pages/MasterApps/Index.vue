<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import CopyButton from '@/Components/CopyButton.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';

const props = defineProps({
    apps: {
        type: Object,
        required: true,
    },
    search: {
        type: String,
        default: '',
    },
});

const searchTerm = ref(props.search || '');
const deleteTarget = ref(null);
const deleting = ref(false);

const submitSearch = () => {
    router.get(
        route('masterapps.index'),
        searchTerm.value ? { search: searchTerm.value } : {},
        { preserveState: true, replace: true }
    );
};

const resetSearch = () => {
    searchTerm.value = '';
    router.get(route('masterapps.index'), {}, { preserveState: true, replace: true });
};

const confirmDelete = () => {
    if (!deleteTarget.value) return;
    deleting.value = true;
    router.get(
        route('masterapps.destroy', deleteTarget.value.id),
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                deleting.value = false;
                deleteTarget.value = null;
            },
        }
    );
};
</script>

<template>
    <Head title="Daftar Aplikasi" />

    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Daftar Aplikasi
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-12xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-medium">Kelola Data Aplikasi</h3>
                            <Link
                                :href="route('masterapps.create')"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition"
                            >
                                Tambah Aplikasi
                            </Link>
                        </div>

                        <div class="mb-6">
                            <form @submit.prevent="submitSearch" class="flex space-x-4">
                                <div class="flex-1">
                                    <input
                                        v-model="searchTerm"
                                        type="text"
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                        placeholder="Cari nama aplikasi atau Git AWS..."
                                    />
                                </div>
                                <button
                                    type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700"
                                >
                                    Cari
                                </button>
                                <button
                                    v-if="search"
                                    type="button"
                                    @click="resetSearch"
                                    class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700"
                                >
                                    Reset
                                </button>
                            </form>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Aplikasi</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Git AWS</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Domain Prod</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Domain Dev</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username Login</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Password Login</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DB IP</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DB Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DB Username</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DB Password</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="app in apps.data" :key="app.id">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ app.nama_apps }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            <div class="flex items-center justify-between gap-2">
                                                <span>{{ app.gitaws }}</span>
                                                <CopyButton :text="app.gitaws" />
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="truncate max-w-xs" :title="app.domain_url_prod">{{ app.domain_url_prod || '-' }}</span>
                                                <CopyButton :text="app.domain_url_prod" />
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="truncate max-w-xs" :title="app.domain_url_dev">{{ app.domain_url_dev || '-' }}</span>
                                                <CopyButton :text="app.domain_url_dev" />
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            <div class="flex items-center justify-between gap-2">
                                                <span>{{ app.username_login_dev || '-' }}</span>
                                                <CopyButton :text="app.username_login_dev" />
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            <div class="flex items-center justify-between gap-2">
                                                <span>{{ app.password_login_dev || '-' }}</span>
                                                <CopyButton :text="app.password_login_dev" />
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            <div class="flex items-center justify-between gap-2">
                                                <span>{{ app.db_IP_port_dev || '-' }}</span>
                                                <CopyButton :text="app.db_IP_port_dev" />
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            <div class="flex items-center justify-between gap-2">
                                                <span>{{ app.db_name || '-' }}</span>
                                                <CopyButton :text="app.db_name" />
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            <div class="flex items-center justify-between gap-2">
                                                <span>{{ app.db_username || '-' }}</span>
                                                <CopyButton :text="app.db_username" />
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            <div class="flex items-center justify-between gap-2">
                                                <span>{{ app.db_password || '-' }}</span>
                                                <CopyButton :text="app.db_password" />
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <Link :href="route('masterapps.edit', app.id)" class="text-indigo-600 hover:text-indigo-900">
                                                Edit
                                            </Link>
                                            <button type="button" @click="deleteTarget = app" class="text-red-600 hover:text-red-900">
                                                Hapus
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="!apps.data.length">
                                        <td colspan="11" class="px-6 py-4 text-center text-sm text-gray-500">
                                            Tidak ada data aplikasi ditemukan.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                            <div class="text-sm text-gray-600">
                                Menampilkan {{ apps.from ?? 0 }} - {{ apps.to ?? 0 }} dari {{ apps.total ?? 0 }}
                            </div>
                            <Pagination :links="apps.links" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <ConfirmModal
            :show="!!deleteTarget"
            :message="`Apakah Anda yakin ingin menghapus aplikasi ${deleteTarget?.nama_apps || ''}? Tindakan ini tidak bisa dibatalkan.`"
            :processing="deleting"
            @close="deleteTarget = null"
            @confirm="confirmDelete"
        />
    </AppLayout>
</template>
