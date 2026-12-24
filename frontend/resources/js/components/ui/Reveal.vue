<script setup lang="ts">
import { useInView } from '@/composables/useInView';
import { cn } from '@/lib/cn';

withDefaults(defineProps<{ delay?: number }>(), { delay: 0 });

const { target, inView } = useInView<HTMLDivElement>();
</script>

<template>
    <div
        ref="target"
        :class="cn('reveal', inView && 'reveal-visible')"
        :style="{ transitionDelay: `${delay}ms` }"
    >
        <slot />
    </div>
</template>
