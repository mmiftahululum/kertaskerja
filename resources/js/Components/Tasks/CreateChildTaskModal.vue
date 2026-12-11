<script setup>
import { computed, ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import axios from 'axios';
import Modal from '@/Components/Modal.vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';
import SearchableSelect from '@/Components/SearchableSelect.vue';
import InputError from '@/Components/InputError.vue';
import { useSaveShortcut } from '@/composables/useSaveShortcut';

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    parentTask: {
        type: Object,
        default: null,
    },
    headStatuses: {
        type: Array,
        default: () => [],
    },
    employees: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(['close']);

const childStatuses = ref([]);
const loadingChildStatuses = ref(false);
const formEl = ref(null);

const todayStr = () => new Date().toISOString().slice(0, 10);

const form = useForm({
    parent_id: '',
    title: '',
    description: '',
    planned_start: todayStr(),
    planned_end: '',
    actual_start: '',
    actual_end: '',
    head_status_id: '',
    current_status_id: '',
    assignments: [],
    link_names: [],
    link_urls: [],
    files: [],
    _redirect_params: '',
});

const links = ref([]);

const employeeOptions = computed(() =>
    props.employees.map((e) => ({
        value: e.id,
        label: e.nama_karyawan || e.name,
        sublabel: e.nickname || '',
    }))
);

const loadChildStatuses = async (headId) => {
    if (!headId) {
        childStatuses.value = [];
        return;
    }
    loadingChildStatuses.value = true;
    try {
        const { data } = await axios.get(`/api-child-statuses/${headId}`);
        childStatuses.value = data || [];
        if (childStatuses.value.length && !form.current_status_id) {
            form.current_status_id = String(childStatuses.value[0].id);
        }
    } catch {
        childStatuses.value = [];
    } finally {
        loadingChildStatuses.value = false;
    }
};

watch(
    () => [props.show, props.parentTask?.id],
    ([show]) => {
        if (show && props.parentTask) {
            form.reset();
            form.clearErrors();
            form.parent_id = props.parentTask.id;
            form.planned_start = todayStr();
            form.head_status_id = props.parentTask.head_status_id ? String(props.parentTask.head_status_id) : '';
            form.current_status_id = '';
            links.value = [];
            if (form.head_status_id) {
                loadChildStatuses(form.head_status_id);
            }
        }
    }
);

const onHeadStatusChange = () => {
    form.current_status_id = '';
    loadChildStatuses(form.head_status_id);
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
    form._redirect_params = window.location.search || '';
    form.post(route('tasks.store'), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => emit('close'),
    });
};

useSaveShortcut(submit, {
    formRef: formEl,
    isEnabled: () => props.show && !form.processing,
});
</script>

<template>
    <Modal :show="show" max-width="4xl" :closeable="false" @close="emit('close')">
        <div class="p-6">
            <div class="flex justify-between items-center pb-3 border-b">
                <h3 class="text-lg font-medium text-gray-900">
                    Tambah Sub-Task untuk "{{ parentTask?.title }}"
                </h3>
                <button type="button" class="text-gray-400 hover:text-gray-500 text-2xl leading-none" @click="emit('close')">
                    &times;
                </button>
            </div>

            <form ref="formEl" @submit.prevent="submit" class="mt-4 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Sub-Task</label>
                    <input
                        v-model="form.title"
                        type="text"
                        required
                        placeholder="Masukkan judul sub-task"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    />
                    <InputError class="mt-1" :message="form.errors.title" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <RichTextEditor v-model="form.description" height="200px" />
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
                        placeholder="Cari dan pilih karyawan..."
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Link References</label>
                    <div class="space-y-2">
                        <div v-for="(link, idx) in links" :key="idx" class="flex gap-2">
                            <input
                                v-model="link.name"
                                type="text"
                                placeholder="Nama Link"
                                class="flex-1 rounded-md border-gray-300 shadow-sm text-sm"
                            />
                            <input
                                v-model="link.url"
                                type="url"
                                placeholder="https://example.com"
                                class="flex-1 rounded-md border-gray-300 shadow-sm text-sm"
                            />
                            <button
                                type="button"
                                @click="removeLink(idx)"
                                class="bg-red-500 text-white px-3 rounded-md text-sm hover:bg-red-600"
                            >
                                Hapus
                            </button>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="addLink"
                        class="mt-2 text-sm text-indigo-600 hover:text-indigo-800 font-medium"
                    >
                        + Tambah Link
                    </button>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Lampiran</label>
                    <input
                        type="file"
                        multiple
                        @change="onFileChange"
                        class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                    />
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t">
                    <button
                        type="button"
                        @click="emit('close')"
                        class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        title="Simpan Sub-Task (Alt+S)"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 disabled:opacity-50"
                    >
                        Simpan Sub-Task <span class="ml-1 text-xs opacity-75">(Alt+S)</span>
                    </button>
                </div>
            </form>
        </div>
    </Modal>
</template>
