<script setup lang="ts">
import { computed, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import Reveal from '@/components/ui/Reveal.vue';
import SectionEyebrow from '@/components/ui/SectionEyebrow.vue';
import SectionIntro from '@/components/ui/SectionIntro.vue';
import { useSpotlight } from '@/composables/useSpotlight';
import type { Service } from '@/types/site';

const props = defineProps<{
    services: Service[];
    subtitle: string;
    pageMode?: boolean;
}>();

/* Each card toggles independently so only the clicked one reacts. */
const openIds = ref<Set<number>>(new Set(props.services[0] ? [props.services[0].id] : []));

function isOpen(id: number) {
    return openIds.value.has(id);
}

function toggle(id: number) {
    const next = new Set(openIds.value);
    if (next.has(id)) next.delete(id);
    else next.add(id);
    openIds.value = next;
}

const totalPoints = computed(() =>
    props.services.reduce((sum, service) => sum + service.points.length, 0),
);

const { onMove, onLeave, spotStyle } = useSpotlight();

const stats = computed(() => [
    {
        label: 'Services',
        value: props.services.length,
        dot: 'text-accent',
        bar: 'from-accent/80 via-sky-400/40 to-transparent',
    },
    {
        label: 'Includes',
        value: totalPoints.value,
        dot: 'text-violet-300',
        bar: 'from-violet-400/80 via-fuchsia-300/40 to-transparent',
    },
]);

/* Per-service accent palette */
const ACCENTS = [
    {
        icon: 'bg-accent/15 text-accent',
        bar: 'from-accent via-sky-400 to-cyan-200',
        check: 'text-accent',
        border: 'rgba(20,157,221,0.7)',
        orb: 'bg-accent/25',
        openBg: 'from-accent/[0.10]',
        iconGlow: 'shadow-[0_0_28px_-6px_rgba(20,157,221,0.9)]',
    },
    {
        icon: 'bg-violet-400/15 text-violet-300',
        bar: 'from-violet-400 via-fuchsia-300 to-pink-300',
        check: 'text-violet-300',
        border: 'rgba(167,139,250,0.7)',
        orb: 'bg-violet-400/25',
        openBg: 'from-violet-400/[0.10]',
        iconGlow: 'shadow-[0_0_28px_-6px_rgba(167,139,250,0.85)]',
    },
    {
        icon: 'bg-emerald-400/15 text-emerald-300',
        bar: 'from-emerald-400 via-teal-300 to-sky-300',
        check: 'text-emerald-300',
        border: 'rgba(16,185,129,0.65)',
        orb: 'bg-emerald-400/25',
        openBg: 'from-emerald-400/[0.10]',
        iconGlow: 'shadow-[0_0_28px_-6px_rgba(16,185,129,0.85)]',
    },
    {
        icon: 'bg-amber-400/15 text-amber-300',
        bar: 'from-amber-400 via-orange-300 to-rose-300',
        check: 'text-amber-300',
        border: 'rgba(251,191,36,0.65)',
        orb: 'bg-amber-400/25',
        openBg: 'from-amber-400/[0.10]',
        iconGlow: 'shadow-[0_0_28px_-6px_rgba(251,191,36,0.8)]',
    },
    {
        icon: 'bg-sky-400/15 text-sky-300',
        bar: 'from-sky-400 via-cyan-300 to-teal-300',
        check: 'text-sky-300',
        border: 'rgba(56,189,248,0.65)',
        orb: 'bg-sky-400/25',
        openBg: 'from-sky-400/[0.10]',
        iconGlow: 'shadow-[0_0_28px_-6px_rgba(56,189,248,0.85)]',
    },
    {
        icon: 'bg-rose-400/15 text-rose-300',
        bar: 'from-rose-400 via-pink-300 to-orange-300',
        check: 'text-rose-300',
        border: 'rgba(251,113,133,0.65)',
        orb: 'bg-rose-400/25',
        openBg: 'from-rose-400/[0.10]',
        iconGlow: 'shadow-[0_0_28px_-6px_rgba(251,113,133,0.8)]',
    },
] as const;

function accentFor(index: number) {
    return ACCENTS[index % ACCENTS.length]!;
}

/* Split into two independent columns (odd / even) so expanding one card
   never resizes or shifts the card beside it. */
const columns = computed(() => {
    const left: Array<{ service: Service; index: number }> = [];
    const right: Array<{ service: Service; index: number }> = [];
    props.services.forEach((service, index) => {
        (index % 2 === 0 ? left : right).push({ service, index });
    });
    return [left, right] as const;
});
</script>

<template>
    <section
        id="services"
        class="services-modern relative overflow-hidden"
        :class="pageMode ? 'py-14 lg:py-20' : 'py-16 lg:py-24'"
    >
        <!-- Top hairline glow -->
        <span
            class="pointer-events-none absolute inset-x-0 top-0 mx-auto h-px w-2/3 bg-linear-to-r from-transparent via-accent/45 to-transparent"
            aria-hidden="true"
        />

        <!-- Ambient background -->
        <div class="services-bg pointer-events-none absolute inset-0" aria-hidden="true" />
        <div
            class="glow-drift pointer-events-none absolute -left-28 top-8 h-[400px] w-[400px] rounded-full bg-accent/14 blur-[130px]"
            aria-hidden="true"
        />
        <div
            class="glow-drift-slow pointer-events-none absolute -right-28 bottom-8 h-[380px] w-[380px] rounded-full bg-violet-500/10 blur-[130px]"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute left-1/2 top-1/2 h-[300px] w-[300px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-emerald-500/[0.06] blur-[130px]"
            aria-hidden="true"
        />
        <div class="about-grid pointer-events-none absolute inset-0" aria-hidden="true" />

        <template v-if="pageMode">
            <div
                class="page-aurora pointer-events-none absolute -left-40 top-1/4 h-[520px] w-[520px] rounded-full opacity-25 blur-[110px]"
                aria-hidden="true"
            />
            <div class="page-scan pointer-events-none absolute inset-0" aria-hidden="true" />
            <span
                class="pointer-events-none absolute -right-2 top-16 hidden select-none font-heading text-[180px] font-extrabold uppercase leading-none text-white/[0.022] lg:block"
                aria-hidden="true"
            >
                Services
            </span>
        </template>

        <div class="relative z-10 mx-auto max-w-[1200px] px-[15px] sm:px-6 lg:px-10">
            <!-- Header -->
            <Reveal>
                <SectionIntro
                    v-if="pageMode"
                    icon="bi-stars"
                    eyebrow="What I offer"
                    code="06"
                    tagline="Services built around outcomes"
                    :subtitle="subtitle"
                    :stats="stats"
                    class="mb-9 lg:mb-11"
                />
                <div v-else class="mb-9 lg:mb-11">
                    <SectionEyebrow icon="bi-stars">What I offer</SectionEyebrow>

                    <div class="mt-4 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <h2
                                class="services-heading relative mb-0 font-heading text-[34px] font-extrabold uppercase leading-none tracking-[-0.01em] sm:text-[44px] lg:text-[52px]"
                            >
                                Services
                            </h2>
                            <p class="mt-4 max-w-[620px] text-[14.5px] leading-relaxed text-white/55 sm:text-[15.5px]">
                                {{ subtitle }}
                            </p>
                        </div>

                        <!-- Stats -->
                        <div class="flex shrink-0 flex-wrap items-center gap-3 lg:pb-1">
                            <div
                                v-for="stat in stats"
                                :key="stat.label"
                                class="group relative min-w-[92px] overflow-hidden rounded-2xl border border-white/[0.08] bg-white/[0.035] px-4 py-3 text-center backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-white/20 hover:bg-white/[0.06] sm:px-5"
                            >
                                <span
                                    class="absolute inset-x-0 top-0 h-[2px] bg-linear-to-r"
                                    :class="stat.bar"
                                    aria-hidden="true"
                                />
                                <p
                                    class="mb-0 font-heading text-[28px] font-extrabold leading-none text-white"
                                >
                                    {{ stat.value }}<span :class="stat.dot">.</span>
                                </p>
                                <p
                                    class="mb-0 mt-1.5 font-nav text-[10px] font-medium uppercase tracking-[0.2em] text-white/40"
                                >
                                    {{ stat.label }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </Reveal>

            <!-- Delivery pipeline (page mode only) -->
            <Reveal v-if="pageMode" :delay="40">
                <div class="mb-8">
                    <div class="mb-3 flex items-center gap-2.5">
                        <span class="h-px w-6 bg-linear-to-r from-accent to-transparent" aria-hidden="true" />
                        <span class="font-nav text-[10px] font-bold uppercase tracking-[0.28em] text-white/40">
                            Delivery pipeline
                        </span>
                    </div>
                    <div class="relative grid grid-cols-2 gap-3 sm:grid-cols-4">
                        <span
                            class="pointer-events-none absolute left-[12%] right-[12%] top-[26px] hidden h-px bg-linear-to-r from-accent/40 via-violet-400/40 to-emerald-400/40 sm:block"
                            aria-hidden="true"
                        />
                        <div
                            v-for="(step, stepIndex) in ['Brief', 'Blueprint', 'Build', 'Ship']"
                            :key="step"
                            class="holo-border relative flex items-center gap-3 rounded-2xl border border-white/[0.08] bg-[#07111e]/60 px-3.5 py-2.5 backdrop-blur-md"
                        >
                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border text-[13px] font-bold"
                                :class="[
                                    ['border-accent/30 bg-accent/12 text-accent', 'border-violet-400/30 bg-violet-400/12 text-violet-300', 'border-emerald-400/30 bg-emerald-400/12 text-emerald-300', 'border-amber-400/30 bg-amber-400/12 text-amber-300'][stepIndex],
                                ]"
                            >
                                0{{ stepIndex + 1 }}
                            </span>
                            <span class="min-w-0">
                                <span class="block truncate font-nav text-[13px] font-semibold text-white/85">{{ step }}</span>
                                <span class="block font-nav text-[9.5px] uppercase tracking-[0.18em] text-white/35">
                                    {{ ['discovery', 'scope & plan', 'develop', 'launch'][stepIndex] }}
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
            </Reveal>

            <!-- Service list — two independent columns -->
            <div class="flex flex-col gap-5 lg:flex-row lg:gap-6">
                <div
                    v-for="(column, colIndex) in columns"
                    :key="colIndex"
                    class="contents lg:flex lg:flex-1 lg:flex-col lg:gap-6"
                >
                    <Reveal
                        v-for="entry in column"
                        :key="entry.service.id"
                        :delay="(entry.index % 2) * 90"
                        :style="{ order: entry.index + 1 }"
                    >
                        <article
                            class="service-card group relative w-full overflow-hidden rounded-[28px] border bg-[#0a1524]/55 backdrop-blur-xl transition-all duration-500 hover:-translate-y-1.5"
                            :class="
                                isOpen(entry.service.id)
                                    ? 'is-open border-white/20 shadow-[0_28px_70px_-22px_rgba(0,0,0,0.9)]'
                                    : 'border-white/[0.08] hover:border-white/20'
                            "
                            @pointermove="onMove($event, `service-${entry.service.id}`)"
                            @pointerleave="onLeave(`service-${entry.service.id}`)"
                        >
                            <!-- Open tint wash -->
                            <span
                                class="pointer-events-none absolute inset-0 bg-linear-to-b to-transparent transition-opacity duration-500"
                                :class="[
                                    accentFor(entry.index).openBg,
                                    isOpen(entry.service.id) ? 'opacity-100' : 'opacity-0',
                                ]"
                                aria-hidden="true"
                            />

                            <!-- Top accent line -->
                            <span
                                class="absolute left-6 top-0 z-10 h-[3px] rounded-full bg-linear-to-r transition-all duration-500"
                                :class="[
                                    accentFor(entry.index).bar,
                                    isOpen(entry.service.id) ? 'w-24 opacity-100' : 'w-14 opacity-70',
                                ]"
                                aria-hidden="true"
                            />

                            <!-- Holo corner brackets (page mode) -->
                            <span
                                v-if="pageMode"
                                class="holo-brackets pointer-events-none absolute inset-0 z-10 rounded-[28px] text-white/20"
                                aria-hidden="true"
                            />

                            <!-- Ghost number -->
                            <span
                                class="pointer-events-none absolute -right-3 -top-5 select-none font-heading text-[84px] font-extrabold leading-none transition-all duration-500"
                                :class="
                                    isOpen(entry.service.id)
                                        ? 'text-white/[0.06]'
                                        : 'text-white/[0.03] group-hover:text-white/[0.06]'
                                "
                                aria-hidden="true"
                            >
                                0{{ entry.index + 1 }}
                            </span>

                            <!-- Accent glow orb -->
                            <span
                                class="pointer-events-none absolute -right-14 -top-14 h-44 w-44 rounded-full blur-[60px] transition-opacity duration-500 group-hover:opacity-100"
                                :class="[
                                    accentFor(entry.index).orb,
                                    isOpen(entry.service.id) ? 'opacity-100' : 'opacity-0',
                                ]"
                                aria-hidden="true"
                            />

                            <!-- Spotlight -->
                            <span
                                class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 group-hover:opacity-100"
                                :style="spotStyle(`service-${entry.service.id}`)"
                                aria-hidden="true"
                            />

                            <!-- Animated conic border (visible when open) -->
                            <span
                                class="service-border pointer-events-none absolute inset-0 z-10 rounded-[28px] transition-opacity duration-500"
                                :class="isOpen(entry.service.id) ? 'opacity-100' : 'opacity-0'"
                                :style="{
                                    background: `conic-gradient(from var(--angle), ${accentFor(entry.index).border}, transparent 30%, transparent 70%, ${accentFor(entry.index).border})`,
                                    padding: '1px',
                                    mask: 'linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0)',
                                    maskComposite: 'exclude',
                                    WebkitMask: 'linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0)',
                                    WebkitMaskComposite: 'xor',
                                }"
                                aria-hidden="true"
                            />

                            <!-- Header button -->
                            <button
                                type="button"
                                class="relative flex w-full cursor-pointer items-center gap-4 p-6 text-left sm:p-7"
                                :aria-expanded="isOpen(entry.service.id)"
                                :aria-controls="`service-panel-${entry.service.id}`"
                                @click="toggle(entry.service.id)"
                            >
                                <span
                                    class="flex h-[56px] w-[56px] shrink-0 items-center justify-center rounded-2xl border border-white/10 text-[26px] transition-all duration-500 group-hover:scale-110"
                                    :class="[
                                        accentFor(entry.index).icon,
                                        isOpen(entry.service.id) ? accentFor(entry.index).iconGlow : '',
                                    ]"
                                >
                                    <i :class="`bi ${entry.service.icon}`" />
                                </span>

                                <span class="min-w-0 flex-1">
                                    <span
                                        class="mb-0 block font-heading text-[19px] font-bold leading-snug text-white transition-colors duration-300 sm:text-[21px]"
                                    >
                                        {{ entry.service.title }}
                                    </span>
                                    <span class="mb-0 mt-1 flex flex-wrap items-center gap-2 font-nav text-[11.5px] uppercase tracking-[0.14em] text-white/35">
                                        <span
                                            v-if="pageMode"
                                            class="rounded-md border border-white/[0.09] bg-white/[0.04] px-1.5 py-0.5 text-[9.5px] font-semibold tracking-[0.18em] text-sky-200/70"
                                        >
                                            MOD-0{{ entry.index + 1 }}
                                        </span>
                                        {{ entry.service.points.length }} key areas
                                    </span>
                                </span>

                                <!-- Toggle icon -->
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border transition-all duration-300"
                                    :class="
                                        isOpen(entry.service.id)
                                            ? 'rotate-180 border-transparent bg-linear-to-r from-accent to-sky-400 text-white shadow-[0_10px_24px_-10px_rgba(20,157,221,0.9)]'
                                            : 'border-white/10 bg-white/[0.04] text-white/60 group-hover:border-white/25 group-hover:text-white'
                                    "
                                    aria-hidden="true"
                                >
                                    <i class="bi bi-chevron-down text-[13px]" />
                                </span>
                            </button>

                            <!-- Panel -->
                            <div
                                :id="`service-panel-${entry.service.id}`"
                                class="relative grid transition-all duration-500 ease-out"
                                :class="
                                    isOpen(entry.service.id)
                                        ? 'grid-rows-[1fr] opacity-100'
                                        : 'grid-rows-[0fr] opacity-0'
                                "
                            >
                                <div class="overflow-hidden">
                                    <div class="px-6 pb-6 sm:px-7 sm:pb-7">
                                        <div
                                            class="relative my-5 h-px w-full bg-white/[0.07]"
                                            aria-hidden="true"
                                        >
                                            <span
                                                class="absolute left-0 top-1/2 h-[2px] w-16 -translate-y-1/2 rounded-full bg-linear-to-r"
                                                :class="accentFor(entry.index).bar"
                                            />
                                        </div>

                                        <p class="mb-0 text-[13.5px] leading-relaxed text-white/60">
                                            {{ entry.service.description }}
                                        </p>

                                        <ul class="m-0 mt-5 grid list-none gap-2.5 p-0">
                                            <li
                                                v-for="point in entry.service.points"
                                                :key="point"
                                                class="group/point flex items-center gap-2.5 rounded-xl border border-white/[0.06] bg-white/[0.03] px-3.5 py-2.5 text-[12.5px] leading-snug text-white/70 transition-all duration-300 hover:-translate-y-0.5 hover:border-white/15 hover:bg-white/[0.06] hover:text-white/90"
                                            >
                                                <i
                                                    class="bi bi-check2-circle shrink-0 text-[14px] transition-transform duration-300 group-hover/point:scale-110"
                                                    :class="accentFor(entry.index).check"
                                                />
                                                <span>{{ point }}</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </Reveal>
                </div>
            </div>

            <!-- Bottom CTA bar -->
            <Reveal :delay="120">
                <div
                    class="mt-10 flex flex-col items-start justify-between gap-4 rounded-[24px] border border-white/[0.08] bg-linear-to-r from-accent/[0.09] via-white/[0.03] to-violet-400/[0.08] px-5 py-4 backdrop-blur-xl sm:flex-row sm:items-center sm:px-6"
                    :class="pageMode ? 'holo-brackets relative overflow-hidden text-emerald-300/45' : ''"
                >
                    <span
                        v-if="pageMode"
                        class="pointer-events-none absolute -right-14 -top-14 h-36 w-36 rounded-full bg-emerald-400/15 blur-[60px]"
                        aria-hidden="true"
                    />
                    <p class="mb-0 flex items-center gap-3 font-nav text-[13px] text-white/60">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-accent/25 bg-accent/10 text-[15px] text-accent"
                        >
                            <i class="bi bi-chat-square-dots" />
                        </span>
                        <span>
                            Not sure which one you need?
                            <span class="font-semibold text-white/85">Let's talk it through</span>
                        </span>
                    </p>
                    <component
                        :is="pageMode ? Link : 'a'"
                        :href="pageMode ? '/contact' : '#contact'"
                        class="shine group inline-flex items-center gap-2 rounded-full bg-linear-to-r from-accent to-sky-400 px-5 py-2.5 font-nav text-[13px] font-semibold text-white no-underline shadow-[0_12px_28px_-10px_rgba(20,157,221,0.85)] transition-all duration-300 hover:-translate-y-0.5 hover:text-white"
                    >
                        Get a quote
                        <i class="bi bi-arrow-right text-[12px] transition-transform duration-300 group-hover:translate-x-1" />
                    </component>
                </div>
            </Reveal>
        </div>
    </section>
