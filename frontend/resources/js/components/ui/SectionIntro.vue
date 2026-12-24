<script setup lang="ts">
withDefaults(
    defineProps<{
        icon: string;
        eyebrow?: string;
        tagline: string;
        subtitle: string;
        stats?: Array<{
            label: string;
            value: number | string;
            dot: string;
            bar: string;
        }>;
        tone?: string;
        code?: string;
    }>(),
    {
        eyebrow: '',
        stats: () => [],
        tone: 'border-accent/25 bg-accent/12 text-accent',
        code: '',
    },
);
</script>

<template>
    <div
        class="holo-border relative isolate overflow-hidden rounded-[26px] border border-white/[0.08] bg-linear-to-br from-[#0b1a2e]/85 via-[#081422]/80 to-[#060f1c]/85 p-5 shadow-[0_24px_60px_-30px_rgba(0,0,0,0.9)] backdrop-blur-xl sm:p-7"
    >
        <!-- Internal atmosphere -->
        <div
            class="pointer-events-none absolute inset-0 bg-[linear-gradient(120deg,rgba(20,157,221,0.1),transparent_42%,rgba(167,139,250,0.08))]"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full bg-accent/20 blur-[80px]"
            aria-hidden="true"
        />
        <span class="page-beam pointer-events-none absolute inset-x-0 top-0 h-px opacity-60" aria-hidden="true" />

        <!-- Ghost code + brackets -->
        <span
            v-if="code"
            class="pointer-events-none absolute right-5 top-2 select-none font-heading text-[72px] font-extrabold leading-none text-white/[0.035] sm:text-[96px]"
            aria-hidden="true"
        >
            {{ code }}
        </span>
        <span
            class="holo-brackets pointer-events-none absolute inset-0 rounded-[26px] text-sky-300/50"
            aria-hidden="true"
        />

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="min-w-0">
                <div class="flex items-start gap-4">
                    <span
                        class="holo-frame relative flex h-[58px] w-[58px] shrink-0 items-center justify-center rounded-2xl border text-[25px] shadow-[0_0_36px_-10px_currentColor]"
                        :class="tone"
                        aria-hidden="true"
                    >
                        <i :class="`bi ${icon}`" />
                        <span
                            class="beacon-pulse absolute -right-1 -top-1 h-2.5 w-2.5 rounded-full border-2 border-[#081422] bg-emerald-400"
                        />
                    </span>
                    <div class="min-w-0">
                        <p
                            v-if="eyebrow"
                            class="mb-0 flex flex-wrap items-center gap-2 font-nav text-[10px] font-semibold uppercase tracking-[0.3em] text-white/40"
                        >
                            <span
                                class="h-px w-6 shrink-0 bg-linear-to-r from-accent to-transparent"
                                aria-hidden="true"
                            />
                            {{ eyebrow }}
                            <span
                                v-if="code"
                                class="rounded-md border border-white/10 bg-white/[0.04] px-1.5 py-0.5 text-[9px] tracking-[0.18em] text-sky-200/70"
                            >
                                Module {{ code }}
                            </span>
                        </p>
                        <p
                            class="mb-0 mt-1.5 font-heading text-[25px] font-extrabold leading-[1.06] tracking-[-0.015em] sm:text-[31px] lg:text-[36px]"
                        >
                            <span class="shimmer-text">{{ tagline }}</span>
                        </p>
                    </div>
                </div>

                <p
                    class="mb-0 mt-4 max-w-[640px] text-[14px] leading-relaxed text-white/60 sm:text-[15px] lg:pl-[74px]"
                >
                    {{ subtitle }}
                </p>
                <slot />
            </div>

            <div v-if="stats.length" class="flex shrink-0 flex-wrap items-stretch gap-3">
                <div
                    v-for="stat in stats"
                    :key="stat.label"
                    class="group relative min-w-[104px] overflow-hidden rounded-2xl border border-white/[0.08] bg-[#07111e]/60 px-4 py-3.5 text-center backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-white/20 hover:bg-white/[0.06] sm:px-5"
                >
                    <span
                        class="absolute inset-x-0 top-0 h-[2px] bg-linear-to-r"
                        :class="stat.bar"
                        aria-hidden="true"
                    />
                    <span
                        class="pointer-events-none absolute -right-8 -top-8 h-20 w-20 rounded-full bg-white/[0.04] blur-xl transition-colors duration-300 group-hover:bg-accent/25"
                        aria-hidden="true"
                    />
                    <p
                        class="relative mb-0 flex items-baseline justify-center gap-0.5 font-heading text-[30px] font-extrabold leading-none text-white"
                    >
                        {{ stat.value }}<span class="text-[20px]" :class="stat.dot">.</span>
                    </p>
                    <p
                        class="relative mb-0 mt-1.5 font-nav text-[9.5px] font-semibold uppercase tracking-[0.22em] text-white/40"
                    >
                        {{ stat.label }}
                    </p>
                    <span class="relative mt-2 flex items-end justify-center gap-[3px]" aria-hidden="true">
                        <span class="h-1 w-[3px] rounded-full bg-current opacity-40" :class="stat.dot" />
                        <span class="h-2 w-[3px] rounded-full bg-current opacity-60" :class="stat.dot" />
                        <span class="h-1.5 w-[3px] rounded-full bg-current opacity-80" :class="stat.dot" />
                        <span class="h-2.5 w-[3px] rounded-full bg-current" :class="stat.dot" />
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>
