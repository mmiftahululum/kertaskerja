<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';

const props = defineProps({
    karyawan: {
        type: Object,
        required: true,
    },
});

const showDeleteModal = ref(false);
const deleting = ref(false);

const confirmDelete = () => {
    deleting.value = true;
    router.post(
        route('karyawans.destroy', props.karyawan.id),
        {},
        {
            onFinish: () => {
                deleting.value = false;
                showDeleteModal.value = false;
            },
        }
    );
};
</script>

<template>
    <Head title="Detail Karyawan" />

    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Karyawan</h2>
        </template>

        <div class="py-6">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-medium text-gray-900">Profil Karyawan</h3>

                        <div class="flex items-center gap-2">
                            <Link :href="route('karyawans')" class="inline-flex items-center px-3 py-2 bg-gray-100 text-gray-800 text-sm rounded-md hover:bg-gray-200">
                                ← Kembali
                            </Link>
                            <Link :href="route('karyawans.edit', karyawan.id)" class="inline-flex items-center px-3 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700">
                                Edit
                            </Link>
                            <button type="button" @click="showDeleteModal = true" class="inline-flex items-center px-3 py-2 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                                Hapus
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Nama Karyawan</p>
                            <p class="mt-1 text-gray-900 font-medium">{{ karyawan.nama_karyawan }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Nick Name</p>
                            <p class="mt-1 text-gray-900 font-medium">{{ karyawan.nickname || '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Email</p>
                            <p class="mt-1 text-gray-900 font-medium">{{ karyawan.email }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">No Telepon</p>
                            <p class="mt-1 text-gray-900 font-medium">{{ karyawan.phone_no || '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Username Git</p>
                            <p class="mt-1 text-gray-900 font-medium">{{ karyawan.username_git }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Username VPN</p>
                            <p class="mt-1 text-gray-900 font-medium">{{ karyawan.username_vpn || '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Sebagai</p>
                            <p class="mt-1 text-gray-900 font-medium">{{ karyawan.sebagai || '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Tanggal Berakhir Kontrak</p>
                            <p class="mt-1 text-gray-900 font-medium">
                                {{ karyawan.tanggal_berakhir_kontrak ? String(karyawan.tanggal_berakhir_kontrak).slice(0, 10) : '-' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <ConfirmModal
            :show="showDeleteModal"
            title="Hapus Karyawan"
            :message="`Hapus karyawan ${karyawan.nama_karyawan}?`"
            :processing="deleting"
            @close="showDeleteModal = false"
            @confirm="confirmDelete"
        />
    </AppLayout>
</template>
