<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const props = defineProps({
    task: {
        type: Object,
        required: true,
    },
    breadcrumbs: {
        type: Array,
        default: () => [],
    },
    isPublic: {
        type: Boolean,
        default: false,
    },
});

const sortedComments = computed(() => {
    const list = props.task.comments ? [...props.task.comments] : [];
    return list.sort((a, b) => new Date(a.created_at) - new Date(b.created_at));
});

const isHtml = (str) => /<[a-z][\s\S]*>/i.test(str || '');

const escapeHtml = (str) =>
    String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');

const URL_REGEX = /(https?:\/\/[^\s<>"']+)/g;

const linkifyText = (text) =>
    escapeHtml(text).replace(
        URL_REGEX,
        (url) => `<a href="${url}" target="_blank" rel="noopener noreferrer">${url}</a>`
    );

const renderedDescription = computed(() => {
    const raw = props.task.description || '';
    if (!raw.trim()) return '-';

    if (!isHtml(raw)) {
        return linkifyText(raw);
    }

    if (typeof DOMParser === 'undefined') {
        return raw;
    }

    const doc = new DOMParser().parseFromString(raw, 'text/html');
    const walker = doc.createTreeWalker(doc.body, NodeFilter.SHOW_TEXT);
    const textNodes = [];

    let node;
    while ((node = walker.nextNode())) {
        const parentTag = node.parentElement?.tagName;
        if (!parentTag || ['A', 'SCRIPT', 'STYLE', 'CODE', 'PRE'].includes(parentTag)) {
            continue;
        }
        if (URL_REGEX.test(node.nodeValue || '')) {
            textNodes.push(node);
        }
        URL_REGEX.lastIndex = 0;
    }

    for (const textNode of textNodes) {
        const frag = doc.createDocumentFragment();
        const parts = (textNode.nodeValue || '').split(URL_REGEX);
        parts.forEach((part, idx) => {
            if (!part) return;
            if (idx % 2 === 1) {
                const a = doc.createElement('a');
                a.href = part;
                a.target = '_blank';
                a.rel = 'noopener noreferrer';
                a.textContent = part;
                frag.appendChild(a);
            } else {
                frag.appendChild(doc.createTextNode(part));
            }
        });
        textNode.parentNode?.replaceChild(frag, textNode);
    }

    return doc.body.innerHTML;
});

const formatDate = (val) => {
    if (!val) return '-';
    return new Date(val).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    });
};

