<script setup lang="ts">
import { computed } from 'vue';
import type { ThemeSettings } from '@/types/site';
import { themeCssVarBlock } from '@/lib/theme-css';

const FONT_FALLBACKS: Record<string, string> = {
    raleway: 'var(--font-raleway), ui-sans-serif, system-ui, sans-serif',
    roboto: 'var(--font-roboto), ui-sans-serif, system-ui, sans-serif',
    poppins: 'var(--font-poppins), ui-sans-serif, system-ui, sans-serif',
    inter: 'var(--font-inter), ui-sans-serif, system-ui, sans-serif',
    playfair: 'var(--font-playfair), ui-serif, Georgia, serif',
    lora: 'var(--font-lora), ui-serif, Georgia, serif',
    space: 'var(--font-space), ui-monospace, monospace',
};

const props = defineProps<{ theme: ThemeSettings }>();

const css = computed(() => {
    const heading = FONT_FALLBACKS[props.theme.font_heading] ?? FONT_FALLBACKS.raleway;
    const body = FONT_FALLBACKS[props.theme.font_body] ?? FONT_FALLBACKS.roboto;
    const nav = FONT_FALLBACKS[props.theme.font_nav] ?? FONT_FALLBACKS.poppins;

    return `
${themeCssVarBlock(props.theme)}

:root {
  --default-font: ${body};
  --heading-font: ${heading};
  --nav-font: ${nav};
}

.hero-overlay {
  opacity: ${(props.theme.hero_overlay_opacity / 100).toFixed(2)};
}
  `;
});
</script>

<template>
    <component :is="'style'" v-html="css" />
</template>
