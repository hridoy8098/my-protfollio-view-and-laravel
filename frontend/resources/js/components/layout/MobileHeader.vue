<script setup lang="ts">
import { cn } from '@/lib/cn';

defineProps<{ open: boolean }>();

const emit = defineEmits<{ toggle: [] }>();
</script>

<template>
    <button
        type="button"
        :aria-label="open ? 'Close menu' : 'Open menu'"
        :class="cn(
            'fixed right-[15px] top-[15px] z-[9999] flex h-11 w-11 items-center justify-center rounded-full bg-accent text-[24px] text-white shadow-lg shadow-black/30 transition-colors hover:bg-accent-dark desk:hidden'
        )"
        @click="emit('toggle')"
    >
        <i :class="cn('bi', open ? 'bi-x' : 'bi-list')" />
    </button>
</template>
