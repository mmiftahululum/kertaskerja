<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    childStatus: {
        type: Object,
        required: true,
    },
    headStatuses: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    head_status_id: String(props.childStatus.head_status_id),
    status_name: props.childStatus.status_name,
    status_code: props.childStatus.status_code,
    status_color: props.childStatus.status_color || '#000000',
});

const submit = () => {
    form.put(route('child-statuses.update', props.childStatus.id));
};
</script>

<template>
    <Head title="Edit Child Status" />

    <AppLayout>
        <template #header>
            <h2 class="text-lg font-semibold text-gray-900">Edit Child Status</h2>
        </template>

        <div class="max-w-2xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-base font-medium text-gray-900">Form Edit Child Status</h3>
                        <Link :href="route('head-statuses.index')" class="text-sm text-gray-600 hover:underline">
                            Kembali
                        </Link>
                    </div>

                    <div v-if="form.hasErrors" class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-2 rounded">
                        Silakan perbaiki kesalahan pada form.
                    </div>

                    <form @submit.prevent="submit" class="space-y-4">
                        <div>
                            <label for="head_status_id" class="block text-sm font-medium text-gray-700">Head Status</label>
                            <select
                                id="head_status_id"
                                v-model="form.head_status_id"
                                required
                                class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 bg-white"
                            >
                                <option value="">-- Pilih Head Status --</option>
                                <option v-for="h in headStatuses" :key="h.id" :value="String(h.id)">
                                    {{ h.head_status_name }}
                                </option>
                            </select>
                            <InputError class="mt-1" :message="form.errors.head_status_id" />
                        </div>

                        <div>
                            <label for="status_name" class="block text-sm font-medium text-gray-700">Nama Child Status</label>
                            <input
                                id="status_name"
                                v-model="form.status_name"
                                type="text"
                                required
                                class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2"
                            />
                            <InputError class="mt-1" :message="form.errors.status_name" />
                        </div>

                        <div>
                            <label for="status_code" class="block text-sm font-medium text-gray-700">Kode Status (unik)</label>
                            <input
                                id="status_code"
                                v-model="form.status_code"
                                type="text"
                                required
                                class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2"
                            />
                            <InputError class="mt-1" :message="form.errors.status_code" />
                        </div>

                        <div>
                            <label for="status_color" class="block text-sm font-medium text-gray-700">Warna Status (hex)</label>
                            <div class="mt-1 flex items-center gap-3">
                                <input
                                    id="status_color"
                                    v-model="form.status_color"
                                    type="text"
                                    required
                                    placeholder="#RRGGBB"
                                    class="block w-36 border border-gray-300 rounded-md px-3 py-2"
                                />
                                <input type="color" v-model="form.status_color" class="w-10 h-10 p-0 border-0 rounded" />
                                <div class="flex-1 text-sm text-gray-600">
                                    <div class="inline-flex items-center gap-2">
                                        <span class="text-sm text-gray-500">Preview:</span>
                                        <span :style="{ background: form.status_color }" class="inline-block w-8 h-6 rounded border"></span>
                                        <span class="text-xs text-gray-500 ml-2">{{ form.status_color }}</span>
                                    </div>
                                </div>
                            </div>
                            <InputError class="mt-1" :message="form.errors.status_color" />
                        </div>

                        <div class="flex justify-end gap-2 mt-4">
                            <Link :href="route('head-statuses.index')" class="inline-flex items-center px-4 py-2 rounded-md bg-gray-100 hover:bg-gray-200 text-sm text-gray-700">
                                Batal
                            </Link>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-50"
                            >
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
