<script setup lang="ts">
import { computed } from 'vue';
import { adminInputClass } from '@/lib/admin';

const props = withDefaults(
    defineProps<{
        modelValue: string;
        id?: string;
        placeholder?: string;
    }>(),
    { placeholder: 'bi-star' },
);

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

const preview = computed(() => {
    const value = (props.modelValue ?? '').trim();
    if (!value) return 'bi-circle';
    return value.startsWith('bi-') ? value : `bi-${value}`;
});

function onInput(event: Event) {
    emit('update:modelValue', (event.target as HTMLInputElement).value);
}
</script>

<template>
    <div class="flex items-center gap-2">
        <span
            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-cyan-400/25 bg-cyan-400/10 text-[17px] text-cyan-300 shadow-[0_0_20px_-8px_rgba(34,211,238,0.8)]"
            aria-hidden="true"
        >
            <i class="bi" :class="preview" />
        </span>
        <input
            :id="id"
            :value="modelValue"
            type="text"
            :placeholder="placeholder"
            :class="adminInputClass"
            @input="onInput"
        />
    </div>
</template>
