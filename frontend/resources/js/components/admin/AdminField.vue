<script setup lang="ts">
defineProps<{
    label: string;
    error?: string;
    hint?: string;
    forId?: string;
    required?: boolean;
}>();
</script>

<template>
    <div>
        <div class="mb-1.5 flex items-baseline justify-between gap-3">
            <label
                :for="forId"
                class="font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45"
            >
                {{ label }}
                <span v-if="required" class="text-cyan-300">*</span>
            </label>
            <span v-if="hint" class="text-[10.5px] text-white/25">{{ hint }}</span>
        </div>
        <slot />
        <p v-if="error" class="mb-0 mt-1.5 text-[11.5px] font-medium text-rose-300" role="alert">
            <i class="bi bi-exclamation-circle mr-1" aria-hidden="true" />{{ error }}
        </p>
    </div>
</template>
