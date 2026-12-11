<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, reactive, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import Sortable from 'sortablejs';
import SearchableSelect from '@/Components/SearchableSelect.vue';
import Pagination from '@/Components/Pagination.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import CommentModal from '@/Components/Tasks/CommentModal.vue';
import StatusTimelineModal from '@/Components/Tasks/StatusTimelineModal.vue';
import CreateChildTaskModal from '@/Components/Tasks/CreateChildTaskModal.vue';
import AssignmentModal from '@/Components/Tasks/AssignmentModal.vue';
import SaveBookmarkModal from '@/Components/Tasks/SaveBookmarkModal.vue';

const props = defineProps({
    isPublic: {
        type: Boolean,
        default: false,
    },
    tasks: {
        type: Object,
        required: true,
    },
    employees: {
        type: Array,
        default: () => [],
    },
    childStatuses: {
        type: Array,
        default: () => [],
    },
    headStatuses: {
        type: Array,
        default: () => [],
    },
    searchableTasks: {
        type: Array,
        default: () => [],
    },
    bookmarks: {
        type: Array,
        default: () => [],
    },
    currentKaryawanId: {
        type: [Number, String, null],
        default: null,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
});

// Filter state
const filterForm = reactive({
    search_ids: (props.filters.search_ids || []).map(String),
    filter_close: props.filters.filter_close === '1' || props.filters.filter_close === true,
    filter_mytask: props.filters.filter_mytask === '1' || props.filters.filter_mytask === true,
    filter_assigned_to: props.filters.filter_assigned_to ? String(props.filters.filter_assigned_to) : '',
    q: props.filters.q || '',
    operator: props.filters.operator || '',
    status_ids: (props.filters.status_ids || []).map(String),
});

watch(
    () => props.filters,
    (f) => {
        filterForm.search_ids = (f?.search_ids || []).map(String);
        filterForm.filter_close = f?.filter_close === '1' || f?.filter_close === true;
        filterForm.filter_mytask = f?.filter_mytask === '1' || f?.filter_mytask === true;
        filterForm.filter_assigned_to = f?.filter_assigned_to ? String(f.filter_assigned_to) : '';
        filterForm.q = f?.q || '';
        filterForm.operator = f?.operator || '';
        filterForm.status_ids = (f?.status_ids || []).map(String);
    },
    { deep: true }
);

const indexRouteName = computed(() => (props.isPublic ? 'public.tasks.index' : 'tasks.index'));
const viewRouteName = computed(() => (props.isPublic ? 'public.tasks.view' : 'tasks.view'));

const buildQueryParams = () => {
    const params = {};
    if (filterForm.search_ids.length) params.search_ids = filterForm.search_ids;
    if (filterForm.filter_close) params.filter_close = '1';
    if (!props.isPublic && filterForm.filter_mytask) params.filter_mytask = '1';
    if (filterForm.filter_assigned_to) params.filter_assigned_to = filterForm.filter_assigned_to;
    if (filterForm.q) params.q = filterForm.q;
    if (filterForm.operator) params.operator = filterForm.operator;
    if (filterForm.status_ids.length) params.status_ids = filterForm.status_ids;
    return params;
};

const applyFilters = () => {
    router.get(route(indexRouteName.value), buildQueryParams(), {
        preserveState: true,
        preserveScroll: true,
    });
};

const resetFilters = () => {
    router.get(route(indexRouteName.value));
};

// SearchableSelect options
const searchableTaskOptions = computed(() =>
    props.searchableTasks.map((t) => ({
        value: String(t.id),
        label: t.title,
    }))
);

const statusFilterOptions = computed(() =>
    props.childStatuses.map((s) => ({
        value: String(s.id),
        label: `${s.status_name} (${s.status_code})`,
        color: s.status_color || '#000000',
    }))
);

const hasActiveFilterSummary = computed(
    () =>
        filterForm.filter_close ||
        filterForm.q ||
        (filterForm.operator && filterForm.status_ids.length)
);

const selectedStatusObjects = computed(() =>
    props.childStatuses.filter((s) => filterForm.status_ids.includes(String(s.id)))
);

// Column visibility manager
const defaultColumns = {
    judul: true,
    status: true,
    planStart: true,
    planEnd: true,
    mandaysPlan: true,
    actualStart: true,
    actualEnd: true,
    mandaysActual: true,
    assignment: true,
    link: true,
    komentar: true,
};

const loadColumns = () => {
    try {
        const saved = localStorage.getItem('task_columns_visibility');
        return saved ? { ...defaultColumns, ...JSON.parse(saved) } : { ...defaultColumns };
    } catch {
        return { ...defaultColumns };
    }
};

const columns = reactive(loadColumns());
const columnsDropdownOpen = ref(false);

watch(
    columns,
    (val) => {
        try {
            localStorage.setItem('task_columns_visibility', JSON.stringify(val));
        } catch {
            // ignore storage errors
        }
    },
    { deep: true }
);

// Copy public link
const linkCopied = ref(false);
const copyPublicLink = async () => {
    const publicUrl = route('public.tasks.index') + (window.location.search || '');
    try {
        await navigator.clipboard.writeText(publicUrl);
        linkCopied.value = true;
        setTimeout(() => {
            linkCopied.value = false;
        }, 2000);
    } catch {
        // ignore
    }
};

// Tree flattening with expand/collapse
const collapsedIds = reactive(new Set());

const toggleExpand = (taskId) => {
    if (collapsedIds.has(taskId)) {
        collapsedIds.delete(taskId);
    } else {
        collapsedIds.add(taskId);
    }
};

const flattenedRows = computed(() => {
    const rows = [];
    const walk = (nodes, level = 0) => {
        if (!Array.isArray(nodes)) return;
        for (const task of nodes) {
            rows.push({ task, level });
            if (task.children?.length && !collapsedIds.has(task.id)) {
                walk(task.children, level + 1);
            }
        }
    };
    walk(props.tasks?.data || [], 0);
    return rows;
});

// Formatting helpers
const formatDateShort = (val) => {
    if (!val) return '-';
    return new Date(val).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: '2-digit',
    });
};

