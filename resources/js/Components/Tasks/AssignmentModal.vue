<script setup>
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import SearchableSelect from '@/Components/SearchableSelect.vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    task: {
        type: Object,
        default: null,
    },
    employees: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(['close']);

const form = useForm({
    assignments: [],
    _redirect_params: '',
});

const employeeOptions = computed(() =>
    props.employees.map((e) => ({
        value: e.id,
        label: e.nama_karyawan || e.name,
        sublabel: e.nickname || '',
    }))
);

watch(
    () => [props.show, props.task?.id],
    ([show]) => {
        if (show && props.task) {
            form.assignments = (props.task.assignments || []).map((a) => a.id);
        }
    }
);

const submit = () => {
    if (!props.task?.id) return;
    form._redirect_params = window.location.search || '';
    form.post(route('tasks.assignments.update', props.task.id), {
        preserveScroll: true,
        onSuccess: () => emit('close'),
    });
};
</script>

<template>
    <Modal :show="show" max-width="2xl" @close="emit('close')">
        <div class="p-6">
            <h3 class="text-lg font-semibold mb-4">
                Kelola Assignment untuk: {{ task?.title }}
            </h3>

            <form @submit.prevent="submit" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Karyawan</label>
                    <SearchableSelect
                        v-model="form.assignments"
                        :options="employeeOptions"
                        multiple
                        placeholder="Cari dan pilih karyawan..."
                    />
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t">
                    <button type="button" @click="emit('close')" class="px-4 py-2 bg-gray-300 rounded-md text-sm">
                        Batal
                    </button>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700 disabled:opacity-50"
                    >
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </Modal>
</template>
