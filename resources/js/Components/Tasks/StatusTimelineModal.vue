<script setup>
import { ref, watch } from 'vue';
import axios from 'axios';
import Modal from '@/Components/Modal.vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    taskId: {
        type: [Number, String],
        default: null,
    },
});

const emit = defineEmits(['close']);

const loading = ref(false);
const taskTitle = ref('');
const timeline = ref([]);

const fetchTimeline = async () => {
    if (!props.taskId) return;
    loading.value = true;
    try {
        const { data } = await axios.get(`/tasks/${props.taskId}/status-timeline`);
        taskTitle.value = data.task?.title || '';
        timeline.value = data.timeline || [];
    } catch {
        timeline.value = [];
    } finally {
        loading.value = false;
    }
};

watch(
    () => [props.show, props.taskId],
    ([show]) => {
        if (show && props.taskId) {
            fetchTimeline();
        }
    }
);
</script>

<template>
    <Modal :show="show" max-width="2xl" @close="emit('close')">
        <div class="p-6">
            <div class="flex items-center justify-between border-b pb-3">
                <h2 class="text-lg font-semibold">
                    Status Timeline <span v-if="taskTitle" class="text-sm font-normal text-gray-500">— {{ taskTitle }}</span>
                </h2>
                <button type="button" @click="emit('close')" class="text-gray-500 hover:text-gray-700 text-2xl leading-none">
                    &times;
                </button>
            </div>

            <div class="mt-4 max-h-96 overflow-y-auto">
                <div v-if="loading" class="flex justify-center py-6 text-sm text-gray-500">
                    Memuat timeline...
                </div>

                <div v-else-if="timeline.length" class="relative pl-6 border-l-2 border-gray-200 space-y-4">
                    <div v-for="item in timeline" :key="item.id" class="relative">
                        <span
                            class="absolute -left-[31px] top-1 w-4 h-4 rounded-full border-2 border-white shadow"
                            :style="{ backgroundColor: item.status_color || '#0d6efd' }"
                        ></span>
                        <div class="bg-gray-50 border rounded-md p-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-sm text-gray-900">{{ item.status || '-' }}</span>
                                <span class="text-xs text-gray-500">{{ item.created_at }}</span>
                            </div>
                            <p class="text-xs text-gray-600 mt-1">
                                Diubah oleh: <span class="font-medium">{{ item.changer || 'Sistem' }}</span>
                                &middot; Durasi: <span class="font-medium text-indigo-600">{{ item.duration }}</span>
                            </p>
                        </div>
                    </div>
                </div>

                <p v-else class="text-center py-6 text-sm text-gray-500">
                    Belum ada histori perubahan status.
                </p>
            </div>
        </div>
    </Modal>
</template>
