<script setup>
import Modal from '@/Components/Modal.vue';
import DangerButton from '@/Components/DangerButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    title: {
        type: String,
        default: 'Konfirmasi Penghapusan',
    },
    message: {
        type: String,
        default: 'Apakah Anda yakin ingin menghapus data ini?',
    },
    confirmText: {
        type: String,
        default: 'Hapus',
    },
    processing: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['close', 'confirm']);
</script>

<template>
    <Modal :show="show" max-width="lg" @close="emit('close')">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900">{{ title }}</h3>
            <p class="mt-2 text-sm text-gray-600">{{ message }}</p>
            <div class="mt-6 flex justify-end gap-3">
                <SecondaryButton @click="emit('close')">Batal</SecondaryButton>
                <DangerButton :disabled="processing" @click="emit('confirm')">
                    {{ confirmText }}
                </DangerButton>
            </div>
        </div>
    </Modal>
</template>
