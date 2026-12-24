<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { cn } from '@/lib/cn';

const visible = ref(false);

function onScroll() {
    visible.value = window.scrollY > 100;
}

onMounted(() => {
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
});

onBeforeUnmount(() => window.removeEventListener('scroll', onScroll));

function scrollToTop(e: MouseEvent) {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

<template>
    <a
        href="#"
        aria-label="Scroll to top"
        :class="
            cn(
                'fixed bottom-[18px] right-[18px] z-[996] flex h-11 w-11 items-center justify-center rounded-full border border-white/15 bg-[#0a1524]/80 text-[18px] text-white shadow-[0_10px_30px_-8px_rgba(20,157,221,0.75)] backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-accent/60 hover:bg-accent hover:text-white hover:shadow-[0_14px_34px_-8px_rgba(20,157,221,0.95)] print:hidden',
                visible ? 'opacity-100' : 'pointer-events-none translate-y-2 opacity-0'
            )
        "
        @click="scrollToTop"
    >
        <i class="bi bi-arrow-up-short" />
    </a>
</template>
