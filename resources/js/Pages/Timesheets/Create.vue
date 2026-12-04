<script setup>
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    tasks: {
        type: Array,
        required: true,
    },
    selectedTaskId: {
        type: [String, Number],
        default: '',
    },
    today: {
        type: String,
        required: true,
    },
});

const form = useForm({
    task_id: props.selectedTaskId ? String(props.selectedTaskId) : '',
    tanggal: props.today,
    jam_mulai: '',
    jam_selesai: '',
    keterangan: '',
});

const durationDisplay = computed(() => {
    if (!form.jam_mulai || !form.jam_selesai) {
        return { text: '0 Jam', invalid: false };
    }
    const [jm, mm] = form.jam_mulai.split(':').map(Number);
    const [js, ms] = form.jam_selesai.split(':').map(Number);
    const diff = js * 60 + ms - (jm * 60 + mm);
    if (diff < 0) {
        return { text: 'Jam selesai harus lebih besar', invalid: true };
    }
    const jam = Math.floor(diff / 60);
    const menit = diff % 60;
    return { text: `${jam} Jam ${menit} Menit`, invalid: false };
});

const submit = () => {
    form.post(route('timesheets.store'));
};
</script>

<template>
    <Head title="Isi Timesheet Baru" />

    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Isi Timesheet Baru
            </h2>
        </template>

        <div class="py-6">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <label for="task_id" class="block text-sm font-medium text-gray-700">Pilih Tugas</label>
                            <select
                                id="task_id"
                                v-model="form.task_id"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            >
                                <option value="">-- Pilih Tugas yang Tersedia --</option>
                                <option v-for="task in tasks" :key="task.id" :value="String(task.id)">
                                    {{ task.title }}
                                </option>
                            </select>
                            <InputError class="mt-1" :message="form.errors.task_id" />
                        </div>

                        <div>
                            <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal</label>
                            <input
                                id="tanggal"
                                v-model="form.tanggal"
                                type="date"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            />
                            <InputError class="mt-1" :message="form.errors.tanggal" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="jam_mulai" class="block text-sm font-medium text-gray-700">Jam Mulai</label>
                                <input
                                    id="jam_mulai"
                                    v-model="form.jam_mulai"
                                    type="time"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                />
                                <InputError class="mt-1" :message="form.errors.jam_mulai" />
                            </div>
                            <div>
                                <label for="jam_selesai" class="block text-sm font-medium text-gray-700">Jam Selesai</label>
                                <input
                                    id="jam_selesai"
                                    v-model="form.jam_selesai"
                                    type="time"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                />
                                <InputError class="mt-1" :message="form.errors.jam_selesai" />
                            </div>
                        </div>

                        <div class="text-right">
                            <p class="text-sm text-gray-600">
                                Total Durasi:
                                <span class="font-bold" :class="durationDisplay.invalid ? 'text-red-500' : ''">
                                    {{ durationDisplay.text }}
                                </span>
                            </p>
                        </div>

                        <div>
                            <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan</label>
                            <textarea
                                id="keterangan"
                                v-model="form.keterangan"
                                rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            ></textarea>
                            <InputError class="mt-1" :message="form.errors.keterangan" />
                        </div>

                        <div class="flex justify-end gap-3">
                            <Link :href="route('timesheets.mine')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">
                                Batal
                            </Link>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-50"
                            >
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
