<script setup>
import { computed, ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import axios from 'axios';
import AppLayout from '@/Layouts/AppLayout.vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';
import SearchableSelect from '@/Components/SearchableSelect.vue';
import InputError from '@/Components/InputError.vue';
import { useSaveShortcut } from '@/composables/useSaveShortcut';

const props = defineProps({
    headStatuses: {
        type: Array,
        default: () => [],
    },
    employees: {
        type: Array,
        default: () => [],
    },
    today: {
        type: String,
        required: true,
    },
});

const childStatuses = ref([]);
const loadingChildStatuses = ref(false);
const links = ref([{ name: '', url: '' }]);
const formEl = ref(null);

const form = useForm({
    title: '',
    description: '',
    planned_start: props.today,
    planned_end: '',
    actual_start: '',
    actual_end: '',
    head_status_id: '',
    current_status_id: '',
    assignments: [],
    link_names: [],
    link_urls: [],
    files: [],
});

const employeeOptions = computed(() =>
    props.employees.map((e) => ({
        value: e.id,
        label: e.nama_karyawan || e.name || `Karyawan #${e.id}`,
    }))
);

const onHeadStatusChange = async () => {
    form.current_status_id = '';
    if (!form.head_status_id) {
        childStatuses.value = [];
        return;
    }
    loadingChildStatuses.value = true;
    try {
        const { data } = await axios.get(`/api-child-statuses/${form.head_status_id}`);
        childStatuses.value = data || [];
    } catch {
        childStatuses.value = [];
    } finally {
        loadingChildStatuses.value = false;
    }
};

const addLink = () => {
    links.value.push({ name: '', url: '' });
};

const removeLink = (idx) => {
    links.value.splice(idx, 1);
};

const onFileChange = (e) => {
    form.files = Array.from(e.target.files || []);
};

const submit = () => {
    if (form.processing) return;
    form.link_names = links.value.map((l) => l.name);
    form.link_urls = links.value.map((l) => l.url);
    form.post(route('tasks.store'), {
        forceFormData: true,
    });
};

useSaveShortcut(submit, {
    formRef: formEl,
    isEnabled: () => !form.processing,
});
</script>

<template>
    <Head title="Buat Tugas Baru" />

    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Buat Tugas Baru
            </h2>
        </template>

        <div class="py-6">
            <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Form Buat Tugas</h3>
                        <Link :href="route('tasks.index')" class="text-sm text-indigo-600 hover:underline">
                            Kembali ke daftar tugas
                        </Link>
                    </div>

                    <div v-if="form.hasErrors" class="mb-4 text-sm text-red-700 bg-red-50 border border-red-100 p-3 rounded">
                        <strong class="font-semibold">Terjadi kesalahan:</strong>
                        <ul class="mt-2 list-disc list-inside text-sm">
                            <li v-for="(err, key) in form.errors" :key="key">{{ err }}</li>
                        </ul>
                    </div>

                    <form ref="formEl" @submit.prevent="submit" class="space-y-6">
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700">Judul Tugas</label>
                            <input
                                id="title"
                                v-model="form.title"
                                type="text"
                                required
                                placeholder="Masukkan judul tugas"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <InputError class="mt-1" :message="form.errors.title" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                            <RichTextEditor v-model="form.description" height="260px" />
                            <InputError class="mt-1" :message="form.errors.description" />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Plan Mulai</label>
                                <input v-model="form.planned_start" type="date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Plan Selesai</label>
                                <input v-model="form.planned_end" type="date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                                <InputError class="mt-1" :message="form.errors.planned_end" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Real Mulai</label>
                                <input v-model="form.actual_start" type="date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Real Selesai</label>
                                <input v-model="form.actual_end" type="date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Head Status</label>
                                <select
                                    v-model="form.head_status_id"
                                    @change="onHeadStatusChange"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                >
                                    <option value="">Pilih Status Kepala</option>
                                    <option v-for="s in headStatuses" :key="s.id" :value="String(s.id)">
                                        {{ s.head_status_name }}
                                    </option>
                                </select>
                                <InputError class="mt-1" :message="form.errors.head_status_id" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Status Child</label>
                                <select
                                    v-model="form.current_status_id"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                >
                                    <option value="">{{ loadingChildStatuses ? 'Memuat...' : 'Pilih Status Child' }}</option>
                                    <option v-for="cs in childStatuses" :key="cs.id" :value="String(cs.id)">
                                        {{ cs.status_name }}
                                    </option>
                                </select>
                                <InputError class="mt-1" :message="form.errors.current_status_id" />
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Assign ke Karyawan</label>
                            <SearchableSelect
                                v-model="form.assignments"
                                :options="employeeOptions"
                                multiple
                                placeholder="Cari karyawan..."
                            />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Link References</label>
                            <div class="space-y-2">
                                <div v-for="(link, idx) in links" :key="idx" class="flex gap-2">
                                    <input
                                        v-model="link.name"
                                        type="text"
                                        placeholder="Nama Link"
                                        class="flex-1 rounded-md border-gray-300 shadow-sm"
                                    />
                                    <input
                                        v-model="link.url"
                                        type="url"
                                        placeholder="https://example.com"
                                        class="flex-1 rounded-md border-gray-300 shadow-sm"
                                    />
                                    <button
                                        type="button"
                                        @click="removeLink(idx)"
                                        class="bg-red-500 text-white px-3 rounded-md hover:bg-red-600"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </div>
                            <button
                                type="button"
                                @click="addLink"
                                class="mt-2 bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600 text-sm"
                            >
                                + Tambah Link
                            </button>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Lampiran File (opsional)</label>
                            <input
                                type="file"
                                multiple
                                @change="onFileChange"
                                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 file:bg-gray-200 file:text-gray-700 file:border-0 file:px-4 file:py-2 file:mr-4 hover:file:bg-gray-300"
                            />
                            <p class="mt-1 text-xs text-gray-500">Ukuran file maksimal: 10MB per file.</p>
                        </div>

                        <div class="flex items-center justify-end gap-3 mt-6">
                            <Link
                                :href="route('tasks.index')"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm text-gray-700 bg-white hover:bg-gray-50"
                            >
                                Batal
                            </Link>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                title="Simpan (Alt+S)"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-50"
                            >
                                Simpan <span class="ml-1.5 text-xs opacity-75">(Alt+S)</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
