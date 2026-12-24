<script setup lang="ts">
import { adminGhostButtonClass, adminInputClass, adminMiniButtonClass } from '@/lib/admin';

interface Fact {
    label: string;
    value: string;
}

const props = defineProps<{
    modelValue: Fact[];
}>();

const emit = defineEmits<{
    'update:modelValue': [value: Fact[]];
}>();

function update(index: number, key: keyof Fact, value: string) {
    const next = props.modelValue.map((fact, i) => (i === index ? { ...fact, [key]: value } : fact));
    emit('update:modelValue', next);
}

function onInput(index: number, key: keyof Fact, event: Event) {
    update(index, key, (event.target as HTMLInputElement).value);
}

function add() {
    emit('update:modelValue', [...props.modelValue, { label: '', value: '' }]);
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
        <p
            v-if="!modelValue.length"
            class="mb-3 rounded-xl border border-dashed border-white/10 bg-white/[0.02] px-4 py-3 text-[12px] text-white/30"
        >
            No quick facts yet.
        </p>

        <div v-else class="space-y-2">
            <div v-for="(fact, index) in modelValue" :key="index" class="flex items-start gap-2">
                <input
                    :value="fact.label"
                    type="text"
                    placeholder="Label (e.g. Location)"
                    :class="[adminInputClass, 'w-[38%] text-[13px]']"
                    @input="onInput(index, 'label', $event)"
                />
                <input
                    :value="fact.value"
                    type="text"
                    placeholder="Value"
                    :class="[adminInputClass, 'flex-1 text-[13px]']"
                    @input="onInput(index, 'value', $event)"
                />
                <button
                    type="button"
                    :class="[adminMiniButtonClass, 'mt-1 shrink-0 hover:!border-rose-400/40 hover:!bg-rose-500/10 hover:!text-rose-200']"
                    aria-label="Remove fact"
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
            Add fact
        </button>
    </div>
</template>