</template>

<style scoped>
/* Services section background */
.services-modern {
  background:
    radial-gradient(50% 42% at 10% 12%, rgba(20, 157, 221, 0.1) 0%, transparent 60%),
    radial-gradient(48% 42% at 90% 80%, rgba(167, 139, 250, 0.09) 0%, transparent 62%),
    linear-gradient(180deg, #040b14 0%, #07121f 40%, #02060d 100%);
}

.services-bg {
  background-image:
    linear-gradient(to right, rgba(255, 255, 255, 0.022) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(255, 255, 255, 0.022) 1px, transparent 1px);
  background-size: 58px 58px;
  -webkit-mask-image: radial-gradient(ellipse 78% 62% at 50% 42%, #000 26%, transparent 82%);
  mask-image: radial-gradient(ellipse 78% 62% at 50% 42%, #000 26%, transparent 82%);
}

/* Gradient heading */
.services-heading {
  background: linear-gradient(100deg, #ffffff 20%, #7dd3fc 55%, #ffffff 80%);
  background-size: 220% 100%;
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
  animation: services-shimmer 7s ease-in-out infinite;
}

/* Animated conic border on the open card */
@property --angle {
  syntax: '<angle>';
  initial-value: 0deg;
  inherits: false;
}

.service-card.is-open .service-border {
  animation: services-angle 4.5s linear infinite;
}

@keyframes services-shimmer {
  0%,
  100% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
}

@keyframes services-angle {
  to {
    --angle: 360deg;
  }
}

@media (prefers-reduced-motion: reduce) {
  .services-heading,
  .service-card.is-open .service-border {
    animation: none;
  }

  .service-card,
  .group\/point {
    transition: none;
  }
}
</style>
