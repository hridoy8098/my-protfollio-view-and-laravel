<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';

const progress = ref(0);
let rafId = 0;

function update() {
    rafId = 0;
    const doc = document.documentElement;
    const max = doc.scrollHeight - doc.clientHeight;
    progress.value = max > 0 ? Math.min(1, Math.max(0, doc.scrollTop / max)) : 0;
}

function onScroll() {
    if (!rafId) rafId = requestAnimationFrame(update);
}

onMounted(() => {
    update();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
});

onBeforeUnmount(() => {
    window.removeEventListener('scroll', onScroll);
    window.removeEventListener('resize', onScroll);
    if (rafId) cancelAnimationFrame(rafId);
});
</script>

<template>
    <div
        class="pointer-events-none fixed inset-x-0 top-0 z-[1000] h-[2.5px] print:hidden"
        aria-hidden="true"
    >
        <div
            class="scroll-progress h-full w-full origin-left bg-linear-to-r from-accent via-sky-400 to-violet-400 shadow-[0_0_12px_rgba(20,157,221,0.9)]"
            :style="{ transform: `scaleX(${progress})` }"
        />
    </div>
</template>