const formatDateTime = (val) => {
    if (!val) return '-';
    return new Date(val).toLocaleString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const page = usePage();

const queryString = computed(() => {
    const idx = page.url.indexOf('?');
    return idx !== -1 ? page.url.slice(idx) : '';
});

const backRoute = computed(() =>
    (props.isPublic ? route('public.tasks.index') : route('tasks.index')) + queryString.value
);

const editRoute = computed(() =>
    route('tasks.edit', props.task.id) + queryString.value
);

const viewRouteName = computed(() =>
    props.isPublic ? 'public.tasks.view' : 'tasks.view'
);
</script>

<template>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-6 pb-4 border-b">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">{{ task.title }}</h3>
                            <p class="text-sm text-gray-500">Detail informasi untuk tugas</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <Link
                                v-if="!isPublic"
                                :href="editRoute"
                                class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 transition"
                            >
                                EDIT
                            </Link>
                            <Link
                                :href="backRoute"
                                class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 transition"
                            >
                                ← Kembali
                            </Link>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="md:col-span-2 space-y-6">
                            <div v-if="breadcrumbs.length">
                                <label class="block text-sm font-medium text-gray-500">Path Tugas</label>
                                <div class="mt-2 flex items-center gap-2 text-md text-gray-700 flex-wrap bg-gray-50 p-3 rounded-md border">
                                    <template v-for="ancestor in breadcrumbs" :key="ancestor.id">
                                        <Link
                                            :href="route(viewRouteName, ancestor.id) + queryString"
                                            class="text-indigo-600 hover:underline"
                                        >
                                            {{ ancestor.title }}
                                        </Link>
                                        <span class="text-gray-400">/</span>
                                    </template>
                                    <span class="font-semibold text-gray-900">{{ task.title }}</span>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-2">Deskripsi</label>
                                <div
                                    class="task-description max-w-none p-4 bg-gray-50 rounded-md border text-gray-800 break-words"
                                    :class="isHtml(task.description) ? '' : 'whitespace-pre-wrap'"
                                    v-html="renderedDescription"
                                ></div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-500">Link Referensi</label>
                                <div v-if="task.links?.length" class="mt-2 space-y-1">
                                    <a
                                        v-for="link in task.links"
                                        :key="link.id"
                                        :href="link.url"
                                        target="_blank"
                                        rel="noopener"
                                        class="flex items-center gap-2 text-indigo-600 hover:underline text-sm"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"
                                            />
                                        </svg>
                                        <span>{{ link.name }}</span>
                                    </a>
                                </div>
                                <p v-else class="text-sm text-gray-500 mt-1">Tidak ada link.</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-500">Komentar</label>
                                <div
                                    v-if="sortedComments.length"
                                    class="mt-2 space-y-4 max-h-72 overflow-y-auto border rounded-md p-3 bg-gray-50"
                                >
                                    <div v-for="comment in sortedComments" :key="comment.id" class="border-b pb-2 last:border-b-0">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="text-xs font-semibold text-gray-800">
                                                {{ comment.user?.name || 'Unknown' }}
                                            </span>
                                            <span class="text-xs text-gray-500">{{ formatDateTime(comment.created_at) }}</span>
                                        </div>
                                        <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ comment.comment }}</p>
                                    </div>
                                </div>
                                <p v-else class="text-sm text-gray-500 mt-1">Belum ada komentar.</p>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Status</label>
                                <p class="mt-1 flex items-center gap-2">
                                    <span
                                        class="inline-block w-3 h-3 rounded-full"
                                        :style="{ backgroundColor: task.current_status?.status_color || '#ccc' }"
                                    ></span>
                                    <span class="text-md font-semibold text-gray-800">
                                        {{ task.current_status?.status_name || 'N/A' }}
                                    </span>
                                </p>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Plan Mulai</label>
                                    <p class="mt-1 text-md text-gray-900">{{ formatDate(task.planned_start) }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Plan Selesai</label>
                                    <p class="mt-1 text-md text-gray-900">{{ formatDate(task.planned_end) }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Real Mulai</label>
                                    <p class="mt-1 text-md text-gray-900">{{ formatDate(task.actual_start) }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Real Selesai</label>
                                    <p class="mt-1 text-md text-gray-900">{{ formatDate(task.actual_end) }}</p>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-500">Ditugaskan Kepada</label>
                                <ul v-if="task.assignments?.length" class="mt-2 space-y-2">
                                    <li v-for="assign in task.assignments" :key="assign.id" class="text-sm text-gray-900 flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                fill-rule="evenodd"
                                                d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                                clip-rule="evenodd"
                                            />
                                        </svg>
                                        <span>{{ assign.nama_karyawan || assign.name || 'N/A' }}</span>
                                    </li>
                                </ul>
                                <p v-else class="text-sm text-gray-500 mt-1">Tidak ada.</p>
                            </div>

                            <div class="mt-4">
                                <h4 class="text-sm font-medium text-gray-500 mb-2">Lampiran File</h4>
                                <div v-if="task.files?.length" class="bg-white border border-gray-200 rounded-lg shadow-sm">
                                    <ul class="divide-y divide-gray-200">
                                        <li
                                            v-for="file in task.files"
                                            :key="file.id"
                                            class="px-4 py-3 flex items-center justify-between hover:bg-gray-50"
                                        >
                                            <div class="min-w-0">
                                                <a
                                                    :href="route('tasks.files.download', file.id)"
                                                    target="_blank"
                                                    class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 truncate block"
                                                    :title="file.file_name"
                                                >
                                                    {{ file.file_name }}
                                                </a>
                                                <p class="text-xs text-gray-500">
                                                    {{ file.formatted_size || '-' }} &middot; Diunggah pada {{ formatDate(file.created_at) }}
                                                </p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <p v-else class="text-sm text-gray-500">Tidak ada file lampiran.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.task-description :deep(a) {
    color: #2563eb;
    text-decoration: underline;
    word-break: break-all;
}

.task-description :deep(a:hover) {
    color: #1d4ed8;
}

.task-description :deep(ul) {
    list-style-type: disc;
    padding-left: 1.5rem;
}

.task-description :deep(ol) {
    list-style-type: decimal;
    padding-left: 1.5rem;
}
</style>
