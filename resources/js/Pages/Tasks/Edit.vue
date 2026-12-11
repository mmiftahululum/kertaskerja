<script setup>
import { computed, onMounted, ref } from 'vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import AppLayout from '@/Layouts/AppLayout.vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';
import SearchableSelect from '@/Components/SearchableSelect.vue';
import InputError from '@/Components/InputError.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import { useSaveShortcut } from '@/composables/useSaveShortcut';

const props = defineProps({
    task: {
        type: Object,
        required: true,
    },
    headStatuses: {
        type: Array,
        default: () => [],
    },
    employees: {
        type: Array,
        default: () => [],
    },
    mTasks: {
        type: Array,
        default: () => [],
    },
    childrenCount: {
        type: Number,
        default: 0,
    },
});

const childStatuses = ref([]);
const loadingChildStatuses = ref(false);
const existingFiles = ref([...(props.task.files || [])]);
const fileToDelete = ref(null);
const deletingFile = ref(false);
const showDeleteTaskModal = ref(false);
const deletingTask = ref(false);
const breadcrumbs = ref([]);
const loadingBreadcrumbs = ref(false);
const formEl = ref(null);

const formatDateInput = (val) => (val ? String(val).slice(0, 10) : '');

const form = useForm({
    _method: 'PUT',
    _redirect_params: typeof window !== 'undefined' ? window.location.search : '',
    parent_id: props.task.parent_id ? String(props.task.parent_id) : '',
    title: props.task.title || '',
    description: props.task.description || '',
    planned_start: formatDateInput(props.task.planned_start),
    planned_end: formatDateInput(props.task.planned_end),
    actual_start: formatDateInput(props.task.actual_start),
    actual_end: formatDateInput(props.task.actual_end),
    head_status_id: props.task.head_status_id ? String(props.task.head_status_id) : '',
    current_status_id: props.task.current_status_id ? String(props.task.current_status_id) : '',
    assignments: (props.task.assignments || []).map((a) => a.id),
    link_names: [],
    link_urls: [],
    files: [],
});

const links = ref(
    (props.task.links || []).map((l) => ({
        name: l.name || '',
        url: l.url || '',
    }))
);

const parentOptions = computed(() =>
    props.mTasks
        .filter((t) => t.id !== props.task.id)
        .map((t) => ({
            value: String(t.id),
            label: t.path || t.title,
        }))
);

const employeeOptions = computed(() =>
    props.employees.map((e) => ({
        value: e.id,
        label: e.nama_karyawan || e.name || `Karyawan #${e.id}`,
        sublabel: e.nickname || '',
    }))
);

const loadChildStatuses = async (headId, keepCurrent = false) => {
    if (!headId) {
        childStatuses.value = [];
        return;
    }
    loadingChildStatuses.value = true;
    try {
        const { data } = await axios.get(`/api-child-statuses/${headId}`);
        childStatuses.value = data || [];
        if (!keepCurrent) {
            form.current_status_id = '';
        }
    } catch {
        childStatuses.value = [];
    } finally {
        loadingChildStatuses.value = false;
    }
};

const loadBreadcrumbs = async (parentId) => {
    if (!parentId) {
        breadcrumbs.value = [];
        return;
    }
    loadingBreadcrumbs.value = true;
    try {
        const { data } = await axios.get(`/api/tasks/${parentId}/breadcrumbs`);
        breadcrumbs.value = data || [];
    } catch {
        breadcrumbs.value = [];
    } finally {
        loadingBreadcrumbs.value = false;
    }
};

onMounted(() => {
    if (form.head_status_id) {
        loadChildStatuses(form.head_status_id, true);
    }
    if (form.parent_id) {
        loadBreadcrumbs(form.parent_id);
    }
});

const addLink = () => {
    links.value.push({ name: '', url: '' });
};

const removeLink = (idx) => {
    links.value.splice(idx, 1);
};

const onFileChange = (e) => {
    form.files = Array.from(e.target.files || []);
};

const confirmDeleteFile = async () => {
    if (!fileToDelete.value) return;
    deletingFile.value = true;
    try {
        const { data } = await axios.delete(route('tasks.files.delete', fileToDelete.value.id));
        if (data.success) {
            existingFiles.value = existingFiles.value.filter((f) => f.id !== fileToDelete.value.id);
        }
    } finally {
        deletingFile.value = false;
        fileToDelete.value = null;
    }
};

const page = usePage();
const queryString = computed(() => {
    const idx = page.url.indexOf('?');
    return idx !== -1 ? page.url.slice(idx) : '';
});

const cancelUrl = computed(() => route('tasks.index') + queryString.value);

const submit = () => {
    if (form.processing) return;
    form.link_names = links.value.map((l) => l.name);
    form.link_urls = links.value.map((l) => l.url);
    form._redirect_params = queryString.value;
    form.post(route('tasks.update', props.task.id), {
        forceFormData: true,
    });
};

const deleteTaskMessage = computed(() => {
    const base = `Apakah Anda yakin ingin menghapus tugas '${props.task.title}'?`;
    if (props.childrenCount > 0) {
        return `${base} ${props.childrenCount} sub-tugas di bawahnya juga akan ikut terhapus.`;
    }
    return base;
});

