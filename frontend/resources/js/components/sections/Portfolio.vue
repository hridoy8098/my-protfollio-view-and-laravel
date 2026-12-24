<script setup lang="ts">
import { computed, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import type { PortfolioCategory, PortfolioItem } from '@/types/site';
import Reveal from '@/components/ui/Reveal.vue';
import SectionEyebrow from '@/components/ui/SectionEyebrow.vue';
import SectionIntro from '@/components/ui/SectionIntro.vue';
import { useSpotlight } from '@/composables/useSpotlight';

const props = defineProps<{
    items: PortfolioItem[];
    categories: PortfolioCategory[];
    subtitle: string;
    pageMode?: boolean;
}>();

type FilterKey = string | null;

const filter = ref<FilterKey>(null);
const { onMove, onLeave, spotStyle } = useSpotlight();

const filters = computed<Array<{ key: FilterKey; label: string }>>(() => [
    { key: null, label: 'All' },
    ...props.categories.map((c) => ({ key: c.value, label: c.label })),
]);

const filteredItems = computed(() => {
    const active = filter.value;
    return active ? props.items.filter((item) => item.categories.includes(active)) : props.items;
});

const featuredCount = computed(() => props.items.filter((item) => item.is_featured).length);
const techCount = computed(
    () => new Set(props.items.flatMap((item) => item.technologies)).size,
);

const stats = computed(() => [
    {
        label: 'Projects',
        value: props.items.length,
        dot: 'text-accent',
        bar: 'from-accent/80 via-sky-400/40 to-transparent',
    },
    {
        label: 'Techs',
        value: techCount.value,
        dot: 'text-emerald-300',
        bar: 'from-emerald-400/80 via-teal-300/40 to-transparent',
    },
    {
        label: 'Featured',
        value: featuredCount.value,
        dot: 'text-violet-300',
        bar: 'from-violet-400/80 via-fuchsia-300/40 to-transparent',
    },
]);

function setFilter(key: FilterKey) {
    filter.value = key;
}

function countFor(key: FilterKey) {
    return key ? props.items.filter((item) => item.categories.includes(key)).length : props.items.length;
}

/* Per-card accent palette */
const ACCENTS = [
    {
        bar: 'from-accent via-sky-400 to-cyan-200',
        text: 'text-accent',
        hoverText: 'group-hover:text-accent',
        soft: 'bg-accent/12 text-accent',
        orb: 'bg-accent/25',
        ring: 'border-accent/30',
        shadow: 'group-hover:shadow-[0_28px_70px_-20px_rgba(20,157,221,0.5)]',
    },
    {
        bar: 'from-emerald-400 via-teal-300 to-sky-300',
        text: 'text-emerald-300',
        hoverText: 'group-hover:text-emerald-300',
        soft: 'bg-emerald-400/12 text-emerald-300',
        orb: 'bg-emerald-400/25',
        ring: 'border-emerald-400/30',
        shadow: 'group-hover:shadow-[0_28px_70px_-20px_rgba(16,185,129,0.45)]',
    },
    {
        bar: 'from-violet-400 via-fuchsia-300 to-pink-300',
        text: 'text-violet-300',
        hoverText: 'group-hover:text-violet-300',
        soft: 'bg-violet-400/12 text-violet-300',
        orb: 'bg-violet-400/25',
        ring: 'border-violet-400/30',
        shadow: 'group-hover:shadow-[0_28px_70px_-20px_rgba(167,139,250,0.5)]',
    },
    {
        bar: 'from-amber-400 via-orange-300 to-rose-300',
        text: 'text-amber-300',
        hoverText: 'group-hover:text-amber-300',
        soft: 'bg-amber-400/12 text-amber-300',
        orb: 'bg-amber-400/25',
        ring: 'border-amber-400/30',
        shadow: 'group-hover:shadow-[0_28px_70px_-20px_rgba(251,191,36,0.45)]',
    },
] as const;

function accentFor(index: number) {
    return ACCENTS[index % ACCENTS.length]!;
}

/* Status badge tone */
function statusTone(status: string) {
    const s = status.toLowerCase();
    if (s.includes('deployed') || s.includes('complete')) {
        return 'border-emerald-400/35 bg-[#07111e]/80 text-emerald-200';
    }
    if (s.includes('development') || s.includes('ongoing')) {
        return 'border-sky-400/35 bg-[#07111e]/80 text-sky-200';
    }
    return 'border-white/15 bg-[#07111e]/80 text-white/70';
}
</script>

<template>
    <section
        id="portfolio"
        class="portfolio-modern relative overflow-hidden"
        :class="pageMode ? 'py-14 lg:py-20' : 'py-16 lg:py-24'"
    >
        <!-- Top hairline glow -->
        <span
            class="pointer-events-none absolute inset-x-0 top-0 mx-auto h-px w-2/3 bg-linear-to-r from-transparent via-accent/45 to-transparent"
            aria-hidden="true"
        />

        <!-- Ambient background -->
        <div class="portfolio-bg pointer-events-none absolute inset-0" aria-hidden="true" />
        <div
            class="glow-drift pointer-events-none absolute -right-28 -top-24 h-[420px] w-[420px] rounded-full bg-accent/14 blur-[130px]"
            aria-hidden="true"
        />
        <div
            class="glow-drift-slow pointer-events-none absolute -left-28 bottom-16 h-[380px] w-[380px] rounded-full bg-violet-500/10 blur-[130px]"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute left-1/2 top-1/3 h-[300px] w-[300px] -translate-x-1/2 rounded-full bg-emerald-500/[0.06] blur-[130px]"
            aria-hidden="true"
        />
        <div class="about-grid pointer-events-none absolute inset-0" aria-hidden="true" />

        <template v-if="pageMode">
            <div
                class="page-aurora pointer-events-none absolute -left-40 top-24 h-[520px] w-[520px] rounded-full opacity-25 blur-[110px]"
                aria-hidden="true"
            />
            <div class="page-scan pointer-events-none absolute inset-0" aria-hidden="true" />
            <span
                class="pointer-events-none absolute -right-2 top-16 hidden select-none font-heading text-[180px] font-extrabold uppercase leading-none text-white/[0.022] lg:block"
                aria-hidden="true"
            >
                Projects
            </span>
        </template>

        <div class="relative z-10 mx-auto max-w-[1200px] px-[15px] sm:px-6 lg:px-10">
            <!-- Header -->
            <Reveal>
                <SectionIntro
                    v-if="pageMode"
                    icon="bi-collection-play"
                    eyebrow="Selected work"
                    code="04"
                    tagline="Projects I've built"
                    :subtitle="subtitle"
                    :stats="stats"
                    tone="border-accent/25 bg-accent/12 text-accent"
                    class="mb-8 lg:mb-10"
                />
                <div v-else class="mb-9 lg:mb-11">
                    <SectionEyebrow icon="bi-collection-play">Selected work</SectionEyebrow>

                    <div class="mt-4 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <h2
                                class="portfolio-heading relative mb-0 font-heading text-[30px] font-extrabold uppercase leading-[1.04] tracking-[-0.01em] sm:text-[40px] lg:text-[48px]"
                            >
                                Featured Projects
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

            <!-- Filter pills -->
            <Reveal :delay="60">
                <div
                    class="mb-9 flex flex-wrap items-center gap-3"
                    :class="pageMode ? 'holo-brackets relative rounded-[26px] border border-white/[0.08] bg-[#07111e]/45 p-3 text-sky-300/40 backdrop-blur-md sm:p-3.5' : ''"
                >
                    <span
                        v-if="pageMode"
                        class="inline-flex items-center gap-2 rounded-xl border border-accent/20 bg-accent/[0.08] px-3 py-2 font-nav text-[10px] font-bold uppercase tracking-[0.22em] text-sky-200/85"
                    >
                        <span class="signal-bars flex h-3 items-end gap-[2.5px]" aria-hidden="true">
                            <span class="h-1.5 w-[3px] rounded-full bg-accent" />
                            <span class="h-2.5 w-[3px] rounded-full bg-accent/80" />
                            <span class="h-2 w-[3px] rounded-full bg-accent/60" />
                            <span class="h-3 w-[3px] rounded-full bg-accent" />
                        </span>
                        Filter console
                    </span>
                    <div
                        class="inline-flex max-w-full flex-wrap items-center gap-1.5 rounded-[22px] border border-white/[0.08] bg-white/[0.03] p-1.5 backdrop-blur-md sm:rounded-full"
                        role="group"
                        aria-label="Filter projects by category"
                    >
                        <button
                            v-for="f in filters"
                            :key="f.label"
                            type="button"
                            class="group/pill inline-flex cursor-pointer items-center gap-2 whitespace-nowrap rounded-full border px-4 py-2 font-nav text-[12.5px] font-medium transition-all duration-300"
                            :class="
                                filter === f.key
                                    ? 'border-transparent bg-linear-to-r from-accent to-sky-400 text-white shadow-[0_10px_26px_-10px_rgba(20,157,221,0.9)]'
                                    : 'border-transparent text-white/55 hover:bg-white/[0.06] hover:text-white/90'
                            "
                            :aria-pressed="filter === f.key"
                            @click="setFilter(f.key)"
                        >
                            {{ f.label }}
                            <span
                                class="rounded-full px-1.5 py-0.5 text-[10px] font-bold leading-none transition-colors duration-300"
                                :class="
                                    filter === f.key
                                        ? 'bg-white/20 text-white'
                                        : 'bg-white/[0.07] text-white/45 group-hover/pill:text-white/75'
                                "
                            >
                                {{ countFor(f.key) }}
                            </span>
                        </button>
                    </div>
                    <span class="font-nav text-[11.5px] text-white/35" aria-live="polite">
                        Showing {{ filteredItems.length }}
                        {{ filteredItems.length === 1 ? 'project' : 'projects' }}
                    </span>
                </div>
            </Reveal>

            <!-- Project cards -->
            <div v-if="filteredItems.length" class="grid gap-6 md:grid-cols-2">
                <Reveal v-for="(item, index) in filteredItems" :key="item.slug" :delay="(index % 2) * 90">
                    <article
                        class="project-card group relative flex h-full flex-col overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 backdrop-blur-xl transition-all duration-500 hover:-translate-y-2 hover:border-white/20"
                        :class="accentFor(index).shadow"
                        @pointermove="onMove($event, item.slug)"
                        @pointerleave="onLeave(item.slug)"
                    >
                        <!-- Spotlight -->
                        <span
                            class="pointer-events-none absolute inset-0 z-10 opacity-0 transition-opacity duration-300 group-hover:opacity-100"
                            :style="spotStyle(item.slug)"
                            aria-hidden="true"
                        />

                        <!-- Top accent line -->
                        <span
                            class="absolute left-6 top-0 z-20 h-[3px] w-14 rounded-full bg-linear-to-r transition-all duration-500 group-hover:w-24"
                            :class="accentFor(index).bar"
                            aria-hidden="true"
                        />

                        <!-- Holo corner brackets (page mode) -->
                        <span
                            v-if="pageMode"
                            class="holo-brackets pointer-events-none absolute inset-0 z-20 rounded-[28px] text-white/20"
                            aria-hidden="true"
                        />

                        <!-- Image -->
                        <div class="relative overflow-hidden">
                            <img
                                :src="item.image"
                                :alt="item.title"
                                width="600"
                                height="400"
                                loading="lazy"
                                class="aspect-[3/2] w-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.07]"
                            />
                            <div
                                class="pointer-events-none absolute inset-0 bg-linear-to-t from-[#07111e] via-[#07111e]/30 to-transparent transition-opacity duration-500 group-hover:opacity-90"
                                aria-hidden="true"
                            />
                            <span v-if="pageMode" class="scan-sweep-y" aria-hidden="true" />
                            <span
                                class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full opacity-0 blur-[60px] transition-opacity duration-500 group-hover:opacity-100"
                                :class="accentFor(index).orb"
                                aria-hidden="true"
                            />

                            <!-- Category -->
                            <span
                                class="absolute left-4 top-4 rounded-full border border-white/15 bg-[#07111e]/75 px-3 py-1 font-nav text-[10.5px] font-semibold uppercase tracking-[0.12em] text-white backdrop-blur-md"
                            >
                                {{ item.detail_category }}
                            </span>

                            <!-- Status -->
                            <span
                                class="absolute right-4 top-4 inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 font-nav text-[10px] font-semibold uppercase tracking-[0.1em] backdrop-blur-md"
                                :class="statusTone(item.detail_status)"
                            >
                                <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true" />
                                {{ item.detail_status }}
                            </span>

                            <!-- Hover cue -->
                            <div
                                class="pointer-events-none absolute inset-0 flex items-center justify-center opacity-0 transition-opacity duration-500 group-hover:opacity-100"
                                aria-hidden="true"
                            >
                                <span
                                    class="inline-flex translate-y-3 items-center gap-2 rounded-full border border-white/20 bg-[#07111e]/75 px-4 py-2 font-nav text-[12px] font-semibold text-white shadow-[0_16px_36px_-14px_rgba(0,0,0,0.9)] backdrop-blur-md transition-transform duration-500 group-hover:translate-y-0"
                                >
                                    <i class="bi bi-eye text-[13px] text-accent" />
                                    View case study
                                </span>
                            </div>

                            <!-- Featured ribbon -->
                            <span
                                v-if="item.is_featured"
                                class="shine absolute bottom-3 left-4 inline-flex items-center gap-1.5 rounded-full bg-linear-to-r from-accent to-sky-400 px-3 py-1 font-nav text-[10.5px] font-bold uppercase tracking-[0.1em] text-white shadow-[0_8px_20px_-8px_rgba(20,157,221,0.9)]"
                            >
                                <i class="bi bi-star-fill text-[10px]" />
                                Featured
                            </span>
                        </div>

                        <!-- Body -->
                        <div class="relative flex flex-1 flex-col p-6">
                            <div class="mb-3 flex flex-wrap items-center gap-2 font-nav text-[11px] text-white/35">
                                <span
                                    v-if="pageMode"
                                    class="rounded-md border border-white/[0.09] bg-white/[0.04] px-1.5 py-0.5 font-nav text-[9.5px] font-semibold uppercase tracking-[0.18em] text-sky-200/75"
                                >
                                    CS-0{{ index + 1 }}
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="bi bi-person" />
                                    {{ item.detail_client }}
                                </span>
                                <span class="h-1 w-1 rounded-full bg-white/20" aria-hidden="true" />
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="bi bi-calendar3" />
                                    {{ item.detail_date }}
                                </span>
                            </div>

                            <h3
                                class="mb-0 font-heading text-[19px] font-bold leading-snug text-white transition-colors duration-300 sm:text-[20px]"
                                :class="accentFor(index).hoverText"
                            >
                                {{ item.title }}
                            </h3>

                            <p class="mb-0 mt-3 line-clamp-3 text-[13.5px] leading-relaxed text-white/55">
                                {{ item.description }}
                            </p>

                            <!-- Techs -->
                            <div class="mb-5 mt-5 flex flex-wrap gap-1.5">
                                <span
                                    v-for="tech in item.technologies.slice(0, 4)"
                                    :key="tech"
                                    class="rounded-lg border border-white/[0.07] bg-white/[0.04] px-2.5 py-1 font-nav text-[11px] font-medium text-white/60 transition-colors duration-300 hover:border-white/15 hover:text-white/90"
                                >
                                    {{ tech }}
                                </span>
                                <span
                                    v-if="item.technologies.length > 4"
                                    class="rounded-lg px-2.5 py-1 font-nav text-[11px] font-semibold"
                                    :class="accentFor(index).soft"
                                >
                                    +{{ item.technologies.length - 4 }}
                                </span>
                            </div>

                            <!-- Actions -->
                            <div class="mt-auto flex flex-wrap items-center gap-2 border-t border-white/[0.07] pt-4">
                                <Link
                                    :href="`/projects/${item.slug}`"
                                    class="shine group/btn inline-flex items-center gap-1.5 rounded-full bg-linear-to-r from-accent to-sky-400 px-4 py-2 font-nav text-[12.5px] font-semibold text-white no-underline shadow-[0_10px_26px_-10px_rgba(20,157,221,0.85)] transition-all duration-300 hover:-translate-y-0.5 hover:text-white hover:brightness-110"
                                >
                                    Case Study
                                    <i class="bi bi-arrow-right text-[12px] transition-transform duration-300 group-hover/btn:translate-x-1" />
                                </Link>

                                <a
                                    v-if="item.live_url"
                                    :href="item.live_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 rounded-full border border-white/12 bg-white/[0.04] px-3.5 py-2 font-nav text-[12.5px] font-medium text-white/70 no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-accent/40 hover:bg-accent/10 hover:text-white"
                                >
                                    <i class="bi bi-box-arrow-up-right text-[12px]" />
                                    Live
                                </a>

                                <a
                                    v-if="item.github_url"
                                    :href="item.github_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 rounded-full border border-white/12 bg-white/[0.04] px-3.5 py-2 font-nav text-[12.5px] font-medium text-white/70 no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-white/30 hover:text-white"
                                >
                                    <i class="bi bi-github text-[13px]" />
                                    Code
                                </a>

                                <span
                                    v-else
                                    title="Source code is private or not published yet."
                                    aria-disabled="true"
                                    class="inline-flex cursor-not-allowed items-center gap-1.5 rounded-full border border-white/[0.07] px-3.5 py-2 font-nav text-[12.5px] font-medium text-white/25"
                                >
                                    <i class="bi bi-github text-[13px]" />
                                    Private
                                </span>
                            </div>
                        </div>
                    </article>
                </Reveal>
            </div>

            <!-- Empty state -->
            <div
                v-else
                class="flex flex-col items-center justify-center rounded-[28px] border border-dashed border-white/12 bg-white/[0.02] px-6 py-16 text-center backdrop-blur-md"
            >
                <span
                    class="flex h-14 w-14 items-center justify-center rounded-2xl border border-white/10 bg-accent/10 text-[24px] text-accent"
                >
                    <i class="bi bi-inbox" />
                </span>
                <p class="mb-0 mt-4 font-heading text-[19px] font-bold text-white">
                    Nothing here yet
                </p>
                <p class="mb-0 mt-1.5 font-nav text-[13px] text-white/50">
                    No projects match this category right now.
                </p>
                <button
                    type="button"
                    class="mt-5 cursor-pointer rounded-full border border-white/15 bg-white/[0.05] px-5 py-2 font-nav text-[12.5px] font-medium text-white/75 transition-all duration-300 hover:border-accent/45 hover:bg-accent/10 hover:text-white"
                    @click="setFilter(null)"
                >
                    Show all projects
                </button>
            </div>

            <!-- Bottom CTA bar -->
            <Reveal :delay="120">
                <div
                    class="mt-10 flex flex-col items-start justify-between gap-4 rounded-[24px] border border-white/[0.08] bg-linear-to-r from-accent/[0.09] via-white/[0.03] to-violet-400/[0.08] px-5 py-4 backdrop-blur-xl sm:flex-row sm:items-center sm:px-6"
                    :class="pageMode ? 'holo-brackets relative overflow-hidden text-sky-300/45' : ''"
                >
                    <span
                        v-if="pageMode"
                        class="pointer-events-none absolute -right-14 -top-14 h-36 w-36 rounded-full bg-violet-500/15 blur-[60px]"
                        aria-hidden="true"
                    />
                    <p class="mb-0 flex items-center gap-3 font-nav text-[13px] text-white/60">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-accent/25 bg-accent/10 text-[15px] text-accent"
                        >
                            <i class="bi bi-collection" />
                        </span>
                        <span>
                            {{ props.items.length }} projects shipped ·
                            <span class="font-semibold text-white/85">{{ featuredCount }} featured</span>
                        </span>
                    </p>
                    <component
                        :is="pageMode ? Link : 'a'"
                        :href="pageMode ? '/contact' : '#contact'"
                        class="shine group inline-flex items-center gap-2 rounded-full bg-linear-to-r from-accent to-sky-400 px-5 py-2.5 font-nav text-[13px] font-semibold text-white no-underline shadow-[0_12px_28px_-10px_rgba(20,157,221,0.85)] transition-all duration-300 hover:-translate-y-0.5 hover:text-white"
                    >
                        Start a project
                        <i class="bi bi-arrow-right text-[12px] transition-transform duration-300 group-hover:translate-x-1" />
                    </component>
                </div>
            </Reveal>
        </div>
    </section>
</template>

<style scoped>
/* Portfolio section background */
.portfolio-modern {
  background:
    radial-gradient(50% 42% at 88% 10%, rgba(20, 157, 221, 0.1) 0%, transparent 60%),
    radial-gradient(48% 42% at 8% 80%, rgba(167, 139, 250, 0.09) 0%, transparent 62%),
    linear-gradient(180deg, #02060d 0%, #040b14 42%, #07121f 78%, #040b14 100%);
}

.portfolio-bg {
  background-image:
    linear-gradient(to right, rgba(255, 255, 255, 0.022) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(255, 255, 255, 0.022) 1px, transparent 1px);
  background-size: 58px 58px;
  -webkit-mask-image: radial-gradient(ellipse 78% 62% at 50% 42%, #000 26%, transparent 82%);
  mask-image: radial-gradient(ellipse 78% 62% at 50% 42%, #000 26%, transparent 82%);
}

/* Gradient heading */
.portfolio-heading {
  background: linear-gradient(100deg, #ffffff 20%, #7dd3fc 55%, #ffffff 80%);
  background-size: 220% 100%;
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
  animation: portfolio-shimmer 7s ease-in-out infinite;
}

@keyframes portfolio-shimmer {
  0%,
  100% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
}

@media (prefers-reduced-motion: reduce) {
  .portfolio-heading {
    animation: none;
  }

  .project-card {
    transition: none;
  }
}
</style>
