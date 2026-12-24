<script setup lang="ts">
import { ref } from 'vue';

const props = withDefaults(
    defineProps<{
        modelValue: number | null;
        size?: 'sm' | 'md' | 'lg';
        label?: string;
    }>(),
    { size: 'md', label: 'Rate this article' },
);

const emit = defineEmits<{ 'update:modelValue': [value: number] }>();

const hovered = ref<number | null>(null);

const SIZES = {
    sm: 'h-8 w-8 text-[14px]',
    md: 'h-10 w-10 text-[18px]',
    lg: 'h-11 w-11 text-[20px]',
} as const;

function isLit(index: number): boolean {
    const active = hovered.value ?? props.modelValue ?? 0;
    return index <= active;
}

function choose(index: number) {
    hovered.value = null;
    emit('update:modelValue', index);
}
</script>

<template>
    <div
        class="inline-flex items-center gap-0.5"
        role="group"
        :aria-label="label"
        @mouseleave="hovered = null"
    >
        <button
            v-for="n in 5"
            :key="n"
            type="button"
            :class="[
                SIZES[size],
                isLit(n)
                    ? 'text-amber-300 drop-shadow-[0_0_10px_rgba(252,211,77,0.5)]'
                    : 'text-white/20 hover:text-amber-200/70',
                'flex cursor-pointer items-center justify-center rounded-lg transition-all duration-200 hover:scale-110 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent',
            ]"
            :aria-label="`Rate ${n} out of 5`"
            :aria-pressed="modelValue === n"
            :title="`${n} star${n > 1 ? 's' : ''}`"
            @mouseenter="hovered = n"
            @focus="hovered = n"
            @blur="hovered = null"
            @click="choose(n)"
        >
            <i class="bi bi-star-fill" aria-hidden="true" />
        </button>
    </div>
</template>
