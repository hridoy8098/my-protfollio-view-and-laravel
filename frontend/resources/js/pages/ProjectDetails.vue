<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import PageHeader from '@/components/ui/PageHeader.vue';
import PageTicker from '@/components/ui/PageTicker.vue';
import Reveal from '@/components/ui/Reveal.vue';
import PortfolioGallery from '@/components/sections/PortfolioGallery.vue';
import { getPortfolioItemBySlug, getPortfolioItems, getSettings } from '@/lib/content';

const props = defineProps<{
    slug: string;
}>();

defineOptions({ layout: AppLayout });

const settings = getSettings();
const siteTitle = settings.meta.site_title.split(' - ')[0] ?? 'Portfolio';

const item = computed(() => getPortfolioItemBySlug(props.slug));
const otherProjects = computed(() => {
    const current = item.value;
    return current ? getPortfolioItems().filter((p) => p.slug !== current.slug) : [];
});
const pageTitle = computed(() =>
    item.value ? `${item.value.title} - ${siteTitle}` : `Project - ${siteTitle}`,
);

const tickerItems = computed(() => {
    const current = item.value;
    if (!current) return ['Case study', 'Featured Projects', 'Keep exploring'];
    return [
        current.detail_category,
        current.detail_status,
        `${current.technologies.length} technologies`,
        ...current.technologies,
    ];
});

const infoRows = computed(() => {
    const current = item.value;
    if (!current) return [];
    return [
        { label: 'Category', value: current.detail_category, icon: 'bi-grid-1x2' },
        { label: 'Client', value: current.detail_client, icon: 'bi-person' },
        { label: 'Date', value: current.detail_date, icon: 'bi-calendar3' },
        { label: 'Status', value: current.detail_status, icon: 'bi-activity' },
    ];
});

/* Per-card accent palette (cyan → emerald → violet → amber) */
const ACCENTS = [
    {
        icon: 'bg-accent/15 text-accent',
        bar: 'from-accent via-sky-400 to-cyan-200',
        check: 'text-accent',
        hover: 'hover:border-accent/30 hover:shadow-[0_24px_60px_-20px_rgba(20,157,221,0.45)]',
    },
    {
        icon: 'bg-emerald-400/15 text-emerald-300',
        bar: 'from-emerald-400 via-teal-300 to-sky-300',
        check: 'text-emerald-300',
        hover: 'hover:border-emerald-400/30 hover:shadow-[0_24px_60px_-20px_rgba(16,185,129,0.42)]',
    },
    {
        icon: 'bg-violet-400/15 text-violet-300',
        bar: 'from-violet-400 via-fuchsia-300 to-pink-300',
        check: 'text-violet-300',
        hover: 'hover:border-violet-400/30 hover:shadow-[0_24px_60px_-20px_rgba(167,139,250,0.45)]',
    },
    {
        icon: 'bg-amber-400/15 text-amber-300',
        bar: 'from-amber-400 via-orange-300 to-rose-300',
        check: 'text-amber-300',
        hover: 'hover:border-amber-400/30 hover:shadow-[0_24px_60px_-20px_rgba(251,191,36,0.4)]',
    },
] as const;

function accentFor(index: number) {
    return ACCENTS[index % ACCENTS.length]!;
}

function statusTone(status: string) {
    const s = status.toLowerCase();
    if (s.includes('deployed') || s.includes('complete')) {
        return 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200';
    }
    if (s.includes('development') || s.includes('ongoing')) {
        return 'border-sky-400/25 bg-sky-400/10 text-sky-200';
    }
    return 'border-white/12 bg-white/[0.06] text-white/60';
}
</script>

