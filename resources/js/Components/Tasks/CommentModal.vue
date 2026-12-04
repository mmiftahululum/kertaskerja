<script setup>
import { ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import axios from 'axios';
import Modal from '@/Components/Modal.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    task: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(['close']);

const comments = ref([]);
const loading = ref(false);

const form = useForm({
    comment: '',
    is_todo_list: false,
    _redirect_params: '',
});

const loadComments = async () => {
    if (!props.task?.id) return;
    loading.value = true;
    try {
        const { data } = await axios.get(`/tasks/${props.task.id}/comments`);
        comments.value = data || [];
    } catch {
        comments.value = [];
    } finally {
        loading.value = false;
    }
};

watch(
    () => [props.show, props.task?.id],
    ([show]) => {
        if (show && props.task?.id) {
            form.reset();
            form.clearErrors();
            loadComments();
        }
    }
);

const submit = () => {
    if (!props.task?.id) return;
    form._redirect_params = window.location.search || '';
    form.post(route('tasks.comments.store', props.task.id), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            emit('close');
        },
    });
};
</script>

<template>
    <Modal :show="show" max-width="2xl" @close="emit('close')">
        <div class="p-6">
            <h3 class="text-lg font-semibold mb-4">Komentar: {{ task?.title }}</h3>

            <div class="mt-4">
                <h4 class="font-medium mb-2 text-sm text-gray-700">Komentar Terbaru</h4>
                <div v-if="loading" class="text-sm text-gray-500 py-4 text-center">Memuat komentar...</div>
                <div v-else-if="comments.length" class="space-y-3 max-h-72 overflow-y-auto border rounded p-3 bg-gray-50">
                    <div v-for="c in comments" :key="c.id" class="border-b pb-2 last:border-b-0">
                        <div class="flex items-center justify-between text-xs text-gray-500 mb-1">
                            <span class="font-semibold text-gray-800">{{ c.user_name }}</span>
                            <span>{{ c.created_at }}</span>
                        </div>
                        <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ c.comment }}</p>
                    </div>
                </div>
                <p v-else class="text-gray-500 text-sm">Tidak ada komentar.</p>
            </div>

            <form @submit.prevent="submit" class="mt-5 space-y-4">
                <div>
                    <textarea
                        v-model="form.comment"
                        rows="3"
                        required
                        placeholder="Tuliskan komentar…"
                        class="w-full border border-gray-300 rounded-md p-2 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    ></textarea>
                    <InputError class="mt-1" :message="form.errors.comment" />
                </div>

                <label class="flex items-center gap-2 text-sm text-gray-900">
                    <input
                        v-model="form.is_todo_list"
                        type="checkbox"
                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                    />
                    <span>Jadikan To-do List Hari Ini</span>
                </label>

                <div class="flex justify-end gap-2">
                    <button type="button" @click="emit('close')" class="px-4 py-2 bg-gray-300 rounded text-sm hover:bg-gray-400">
                        Batal
                    </button>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-4 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700 disabled:opacity-50"
                    >
                        Kirim
                    </button>
                </div>
            </form>
        </div>
    </Modal>
</template>