const calcMandaysPlan = (task) => {
    if (!task.planned_start || !task.planned_end) return null;
    const start = new Date(task.planned_start);
    const end = new Date(task.planned_end);
    start.setHours(0, 0, 0, 0);
    end.setHours(0, 0, 0, 0);
    const mandays = Math.round((end - start) / 86400000) + 1;
    const now = new Date();
    now.setHours(0, 0, 0, 0);
    const remaining = end > now ? Math.round((end - now) / 86400000) : null;
    return { mandays, remaining };
};

const calcMandaysActual = (task) => {
    if (!task.actual_start || !task.actual_end) return null;
    const start = new Date(task.actual_start);
    const end = new Date(task.actual_end);
    start.setHours(0, 0, 0, 0);
    end.setHours(0, 0, 0, 0);
    return Math.round((end - start) / 86400000) + 1;
};

const getLatestComment = (task) => {
    if (!task.comments?.length) return null;
    const sorted = [...task.comments].sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
    const latest = sorted[0];
    const diffHours = (Date.now() - new Date(latest.created_at).getTime()) / 3600000;
    return {
        ...latest,
        isRecent: diffHours < 24,
        preview: latest.comment.length > 50 ? `${latest.comment.slice(0, 50)}...` : latest.comment,
        timeLabel: new Date(latest.created_at).toLocaleString('id-ID', {
            day: '2-digit',
            month: 'short',
            hour: '2-digit',
            minute: '2-digit',
        }),
    };
};

const isAssignedToMe = (task) => {
    if (!props.currentKaryawanId || !task.assignments?.length) return false;
    return task.assignments.some((a) => String(a.id) === String(props.currentKaryawanId));
};

const statusesForTask = (task) =>
    props.childStatuses.filter((cs) => String(cs.head_status_id) === String(task.head_status_id));

// Inline status update
const statusToast = ref('');
const updateTaskStatus = async (task, newStatusId) => {
    try {
        const { data } = await axios.patch(route('tasks.updateStatus', task.id), {
            current_status_id: newStatusId,
        });
        statusToast.value = data.message || 'Status berhasil diperbarui';
        setTimeout(() => {
            statusToast.value = '';
        }, 2500);
        router.reload({ preserveScroll: true });
    } catch {
        alert('Gagal memperbarui status task.');
    }
};

