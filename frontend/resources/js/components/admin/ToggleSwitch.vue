<script setup lang="ts">
defineProps<{
    modelValue: boolean;
    label?: string;
    description?: string;
}>();

const emit = defineEmits<{
    'update:modelValue': [value: boolean];
}>();
</script>

<template>
    <div class="flex items-center justify-between gap-4">
        <div v-if="label" class="min-w-0">
            <p class="mb-0 text-[13px] font-semibold text-white/85">{{ label }}</p>
            <p v-if="description" class="mb-0 mt-0.5 text-[11px] leading-relaxed text-white/35">
                {{ description }}
            </p>
        </div>
        <button
            type="button"
            role="switch"
            :aria-checked="modelValue"
            :aria-label="label ?? 'Toggle'"
            class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer items-center rounded-full border transition-all duration-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-400"
            :class="
                modelValue
                    ? 'border-cyan-300/50 bg-cyan-400/30 shadow-[0_0_18px_-4px_rgba(34,211,238,0.8)]'
                    : 'border-white/10 bg-white/[0.06]'
            "
            @click="emit('update:modelValue', !modelValue)"
        >
            <span
                class="block h-4 w-4 rounded-full transition-transform duration-300"
                :class="
                    modelValue
                        ? 'translate-x-[23px] bg-cyan-300 shadow-[0_0_12px_rgba(34,211,238,0.9)]'
                        : 'translate-x-[3px] bg-white/40'
                "
            />
        </button>
    </div>
</template>
