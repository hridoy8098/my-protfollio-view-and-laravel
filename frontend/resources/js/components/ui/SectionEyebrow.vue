<script setup lang="ts">
withDefaults(
    defineProps<{
        /** Optional Bootstrap icon shown instead of the pulsing dot. */
        icon?: string;
    }>(),
    { icon: '' },
);
</script>

<template>
    <span
        class="inline-flex items-center gap-2 rounded-full border border-accent/20 bg-accent/[0.07] px-3.5 py-1.5 font-nav text-[10.5px] font-semibold uppercase tracking-[0.24em] text-sky-200 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)] backdrop-blur-md sm:text-[11px]"
    >
        <i v-if="icon" class="bi text-[12px] text-accent" :class="icon" aria-hidden="true" />
        <span v-else class="relative flex h-1.5 w-1.5" aria-hidden="true">
            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-accent opacity-70" />
            <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-accent" />
        </span>
        <slot />
    </span>
</template>
