<script setup lang="ts">
withDefaults(
    defineProps<{
        title: string;
        subtitle: string;
        /** `dark` = for dark/glass sections, `light` = for the classic white sections. */
        variant?: 'light' | 'dark';
        /** Set when the parent already provides the max-width + horizontal padding. */
        flush?: boolean;
    }>(),
    { variant: 'light', flush: false },
);
</script>

<template>
    <div
        :class="[
            flush ? '' : 'mx-auto mb-[40px] max-w-[1200px] px-[15px] sm:mb-[60px] sm:px-6',
            flush ? 'mb-[40px] sm:mb-[60px]' : '',
        ]"
    >
        <h2
            class="relative mb-5 pb-5 text-[26px] font-bold uppercase tracking-[2px] sm:text-[32px]"
            :class="variant === 'dark' ? 'text-white' : 'text-heading'"
        >
            {{ title }}
            <span class="absolute bottom-0 left-0 block h-[3px] w-[50px] bg-accent" />
        </h2>
        <p
            class="m-0 text-[15px] leading-relaxed"
            :class="variant === 'dark' ? 'text-white/60' : 'text-body'"
        >
            {{ subtitle }}
        </p>
    </div>
</template>
