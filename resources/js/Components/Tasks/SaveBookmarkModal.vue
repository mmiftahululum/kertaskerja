<script setup>
import { watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    currentFilters: {
        type: Object,
        default: () => ({}),
    },
});

const emit = defineEmits(['close']);

const form = useForm({
    bookmark_name: '',
    filters: {},
});

watch(
    () => props.show,
    (val) => {
        if (val) {
            form.reset();
            form.clearErrors();
            form.filters = { ...props.currentFilters };
        }
    }
);

const submit = () => {
    form.post(route('tasks.bookmarks.store'), {
        preserveScroll: true,
        onSuccess: () => emit('close'),
    });
};
</script>

<template>
    <Modal :show="show" max-width="md" @close="emit('close')">
        <div class="p-6">
            <h3 class="text-lg font-semibold mb-4">Simpan Filter sebagai Bookmark</h3>

            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label for="bookmark_name" class="block text-sm font-medium text-gray-700">Nama Bookmark</label>
                    <input
                        id="bookmark_name"
                        v-model="form.bookmark_name"
                        type="text"
                        required
                        placeholder="Contoh: Bug Prioritas Tinggi"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    />
                    <InputError class="mt-1" :message="form.errors.bookmark_name" />
                    <InputError class="mt-1" :message="form.errors.filters" />
                </div>

                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" @click="emit('close')" class="px-4 py-2 bg-gray-300 rounded text-sm">
                        Batal
                    </button>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-4 py-2 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700 disabled:opacity-50"
                    >
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </Modal>
</template>