<template>
    <Head>
        <title>{{ pageTitle }}</title>
        <meta head-key="description" name="description" :content="item?.description ?? ''" />
    </Head>

    <template v-if="item">
        <PageHeader title="Project Details" :current="item.title" eyebrow="Case study" icon="bi-window-stack" code="CS" :meta="[item.detail_category, item.detail_status, item.detail_date]" />

        <PageTicker :items="tickerItems" icon="bi-kanban" />

        <section class="page-surface relative overflow-hidden py-14 lg:py-20">
            <div class="page-grid pointer-events-none absolute inset-0" aria-hidden="true" />
            <div
                class="page-aurora pointer-events-none absolute -right-40 top-24 h-[520px] w-[520px] rounded-full opacity-25 blur-[110px]"
                aria-hidden="true"
            />
            <div class="page-scan pointer-events-none absolute inset-0" aria-hidden="true" />
            <span
                class="pointer-events-none absolute -right-2 top-10 hidden select-none font-heading text-[170px] font-extrabold uppercase leading-none text-white/[0.022] lg:block"
                aria-hidden="true"
            >
                Case Study
            </span>
            <div
                class="pointer-events-none absolute -right-24 top-10 h-[380px] w-[380px] rounded-full bg-accent/10 blur-[130px]"
                aria-hidden="true"
            />
            <div
                class="pointer-events-none absolute -left-24 bottom-10 h-[360px] w-[360px] rounded-full bg-violet-500/10 blur-[130px]"
                aria-hidden="true"
            />

            <div class="relative z-10 mx-auto max-w-[1200px] px-[15px] sm:px-6 lg:px-10">
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-7">
                    <!-- Main column -->
                    <div class="min-w-0 space-y-6 lg:col-span-8">
                        <Reveal>
                            <article
                                class="holo-border relative overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 p-6 backdrop-blur-xl sm:p-8"
                            >
                                <span
                                    class="absolute left-7 top-0 h-[3px] w-20 rounded-full bg-linear-to-r from-accent via-sky-400 to-cyan-200 sm:left-8"
                                    aria-hidden="true"
                                />
                                <span
                                    class="holo-brackets pointer-events-none absolute inset-0 rounded-[28px] text-sky-300/50"
                                    aria-hidden="true"
                                />
                                <span
                                    class="pointer-events-none absolute -right-3 -top-6 select-none font-heading text-[96px] font-extrabold leading-none text-white/[0.035]"
                                    aria-hidden="true"
                                >
                                    01
                                </span>

                                <div class="relative">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full border border-accent/25 bg-accent/12 px-3 py-1 font-nav text-[10.5px] font-semibold uppercase tracking-[0.12em] text-sky-200"
                                        >
                                            <i class="bi bi-grid-1x2 text-[11px]" />
                                            {{ item.detail_category }}
                                        </span>
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 font-nav text-[10.5px] font-semibold uppercase tracking-[0.1em]"
                                            :class="statusTone(item.detail_status)"
                                        >
                                            <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true" />
                                            {{ item.detail_status }}
                                        </span>
                                        <span
                                            v-if="item.is_featured"
                                            class="inline-flex items-center gap-1.5 rounded-full bg-linear-to-r from-accent to-sky-400 px-3 py-1 font-nav text-[10.5px] font-bold uppercase tracking-[0.1em] text-white shadow-[0_8px_20px_-8px_rgba(20,157,221,0.9)]"
                                        >
                                            <i class="bi bi-star-fill text-[10px]" />
                                            Featured
                                        </span>
                                    </div>

                                    <h2
                                        class="mt-5 font-heading text-[28px] font-extrabold leading-tight tracking-[-0.01em] text-white sm:text-[36px]"
                                    >
                                        {{ item.title }}
                                    </h2>
                                    <p class="mb-0 mt-4 max-w-[640px] text-[15px] leading-relaxed text-white/60">
                                        {{ item.description }}
                                    </p>

                                    <div
                                        class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-white/[0.07] pt-5 font-nav text-[12px] text-white/45"
                                    >
                                        <span class="inline-flex items-center gap-1.5">
                                            <i class="bi bi-person text-accent/80" />
                                            {{ item.detail_client }}
                                        </span>
                                        <span class="inline-flex items-center gap-1.5">
                                            <i class="bi bi-calendar3 text-accent/80" />
                                            {{ item.detail_date }}
                                        </span>
                                    </div>
                                </div>
                            </article>
                        </Reveal>

                        <Reveal :delay="80">
                            <div class="relative">
                                <span
                                    class="holo-brackets pointer-events-none absolute inset-0 z-30 rounded-2xl text-sky-200/70"
                                    aria-hidden="true"
                                />
                                <span
                                    class="scan-sweep-y pointer-events-none absolute inset-x-0 top-0 z-20 h-[30%]"
                                    aria-hidden="true"
                                />
                                <PortfolioGallery :images="item.screenshots" />
                            </div>
                        </Reveal>
                    </div>

                    <!-- Side column -->
                    <div class="min-w-0 lg:col-span-4">
                        <Reveal :delay="100">
                            <div class="space-y-5 lg:sticky lg:top-6">
                                <!-- Project information -->
                                <article
                                    class="relative overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 p-6 backdrop-blur-xl"
                                >
                                    <span
                                        class="holo-brackets pointer-events-none absolute inset-0 rounded-[28px] text-sky-300/40"
                                        aria-hidden="true"
                                    />
                                    <div class="relative flex items-center gap-3">
                                        <span
                                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-accent/15 text-[17px] text-accent"
                                        >
                                            <i class="bi bi-clipboard-data" />
                                        </span>
                                        <h3 class="mb-0 font-heading text-[17px] font-bold text-white">
                                            Project information
                                        </h3>
                                    </div>

                                    <div class="relative my-5 h-px w-full bg-white/[0.07]" aria-hidden="true">
                                        <span
                                            class="absolute left-0 top-1/2 h-[2px] w-16 -translate-y-1/2 rounded-full bg-linear-to-r from-accent to-transparent"
                                        />
                                    </div>

                                    <ul class="relative m-0 grid list-none gap-2.5 p-0">
                                        <li
                                            v-for="row in infoRows"
                                            :key="row.label"
                                            class="flex items-center gap-3.5 rounded-xl border border-white/[0.06] bg-white/[0.03] px-3.5 py-3"
                                        >
                                            <span
                                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-accent/12 text-[14px] text-accent"
                                            >
                                                <i :class="`bi ${row.icon}`" />
                                            </span>
                                            <span class="min-w-0">
                                                <span
                                                    class="block font-nav text-[10.5px] font-medium uppercase tracking-[0.16em] text-white/35"
                                                >
                                                    {{ row.label }}
                                                </span>
                                                <span class="mt-0.5 block text-[13px] font-medium text-white/85">
                                                    {{ row.value }}
                                                </span>
                                            </span>
                                        </li>
                                    </ul>
                                </article>

                                <!-- Technologies -->
                                <article
                                    class="relative overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 p-6 backdrop-blur-xl"
                                >
                                    <span
                                        class="holo-brackets pointer-events-none absolute inset-0 rounded-[28px] text-emerald-300/40"
                                        aria-hidden="true"
                                    />
                                    <div class="relative flex items-center gap-3">
                                        <span
                                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-emerald-400/15 text-[17px] text-emerald-300"
                                        >
                                            <i class="bi bi-cpu" />
                                        </span>
                                        <h3 class="mb-0 font-heading text-[17px] font-bold text-white">
                                            Technologies
                                        </h3>
                                    </div>

                                    <div class="relative my-5 h-px w-full bg-white/[0.07]" aria-hidden="true">
                                        <span
                                            class="absolute left-0 top-1/2 h-[2px] w-16 -translate-y-1/2 rounded-full bg-linear-to-r from-emerald-400 to-transparent"
                                        />
                                    </div>

                                    <div class="relative flex flex-wrap gap-2">
                                        <span
                                            v-for="tech in item.technologies"
                                            :key="tech"
                                            class="inline-flex items-center gap-1.5 rounded-full border border-white/[0.08] bg-white/[0.04] px-3 py-1.5 font-nav text-[12px] font-medium text-white/70 transition-colors duration-300 hover:border-emerald-400/30 hover:text-white"
                                        >
                                            <span class="h-1 w-1 rounded-full bg-emerald-400/80" aria-hidden="true" />
                                            {{ tech }}
                                        </span>
                                    </div>
                                </article>

                                <!-- Actions -->
                                <article
                                    class="holo-border relative overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 p-6 backdrop-blur-xl"
                                >
                                    <span
                                        class="holo-brackets pointer-events-none absolute inset-0 rounded-[28px] text-violet-300/40"
                                        aria-hidden="true"
                                    />
                                    <div class="relative flex flex-col gap-2.5">
                                        <a
                                            v-if="item.live_url"
                                            :href="item.live_url"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="group/btn inline-flex items-center justify-center gap-2 rounded-full bg-linear-to-r from-accent to-sky-400 px-5 py-3 font-nav text-[13.5px] font-semibold text-white no-underline shadow-[0_14px_34px_-12px_rgba(20,157,221,0.9)] transition-all duration-300 hover:-translate-y-0.5 hover:brightness-110 hover:text-white"
                                        >
                                            <i class="bi bi-box-arrow-up-right" />
                                            Live Demo
                                            <i
                                                class="bi bi-arrow-right text-[12px] transition-transform duration-300 group-hover/btn:translate-x-1"
                                            />
                                        </a>
                                        <span
                                            v-else
                                            title="Live demo link will be added once the project is published."
                                            aria-disabled="true"
                                            class="inline-flex cursor-not-allowed items-center justify-center gap-2 rounded-full border border-dashed border-white/12 bg-white/[0.02] px-5 py-3 font-nav text-[13px] font-semibold text-white/40"
                                        >
                                            <i class="bi bi-box-arrow-up-right" />
                                            Live Demo
                                            <span
                                                class="rounded-full bg-white/[0.06] px-2 py-0.5 text-[10px] uppercase tracking-wide text-white/45"
                                            >
                                                Soon
                                            </span>
                                        </span>

                                        <a
                                            v-if="item.github_url"
                                            :href="item.github_url"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center justify-center gap-2 rounded-full border border-white/15 bg-white/[0.05] px-5 py-3 font-nav text-[13.5px] font-semibold text-white no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-accent/50 hover:bg-accent/10 hover:text-white"
                                        >
                                            <i class="bi bi-github" />
                                            GitHub Repository
                                        </a>
                                        <span
                                            v-else
                                            title="Source code is private or not published yet."
                                            aria-disabled="true"
                                            class="inline-flex cursor-not-allowed items-center justify-center gap-2 rounded-full border border-dashed border-white/10 px-5 py-3 font-nav text-[13px] font-semibold text-white/35"
                                        >
                                            <i class="bi bi-github" />
                                            GitHub Repository
                                            <span
                                                class="rounded-full bg-white/[0.06] px-2 py-0.5 text-[10px] uppercase tracking-wide text-white/45"
                                            >
                                                Private
                                            </span>
                                        </span>

                                        <Link
                                            href="/featured-projects"
                                            class="group/back mt-1 inline-flex items-center justify-center gap-2 py-2 font-nav text-[12.5px] font-medium text-white/50 no-underline transition-colors duration-300 hover:text-accent"
                                        >
                                            <i
                                                class="bi bi-arrow-left text-[12px] transition-transform duration-300 group-hover/back:-translate-x-0.5"
                                            />
                                            Back to all projects
                                        </Link>
                                    </div>
                                </article>
                            </div>
                        </Reveal>
                    </div>
                </div>

                <!-- Project breakdown -->
                <div v-if="item.sections.length > 0" class="mt-14 lg:mt-20">
                    <Reveal>
                        <div class="mb-7 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <div class="flex items-center gap-3">
                                    <span
                                        class="h-px w-8 bg-linear-to-r from-accent to-transparent"
                                        aria-hidden="true"
                                    />
                                    <span
                                        class="font-nav text-[11.5px] font-semibold uppercase tracking-[0.28em] text-accent"
                                    >
                                        Inside the build
                                    </span>
                                </div>
                                <h3
                                    class="mt-3 font-heading text-[26px] font-extrabold leading-none tracking-[-0.01em] text-white sm:text-[32px]"
                                >
                                    Project Breakdown
                                </h3>
                            </div>
                            <span
                                class="inline-flex w-fit items-center gap-1.5 rounded-full border border-white/10 bg-white/[0.04] px-3.5 py-1.5 font-nav text-[11.5px] font-medium text-white/55 backdrop-blur-md"
                            >
                                <i class="bi bi-layers text-accent" />
                                {{ item.sections.length }} sections
                            </span>
                        </div>
                    </Reveal>

                    <div class="grid gap-5 md:grid-cols-2 lg:gap-6">
                        <Reveal
                            v-for="(section, index) in item.sections"
                            :key="section.id"
                            :delay="(index % 2) * 90"
                        >
                            <article
                                class="group relative h-full overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 p-6 backdrop-blur-xl transition-all duration-500 hover:-translate-y-1.5 sm:p-7"
                                :class="accentFor(index).hover"
                            >
                                <span
                                    class="absolute left-7 top-0 h-[3px] w-16 rounded-full bg-linear-to-r"
                                    :class="accentFor(index).bar"
                                    aria-hidden="true"
                                />
                                <span
                                    class="holo-brackets pointer-events-none absolute inset-0 rounded-[28px] text-white/20"
                                    aria-hidden="true"
                                />
                                <span
                                    class="pointer-events-none absolute -right-3 -top-5 select-none font-heading text-[84px] font-extrabold leading-none text-white/[0.03] transition-all duration-500 group-hover:text-white/[0.06]"
                                    aria-hidden="true"
                                >
                                    0{{ index + 1 }}
                                </span>

                                <div class="relative flex items-center gap-4">
                                    <span
                                        class="flex h-[50px] w-[50px] shrink-0 items-center justify-center rounded-2xl border border-white/10 text-[22px] transition-transform duration-500 group-hover:scale-110"
                                        :class="accentFor(index).icon"
                                    >
                                        <i :class="`bi ${section.icon}`" />
                                    </span>
                                    <h4 class="mb-0 font-heading text-[19px] font-bold text-white sm:text-[21px]">
                                        {{ section.title }}
                                    </h4>
                                </div>

                                <div class="relative my-5 h-px w-full bg-white/[0.07]" aria-hidden="true">
                                    <span
                                        class="absolute left-0 top-1/2 h-[2px] w-16 -translate-y-1/2 rounded-full bg-linear-to-r"
                                        :class="accentFor(index).bar"
                                    />
                                </div>

                                <ul class="relative m-0 grid list-none gap-2.5 p-0">
                                    <li
                                        v-for="text in section.items"
                                        :key="text"
                                        class="group/item flex items-start gap-2.5 rounded-xl border border-white/[0.06] bg-white/[0.03] px-3.5 py-2.5 text-[13px] leading-relaxed text-white/70 transition-all duration-300 hover:border-white/15 hover:bg-white/[0.06] hover:text-white/90"
                                    >
                                        <i
                                            class="bi bi-check2-circle mt-px shrink-0 text-[14px] transition-transform duration-300 group-hover/item:scale-110"
                                            :class="accentFor(index).check"
                                        />
                                        <span>{{ text }}</span>
                                    </li>
                                </ul>
                            </article>
                        </Reveal>
                    </div>
                </div>

                <!-- Other projects -->
                <div v-if="otherProjects.length > 0" class="mt-14 lg:mt-20">
                    <Reveal>
                        <div class="mb-7">
                            <div class="flex items-center gap-3">
                                <span
                                    class="h-px w-8 bg-linear-to-r from-accent to-transparent"
                                    aria-hidden="true"
                                />
                                <span
                                    class="font-nav text-[11.5px] font-semibold uppercase tracking-[0.28em] text-accent"
                                >
                                    Keep exploring
                                </span>
                            </div>
                            <h3
                                class="mt-3 font-heading text-[26px] font-extrabold leading-none tracking-[-0.01em] text-white sm:text-[32px]"
                            >
                                Other Projects
                            </h3>
                        </div>
                    </Reveal>

                    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        <Reveal
                            v-for="(project, index) in otherProjects"
                            :key="project.slug"
                            :delay="index * 90"
                        >
                            <Link
                                :href="`/projects/${project.slug}`"
                                class="group relative flex h-full flex-col overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 no-underline backdrop-blur-xl transition-all duration-500 hover:-translate-y-1.5 hover:border-white/20 hover:shadow-[0_28px_70px_-22px_rgba(0,0,0,0.85)]"
                            >
                                <span
                                    class="absolute left-6 top-0 z-20 h-[3px] w-14 rounded-full bg-linear-to-r"
                                    :class="accentFor(index).bar"
                                    aria-hidden="true"
                                />
                                <div class="relative overflow-hidden">
                                    <img
                                        :src="project.image"
                                        :alt="project.title"
                                        width="600"
                                        height="400"
                                        loading="lazy"
                                        class="aspect-[3/2] w-full object-cover transition-transform duration-700 group-hover:scale-[1.07]"
                                    />
                                    <div
                                        class="pointer-events-none absolute inset-0 bg-linear-to-t from-[#0a1524] via-[#0a1524]/20 to-transparent"
                                        aria-hidden="true"
                                    />
                                    <span
                                        class="absolute left-4 top-4 rounded-full border border-white/15 bg-[#07111e]/75 px-3 py-1 font-nav text-[10.5px] font-semibold uppercase tracking-[0.12em] text-white backdrop-blur-md"
                                    >
                                        {{ project.detail_category }}
                                    </span>
                                    <span
                                        class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full border border-white/15 bg-[#07111e]/70 text-[13px] text-white backdrop-blur-md transition-all duration-300 group-hover:border-accent/50 group-hover:bg-accent group-hover:text-white"
                                        aria-hidden="true"
                                    >
                                        <i class="bi bi-arrow-up-right" />
                                    </span>
                                </div>
                                <div class="flex flex-1 flex-col p-5 sm:p-6">
                                    <h4 class="mb-0 font-heading text-[18px] font-bold leading-snug text-white transition-colors duration-300 group-hover:text-accent">
                                        {{ project.title }}
                                    </h4>
                                    <p class="mb-0 mt-2.5 line-clamp-2 text-[13px] leading-relaxed text-white/55">
                                        {{ project.description }}
                                    </p>
                                    <span
                                        class="mt-4 inline-flex items-center gap-1.5 font-nav text-[12px] font-semibold text-accent"
                                    >
                                        View case study
                                        <i
                                            class="bi bi-arrow-right text-[11px] transition-transform duration-300 group-hover:translate-x-1"
                                        />
                                    </span>
                                </div>
                            </Link>
                        </Reveal>
                    </div>
                </div>
            </div>
        </section>
    </template>

    <template v-else>
        <PageHeader title="Project Not Found" current="404" eyebrow="Error 404" icon="bi-folder-x" />
        <PageTicker :items="tickerItems" icon="bi-exclamation-diamond" />
        <section class="page-surface relative overflow-hidden py-16 lg:py-24">
            <div class="page-grid pointer-events-none absolute inset-0" aria-hidden="true" />
            <div
                class="pointer-events-none absolute left-1/2 top-1/2 h-[360px] w-[360px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-accent/10 blur-[120px]"
                aria-hidden="true"
            />
            <div class="relative z-10 mx-auto max-w-[1200px] px-[15px] sm:px-6 lg:px-10">
                <Reveal>
                    <div
                        class="relative mx-auto max-w-[560px] overflow-hidden rounded-[32px] border border-white/[0.08] bg-[#0a1524]/55 px-6 py-12 text-center backdrop-blur-xl sm:px-10 sm:py-14"
                    >
                        <span
                            class="absolute left-1/2 top-0 h-[3px] w-24 -translate-x-1/2 rounded-full bg-linear-to-r from-accent via-sky-400 to-cyan-200"
                            aria-hidden="true"
                        />
                        <p
                            class="shimmer-text mb-0 font-heading text-[84px] font-extrabold leading-none sm:text-[104px]"
                        >
                            404
                        </p>
                        <span
                            class="mx-auto mt-4 flex h-14 w-14 items-center justify-center rounded-2xl border border-white/10 bg-accent/15 text-[24px] text-accent"
                        >
                            <i class="bi bi-folder-x" />
                        </span>
                        <h2 class="mb-0 mt-5 font-heading text-[24px] font-bold text-white sm:text-[28px]">
                            Project not found
                        </h2>
                        <p class="mx-auto mb-0 mt-3 max-w-[400px] text-[14.5px] leading-relaxed text-white/55">
                            The project you are looking for does not exist or has been removed.
                            Explore the rest of my work instead.
                        </p>
                        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                            <Link
                                href="/featured-projects"
                                class="inline-flex items-center gap-2 rounded-full bg-linear-to-r from-accent to-sky-400 px-5 py-3 font-nav text-[13.5px] font-semibold text-white no-underline shadow-[0_14px_34px_-12px_rgba(20,157,221,0.9)] transition-all duration-300 hover:-translate-y-0.5 hover:brightness-110 hover:text-white"
                            >
                                <i class="bi bi-arrow-left" />
                                Back to Featured Projects
                            </Link>
                            <Link
                                href="/"
                                class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.04] px-5 py-3 font-nav text-[13.5px] font-semibold text-white/80 no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-white/30 hover:bg-white/[0.08] hover:text-white"
                            >
                                <i class="bi bi-house-door" />
                                Home
                            </Link>
                        </div>
                    </div>
                </Reveal>
            </div>
        </section>
    </template>
</template>
