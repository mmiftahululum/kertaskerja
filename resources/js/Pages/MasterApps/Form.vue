<script setup>
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    data: {
        type: Object,
        default: null,
    },
});

const isEdit = computed(() => !!props.data?.id);

const form = useForm({
    nama_apps: props.data?.nama_apps || '',
    gitaws: props.data?.gitaws || '',
    domain_url_prod: props.data?.domain_url_prod || '',
    domain_url_dev: props.data?.domain_url_dev || '',
    username_login_dev: props.data?.username_login_dev || '',
    password_login_dev: props.data?.password_login_dev || '',
    db_IP_port_dev: props.data?.db_IP_port_dev || '',
    db_name: props.data?.db_name || '',
    db_username: props.data?.db_username || '',
    db_password: props.data?.db_password || '',
});

const submit = () => {
    if (isEdit.value) {
        form.put(route('masterapps.update', props.data.id));
    } else {
        form.post(route('masterapps.store'));
    }
};
</script>

<template>
    <Head :title="isEdit ? 'Edit Master App' : 'Tambah Master App'" />

    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ isEdit ? 'Edit Master App' : 'Tambah Master App' }}
            </h2>
        </template>

        <div class="py-6">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <div v-if="form.hasErrors" class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded">
                        Mohon periksa kembali input Anda.
                    </div>

                    <form @submit.prevent="submit">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Aplikasi</label>
                                <input v-model="form.nama_apps" type="text" class="mt-1 block w-full shadow-sm border-gray-300 rounded-md" />
                                <InputError class="mt-1" :message="form.errors.nama_apps" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Git / AWS</label>
                                <input v-model="form.gitaws" type="text" class="mt-1 block w-full shadow-sm border-gray-300 rounded-md" />
                                <InputError class="mt-1" :message="form.errors.gitaws" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Domain / URL (Production)</label>
                                <input v-model="form.domain_url_prod" type="text" class="mt-1 block w-full shadow-sm border-gray-300 rounded-md" />
                                <InputError class="mt-1" :message="form.errors.domain_url_prod" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Domain / URL (Development)</label>
                                <input v-model="form.domain_url_dev" type="text" class="mt-1 block w-full shadow-sm border-gray-300 rounded-md" />
                                <InputError class="mt-1" :message="form.errors.domain_url_dev" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Username Login (Dev)</label>
                                <input v-model="form.username_login_dev" type="text" class="mt-1 block w-full shadow-sm border-gray-300 rounded-md" />
                                <InputError class="mt-1" :message="form.errors.username_login_dev" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Password Login (Dev)</label>
                                <input v-model="form.password_login_dev" type="text" class="mt-1 block w-full shadow-sm border-gray-300 rounded-md" />
                                <small class="text-gray-500">Biarkan kosong jika tidak ingin mengubah (hanya untuk edit).</small>
                                <InputError class="mt-1" :message="form.errors.password_login_dev" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">DB IP:Port (Dev)</label>
                                <input v-model="form.db_IP_port_dev" type="text" class="mt-1 block w-full shadow-sm border-gray-300 rounded-md" />
                                <InputError class="mt-1" :message="form.errors.db_IP_port_dev" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">DB Name</label>
                                <input v-model="form.db_name" type="text" class="mt-1 block w-full shadow-sm border-gray-300 rounded-md" />
                                <InputError class="mt-1" :message="form.errors.db_name" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">DB Username</label>
                                <input v-model="form.db_username" type="text" class="mt-1 block w-full shadow-sm border-gray-300 rounded-md" />
                                <InputError class="mt-1" :message="form.errors.db_username" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">DB Password</label>
                                <input v-model="form.db_password" type="text" class="mt-1 block w-full shadow-sm border-gray-300 rounded-md" />
                                <small class="text-gray-500">Biarkan kosong jika tidak ingin mengubah (hanya untuk edit).</small>
                                <InputError class="mt-1" :message="form.errors.db_password" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 mt-6">
                            <Link :href="route('masterapps.index')" class="inline-block px-4 py-2 bg-gray-200 rounded text-gray-700 hover:bg-gray-300">
                                Kembali
                            </Link>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 disabled:opacity-50"
                            >
                                {{ isEdit ? 'Update' : 'Simpan' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
