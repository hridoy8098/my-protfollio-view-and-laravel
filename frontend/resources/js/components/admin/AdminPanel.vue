<script setup lang="ts">
import { computed } from 'vue';

type Accent = 'cyan' | 'violet' | 'emerald' | 'amber' | 'rose' | 'sky';

const props = withDefaults(
    defineProps<{
        title?: string;
        subtitle?: string;
        icon?: string;
        accent?: Accent;
        padded?: boolean;
    }>(),
    {
        accent: 'cyan',
        padded: true,
    },
);

const ACCENTS: Record<Accent, { icon: string; glow: string; line: string }> = {
    cyan: {
        icon: 'border-cyan-400/25 bg-cyan-400/12 text-cyan-300 shadow-[0_0_24px_-8px_rgba(34,211,238,0.7)]',
        glow: 'from-cyan-400/80 via-sky-400/30 to-transparent',
        line: 'bg-linear-to-r from-cyan-400 via-sky-400/50 to-transparent',
    },
    violet: {
        icon: 'border-violet-400/25 bg-violet-400/12 text-violet-300 shadow-[0_0_24px_-8px_rgba(167,139,250,0.7)]',
        glow: 'from-violet-400/80 via-fuchsia-400/30 to-transparent',
        line: 'bg-linear-to-r from-violet-400 via-fuchsia-400/50 to-transparent',
    },
    emerald: {
        icon: 'border-emerald-400/25 bg-emerald-400/12 text-emerald-300 shadow-[0_0_24px_-8px_rgba(52,211,153,0.7)]',
        glow: 'from-emerald-400/80 via-teal-400/30 to-transparent',
        line: 'bg-linear-to-r from-emerald-400 via-teal-400/50 to-transparent',
    },
    amber: {
        icon: 'border-amber-400/25 bg-amber-400/12 text-amber-300 shadow-[0_0_24px_-8px_rgba(251,191,36,0.7)]',
        glow: 'from-amber-400/80 via-orange-400/30 to-transparent',
        line: 'bg-linear-to-r from-amber-400 via-orange-400/50 to-transparent',
    },
    rose: {
        icon: 'border-rose-400/25 bg-rose-400/12 text-rose-300 shadow-[0_0_24px_-8px_rgba(251,113,133,0.7)]',
        glow: 'from-rose-400/80 via-pink-400/30 to-transparent',
        line: 'bg-linear-to-r from-rose-400 via-pink-400/50 to-transparent',
    },
    sky: {
        icon: 'border-sky-400/25 bg-sky-400/12 text-sky-300 shadow-[0_0_24px_-8px_rgba(56,189,248,0.7)]',
        glow: 'from-sky-400/80 via-blue-400/30 to-transparent',
        line: 'bg-linear-to-r from-sky-400 via-blue-400/50 to-transparent',
    },
};

const tone = computed(() => ACCENTS[props.accent]);
</script>

<template>
    <section
        class="relative overflow-hidden rounded-2xl border border-white/[0.08] bg-white/[0.028] shadow-[0_24px_70px_-38px_rgba(2,6,23,0.9)] backdrop-blur-xl"
    >
        <span
            class="pointer-events-none absolute inset-x-0 top-0 h-px bg-linear-to-r via-white/10 to-transparent"
            :class="tone.glow"
            aria-hidden="true"
        />
        <span
            class="pointer-events-none absolute -right-24 -top-24 h-52 w-52 rounded-full bg-cyan-400/[0.06] blur-[70px]"
            aria-hidden="true"
        />

        <header
            v-if="title || $slots.actions"
            class="relative flex flex-wrap items-center justify-between gap-3 border-b border-white/[0.06] px-5 py-4 sm:px-6"
        >
            <div class="flex min-w-0 items-center gap-3">
                <span
                    v-if="icon"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border text-[16px]"
                    :class="tone.icon"
                    aria-hidden="true"
                >
                    <i class="bi" :class="icon" />
                </span>
                <div class="min-w-0">
                    <h3 v-if="title" class="m-0 truncate font-heading text-[15px] font-bold text-white">
                        {{ title }}
                    </h3>
                    <p v-if="subtitle" class="mb-0 mt-0.5 text-[11.5px] leading-relaxed text-white/40">
                        {{ subtitle }}
                    </p>
                </div>
            </div>
            <div v-if="$slots.actions" class="flex shrink-0 flex-wrap items-center gap-2">
                <slot name="actions" />
            </div>
        </header>

        <div class="relative" :class="padded ? 'p-5 sm:p-6' : ''">
            <slot />
        </div>
    </section>
</template>
