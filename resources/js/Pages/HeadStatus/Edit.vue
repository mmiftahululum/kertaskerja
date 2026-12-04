<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    headStatus: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    head_status_name: props.headStatus.head_status_name,
});

const submit = () => {
    form.put(route('head-statuses.update', props.headStatus.id));
};
</script>

<template>
    <Head title="Edit Head Status" />

    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Head Status</h2>
        </template>

        <div class="py-6">
            <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Edit Head Status</h3>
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

                            <div class="flex justify-end gap-2">
                                <Link :href="route('head-statuses.index')" class="px-4 py-2 rounded-md bg-gray-100 hover:bg-gray-200 text-sm">
                                    Batal
                                </Link>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="px-4 py-2 rounded-md bg-cyan-600 text-white hover:bg-cyan-700 text-sm disabled:opacity-50"
                                >
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