// Bookmarks
const showSaveBookmarkModal = ref(false);
const bookmarkToDelete = ref(null);
const deletingBookmark = ref(false);

const confirmDeleteBookmark = () => {
    if (!bookmarkToDelete.value) return;
    deletingBookmark.value = true;
    router.delete(route('tasks.bookmarks.destroy', bookmarkToDelete.value.id), {
        preserveScroll: true,
        onFinish: () => {
            deletingBookmark.value = false;
            bookmarkToDelete.value = null;
        },
    });
};

// Modals
const commentModalTask = ref(null);
const timelineTaskId = ref(null);
const createChildParentTask = ref(null);
const assignmentModalTask = ref(null);

// Right-click context menu & delete
const contextMenu = reactive({
    show: false,
    x: 0,
    y: 0,
    task: null,
});
const taskToDelete = ref(null);
const deletingTask = ref(false);

const openContextMenu = (e, task) => {
    if (props.isPublic) return;
    e.preventDefault();
    contextMenu.show = true;
    contextMenu.x = e.pageX;
    contextMenu.y = e.pageY;
    contextMenu.task = task;
};

const closeContextMenu = () => {
    contextMenu.show = false;
};

const confirmDeleteTask = () => {
    if (!taskToDelete.value) return;
    deletingTask.value = true;
    router.delete(route('tasks.destroy', taskToDelete.value.id), {
        data: { _redirect_params: window.location.search || '' },
        preserveScroll: true,
        onFinish: () => {
            deletingTask.value = false;
            taskToDelete.value = null;
        },
    });
};

// SortableJS drag-and-drop reorder / reparent
const taskListRef = ref(null);
let sortableInstance = null;

const initSortable = () => {
    if (props.isPublic || !taskListRef.value) return;
    if (sortableInstance) {
        sortableInstance.destroy();
        sortableInstance = null;
    }

    let isReparenting = false;
    sortableInstance = new Sortable(taskListRef.value, {
        handle: '.drag-handle',
        animation: 150,
        group: 'tasks',
        ghostClass: 'ghost-style',
        onMove(evt) {
            const targetEl = evt.related;
            const ghostEl = evt.from.querySelector('.ghost-style, .ghost-indented');
            if (!ghostEl || !targetEl) return;

            const rect = targetEl.getBoundingClientRect();
            const offsetX = (evt.originalEvent?.clientX || 0) - rect.left;
            if (offsetX > 40) {
                isReparenting = true;
                ghostEl.classList.add('ghost-indented');
                ghostEl.classList.remove('ghost-style');
            } else {
                isReparenting = false;
                ghostEl.classList.remove('ghost-indented');
                ghostEl.classList.add('ghost-style');
            }
        },
        async onEnd(evt) {
            const draggedEl = evt.item;
            const taskId = draggedEl?.dataset?.taskId;
            if (!taskId) return;

            try {
                if (isReparenting) {
                    const newParentEl = evt.to.children[evt.newIndex - 1];
                    const newParentId = newParentEl ? newParentEl.dataset.taskId : null;
                    if (String(taskId) !== String(newParentId)) {
                        await axios.post(route('tasks.reparent'), {
                            task_id: taskId,
                            parent_id: newParentId,
                        });
                    }
                } else {
                    const parentId = draggedEl.dataset.parentId || 'root';
                    const siblingIds = Array.from(evt.to.children)
                        .filter((el) => (el.dataset.parentId || 'root') === parentId)
                        .map((row) => row.dataset.taskId);
                    if (siblingIds.length) {
                        await axios.post(route('tasks.reorder'), { ids: siblingIds });
                    }
                }
            } finally {
                isReparenting = false;
                router.reload({ preserveScroll: true });
            }
        },
    });
};

onMounted(() => {
    window.addEventListener('click', closeContextMenu);
    nextTick(initSortable);
});

watch(
    () => props.tasks,
    () => nextTick(initSortable)
);

onBeforeUnmount(() => {
    window.removeEventListener('click', closeContextMenu);
    if (sortableInstance) {
        sortableInstance.destroy();
    }
});

const page = usePage();
const queryString = computed(() => {
    const idx = page.url.indexOf('?');
    return idx !== -1 ? page.url.slice(idx) : '';
});
</script>

