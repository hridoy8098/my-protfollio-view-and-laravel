<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = withDefaults(
    defineProps<{
        title: string;
        current: string;
        eyebrow?: string;
        icon?: string;
        meta?: string[];
        code?: string;
        watermark?: string;
        /**
         * Tag used for the hero display title. Article pages pass "p" so the
         * article headline stays the page's only <h1>.
         */
        titleAs?: 'h1' | 'h2' | 'p';
    }>(),
    { eyebrow: 'Portfolio', icon: 'bi-stars', meta: () => [], code: '00', watermark: '', titleAs: 'h1' },
);

const META_DOTS = [
    'bg-accent',
    'bg-emerald-400',
    'bg-violet-400',
    'bg-sky-400',
    'bg-amber-400',
] as const;

function dotFor(index: number): string {
    return META_DOTS[index % META_DOTS.length]!;
}

const ghostText = computed(() => props.watermark || props.title.trim().split(/\s+/)[0] || props.title);

const titleParts = computed(() => {
    const words = props.title.trim().split(/\s+/);
    return {
        head: words[0] ?? props.title,
        tail: words.slice(1).join(' '),
    };
});
</script>

<template>
    <section class="page-hero page-hero-bg relative isolate overflow-hidden border-b border-white/[0.06]">
        <!-- Starfield + grid -->
        <div class="hero-stars pointer-events-none absolute inset-0 opacity-70" aria-hidden="true" />
        <div class="page-grid pointer-events-none absolute inset-0 opacity-80" aria-hidden="true" />

        <!-- Aurora blobs -->
        <div
            class="page-aurora pointer-events-none absolute -right-44 -top-48 h-[580px] w-[580px] rounded-full opacity-50 blur-[100px]"
            aria-hidden="true"
        />
        <div
            class="glow-drift pointer-events-none absolute -left-32 top-1/3 h-[380px] w-[380px] rounded-full bg-violet-500/15 blur-[120px]"
            aria-hidden="true"
        />
        <div
            class="glow-drift-slow pointer-events-none absolute -bottom-36 left-1/3 h-[360px] w-[360px] rounded-full bg-emerald-500/10 blur-[120px]"
            aria-hidden="true"
        />

        <!-- Receding perspective floor -->
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-[240px] overflow-hidden" aria-hidden="true">
            <div class="grid-floor absolute inset-x-[-25%] bottom-[-40px] top-0" />
        </div>

        <!-- Scanline texture -->
        <div class="page-scan pointer-events-none absolute inset-0 opacity-70" aria-hidden="true" />

        <!-- Giant outlined ghost word -->
        <span
            class="ghost-stroke pointer-events-none absolute -bottom-4 left-1/2 -translate-x-1/2 select-none whitespace-nowrap font-heading text-[120px] font-extrabold uppercase leading-none tracking-[-0.04em] opacity-50 sm:text-[190px] lg:left-auto lg:right-[-24px] lg:translate-x-0 lg:text-[230px]"
            aria-hidden="true"
        >
            {{ ghostText }}
        </span>

        <!-- Horizon hairlines -->
        <div
            class="pointer-events-none absolute inset-x-0 top-0 h-px bg-linear-to-r from-transparent via-accent/50 to-transparent"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute inset-x-0 bottom-0 h-px bg-linear-to-r from-transparent via-accent/70 to-transparent"
            aria-hidden="true"
        />

        <div
            class="relative z-10 mx-auto grid max-w-[1200px] items-center gap-12 px-[15px] pb-16 pt-20 sm:px-6 sm:pb-20 sm:pt-20 lg:min-h-[560px] lg:grid-cols-[minmax(0,1.12fr)_minmax(0,0.88fr)] lg:gap-10 lg:px-10 lg:pb-24 lg:pt-20"
        >
            <!-- LEFT: copy -->
            <div class="min-w-0 text-center lg:text-left">
                <!-- HUD meta row -->
                <div class="hero-up flex flex-wrap items-center justify-center gap-3 lg:justify-start">
                    <span
                        class="inline-flex items-center gap-2 rounded-md border border-accent/25 bg-[#07111e]/70 px-2.5 py-1 font-nav text-[10px] font-semibold uppercase tracking-[0.24em] text-sky-200/90 backdrop-blur-md"
                    >
                        <span class="text-accent">//</span>
                        Portfolio Node {{ code }}
                    </span>
                    <span
                        class="hidden h-px w-10 bg-linear-to-r from-accent/60 to-transparent sm:block"
                        aria-hidden="true"
                    />
                    <span
                        class="inline-flex items-center gap-2 font-nav text-[10px] font-semibold uppercase tracking-[0.22em] text-white/40"
                    >
                        <span class="relative flex h-1.5 w-1.5" aria-hidden="true">
                            <span
                                class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60"
                            />
                            <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-emerald-400" />
                        </span>
                        System online
                    </span>
                </div>

                <!-- Display title -->
                <component
                    :is="titleAs"
                    class="hero-up mt-6 font-heading text-[44px] font-extrabold uppercase leading-[0.95] tracking-[-0.03em] sm:text-[64px] lg:text-[72px] xl:text-[84px]"
                    style="animation-delay: 90ms"
                >
                    <span class="shimmer-text block">{{ titleParts.head }}</span>
                    <span
                        v-if="titleParts.tail"
                        class="ghost-stroke-strong mt-1 block drop-shadow-[0_0_24px_rgba(20,157,221,0.2)]"
                    >
                        {{ titleParts.tail }}
                    </span>
                </component>

                <!-- Eyebrow + breadcrumb -->
                <div
                    class="hero-up mt-5 flex flex-wrap items-center justify-center gap-2.5 lg:justify-start"
                    style="animation-delay: 180ms"
                >
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.04] px-3.5 py-1.5 font-nav text-[11px] font-semibold uppercase tracking-[0.2em] text-white/70 backdrop-blur-md"
                    >
                        <i :class="`bi ${icon} text-[13px] text-accent`" aria-hidden="true" />
                        {{ eyebrow }}
                    </span>
                    <nav aria-label="Breadcrumb">
                        <ol
                            class="m-0 inline-flex list-none items-center gap-1.5 rounded-full border border-white/10 bg-white/[0.04] p-1 pl-3.5 pr-1 font-nav text-[11.5px] backdrop-blur-md"
                        >
                            <li class="flex items-center gap-1.5">
                                <Link
                                    href="/"
                                    class="inline-flex items-center gap-1 text-white/55 no-underline transition-colors duration-300 hover:text-accent"
                                >
                                    <i class="bi bi-house-door text-[11px]" aria-hidden="true" />
                                    Home
                                </Link>
                                <i class="bi bi-chevron-right text-[9px] text-white/25" aria-hidden="true" />
                            </li>
                            <li
                                class="max-w-[220px] truncate rounded-full bg-accent/20 px-3 py-1 font-semibold text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.08)]"
                                aria-current="page"
                            >
                                {{ current }}
                            </li>
                        </ol>
                    </nav>
                </div>

                <!-- Meta chips -->
                <ul
                    v-if="meta.length"
                    class="hero-up m-0 mt-5 flex list-none flex-wrap items-center justify-center gap-2 p-0 lg:justify-start"
                    style="animation-delay: 260ms"
                >
                    <li
                        v-for="(item, index) in meta"
                        :key="`${index}-${item}`"
                        class="inline-flex max-w-full items-center gap-2 rounded-full border border-white/[0.08] bg-[#07111e]/55 px-3.5 py-1.5 font-nav text-[11.5px] font-medium text-white/70 backdrop-blur-md transition-colors duration-300 hover:border-white/20 hover:text-white"
                    >
                        <span
                            class="h-1.5 w-1.5 shrink-0 rounded-full shadow-[0_0_10px_currentColor]"
                            :class="dotFor(index)"
                            aria-hidden="true"
                        />
                        <span class="truncate">{{ item }}</span>
                    </li>
                </ul>

                <!-- Actions -->
                <div
                    class="hero-up mt-7 flex flex-wrap items-center justify-center gap-3 lg:justify-start"
                    style="animation-delay: 340ms"
                >
                    <Link
                        href="/contact"
                        class="shine group inline-flex items-center gap-2.5 rounded-full bg-linear-to-r from-accent to-sky-400 px-6 py-3 font-nav text-[13px] font-semibold text-white no-underline shadow-[0_14px_34px_-10px_rgba(20,157,221,0.9)] transition-all duration-300 hover:-translate-y-0.5 hover:text-white"
                    >
                        <i class="bi bi-send" aria-hidden="true" />
                        Let's work together
                        <i
                            class="bi bi-arrow-right text-[12px] transition-transform duration-300 group-hover:translate-x-1"
                            aria-hidden="true"
                        />
                    </Link>
                    <Link
                        href="/featured-projects"
                        class="group inline-flex items-center gap-2.5 rounded-full border border-white/15 bg-white/[0.05] px-6 py-3 font-nav text-[13px] font-semibold text-white/85 no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-accent/45 hover:bg-accent/10 hover:text-white"
                    >
                        <i class="bi bi-grid-3x3-gap text-accent" aria-hidden="true" />
                        Explore projects
                    </Link>
                </div>

                <!-- HUD baseline -->
                <div
                    class="hero-up mt-9 flex items-center gap-3"
                    style="animation-delay: 420ms"
                    aria-hidden="true"
                >
                    <span
                        class="h-1 w-1 shrink-0 rounded-full bg-accent shadow-[0_0_10px_rgba(20,157,221,0.9)]"
                    />
                    <span class="h-px flex-1 bg-linear-to-r from-accent/50 via-white/10 to-transparent" />
                    <span
                        class="shrink-0 font-nav text-[9.5px] font-semibold uppercase tracking-[0.3em] text-white/30"
                    >
                        Explore // Build // Deploy
                    </span>
                </div>
            </div>

            <!-- RIGHT: holographic reactor -->
            <div
                class="hero-up relative mx-auto flex w-full max-w-[420px] items-center justify-center"
                style="animation-delay: 220ms"
            >
                <div
                    class="page-reactor relative aspect-square w-[270px] sm:w-[330px] lg:w-[360px] xl:w-[390px]"
                    aria-hidden="true"
                >
                    <!-- Halo -->
                    <div
                        class="pointer-events-none absolute inset-[6%] rounded-full bg-[radial-gradient(circle_at_50%_50%,rgba(20,157,221,0.28)_0%,rgba(20,157,221,0.08)_42%,transparent_70%)] blur-2xl"
                    />

                    <!-- Rings -->
                    <div class="reactor-ticks absolute inset-0 rounded-full opacity-70" />
                    <div class="orbit-ring absolute inset-[4%] rounded-full border border-dashed border-accent/25" />
                    <div class="reactor-arc absolute inset-[9%] rounded-full" />
                    <div class="orbit-ring-reverse absolute inset-[22%] rounded-full border border-white/[0.08]" />
                    <div class="reactor-arc-violet absolute inset-[30%] rounded-full" />
                    <div
                        class="absolute inset-[36%] rounded-full border border-accent/20 bg-[#07111e]/40 backdrop-blur-sm"
                    />
                    <div class="reactor-core-pulse absolute inset-[38%] rounded-full bg-accent/20 blur-xl" />

                    <!-- Orbit nodes -->
                    <span
                        class="absolute left-[7%] top-[26%] h-2 w-2 rounded-full bg-accent shadow-[0_0_16px_rgba(20,157,221,1)]"
                    />
                    <span
                        class="absolute right-[12%] top-[14%] h-1.5 w-1.5 rounded-full bg-violet-300 shadow-[0_0_12px_rgba(196,181,253,0.9)]"
                    />
                    <span
                        class="absolute bottom-[16%] right-[10%] h-2 w-2 rounded-full bg-emerald-300 shadow-[0_0_14px_rgba(110,231,183,0.9)]"
                    />
                    <span class="absolute bottom-[8%] left-[32%] h-1.5 w-1.5 rounded-full bg-sky-300/80" />

                    <!-- Core tile -->
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div
                            class="page-reactor-core relative flex h-[104px] w-[104px] items-center justify-center rounded-[30px] border border-white/15 bg-linear-to-br from-[#10263f]/95 via-[#081524]/95 to-[#0b1a33]/95 text-[44px] text-sky-200 shadow-[0_0_70px_-8px_rgba(20,157,221,0.9),inset_0_1px_0_rgba(255,255,255,0.14)] backdrop-blur-xl sm:h-[118px] sm:w-[118px] sm:text-[50px]"
                        >
                            <span
                                class="pointer-events-none absolute inset-0 rounded-[30px] bg-linear-to-br from-accent/25 via-transparent to-violet-500/25"
                            />
                            <span
                                class="holo-brackets pointer-events-none absolute -inset-2.5 rounded-[26px] text-sky-300/70"
                            />
                            <i
                                :class="`bi ${icon}`"
                                class="relative drop-shadow-[0_0_18px_rgba(20,157,221,0.85)]"
                            />
                            <span
                                class="reactor-scan pointer-events-none absolute inset-x-3 h-px bg-linear-to-r from-transparent via-sky-200 to-transparent"
                            />
                        </div>
                    </div>

                    <!-- Floating chips -->
                    <div
                        class="chip-float absolute -left-6 top-[16%] hidden sm:block lg:-left-12"
                        style="animation-duration: 6.4s"
                    >
                        <div
                            class="flex items-center gap-2 rounded-2xl border border-white/10 bg-[#081524]/85 px-3 py-2 shadow-[0_18px_40px_-16px_rgba(0,0,0,0.9)] backdrop-blur-md"
                        >
                            <span
                                class="flex h-7 w-7 items-center justify-center rounded-lg bg-accent/15 text-[13px] text-accent"
                            >
                                <i class="bi bi-code-slash" />
                            </span>
                            <span class="font-nav text-[11px] font-semibold text-white/85">Full-Stack</span>
                        </div>
                    </div>
                    <div
                        class="chip-float absolute -right-4 top-[34%] hidden sm:block lg:-right-8"
                        style="animation-duration: 7.2s; animation-delay: -2s"
                    >
                        <div
                            class="flex items-center gap-2 rounded-2xl border border-white/10 bg-[#081524]/85 px-3 py-2 shadow-[0_18px_40px_-16px_rgba(0,0,0,0.9)] backdrop-blur-md"
                        >
                            <span
                                class="flex h-7 w-7 items-center justify-center rounded-lg bg-violet-400/15 text-[13px] text-violet-300"
                            >
                                <i class="bi bi-cpu-fill" />
                            </span>
                            <span class="font-nav text-[11px] font-semibold text-white/85">AI / ML</span>
                        </div>
                    </div>
                    <div
                        class="chip-float absolute bottom-[10%] left-[2%] hidden sm:block"
                        style="animation-duration: 5.8s; animation-delay: -3.2s"
                    >
                        <div
                            class="flex items-center gap-2 rounded-2xl border border-white/10 bg-[#081524]/85 px-3 py-2 shadow-[0_18px_40px_-16px_rgba(0,0,0,0.9)] backdrop-blur-md"
                        >
                            <span
                                class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-400/15 text-[13px] text-emerald-300"
                            >
                                <i class="bi bi-lightning-charge-fill" />
                            </span>
                            <span class="font-nav text-[11px] font-semibold text-white/85">Automation</span>
                        </div>
                    </div>

                    <!-- Node badge -->
                    <div
                        class="absolute -top-1 right-[4%] rounded-xl border border-accent/25 bg-[#07111e]/85 px-2.5 py-1 text-center backdrop-blur-md"
                    >
                        <span class="block font-heading text-[15px] font-extrabold leading-none text-white">
                            {{ code }}
                        </span>
                        <span
                            class="mt-0.5 block font-nav text-[8px] font-semibold uppercase tracking-[0.2em] text-white/40"
                        >
                            Node
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
