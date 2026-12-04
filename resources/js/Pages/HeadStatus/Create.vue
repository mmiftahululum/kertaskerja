<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import InputError from '@/Components/InputError.vue';

const form = useForm({
    head_status_name: '',
});

const submit = () => {
    form.post(route('head-statuses.store'));
};
</script>

<template>
    <Head title="Buat Head Status" />

    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buat Head Status</h2>
        </template>

        <div class="py-6">
            <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Form Head Status</h3>
                            <Link :href="route('head-statuses.index')" class="text-sm text-gray-600 hover:underline">
                                Kembali
                            </Link>
                        </div>

                        <div v-if="form.hasErrors" class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-2 rounded">
                            Silakan perbaiki kesalahan pada form.
                        </div>

                        <form @submit.prevent="submit" class="space-y-4">
                            <div>
                                <label for="head_status_name" class="block text-sm font-medium text-gray-700">Nama Head Status</label>
                                <input
                                    id="head_status_name"
                                    v-model="form.head_status_name"
                                    type="text"
                                    required
                                    class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                />
                                <InputError class="mt-1" :message="form.errors.head_status_name" />
                            </div>

                            <div class="flex justify-end gap-2 mt-3">
                                <Link :href="route('head-statuses.index')" class="px-4 py-2 rounded-md bg-gray-100 hover:bg-gray-200 text-sm">
                                    Batal
                                </Link>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-50"
                                >
                                    Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