<template>
    <div class="py-6">
        <div class="max-w-12xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="p-4 sm:p-6">
                    <!-- Top Header Links / Bookmarks -->
                    <div v-if="!isPublic" class="mb-4">
                        <div class="text-lg font-medium text-gray-900">
                            <a target="_blank" rel="noopener" href="https://outlook.office.com/mail/" class="hover:underline">Email Calender</a>
                            |
                            <a target="_blank" rel="noopener" href="https://servicedesk.sig.id/HomePage.do" class="hover:underline">Service Desk</a>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center gap-4">
                            <button
                                type="button"
                                @click="showSaveBookmarkModal = true"
                                class="flex items-center gap-2 text-sm font-semibold text-indigo-600 hover:text-indigo-800"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                </svg>
                                Simpan Filter
                            </button>

                            <div class="flex flex-wrap items-center gap-2">
                                <div v-for="bm in bookmarks" :key="bm.id" class="flex items-center bg-gray-100 rounded-full">
                                    <Link
                                        :href="route('tasks.index', bm.filters || {})"
                                        class="block text-sm text-gray-800 pl-3 pr-2 py-1 hover:text-black"
                                    >
                                        {{ bm.name }}
                                    </Link>
                                    <button
                                        type="button"
                                        @click="bookmarkToDelete = bm"
                                        class="text-red-500 hover:text-red-700 font-bold pr-3 pl-1"
                                        :aria-label="`Hapus bookmark ${bm.name}`"
                                    >
                                        &times;
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-else class="mb-4 flex items-center gap-4">
                        <Link
                            href="/"
                            class="inline-block rounded-md border border-indigo-600 bg-indigo-600 px-5 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                        >
                            HOME
                        </Link>
                        <h3 class="text-2xl font-bold text-gray-900">DAFTAR TASKS</h3>
                    </div>

                    <!-- Filter Bar -->
                    <div class="flex flex-wrap items-center gap-3 mt-4">
                        <form @submit.prevent="applyFilters" class="flex flex-wrap items-center gap-2 flex-1">
                            <div class="w-72">
                                <SearchableSelect
                                    v-model="filterForm.search_ids"
                                    :options="searchableTaskOptions"
                                    multiple
                                    placeholder="Pilih tugas..."
                                />
                            </div>

                            <label class="border rounded-md px-2.5 py-1.5 flex items-center gap-1.5 cursor-pointer bg-white">
                                <input v-model="filterForm.filter_close" type="checkbox" class="rounded" @change="applyFilters" />
                                <span class="text-sm">Close</span>
                            </label>

                            <label v-if="!isPublic" class="border rounded-md px-2.5 py-1.5 flex items-center gap-1.5 cursor-pointer bg-white">
                                <input v-model="filterForm.filter_mytask" type="checkbox" class="rounded" @change="applyFilters" />
                                <span class="text-sm">My Task</span>
                            </label>

                            <select
                                v-model="filterForm.filter_assigned_to"
                                @change="applyFilters"
                                class="border border-gray-300 rounded-md px-2.5 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            >
                                <option value="">Semua Karyawan</option>
                                <option v-for="emp in employees" :key="emp.id" :value="String(emp.id)">
                                    {{ emp.nama_karyawan }}
                                </option>
                            </select>

                            <input
                                v-model="filterForm.q"
                                type="search"
                                placeholder="Cari judul task..."
                                class="border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 w-48"
                            />

                            <select
                                v-model="filterForm.operator"
                                class="border border-gray-300 rounded-md px-2.5 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            >
                                <option value="">Pilih Operator</option>
                                <option value="=">= Sama dengan</option>
                                <option value="!=">!= Tidak sama dengan</option>
                            </select>

                            <div class="w-72">
                                <SearchableSelect
                                    v-model="filterForm.status_ids"
                                    :options="statusFilterOptions"
                                    multiple
                                    placeholder="Pilih status..."
                                />
                            </div>

                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded-md text-sm">
                                Terapkan
                            </button>

                            <button
                                type="button"
                                @click="resetFilters"
                                class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-3 py-1.5 rounded-md text-sm"
                            >
                                Reset
                            </button>
                        </form>

                        <Link
                            v-if="!isPublic"
                            :href="route('tasks.create')"
                            class="bg-cyan-500 rounded-md px-4 py-2 text-sm font-semibold text-white hover:bg-cyan-600"
                        >
                            Tambah Task
                        </Link>
                    </div>

                    <!-- Filter Summary -->
                    <div v-if="hasActiveFilterSummary" class="mt-3 p-3 bg-gray-50 rounded-lg">
                        <div class="flex flex-wrap gap-2 text-sm items-center">
                            <span class="text-gray-600">Filter aktif:</span>
                            <span v-if="filterForm.filter_close" class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">
                                Tampilkan CLOSE
                            </span>
                            <span v-if="filterForm.q" class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">
                                Judul: "{{ filterForm.q }}"
                            </span>
                            <span
                                v-if="filterForm.operator && selectedStatusObjects.length"
                                class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs flex items-center gap-1 flex-wrap"
                            >
                                Status {{ filterForm.operator === '=' ? 'sama dengan' : 'tidak sama dengan' }}:
                                <span v-for="(s, idx) in selectedStatusObjects" :key="s.id" class="inline-flex items-center gap-1">
                                    <span class="inline-block w-2 h-2 rounded-full" :style="{ backgroundColor: s.status_color }"></span>
                                    {{ s.status_name }}{{ idx < selectedStatusObjects.length - 1 ? ',' : '' }}
                                </span>
                            </span>
                            <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs">
                                {{ tasks.total }} task ditemukan
                            </span>
                        </div>
                    </div>

                    <!-- Action Toolbar (Copy Link & Columns) -->
                    <div class="flex justify-end items-center gap-2 my-4">
                        <div v-if="statusToast" class="text-xs bg-green-100 text-green-800 px-3 py-1.5 rounded-md">
                            {{ statusToast }}
                        </div>

                        <button
                            v-if="!isPublic"
                            type="button"
                            @click="copyPublicLink"
                            class="inline-flex items-center gap-2 px-4 py-2 border border-transparent rounded-md font-semibold text-xs uppercase tracking-widest transition-all"
                            :class="linkCopied ? 'bg-green-600 text-white' : 'bg-green-100 text-green-700 hover:bg-green-200'"
                        >
                            <span>{{ linkCopied ? 'Copied!' : 'Copy Link' }}</span>
                        </button>

                        <div class="relative">
                            <button
                                type="button"
                                @click.stop="columnsDropdownOpen = !columnsDropdownOpen"
                                class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50"
                            >
                                Columns
                                <svg class="ml-2 -mr-1 w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                            </button>

                            <div
                                v-show="columnsDropdownOpen"
                                @click.stop
                                class="absolute right-0 mt-2 w-56 bg-white rounded-md shadow-lg z-50 max-h-80 overflow-y-auto border"
                            >
                                <ul class="py-1 text-sm">
                                    <li><label class="flex items-center px-4 py-2"><input type="checkbox" v-model="columns.status" class="mr-2" /> Status Saat Ini</label></li>
                                    <li><label class="flex items-center px-4 py-2"><input type="checkbox" v-model="columns.planStart" class="mr-2" /> Plan Start</label></li>
                                    <li><label class="flex items-center px-4 py-2"><input type="checkbox" v-model="columns.planEnd" class="mr-2" /> Plan End</label></li>
                                    <li><label class="flex items-center px-4 py-2"><input type="checkbox" v-model="columns.mandaysPlan" class="mr-2" /> Mandays Plan</label></li>
                                    <li><label class="flex items-center px-4 py-2"><input type="checkbox" v-model="columns.actualStart" class="mr-2" /> Actual Start</label></li>
                                    <li><label class="flex items-center px-4 py-2"><input type="checkbox" v-model="columns.actualEnd" class="mr-2" /> Actual End</label></li>
                                    <li><label class="flex items-center px-4 py-2"><input type="checkbox" v-model="columns.mandaysActual" class="mr-2" /> Mandays Actual</label></li>
                                    <li><label class="flex items-center px-4 py-2"><input type="checkbox" v-model="columns.assignment" class="mr-2" /> Assignment</label></li>
                                    <li><label class="flex items-center px-4 py-2"><input type="checkbox" v-model="columns.link" class="mr-2" /> Link Reference</label></li>
                                    <li><label class="flex items-center px-4 py-2"><input type="checkbox" v-model="columns.komentar" class="mr-2" /> Komentar Terakhir</label></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Task Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th :colspan="isPublic ? 1 : 3" class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Judul Task
                                    </th>
                                    <th
                                        v-show="columns.status"
                                        :colspan="isPublic ? 1 : 2"
                                        class="px-1 py-1 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-2/12"
                                    >
                                        Status Saat Ini
                                    </th>
                                    <th v-show="columns.planStart" class="px-1 py-1 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Plan start</th>
                                    <th v-show="columns.planEnd" class="px-1 py-1 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Plan End</th>
                                    <th v-show="columns.mandaysPlan" class="px-1 py-1 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mandays Plan</th>
                                    <th v-show="columns.actualStart" class="px-1 py-1 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actual start</th>
                                    <th v-show="columns.actualEnd" class="px-1 py-1 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actual End</th>
                                    <th v-show="columns.mandaysActual" class="px-1 py-1 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mandays Actual</th>
                                    <th v-show="columns.assignment" class="px-1 py-1 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assignment</th>
                                    <th v-show="columns.link" class="px-1 py-1 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Link Reference</th>
                                    <th v-show="columns.komentar" class="px-1 py-1 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-3/12">Komentar Terakhir</th>
                                </tr>
                            </thead>

                            <tbody ref="taskListRef" class="bg-white divide-y divide-gray-200">
                                <tr
                                    v-for="{ task, level } in flattenedRows"
                                    :key="task.id"
                                    :data-task-id="task.id"
                                    :data-parent-id="task.parent_id ?? 'root'"
                                    :data-level="level"
                                    :style="{ backgroundColor: `${task.current_status?.status_color || '#ffffff'}0D` }"
                                    class="task-row hover:bg-gray-50/70"
                                    @contextmenu="openContextMenu($event, task)"
                                >
                                    <!-- Drag Handle -->
                                    <td v-if="!isPublic" class="px-2 py-2 whitespace-nowrap text-center drag-handle cursor-move">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                                        </svg>
                                    </td>

                                    <!-- Title & Expand -->
                                    <td class="px-1 py-1 whitespace-nowrap text-sm font-medium" :style="{ paddingLeft: `${level * 20 + 4}px` }">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 w-7 text-center">
                                                <button
                                                    v-if="task.children?.length"
                                                    type="button"
                                                    @click="toggleExpand(task.id)"
                                                    aria-label="Tampilkan/Tutup anak tugas"
                                                >
                                                    <svg
                                                        class="w-5 h-5 text-gray-500 transform transition-transform duration-200"
                                                        :class="collapsedIds.has(task.id) ? '' : 'rotate-90'"
                                                        fill="currentColor"
                                                        viewBox="0 0 20 20"
                                                    >
                                                        <path
                                                            fill-rule="evenodd"
                                                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                                            clip-rule="evenodd"
                                                        />
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="flex-grow text-sm">
                                                <span
                                                    class="inline-block w-3 h-3 rounded-full mr-2 align-middle"
                                                    :style="{ backgroundColor: task.current_status?.status_color || '#ccc' }"
                                                ></span>
                                                <Link
                                                    :href="route(viewRouteName, task.id) + queryString"
                                                    class="text-gray-900 hover:underline font-semibold"
                                                >
                                                    {{ task.title }}
                                                </Link>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Quick Add Sub-Task -->
                                    <td v-if="!isPublic" class="px-1 py-1">
                                        <button
                                            type="button"
                                            @click="createChildParentTask = task"
                                            class="bg-cyan-100 text-cyan-700 hover:bg-cyan-200 rounded-md px-2.5 py-1 flex items-center gap-1 shadow-sm"
                                            aria-label="Tambah anak tugas"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                            </svg>
                                        </button>
                                    </td>

                                    <!-- Status -->
                                    <td v-show="columns.status" class="px-1 py-1 text-xs text-gray-700">
                                        <select
                                            v-if="!isPublic"
                                            :value="task.current_status_id"
                                            @change="updateTaskStatus(task, $event.target.value)"
                                            class="block w-full rounded-md border-gray-300 shadow-sm text-xs focus:border-indigo-500 focus:ring-indigo-500"
                                        >
                                            <option v-for="s in statusesForTask(task)" :key="s.id" :value="s.id">
                                                {{ s.status_name }}
                                            </option>
                                        </select>
                                        <span
                                            v-else
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium border"
                                            :style="{ borderColor: task.current_status?.status_color || '#ccc' }"
                                        >
                                            {{ task.current_status?.status_name || '-' }}
                                        </span>
                                    </td>

                                    <!-- Status Timeline -->
                                    <td v-if="!isPublic" v-show="columns.status" class="px-1 py-1 text-xs text-gray-700">
                                        <button
                                            type="button"
                                            @click="timelineTaskId = task.id"
                                            class="text-blue-600 hover:text-blue-800 p-1"
                                            title="Lihat Histori Status"
                                        >
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="12" cy="12" r="10" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V12" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8H12.01" />
                                            </svg>
                                        </button>
                                    </td>

                                    <!-- Plan Dates & Mandays -->
                                    <td v-show="columns.planStart" class="px-1 py-1 text-xs text-gray-700 whitespace-nowrap">
                                        {{ formatDateShort(task.planned_start) }}
                                    </td>
                                    <td v-show="columns.planEnd" class="px-1 py-1 text-xs text-gray-700 whitespace-nowrap">
                                        {{ formatDateShort(task.planned_end) }}
                                    </td>
                                    <td v-show="columns.mandaysPlan" class="px-1 py-2 whitespace-nowrap text-xs text-gray-600">
                                        <template v-if="calcMandaysPlan(task)">
                                            <span class="font-medium">{{ calcMandaysPlan(task).mandays }}d</span>
                                            <template v-if="calcMandaysPlan(task).remaining !== null">
                                                <br />
                                                <span class="ml-1 text-green-500">(-{{ calcMandaysPlan(task).remaining }}d)</span>
                                            </template>
                                        </template>
                                        <span v-else>-</span>
                                    </td>

                                    <!-- Actual Dates & Mandays -->
                                    <td v-show="columns.actualStart" class="px-1 py-1 text-xs text-gray-700 whitespace-nowrap">
                                        {{ formatDateShort(task.actual_start) }}
                                    </td>
                                    <td v-show="columns.actualEnd" class="px-1 py-1 text-xs text-gray-700 whitespace-nowrap">
                                        {{ formatDateShort(task.actual_end) }}
                                    </td>
                                    <td v-show="columns.mandaysActual" class="px-1 py-2 whitespace-nowrap text-xs text-gray-600">
                                        <span v-if="calcMandaysActual(task)" class="font-medium">{{ calcMandaysActual(task) }} d</span>
                                        <span v-else>-</span>
                                    </td>

                                    <!-- Assignment -->
                                    <td v-show="columns.assignment" class="px-1 py-1 text-xs text-gray-700">
                                        <div v-if="task.assignments?.length" class="flex flex-wrap gap-1">
                                            <a
                                                v-for="assign in task.assignments"
                                                :key="assign.id"
                                                target="_blank"
                                                rel="noopener"
                                                :href="`https://wa.me/${assign.phone_no || ''}?text=${encodeURIComponent(task.title)}`"
                                                class="inline-block bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-0.5 rounded"
                                            >
                                                {{ assign.nickname || assign.nama_karyawan }}
                                            </a>
                                        </div>
                                        <span v-else>-</span>
                                    </td>

                                    <!-- Links -->
                                    <td v-show="columns.link" class="px-1 py-1 whitespace-nowrap text-xs text-gray-900">
                                        <div v-if="task.links?.length" class="flex items-center flex-wrap gap-1">
                                            <template v-for="(link, lIdx) in task.links" :key="link.id">
                                                <a :href="link.url" target="_blank" rel="noopener" class="text-indigo-600 hover:text-indigo-900 underline">
                                                    {{ link.name }}
                                                </a>
                                                <span v-if="lIdx < task.links.length - 1">,</span>
                                            </template>
                                            <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-0.5 rounded-full ml-1">
                                                {{ task.links.length }}
                                            </span>
                                        </div>
                                        <span v-else class="text-gray-500">0 link</span>
                                    </td>

                                    <!-- Latest Comment -->
                                    <td
                                        v-show="columns.komentar"
                                        class="px-1 py-1 text-xs text-gray-700"
                                        :class="isPublic ? '' : 'cursor-pointer'"
                                        @click="!isPublic && (commentModalTask = task)"
                                    >
                                        <div v-if="getLatestComment(task)">
                                            <strong>{{ getLatestComment(task).user?.name || 'N/A' }}:</strong>
                                            {{ getLatestComment(task).preview }}
                                            <span :class="getLatestComment(task).isRecent ? 'text-green-500' : 'text-yellow-500'">
                                                ({{ getLatestComment(task).timeLabel }})
                                            </span>
                                        </div>
                                        <span v-else class="text-xs text-red-500">Belum ada komentar.</span>
                                    </td>
                                </tr>

                                <tr v-if="!flattenedRows.length">
                                    <td colspan="14" class="text-center py-6 text-gray-500">
                                        Belum ada task tersedia.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <Pagination :links="tasks.links" />
                </div>
            </div>
        </div>

        <!-- Context Menu -->
        <div
            v-if="!isPublic && contextMenu.show && contextMenu.task"
            :style="{ top: `${contextMenu.y}px`, left: `${contextMenu.x}px` }"
            class="fixed bg-white border border-gray-300 shadow-lg rounded z-50 w-44 py-1 text-sm"
            @click.stop
        >
            <Link
                v-if="isAssignedToMe(contextMenu.task)"
                :href="route('timesheets.create', { task_id: contextMenu.task.id })"
                class="block px-4 py-2 text-green-700 hover:bg-gray-100 border-b border-gray-100"
            >
                Buat Timesheet
            </Link>
            <Link
                :href="route('tasks.edit', contextMenu.task.id) + queryString"
                class="block px-4 py-2 text-amber-600 hover:bg-gray-100"
            >
                Edit
            </Link>
            <button
                type="button"
                @click="
                    assignmentModalTask = contextMenu.task;
                    contextMenu.show = false;
                "
                class="w-full text-left px-4 py-2 text-blue-600 hover:bg-gray-100"
            >
                Assignment
            </button>
            <button
                type="button"
                @click="
                    taskToDelete = contextMenu.task;
                    contextMenu.show = false;
                "
                class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100"
            >
                Hapus
            </button>
        </div>

        <!-- Modals (authenticated only) -->
        <template v-if="!isPublic">
            <CommentModal :show="!!commentModalTask" :task="commentModalTask" @close="commentModalTask = null" />
            <StatusTimelineModal :show="!!timelineTaskId" :task-id="timelineTaskId" @close="timelineTaskId = null" />
            <CreateChildTaskModal
                :show="!!createChildParentTask"
                :parent-task="createChildParentTask"
                :head-statuses="headStatuses"
                :employees="employees"
                @close="createChildParentTask = null"
            />
            <AssignmentModal
                :show="!!assignmentModalTask"
                :task="assignmentModalTask"
                :employees="employees"
                @close="assignmentModalTask = null"
            />
            <SaveBookmarkModal
                :show="showSaveBookmarkModal"
                :current-filters="buildQueryParams()"
                @close="showSaveBookmarkModal = false"
            />
            <ConfirmModal
                :show="!!bookmarkToDelete"
                title="Hapus Bookmark"
                :message="`Anda yakin ingin menghapus bookmark '${bookmarkToDelete?.name || ''}'?`"
                :processing="deletingBookmark"
                @close="bookmarkToDelete = null"
                @confirm="confirmDeleteBookmark"
            />
            <ConfirmModal
                :show="!!taskToDelete"
                title="Hapus Tugas"
                :message="
                    taskToDelete?.children?.length
                        ? `Apakah Anda yakin ingin menghapus tugas '${taskToDelete?.title || ''}'? Semua sub-tugas di bawahnya juga akan ikut terhapus.`
                        : `Apakah Anda yakin ingin menghapus tugas '${taskToDelete?.title || ''}'?`
                "
                :processing="deletingTask"
                @close="taskToDelete = null"
                @confirm="confirmDeleteTask"
            />
        </template>
    </div>
</template>

<style scoped>
.ghost-style {
    opacity: 0.4;
    background: #c8ebfb;
}
.ghost-indented {
    background: #dbeafe !important;
    border: 2px dashed #3b82f6;
}
.ghost-indented > td {
    visibility: hidden;
    padding-left: 40px !important;
}
</style>
