<script setup>
import { computed, onMounted, onUnmounted, ref } from 'vue';

const props = defineProps({
    modelValue: {
        type: [Array, String, Number, null],
        default: null,
    },
    options: {
        type: Array,
        default: () => [],
    },
    multiple: {
        type: Boolean,
        default: false,
    },
    placeholder: {
        type: String,
        default: 'Pilih...',
    },
    searchPlaceholder: {
        type: String,
        default: 'Cari...',
    },
    clearable: {
        type: Boolean,
        default: true,
    },
});

const emit = defineEmits(['update:modelValue', 'change']);

const root = ref(null);
const open = ref(false);
const query = ref('');

const normalizedOptions = computed(() =>
    props.options.map((opt) => ({
        value: opt.value ?? opt.id,
        label: opt.label ?? opt.title ?? opt.name ?? String(opt.value ?? opt.id),
        sublabel: opt.sublabel || '',
        color: opt.color || null,
    }))
);

const filteredOptions = computed(() => {
    const q = query.value.trim().toLowerCase();
    if (!q) return normalizedOptions.value;
    return normalizedOptions.value.filter(
        (opt) =>
            opt.label.toLowerCase().includes(q) ||
            (opt.sublabel && opt.sublabel.toLowerCase().includes(q))
    );
});

const selectedValues = computed(() => {
    if (props.multiple) {
        return Array.isArray(props.modelValue) ? props.modelValue.map(String) : [];
    }
    return props.modelValue !== null && props.modelValue !== undefined && props.modelValue !== ''
        ? [String(props.modelValue)]
        : [];
});

const selectedOptions = computed(() =>
    normalizedOptions.value.filter((opt) => selectedValues.value.includes(String(opt.value)))
);

const isSelected = (val) => selectedValues.value.includes(String(val));

const selectOption = (opt) => {
    if (props.multiple) {
        const current = Array.isArray(props.modelValue) ? [...props.modelValue] : [];
        const idx = current.findIndex((v) => String(v) === String(opt.value));
        if (idx >= 0) {
            current.splice(idx, 1);
        } else {
            current.push(opt.value);
        }
        emit('update:modelValue', current);
        emit('change', current);
    } else {
        emit('update:modelValue', opt.value);
        emit('change', opt.value);
        open.value = false;
        query.value = '';
    }
};

const removeValue = (val) => {
    if (props.multiple) {
        const next = (Array.isArray(props.modelValue) ? props.modelValue : []).filter(
            (v) => String(v) !== String(val)
        );
        emit('update:modelValue', next);
        emit('change', next);
    } else {
        emit('update:modelValue', '');
        emit('change', '');
    }
};

const clearAll = () => {
    const next = props.multiple ? [] : '';
    emit('update:modelValue', next);
    emit('change', next);
};

const onClickOutside = (e) => {
    if (root.value && !root.value.contains(e.target)) {
        open.value = false;
    }
};

onMounted(() => document.addEventListener('click', onClickOutside));
onUnmounted(() => document.removeEventListener('click', onClickOutside));
</script>

<template>
    <div ref="root" class="relative w-full">
        <div
            @click="open = !open"
            class="min-h-[38px] w-full rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-sm shadow-sm cursor-pointer flex items-center justify-between gap-2 focus-within:border-indigo-500 focus-within:ring-1 focus-within:ring-indigo-500"
        >
            <div class="flex flex-wrap items-center gap-1 flex-1 min-w-0">
                <template v-if="multiple && selectedOptions.length">
                    <span
                        v-for="item in selectedOptions"
                        :key="item.value"
                        class="inline-flex items-center gap-1 rounded bg-indigo-50 border border-indigo-200 px-2 py-0.5 text-xs font-medium text-indigo-800"
                    >
                        <span
                            v-if="item.color"
                            class="inline-block w-2 h-2 rounded-full flex-shrink-0"
                            :style="{ backgroundColor: item.color }"
                        ></span>
                        <span class="truncate max-w-[180px]">{{ item.label }}</span>
                        <button
                            type="button"
                            @click.stop="removeValue(item.value)"
                            class="text-indigo-500 hover:text-indigo-900 font-bold leading-none"
                        >
                            &times;
                        </button>
                    </span>
                </template>
                <template v-else-if="!multiple && selectedOptions.length">
                    <span class="inline-flex items-center gap-1.5 truncate text-gray-900">
                        <span
                            v-if="selectedOptions[0].color"
                            class="inline-block w-2.5 h-2.5 rounded-full flex-shrink-0"
                            :style="{ backgroundColor: selectedOptions[0].color }"
                        ></span>
                        <span class="truncate">{{ selectedOptions[0].label }}</span>
                    </span>
                </template>
                <span v-else class="text-gray-400 truncate">{{ placeholder }}</span>
            </div>

            <div class="flex items-center gap-1 flex-shrink-0">
                <button
                    v-if="clearable && selectedOptions.length"
                    type="button"
                    @click.stop="clearAll"
                    class="text-gray-400 hover:text-gray-700 px-1 text-xs"
                    title="Hapus pilihan"
                >
                    &times;
                </button>
                <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        fill-rule="evenodd"
                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                        clip-rule="evenodd"
                    />
                </svg>
            </div>
        </div>

        <div
            v-show="open"
            class="absolute z-50 mt-1 w-full rounded-md bg-white shadow-lg border border-gray-200"
        >
            <div class="p-2 border-b border-gray-100">
                <input
                    v-model="query"
                    type="text"
                    :placeholder="searchPlaceholder"
                    @click.stop
                    class="w-full rounded border-gray-300 px-2.5 py-1 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                />
            </div>
            <ul class="max-h-60 overflow-y-auto py-1 text-sm">
                <li
                    v-for="opt in filteredOptions"
                    :key="opt.value"
                    @click.stop="selectOption(opt)"
                    class="px-3 py-1.5 cursor-pointer flex items-center justify-between gap-2 transition"
                    :class="
                        isSelected(opt.value)
                            ? 'bg-indigo-600 text-white'
                            : 'text-gray-800 hover:bg-indigo-50'
                    "
                >
                    <div class="flex items-center gap-2 min-w-0">
                        <span
                            v-if="opt.color"
                            class="inline-block w-2.5 h-2.5 rounded-full flex-shrink-0 border border-white/50"
                            :style="{ backgroundColor: opt.color }"
                        ></span>
                        <div class="min-w-0">
                            <div class="truncate">{{ opt.label }}</div>
                            <div
                                v-if="opt.sublabel"
                                class="text-xs truncate"
                                :class="isSelected(opt.value) ? 'text-indigo-100' : 'text-gray-400'"
                            >
                                {{ opt.sublabel }}
                            </div>
                        </div>
                    </div>
                    <span v-if="isSelected(opt.value)" class="text-xs font-bold">✓</span>
                </li>
                <li v-if="!filteredOptions.length" class="px-3 py-2 text-xs text-gray-500 text-center">
                    Tidak ada hasil.
                </li>
            </ul>
        </div>
    </div>
</template>