const confirmDeleteTask = () => {
    deletingTask.value = true;
    router.delete(route('tasks.destroy', props.task.id), {
        data: { _redirect_params: queryString.value },
        onFinish: () => {
            deletingTask.value = false;
            showDeleteTaskModal.value = false;
        },
    });
};

useSaveShortcut(submit, {
    formRef: formEl,
    isEnabled: () => !form.processing && !fileToDelete.value && !showDeleteTaskModal.value,
});
</script>

<template>
    <Head :title="`Edit Tugas - ${task.title}`" />

    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Tugas
            </h2>
        </template>

        <div class="py-6">
            <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <div v-if="form.hasErrors" class="mb-4 text-sm text-red-700 bg-red-50 border border-red-100 p-3 rounded">
                        <strong class="font-semibold">Terjadi kesalahan:</strong>
                        <ul class="mt-2 list-disc list-inside text-sm">
                            <li v-for="(err, key) in form.errors" :key="key">{{ err }}</li>
                        </ul>
                    </div>

                    <form ref="formEl" @submit.prevent="submit" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Parent Task</label>
                            <SearchableSelect
                                v-model="form.parent_id"
                                :options="parentOptions"
                                placeholder="Tidak ada (Task Utama)"
                                @change="loadBreadcrumbs"
                            />
                            <div class="mt-2 text-xs text-gray-600">
                                <span v-if="loadingBreadcrumbs">Memuat path...</span>
                                <template v-else-if="breadcrumbs.length">
                                    <template v-for="(item, idx) in breadcrumbs" :key="item.id">
                                        <Link :href="route('tasks.view', item.id)" class="text-indigo-600 hover:underline">
                                            {{ item.title }}
                                        </Link>
                                        <span v-if="idx < breadcrumbs.length - 1" class="mx-1 text-gray-400">/</span>
                                    </template>
                                </template>
                                <span v-else class="italic">Ini akan menjadi task utama (level 0)</span>
                            </div>
                            <InputError class="mt-1" :message="form.errors.parent_id" />
                        </div>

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
                            <RichTextEditor v-model="form.description" height="300px" />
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
                                    @change="loadChildStatuses(form.head_status_id, false)"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                >
                                    <option value="">Pilih Status Kepala</option>
                                    <option v-for="s in headStatuses" :key="s.id" :value="String(s.id)">
                                        {{ s.head_status_name }}
                                    </option>
                                </select>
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
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Assign ke Karyawan</label>
                            <SearchableSelect
                                v-model="form.assignments"
                                :options="employeeOptions"
                                multiple
                                placeholder="Cari dan pilih karyawan..."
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
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Lampiran Saat Ini</h3>
                            <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                                <ul class="divide-y divide-gray-200">
                                    <li
                                        v-for="file in existingFiles"
                                        :key="file.id"
                                        class="px-4 py-3 flex items-center justify-between hover:bg-gray-50"
                                    >
                                        <div class="min-w-0">
                                            <a
                                                :href="route('tasks.files.download', file.id)"
                                                target="_blank"
                                                class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 truncate block"
                                            >
                                                {{ file.file_name }}
                                            </a>
                                            <p class="text-xs text-gray-500">{{ file.formatted_size || '-' }}</p>
                                        </div>
                                        <button
                                            type="button"
                                            @click="fileToDelete = file"
                                            class="text-gray-500 hover:text-red-600 p-1 text-xs"
                                        >
                                            Hapus
                                        </button>
                                    </li>
                                    <li v-if="!existingFiles.length" class="px-4 py-4 text-center text-sm text-gray-500">
                                        Tidak ada file lampiran.
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tambah Lampiran Baru</label>
                            <input
                                type="file"
                                multiple
                                @change="onFileChange"
                                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 file:bg-gray-200 file:text-gray-700 file:border-0 file:px-4 file:py-2 file:mr-4 hover:file:bg-gray-300"
                            />
                            <p class="mt-1 text-xs text-gray-500">Ukuran file maksimal: 10MB per file.</p>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 mt-6">
                            <button
                                type="button"
                                @click="showDeleteTaskModal = true"
                                :disabled="form.processing || deletingTask"
                                class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-red-700 disabled:opacity-50"
                            >
                                Hapus Tugas
                            </button>

                            <div class="flex items-center gap-3">
                                <Link :href="cancelUrl" class="text-sm text-gray-600 hover:text-gray-900 mr-4">
                                    Batal
                                </Link>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    title="Simpan Perubahan (Alt+S)"
                                    class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-50"
                                >
                                    Simpan Perubahan <span class="ml-1.5 text-xs opacity-75">(Alt+S)</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <ConfirmModal
            :show="!!fileToDelete"
            title="Hapus File"
            :message="`Anda yakin ingin menghapus file '${fileToDelete?.file_name || ''}'?`"
            :processing="deletingFile"
            @close="fileToDelete = null"
            @confirm="confirmDeleteFile"
        />

        <ConfirmModal
            :show="showDeleteTaskModal"
            title="Hapus Tugas"
            :message="deleteTaskMessage"
            confirm-text="Ya, Hapus"
            :processing="deletingTask"
            @close="showDeleteTaskModal = false"
            @confirm="confirmDeleteTask"
        />
    </AppLayout>
</template>
