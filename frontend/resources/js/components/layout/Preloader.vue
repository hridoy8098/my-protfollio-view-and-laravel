<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { cn } from '@/lib/cn';

const loaded = ref(false);
let timer: ReturnType<typeof setTimeout> | undefined;
let fallback: ReturnType<typeof setTimeout> | undefined;

function hide() {
    if (timer) clearTimeout(timer);
    timer = setTimeout(() => {
        loaded.value = true;
    }, 250);
}

onMounted(() => {
    if (document.readyState === 'complete') {
        hide();
        return;
    }

    window.addEventListener('load', hide);
    fallback = setTimeout(() => {
        loaded.value = true;
    }, 4000);
});

onBeforeUnmount(() => {
    window.removeEventListener('load', hide);
    if (fallback) clearTimeout(fallback);
    if (timer) clearTimeout(timer);
});
</script>

<template>
    <div id="preloader" :class="cn(loaded && 'loaded')" aria-hidden="true">
        <div class="spinner" />
    </div>
</template>
