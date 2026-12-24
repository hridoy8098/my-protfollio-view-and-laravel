<script setup lang="ts">
import { computed, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import SectionEyebrow from '@/components/ui/SectionEyebrow.vue';
import SectionIntro from '@/components/ui/SectionIntro.vue';
import { getSkillIcon } from '@/lib/skillIcons';
import type { SkillCategory } from '@/types/site';

const props = defineProps<{
    categories: SkillCategory[];
    subtitle: string;
    pageMode?: boolean;
}>();

/* Per-category accent palette (cyan → emerald → violet → amber) */
const ACCENTS = [
    {
        icon: 'bg-accent/15 text-accent',
        chipText: 'group-hover/skill:text-accent',
        glow: 'group-hover:shadow-[0_24px_60px_-18px_rgba(20,157,221,0.55)]',
        border: 'rgba(20,157,221,0.55)',
        bar: 'from-accent via-sky-400 to-cyan-200',
        text: 'text-accent',
        soft: 'bg-accent/10 text-accent',
        orb: 'bg-accent/25',
    },
    {
        icon: 'bg-emerald-400/15 text-emerald-300',
        chipText: 'group-hover/skill:text-emerald-300',
        glow: 'group-hover:shadow-[0_24px_60px_-18px_rgba(16,185,129,0.5)]',
        border: 'rgba(16,185,129,0.5)',
        bar: 'from-emerald-400 via-teal-300 to-sky-300',
        text: 'text-emerald-300',
        soft: 'bg-emerald-400/10 text-emerald-300',
        orb: 'bg-emerald-400/25',
    },
    {
        icon: 'bg-violet-400/15 text-violet-300',
        chipText: 'group-hover/skill:text-violet-300',
        glow: 'group-hover:shadow-[0_24px_60px_-18px_rgba(167,139,250,0.5)]',
        border: 'rgba(167,139,250,0.5)',
        bar: 'from-violet-400 via-fuchsia-300 to-pink-300',
        text: 'text-violet-300',
        soft: 'bg-violet-400/10 text-violet-300',
        orb: 'bg-violet-400/25',
    },
    {
        icon: 'bg-amber-400/15 text-amber-300',
        chipText: 'group-hover/skill:text-amber-300',
        glow: 'group-hover:shadow-[0_24px_60px_-18px_rgba(251,191,36,0.45)]',
        border: 'rgba(251,191,36,0.45)',
        bar: 'from-amber-400 via-orange-300 to-rose-300',
        text: 'text-amber-300',
        soft: 'bg-amber-400/10 text-amber-300',
        orb: 'bg-amber-400/25',
    },
] as const;

const totalSkills = computed(() =>
    props.categories.reduce((sum, category) => sum + category.skills.length, 0),
);

const stats = computed(() => [
    {
        label: 'Areas',
        value: props.categories.length,
        dot: 'text-accent',
        bar: 'from-accent/80 via-sky-400/40 to-transparent',
    },
    {
        label: 'Techs',
        value: totalSkills.value,
        dot: 'text-emerald-300',
        bar: 'from-emerald-400/80 via-teal-300/40 to-transparent',
    },
]);

/* Flat list for the marquee ticker */
const tickerItems = computed(() =>
    props.categories.flatMap((category, catIndex) =>
        category.skills.map((skill) => ({
            id: skill.id,
            name: skill.name,
            icon: getSkillIcon(skill.name, skill.icon),
            tone: accentFor(catIndex).text,
        })),
    ),
);

/* Bento spans: 1st + 4th wide, 2nd + 3rd narrow */
const SPANS = ['lg:col-span-7', 'lg:col-span-5', 'lg:col-span-5', 'lg:col-span-7'];

function accentFor(index: number) {
    return ACCENTS[index % ACCENTS.length]!;
}

/* ---- Cursor-following spotlight on each card ---- */
const spotlight = ref<Record<number, { x: number; y: number }>>({});

function onCardMove(event: PointerEvent, index: number) {
    const el = event.currentTarget as HTMLElement;
    const rect = el.getBoundingClientRect();
    spotlight.value = {
        ...spotlight.value,
        [index]: { x: event.clientX - rect.left, y: event.clientY - rect.top },
    };
}

function onCardLeave(index: number) {
    const next = { ...spotlight.value };
    delete next[index];
    spotlight.value = next;
}

function spotlightStyle(index: number) {
    const pos = spotlight.value[index];
    if (!pos) return undefined;
    return {
        background: `radial-gradient(320px circle at ${pos.x}px ${pos.y}px, rgba(255,255,255,0.09), transparent 65%)`,
    };
}
</script>

<template>
    <section
        id="skills"
        class="skills-modern relative overflow-hidden"
        :class="pageMode ? 'py-14 lg:py-20' : 'py-16 lg:py-24'"
    >
        <!-- Ambient background -->
        <div class="skills-bg pointer-events-none absolute inset-0" aria-hidden="true" />
        <div
            class="glow-drift pointer-events-none absolute -left-32 -top-24 h-[420px] w-[420px] rounded-full bg-accent/15 blur-[130px]"
            aria-hidden="true"
        />
        <div
            class="glow-drift-slow pointer-events-none absolute -right-32 top-1/4 h-[400px] w-[400px] rounded-full bg-violet-500/12 blur-[130px]"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute -bottom-32 left-1/3 h-[380px] w-[380px] rounded-full bg-emerald-500/10 blur-[130px]"
            aria-hidden="true"
        />
        <div class="about-grid pointer-events-none absolute inset-0" aria-hidden="true" />

        <!-- Soft glow blob accent -->
        <div
            class="pointer-events-none absolute left-1/2 top-[-180px] h-[420px] w-[420px] -translate-x-1/2 rounded-full bg-accent/10 blur-[120px]"
            aria-hidden="true"
        />

        <template v-if="pageMode">
            <div
                class="page-aurora pointer-events-none absolute -right-40 top-1/3 h-[520px] w-[520px] rounded-full opacity-25 blur-[110px]"
                aria-hidden="true"
            />
            <div class="page-scan pointer-events-none absolute inset-0" aria-hidden="true" />
            <span
                class="pointer-events-none absolute -right-2 top-16 hidden select-none font-heading text-[190px] font-extrabold uppercase leading-none text-white/[0.022] lg:block"
                aria-hidden="true"
            >
                Skills
            </span>
        </template>

        <div class="relative z-10 mx-auto max-w-[1200px] px-[15px] sm:px-6 lg:px-10">
            <!-- Header row -->
            <Reveal>
                <SectionIntro
                    v-if="pageMode"
                    icon="bi-layers"
                    eyebrow="Tech stack"
                    code="02"
                    tagline="Tools I build with"
                    :subtitle="subtitle"
                    :stats="stats"
                    class="mb-8 lg:mb-10"
                />
                <div v-else class="mb-8 lg:mb-10">
                    <div class="flex items-center gap-3">
                        <SectionEyebrow icon="bi-layers">What I work with</SectionEyebrow>
                    </div>

                    <div class="mt-4 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <h2
                                class="skills-heading relative mb-0 font-heading text-[34px] font-extrabold uppercase leading-none tracking-[-0.01em] sm:text-[44px] lg:text-[52px]"
                            >
                                Skills
                            </h2>
                            <p class="mt-4 max-w-[620px] text-[14.5px] leading-relaxed text-white/55 sm:text-[15.5px]">
                                {{ subtitle }}
                            </p>
                        </div>

                        <!-- Stats -->
                        <div class="flex shrink-0 items-center gap-3 lg:pb-1">
                            <div
                                class="relative overflow-hidden rounded-2xl border border-white/[0.08] bg-white/[0.035] px-5 py-3 text-center backdrop-blur-md"
                            >
                                <span
                                    class="absolute inset-x-0 top-0 h-[2px] bg-linear-to-r from-accent/80 via-sky-400/40 to-transparent"
                                    aria-hidden="true"
                                />
                                <p class="mb-0 font-heading text-[28px] font-extrabold leading-none text-white">
                                    {{ categories.length }}<span class="text-accent">.</span>
                                </p>
                                <p class="mb-0 mt-1.5 font-nav text-[10px] font-medium uppercase tracking-[0.2em] text-white/40">
                                    Areas
                                </p>
                            </div>
                            <div
                                class="relative overflow-hidden rounded-2xl border border-white/[0.08] bg-white/[0.035] px-5 py-3 text-center backdrop-blur-md"
                            >
                                <span
                                    class="absolute inset-x-0 top-0 h-[2px] bg-linear-to-r from-emerald-400/80 via-teal-300/40 to-transparent"
                                    aria-hidden="true"
                                />
                                <p class="mb-0 font-heading text-[28px] font-extrabold leading-none text-white">
                                    {{ totalSkills }}<span class="text-emerald-300">.</span>
                                </p>
                                <p class="mb-0 mt-1.5 font-nav text-[10px] font-medium uppercase tracking-[0.2em] text-white/40">
                                    Techs
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </Reveal>

            <!-- Marquee ticker (home only — sub-pages use the page-level data stream) -->
            <Reveal v-if="!pageMode" :delay="60">
                <div class="skills-marquee relative mb-10 overflow-hidden border-y border-white/[0.07] py-3.5">
                    <div class="skills-marquee-track flex w-max items-center gap-2.5">
                        <template v-for="pass in 2" :key="pass">
                            <span
                                v-for="item in tickerItems"
                                :key="`${pass}-${item.id}`"
                                class="flex shrink-0 items-center gap-2 rounded-full border border-white/[0.07] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[12px] font-medium text-white/55 backdrop-blur-sm transition-colors duration-300 hover:border-white/15 hover:text-white/90"
                            >
                                <i class="bi text-[13px]" :class="[item.icon, item.tone]" />
                                {{ item.name }}
                            </span>
                        </template>
                    </div>
                    <!-- Edge fades -->
                    <div class="pointer-events-none absolute inset-y-0 left-0 w-20 bg-linear-to-r from-[#040b14] to-transparent" aria-hidden="true" />
                    <div class="pointer-events-none absolute inset-y-0 right-0 w-20 bg-linear-to-l from-[#040b14] to-transparent" aria-hidden="true" />
                </div>
            </Reveal>

            <!-- Bento grid -->
            <div class="grid gap-5 lg:grid-cols-12 lg:gap-6">
                <Reveal
                    v-for="(category, index) in categories"
                    :key="category.id"
                    :delay="(index % 2) * 90"
                    :class="SPANS[index % SPANS.length]"
                >
                    <div
                        class="skill-card group relative flex h-full flex-col overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 p-6 backdrop-blur-xl transition-all duration-500 hover:-translate-y-1.5 hover:border-white/20 sm:p-7"
                        :class="accentFor(index).glow"
                        @pointermove="onCardMove($event, index)"
                        @pointerleave="onCardLeave(index)"
                    >
                        <!-- Gradient border (conic, animated) -->
                        <span
                            class="skill-border pointer-events-none absolute inset-0 rounded-[28px] opacity-0 transition-opacity duration-500 group-hover:opacity-100"
                            :style="{
                                background: `conic-gradient(from var(--angle), ${accentFor(index).border}, transparent 35%, transparent 65%, ${accentFor(index).border})`,
                                padding: '1px',
                                mask: 'linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0)',
                                maskComposite: 'exclude',
                                WebkitMask: 'linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0)',
                                WebkitMaskComposite: 'xor',
                            }"
                            aria-hidden="true"
                        />

                        <!-- Spotlight -->
                        <span
                            class="pointer-events-none absolute inset-0 rounded-[28px] opacity-0 transition-opacity duration-300 group-hover:opacity-100"
                            :style="spotlightStyle(index)"
                            aria-hidden="true"
                        />

                        <!-- Top accent line -->
                        <span
                            class="absolute left-7 top-0 h-[3px] w-16 rounded-full bg-linear-to-r opacity-80"
                            :class="accentFor(index).bar"
                            aria-hidden="true"
                        />

                        <!-- Per-card accent glow orb -->
                        <span
                            class="pointer-events-none absolute -right-14 -top-14 h-44 w-44 rounded-full opacity-0 blur-[60px] transition-opacity duration-500 group-hover:opacity-100"
                            :class="accentFor(index).orb"
                            aria-hidden="true"
                        />

                        <!-- Big ghost index -->
                        <span
                            class="pointer-events-none absolute -right-3 -top-5 select-none font-heading text-[92px] font-extrabold leading-none text-white/[0.035] transition-all duration-500 group-hover:text-white/[0.07]"
                            aria-hidden="true"
                        >
                            0{{ index + 1 }}
                        </span>

                        <span
                            v-if="pageMode"
                            class="holo-brackets pointer-events-none absolute inset-0 rounded-[28px] text-sky-300/35"
                            aria-hidden="true"
                        />

                        <!-- Header -->
                        <div class="relative mb-6 flex items-start justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <span
                                    class="flex h-[56px] w-[56px] shrink-0 items-center justify-center rounded-2xl border border-white/10 text-[26px] transition-all duration-500 group-hover:scale-110 group-hover:border-white/20 group-hover:shadow-[0_0_28px_-6px_currentColor]"
                                    :class="accentFor(index).icon"
                                >
                                    <i :class="`bi ${category.icon}`" />
                                </span>
                                <div>
                                    <h3 class="mb-0 font-heading text-[21px] font-bold text-white sm:text-[23px]">
                                        {{ category.label }}
                                    </h3>
                                    <p
                                        class="mb-0 mt-1.5 flex flex-wrap items-center gap-2 font-nav text-[11px] font-medium uppercase tracking-[0.16em] text-white/35"
                                    >
                                        <span
                                            v-if="pageMode"
                                            class="rounded-md border border-white/[0.08] bg-white/[0.04] px-1.5 py-0.5 text-[9px] tracking-[0.18em] text-sky-200/70"
                                        >
                                            Module 0{{ index + 1 }}
                                        </span>
                                        {{ category.skills.length }}
                                        {{ category.skills.length === 1 ? 'skill' : 'skills' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Divider -->
                        <div class="relative mb-6 h-px w-full bg-white/[0.07]" aria-hidden="true">
                            <span
                                class="absolute left-0 top-1/2 h-[2px] w-20 -translate-y-1/2 rounded-full bg-linear-to-r"
                                :class="accentFor(index).bar"
                            />
                        </div>

                        <!-- Skill pills -->
                        <ul class="relative m-0 flex list-none flex-wrap gap-2.5 p-0">
                            <li
                                v-for="skill in category.skills"
                                :key="skill.id"
                                :title="skill.name"
                                class="group/skill flex min-w-0 items-center rounded-xl border border-white/[0.07] bg-white/[0.03] transition-all duration-300 hover:-translate-y-0.5 hover:border-white/15 hover:bg-white/[0.07] hover:shadow-lg"
                                :class="pageMode ? 'gap-2 py-1.5 pl-1.5 pr-3.5 hover:border-white/20' : 'gap-2.5 px-3.5 py-2.5'"
                            >
                                <span
                                    v-if="pageMode"
                                    class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-white/[0.06] bg-white/[0.04] text-[14px] transition-all duration-300 group-hover/skill:scale-110 group-hover/skill:border-white/15"
                                >
                                    <i
                                        class="bi leading-none"
                                        :class="[getSkillIcon(skill.name, skill.icon), accentFor(index).text]"
                                    />
                                </span>
                                <i
                                    v-else
                                    class="bi text-[16px] leading-none text-white/45 transition-all duration-300 group-hover/skill:scale-110"
                                    :class="[getSkillIcon(skill.name, skill.icon), accentFor(index).chipText]"
                                />
                                <span
                                    class="truncate font-medium text-white/70 transition-colors duration-300 group-hover/skill:text-white"
                                    :class="pageMode ? 'text-[12.5px]' : 'text-[13px]'"
                                >
                                    {{ skill.name }}
                                </span>
                            </li>
                        </ul>
                    </div>
                </Reveal>
            </div>

            <!-- Bottom strip -->
            <Reveal :delay="120">
                <div
                    v-if="pageMode"
                    class="holo-brackets relative mt-10 flex flex-col items-start justify-between gap-5 overflow-hidden rounded-[24px] border border-white/[0.08] bg-linear-to-r from-accent/[0.1] via-white/[0.03] to-violet-400/[0.08] px-5 py-5 backdrop-blur-xl sm:flex-row sm:items-center sm:px-7"
                >
                    <span
                        class="pointer-events-none absolute -right-16 -top-16 h-40 w-40 rounded-full bg-violet-500/15 blur-[60px]"
                        aria-hidden="true"
                    />
                    <p class="relative mb-0 flex items-center gap-3.5 font-nav text-[13px] leading-relaxed text-white/60">
                        <span
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-accent/25 bg-accent/10 text-[18px] text-accent shadow-[0_0_28px_-10px_rgba(20,157,221,0.9)]"
                        >
                            <i class="bi bi-stars" />
                        </span>
                        <span>
                            Always learning — currently exploring
                            <span class="font-semibold text-white/90">LLM apps &amp; MLOps</span>
                        </span>
                    </p>
                    <div class="relative flex flex-wrap items-center gap-2.5">
                        <Link
                            href="/contact"
                            class="group inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.04] px-5 py-2.5 font-nav text-[13px] font-medium text-white/80 no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-accent/50 hover:bg-accent/10 hover:text-white"
                        >
                            <i class="bi bi-send text-[12px]" />
                            Let's talk
                        </Link>
                        <Link
                            href="/featured-projects"
                            class="shine group inline-flex items-center gap-2 rounded-full bg-linear-to-r from-accent to-sky-400 px-5 py-2.5 font-nav text-[13px] font-semibold text-white no-underline shadow-[0_12px_28px_-10px_rgba(20,157,221,0.9)] transition-all duration-300 hover:-translate-y-0.5 hover:text-white"
                        >
                            See them in action
                            <i class="bi bi-arrow-right text-[12px] transition-transform duration-300 group-hover:translate-x-1" />
                        </Link>
                    </div>
                </div>

                <div
                    v-else
                    class="mt-10 flex flex-col items-start justify-between gap-4 border-t border-white/[0.07] pt-6 sm:flex-row sm:items-center"
                >
                    <p class="mb-0 flex items-start gap-2.5 font-nav text-[13px] leading-relaxed text-white/45 sm:items-center">
                        <i class="bi bi-stars mt-0.5 text-accent sm:mt-0" />
                        <span>
                            Always learning — currently exploring
                            <span class="font-semibold text-white/75">LLM apps &amp; MLOps</span>
                        </span>
                    </p>
                    <a
                        href="#portfolio"
                        class="group inline-flex items-center gap-2 rounded-full border border-white/12 bg-white/[0.04] px-5 py-2.5 font-nav text-[13px] font-medium text-white/75 no-underline backdrop-blur-md transition-all duration-300 hover:border-accent/50 hover:bg-accent/10 hover:text-white"
                    >
                        See them in action
                        <i class="bi bi-arrow-right text-[12px] transition-transform duration-300 group-hover:translate-x-1" />
                    </a>
                </div>
            </Reveal>
        </div>
    </section>
</template>

<style scoped>
/* Skills section background — deep, modern, layered */
.skills-modern {
  background:
    radial-gradient(55% 45% at 12% 8%, rgba(20, 157, 221, 0.12) 0%, transparent 60%),
    radial-gradient(50% 45% at 90% 35%, rgba(167, 139, 250, 0.1) 0%, transparent 62%),
    linear-gradient(180deg, #02060d 0%, #040b14 42%, #07121f 78%, #040b14 100%);
}

.skills-bg {
  background-image:
    linear-gradient(to right, rgba(255, 255, 255, 0.024) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(255, 255, 255, 0.024) 1px, transparent 1px);
  background-size: 58px 58px;
  -webkit-mask-image: radial-gradient(ellipse 78% 62% at 50% 38%, #000 26%, transparent 82%);
  mask-image: radial-gradient(ellipse 78% 62% at 50% 38%, #000 26%, transparent 82%);
}

/* Gradient heading */
.skills-heading {
  background: linear-gradient(100deg, #ffffff 20%, #7dd3fc 55%, #ffffff 80%);
  background-size: 220% 100%;
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
  animation: skills-shimmer 7s ease-in-out infinite;
}

/* Marquee */
.skills-marquee-track {
  animation: skills-marquee 42s linear infinite;
  will-change: transform;
}

.skills-marquee:hover .skills-marquee-track {
  animation-play-state: paused;
}

/* Animated conic border */
@property --angle {
  syntax: '<angle>';
  initial-value: 0deg;
  inherits: false;
}

.skill-card {
  position: relative;
}

.skill-card:hover .skill-border {
  animation: skills-angle 3.5s linear infinite;
}

@keyframes skills-shimmer {
  0%,
  100% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
}

@keyframes skills-marquee {
  from {
    transform: translateX(0);
  }
  to {
    transform: translateX(-50%);
  }
}

@keyframes skills-angle {
  to {
    --angle: 360deg;
  }
}

@media (prefers-reduced-motion: reduce) {
  .skills-heading,
  .skills-marquee-track,
  .skill-card:hover .skill-border {
    animation: none;
  }

  .skill-card:hover .skill-border {
    --angle: 0deg;
  }
}
</style>
