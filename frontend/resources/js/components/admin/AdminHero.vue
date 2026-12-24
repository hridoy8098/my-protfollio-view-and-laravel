<script setup lang="ts">
import { computed } from 'vue';

type Accent = 'cyan' | 'violet' | 'emerald' | 'amber' | 'rose' | 'sky';

const props = withDefaults(
    defineProps<{
        eyebrow: string;
        title: string;
        subtitle?: string;
        icon: string;
        accent?: Accent;
    }>(),
    { accent: 'cyan' },
);

const THEME: Record<Accent, { blobA: string; blobB: string; line: string; icon: string; dot: string }> = {
    cyan: {
        blobA: 'bg-cyan-400/20',
        blobB: 'bg-violet-600/20',
        line: 'from-cyan-400 via-sky-400/50 to-transparent',
        icon: 'border-cyan-400/30 bg-cyan-400/10 text-cyan-300 shadow-[0_0_32px_-8px_rgba(34,211,238,0.85)]',
        dot: 'text-cyan-300/70',
    },
    violet: {
        blobA: 'bg-violet-500/20',
        blobB: 'bg-fuchsia-600/20',
        line: 'from-violet-400 via-fuchsia-400/50 to-transparent',
        icon: 'border-violet-400/30 bg-violet-400/10 text-violet-300 shadow-[0_0_32px_-8px_rgba(167,139,250,0.85)]',
        dot: 'text-violet-300/70',
    },
    emerald: {
        blobA: 'bg-emerald-400/20',
        blobB: 'bg-teal-600/20',
        line: 'from-emerald-400 via-teal-400/50 to-transparent',
        icon: 'border-emerald-400/30 bg-emerald-400/10 text-emerald-300 shadow-[0_0_32px_-8px_rgba(52,211,153,0.85)]',
        dot: 'text-emerald-300/70',
    },
    amber: {
        blobA: 'bg-amber-400/20',
        blobB: 'bg-orange-600/20',
        line: 'from-amber-400 via-orange-400/50 to-transparent',
        icon: 'border-amber-400/30 bg-amber-400/10 text-amber-300 shadow-[0_0_32px_-8px_rgba(251,191,36,0.85)]',
        dot: 'text-amber-300/70',
    },
    rose: {
        blobA: 'bg-rose-400/20',
        blobB: 'bg-pink-600/20',
        line: 'from-rose-400 via-pink-400/50 to-transparent',
        icon: 'border-rose-400/30 bg-rose-400/10 text-rose-300 shadow-[0_0_32px_-8px_rgba(251,113,133,0.85)]',
        dot: 'text-rose-300/70',
    },
    sky: {
        blobA: 'bg-sky-400/20',
        blobB: 'bg-indigo-600/20',
        line: 'from-sky-400 via-indigo-400/50 to-transparent',
        icon: 'border-sky-400/30 bg-sky-400/10 text-sky-300 shadow-[0_0_32px_-8px_rgba(56,189,248,0.85)]',
        dot: 'text-sky-300/70',
    },
};

const tone = computed(() => THEME[props.accent]);
</script>

<template>
    <section
        class="relative overflow-hidden rounded-3xl border border-white/[0.08] bg-linear-to-br from-[#071326] via-[#060f1d] to-[#0b0a1c] px-6 py-7 shadow-[0_30px_90px_-40px_rgba(0,0,0,0.9)] sm:px-8"
    >
        <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full blur-[90px]" :class="tone.blobA" aria-hidden="true" />
        <div class="pointer-events-none absolute -bottom-28 left-1/3 h-64 w-64 rounded-full blur-[90px]" :class="tone.blobB" aria-hidden="true" />
        <div
            class="pointer-events-none absolute inset-0 opacity-[0.05] [background-image:linear-gradient(rgba(255,255,255,0.5)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.5)_1px,transparent_1px)] [background-size:46px_46px]"
            aria-hidden="true"
        />
        <span class="pointer-events-none absolute inset-x-0 top-0 h-px bg-linear-to-r" :class="tone.line" aria-hidden="true" />

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex min-w-0 items-start gap-4 sm:items-center sm:gap-5">
                <span
                    class="flex h-13 w-13 shrink-0 items-center justify-center rounded-2xl border text-[22px] sm:h-14 sm:w-14"
                    :class="tone.icon"
                    aria-hidden="true"
                >
                    <i class="bi" :class="icon" />
                </span>
                <div class="min-w-0">
                    <p class="mb-1.5 flex items-center gap-2 font-nav text-[10px] font-bold uppercase tracking-[0.22em]" :class="tone.dot">
                        <span class="h-1 w-1 rounded-full bg-current shadow-[0_0_8px_currentColor]" aria-hidden="true" />
                        {{ eyebrow }}
                    </p>
                    <h2 class="m-0 font-heading text-2xl font-bold leading-tight tracking-tight text-white sm:text-[30px]">
                        {{ title }}
                    </h2>
                    <p v-if="subtitle" class="mb-0 mt-2 max-w-2xl text-[13px] leading-relaxed text-white/45">
                        {{ subtitle }}
                    </p>
                </div>
            </div>

            <div v-if="$slots.actions" class="flex shrink-0 flex-wrap items-center gap-2.5">
                <slot name="actions" />
            </div>
        </div>

        <div v-if="$slots.stats" class="relative mt-6 flex flex-wrap gap-2.5 border-t border-white/[0.06] pt-5">
            <slot name="stats" />
        </div>
    </section>
</template>
