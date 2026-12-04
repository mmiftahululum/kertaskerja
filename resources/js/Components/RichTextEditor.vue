<script setup>
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';
import Quill from 'quill';
import 'quill/dist/quill.snow.css';

const props = defineProps({
    modelValue: {
        type: String,
        default: '',
    },
    height: {
        type: String,
        default: '260px',
    },
    placeholder: {
        type: String,
        default: 'Tulis deskripsi...',
    },
});

const emit = defineEmits(['update:modelValue']);

const editorEl = ref(null);
let quill = null;
let isInternalChange = false;

onMounted(() => {
    quill = new Quill(editorEl.value, {
        theme: 'snow',
        placeholder: props.placeholder,
        modules: {
            toolbar: [
                [{ header: [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                [{ color: [] }, { background: [] }],
                ['link', 'image', 'blockquote', 'code-block'],
                ['clean'],
            ],
        },
    });

    if (props.modelValue) {
        quill.root.innerHTML = props.modelValue;
    }

    quill.on('text-change', () => {
        isInternalChange = true;
        const html = quill.root.innerHTML;
        emit('update:modelValue', html === '<p><br></p>' ? '' : html);
        setTimeout(() => {
            isInternalChange = false;
        }, 0);
    });
});

watch(
    () => props.modelValue,
    (val) => {
        if (!quill || isInternalChange) return;
        const current = quill.root.innerHTML;
        const next = val || '';
        if (current !== next) {
            quill.root.innerHTML = next;
        }
    }
);

onBeforeUnmount(() => {
    quill = null;
});
</script>

<template>
    <div class="quill-wrapper bg-white rounded-md border border-gray-300 overflow-hidden">
        <div ref="editorEl" :style="{ minHeight: height }"></div>
    </div>
</template>

<style scoped>
.quill-wrapper :deep(.ql-toolbar) {
    border: none;
    border-bottom: 1px solid #e5e7eb;
    background: #f9fafb;
}
.quill-wrapper :deep(.ql-container) {
    border: none;
    font-size: 0.95rem;
}
</style>
