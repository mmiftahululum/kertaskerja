<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    karyawan: {
        type: Object,
        required: true,
    },
    sebagaiOptions: {
        type: Array,
        default: () => [],
    },
});

const form = useForm({
    nama_karyawan: props.karyawan.nama_karyawan || '',
    nickname: props.karyawan.nickname || '',
    email: props.karyawan.email || '',
    phone_no: props.karyawan.phone_no || '',
    username_git: props.karyawan.username_git || '',
    username_vpn: props.karyawan.username_vpn || '',
    sebagai: props.karyawan.sebagai || '',
    tanggal_berakhir_kontrak: props.karyawan.tanggal_berakhir_kontrak
        ? String(props.karyawan.tanggal_berakhir_kontrak).slice(0, 10)
        : '',
});

const submit = () => {
    form.post(route('karyawans.update', props.karyawan.id));
};
</script>

<template>
    <Head title="Edit Karyawan" />

    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Karyawan</h2>
        </template>

        <div class="py-6">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Form Edit Karyawan</h3>
                        <Link :href="route('karyawans')" class="text-sm text-indigo-600 hover:underline">
                            Kembali ke daftar
                        </Link>
                    </div>

                    <form @submit.prevent="submit" class="space-y-4">
                        <div>
                            <label for="nama_karyawan" class="block text-sm font-medium text-gray-700">Nama Karyawan</label>
                            <input
                                id="nama_karyawan"
                                v-model="form.nama_karyawan"
                                type="text"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <InputError class="mt-1" :message="form.errors.nama_karyawan" />
                        </div>

                        <div>
                            <label for="nickname" class="block text-sm font-medium text-gray-700">Nickname</label>
                            <input
                                id="nickname"
                                v-model="form.nickname"
                                type="text"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            />
                            <InputError class="mt-1" :message="form.errors.nickname" />
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input
                                id="email"
                                v-model="form.email"
                                type="email"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            />
                            <InputError class="mt-1" :message="form.errors.email" />
                        </div>

                        <div>
                            <label for="phone_no" class="block text-sm font-medium text-gray-700">Phone Number</label>
                            <input
                                id="phone_no"
                                v-model="form.phone_no"
                                type="text"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            />
                            <InputError class="mt-1" :message="form.errors.phone_no" />
                        </div>

                        <div>
                            <label for="username_git" class="block text-sm font-medium text-gray-700">Username Git</label>
                            <input
                                id="username_git"
                                v-model="form.username_git"
                                type="text"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <InputError class="mt-1" :message="form.errors.username_git" />
                        </div>

                        <div>
                            <label for="username_vpn" class="block text-sm font-medium text-gray-700">Username VPN (opsional)</label>
                            <input
                                id="username_vpn"
                                v-model="form.username_vpn"
                                type="text"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <InputError class="mt-1" :message="form.errors.username_vpn" />
                        </div>

                        <div>
                            <label for="sebagai" class="block text-sm font-medium text-gray-700">Sebagai</label>
                            <input
                                id="sebagai"
                                v-model="form.sebagai"
                                list="sebagai-options"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            />
                            <datalist id="sebagai-options">
                                <option v-for="opt in sebagaiOptions" :key="opt" :value="opt" />
                            </datalist>
                            <InputError class="mt-1" :message="form.errors.sebagai" />
                        </div>

                        <div>
                            <label for="tanggal_berakhir_kontrak" class="block text-sm font-medium text-gray-700">
                                Tanggal Berakhir Kontrak (opsional)
                            </label>
                            <input
                                id="tanggal_berakhir_kontrak"
                                v-model="form.tanggal_berakhir_kontrak"
                                type="date"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <InputError class="mt-1" :message="form.errors.tanggal_berakhir_kontrak" />
                        </div>

                        <div class="flex items-center justify-end gap-3">
                            <Link :href="route('karyawans')" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm text-gray-700 bg-white hover:bg-gray-50">
                                Batal
                            </Link>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-50"
                            >
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
