<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        items: string[];
        icon?: string;
        label?: string;
    }>(),
    { icon: 'bi-activity', label: 'Live feed' },
);

const loopItems = computed(() => (props.items.length ? props.items : ['Portfolio']));
</script>

<template>
    <div
        class="page-ticker relative overflow-hidden border-b border-white/[0.06] bg-[#040c17]/90 backdrop-blur-md"
        aria-hidden="true"
    >
        <!-- Tint + beam lines -->
        <div
            class="pointer-events-none absolute inset-0 bg-linear-to-r from-accent/[0.07] via-transparent to-violet-500/[0.06]"
        />
        <div class="page-beam pointer-events-none absolute inset-x-0 top-0 h-px opacity-80" />
        <div
            class="pointer-events-none absolute inset-x-0 bottom-0 h-px bg-linear-to-r from-transparent via-white/10 to-transparent"
        />

        <!-- Static label -->
        <div
            class="absolute inset-y-0 left-0 z-20 hidden items-center gap-2 border-r border-white/[0.08] bg-[#050e1b]/95 pl-4 pr-5 sm:flex"
        >
            <span class="relative flex h-1.5 w-1.5">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-accent opacity-70" />
                <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-accent" />
            </span>
            <span class="font-nav text-[9.5px] font-bold uppercase tracking-[0.26em] text-white/50">
                {{ label }}
            </span>
        </div>

        <div class="page-ticker-track flex w-max items-center py-3">
            <template v-for="pass in 2" :key="pass">
                <span
                    v-for="(item, index) in loopItems"
                    :key="`${pass}-${index}`"
                    class="flex shrink-0 items-center gap-3 px-5 font-nav text-[11px] font-semibold uppercase tracking-[0.2em] text-white/55 sm:px-6"
                >
                    <span
                        class="flex h-5 w-5 items-center justify-center rounded-md border border-white/[0.08] bg-white/[0.04] text-[10px] text-accent"
                    >
                        <i class="bi" :class="icon" />
                    </span>
                    <span>{{ item }}</span>
                    <span class="ml-4 inline-flex items-center gap-1.5">
                        <span class="h-1 w-1 rotate-45 bg-accent/70" />
                        <span class="h-1 w-1 rotate-45 bg-violet-400/40" />
                    </span>
                </span>
            </template>
        </div>

        <!-- Edge fades -->
        <div
            class="pointer-events-none absolute inset-y-0 left-0 z-10 w-10 bg-linear-to-r from-[#040b14] to-transparent sm:hidden"
        />
        <div
            class="pointer-events-none absolute inset-y-0 right-0 z-10 w-16 bg-linear-to-l from-[#040b14] to-transparent sm:w-28"
        />
    </div>
</template>
