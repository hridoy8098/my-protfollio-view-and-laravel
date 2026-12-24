<script setup lang="ts">
import { adminGhostButtonClass, adminInputClass, adminMiniButtonClass, adminTextareaClass } from '@/lib/admin';

const props = withDefaults(
    defineProps<{
        modelValue: string[];
        placeholder?: string;
        addLabel?: string;
        multiline?: boolean;
        emptyText?: string;
    }>(),
    {
        placeholder: '',
        addLabel: 'Add item',
        multiline: false,
        emptyText: 'Nothing added yet.',
    },
);

const emit = defineEmits<{
    'update:modelValue': [value: string[]];
}>();

function update(index: number, value: string) {
    const next = props.modelValue.slice();
    next[index] = value;
    emit('update:modelValue', next);
}

function onInput(index: number, event: Event) {
    update(index, (event.target as HTMLInputElement | HTMLTextAreaElement).value);
}

function add() {
    emit('update:modelValue', [...props.modelValue, '']);
}

function remove(index: number) {
    emit(
        'update:modelValue',
        props.modelValue.filter((_, i) => i !== index),
    );
}
</script>

<template>
    <div>
        <p v-if="!modelValue.length" class="mb-3 rounded-xl border border-dashed border-white/10 bg-white/[0.02] px-4 py-3 text-[12px] text-white/30">
            {{ emptyText }}
        </p>

        <div v-else class="space-y-2">
            <div v-for="(item, index) in modelValue" :key="index" class="flex items-start gap-2">
                <textarea
                    v-if="multiline"
                    :value="item"
                    rows="2"
                    :placeholder="placeholder"
                    :class="[adminTextareaClass, 'min-h-[64px] text-[13px]']"
                    @input="onInput(index, $event)"
                />
                <input
                    v-else
                    :value="item"
                    type="text"
                    :placeholder="placeholder"
                    :class="[adminInputClass, 'text-[13px]']"
                    @input="onInput(index, $event)"
                />
                <button
                    type="button"
                    :class="[adminMiniButtonClass, 'mt-1 shrink-0 hover:!border-rose-400/40 hover:!bg-rose-500/10 hover:!text-rose-200']"
                    aria-label="Remove item"
                    @click="remove(index)"
                >
                    <i class="bi bi-x-lg" aria-hidden="true" />
                </button>
            </div>
        </div>

        <button
            type="button"
            :class="[adminGhostButtonClass, 'mt-3 h-9 px-3.5 text-[10.5px]']"
            @click="add"
        >
            <i class="bi bi-plus-lg" aria-hidden="true" />
            {{ addLabel }}
        </button>
    </div>
</template>
