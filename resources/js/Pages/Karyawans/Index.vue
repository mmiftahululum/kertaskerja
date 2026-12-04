<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import CopyButton from '@/Components/CopyButton.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';

const props = defineProps({
    karyawans: {
        type: Object,
        required: true,
    },
    q: {
        type: String,
        default: '',
    },
});

const searchTerm = ref(props.q || '');
const deleteTarget = ref(null);
const deleting = ref(false);

const submitSearch = () => {
    router.get(
        route('karyawans'),
        searchTerm.value ? { q: searchTerm.value } : {},
        { preserveState: true, replace: true }
    );
};

const confirmDelete = () => {
    if (!deleteTarget.value) return;
    deleting.value = true;
    router.post(
        route('karyawans.destroy', deleteTarget.value.id),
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

const formatDate = (val) => {
    if (!val) return '-';
    return String(val).slice(0, 10);
};

const getRemainingDays = (val) => {
    if (!val) return null;
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const target = new Date(val);
    target.setHours(0, 0, 0, 0);
    return Math.round((target - today) / (1000 * 60 * 60 * 24));
};
</script>

<template>
    <Head title="Daftar Karyawan" />

    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Daftar Karyawan
            </h2>
        </template>

        <div class="py-6">
            <div class="max-w-12xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                    <div class="p-4 sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Daftar Karyawan</h3>

                            <div class="flex items-center gap-2">
                                <form @submit.prevent="submitSearch" class="flex items-center gap-2">
                                    <input
                                        v-model="searchTerm"
                                        type="search"
                                        placeholder="Cari nama atau username"
                                        class="border border-gray-300 rounded-md px-3 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                    />
                                    <button type="submit" class="bg-white border border-gray-300 px-3 py-1 rounded-md text-sm hover:bg-gray-50">
                                        Cari
                                    </button>
                                </form>

                                <Link
                                    :href="route('karyawans.create')"
                                    class="rounded-md bg-cyan-500 px-4 py-2 text-sm font-semibold text-white hover:bg-cyan-600 focus:outline-none"
                                >
                                    Tambah Karyawan
                                </Link>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nickname</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username Git</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username VPN</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sebagai</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Berakhir Kontrak</th>
                                        <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Sisa Hari Kontrak</th>
                                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="k in karyawans.data" :key="k.id">
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ k.nama_karyawan }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ k.nickname || '-' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            <div class="flex items-center justify-between gap-2">
                                                <span>{{ k.email }}</span>
                                                <CopyButton :text="k.email" />
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            <div class="flex items-center justify-between gap-2">
                                                <span>{{ k.phone_no || '-' }}</span>
                                                <CopyButton :text="k.phone_no" />
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            <div class="flex items-center justify-between gap-2">
                                                <span>{{ k.username_git }}</span>
                                                <CopyButton :text="k.username_git" />
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            <div class="flex items-center justify-between gap-2 group">
                                                <span>{{ k.username_vpn || '-' }}</span>
                                                <CopyButton :text="k.username_vpn" />
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ k.sebagai || '-' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ formatDate(k.tanggal_berakhir_kontrak) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                            <template v-if="k.tanggal_berakhir_kontrak">
                                                <span
                                                    v-if="getRemainingDays(k.tanggal_berakhir_kontrak) > 30"
                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800"
                                                >
                                                    {{ getRemainingDays(k.tanggal_berakhir_kontrak) }} hari
                                                </span>
                                                <span
                                                    v-else-if="getRemainingDays(k.tanggal_berakhir_kontrak) > 0"
                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800"
                                                >
                                                    {{ getRemainingDays(k.tanggal_berakhir_kontrak) }} hari
                                                </span>
                                                <span
                                                    v-else
                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800"
                                                >
                                                    Habis
                                                </span>
                                            </template>
                                            <span v-else>-</span>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-right">
                                            <div class="inline-flex items-center space-x-2">
                                                <Link :href="route('karyawans.show', k.id)" class="text-indigo-600 hover:underline text-sm">
                                                    Lihat
                                                </Link>
                                                <Link :href="route('karyawans.edit', k.id)" class="text-yellow-600 hover:underline text-sm">
                                                    Edit
                                                </Link>
                                                <button type="button" @click="deleteTarget = k" class="text-red-600 hover:underline text-sm">
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="!karyawans.data.length">
                                        <td colspan="10" class="px-4 py-6 text-center text-sm text-gray-500">
                                            Tidak ada data karyawan.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <Pagination :links="karyawans.links" />
                    </div>
                </div>
            </div>
        </div>

        <ConfirmModal
            :show="!!deleteTarget"
            title="Hapus Karyawan"
            :message="`Apakah Anda yakin ingin menghapus karyawan ${deleteTarget?.nama_karyawan || ''}?`"
            confirm-text="Ya, Hapus"
            :processing="deleting"
            @close="deleteTarget = null"
            @confirm="confirmDelete"
        />
    </AppLayout>
</template>
