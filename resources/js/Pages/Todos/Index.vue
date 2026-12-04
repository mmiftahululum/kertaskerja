<script setup>
import { computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    todos: {
        type: Array,
        required: true,
    },
});

const groupedTodos = computed(() => {
    const groups = new Map();
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const yesterday = new Date(today);
    yesterday.setDate(today.getDate() - 1);

    for (const todo of props.todos) {
        let label = 'Tugas Aktif';
        if (todo.completed_at) {
            const completed = new Date(todo.completed_at);
            const completedDay = new Date(completed);
            completedDay.setHours(0, 0, 0, 0);

            if (completedDay.getTime() === today.getTime()) {
                label = 'Selesai Hari Ini';
            } else if (completedDay.getTime() === yesterday.getTime()) {
                label = 'Selesai Kemarin';
            } else {
                label =
                    'Selesai ' +
                    completed.toLocaleDateString('id-ID', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric',
                    });
            }
        }

        if (!groups.has(label)) {
            groups.set(label, []);
        }
        groups.get(label).push(todo);
    }

    return Array.from(groups.entries());
});

const markComplete = (todoId) => {
    router.post(route('todos.complete', todoId), {}, { preserveScroll: true });
};
</script>

<template>
    <Head title="My To-do List" />

    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                My To-do List
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div v-if="groupedTodos.length" class="space-y-8">
                            <div v-for="[groupName, items] in groupedTodos" :key="groupName" class="group-wrapper">
                                <h3
                                    class="text-lg font-semibold mb-3 border-b"
                                    :class="
                                        groupName === 'Tugas Aktif'
                                            ? 'text-indigo-600 border-indigo-200'
                                            : 'text-gray-800 border-gray-200'
                                    "
                                >
                                    {{ groupName }}
                                </h3>

                                <div class="space-y-4 mt-4">
                                    <div
                                        v-for="todo in items"
                                        :key="todo.id"
                                        class="p-4 border rounded-md flex justify-between items-start"
                                        :class="todo.completed_at ? 'bg-gray-50 text-gray-500' : ''"
                                    >
                                        <div>
                                            <p class="text-lg" :class="todo.completed_at ? 'line-through' : ''">
                                                {{ todo.content }}
                                            </p>

                                            <div v-if="todo.task" class="mt-2 text-sm text-gray-600">
                                                Dari Tugas:
                                                <span v-if="todo.task.parent_path" class="text-gray-500 me-1">
                                                    {{ todo.task.parent_path }}
                                                </span>
                                                <Link
                                                    :href="route('tasks.view', todo.task.id)"
                                                    class="text-indigo-600 hover:underline font-medium"
                                                >
                                                    {{ todo.task.title }}
                                                </Link>
                                                <span v-if="todo.task.master_app" class="ml-2">
                                                    (Parent: {{ todo.task.master_app.app_name || todo.task.master_app.nama_apps }})
                                                </span>
                                            </div>
                                        </div>

                                        <div class="ml-4 flex-shrink-0">
                                            <PrimaryButton v-if="!todo.completed_at" type="button" @click="markComplete(todo.id)">
                                                Selesai
                                            </PrimaryButton>
                                            <span v-else class="text-sm text-green-600 font-medium">
                                                Selesai
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p v-else class="text-gray-500">Tidak ada to-do list.</p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
