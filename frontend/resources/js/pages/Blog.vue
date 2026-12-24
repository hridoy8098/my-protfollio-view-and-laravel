<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import PageHeader from '@/components/ui/PageHeader.vue';
import PageTicker from '@/components/ui/PageTicker.vue';
import Reveal from '@/components/ui/Reveal.vue';
import SectionIntro from '@/components/ui/SectionIntro.vue';
import BlogCard from '@/components/blog/BlogCard.vue';
import { getBlogCategories, getBlogPosts, getSettings } from '@/lib/content';
import { useBlogEngagement } from '@/composables/useBlogEngagement';
import { formatCount } from '@/lib/blog';
import type { SeoMeta } from '@/types/site';
import JsonLdScript from '@/components/JsonLdScript.vue';

defineProps<{
    seo: SeoMeta;
}>();

defineOptions({ layout: AppLayout });

type SortKey = 'views' | 'newest';

const settings = getSettings();
const subtitle = settings.section_subtitles.blog;

const posts = getBlogPosts();
const categories = getBlogCategories();
const { effectiveViews } = useBlogEngagement();

const activeCategory = ref<string | null>(null);
const sortBy = ref<SortKey>('views');

const totalViews = computed(() =>
    posts.reduce((sum, post) => sum + effectiveViews(post), 0),
);

const headerMeta = computed(() => [
    `${posts.length} articles`,
    `${categories.length} categories`,
    `${formatCount(totalViews.value)} reads`,
]);

const stats = computed(() => [
    {
        label: 'Articles',
        value: posts.length,
        dot: 'text-violet-300',
        bar: 'from-violet-400/80 via-fuchsia-300/40 to-transparent',
    },
    {
        label: 'Categories',
        value: categories.length,
        dot: 'text-accent',
        bar: 'from-accent/80 via-sky-400/40 to-transparent',
    },
    {
        label: 'Reads',
        value: formatCount(totalViews.value),
        dot: 'text-emerald-300',
        bar: 'from-emerald-400/80 via-teal-300/40 to-transparent',
    },
]);

const categoryOptions = computed<Array<{ key: string | null; label: string; icon: string }>>(() => [
    { key: null, label: 'All', icon: 'bi-grid-3x3-gap' },
    ...categories.map((category) => ({
        key: category.value as string | null,
        label: category.label,
        icon: category.icon,
    })),
]);

const sortOptions: Array<{ key: SortKey; label: string; icon: string }> = [
    { key: 'views', label: 'Most Viewed', icon: 'bi-graph-up-arrow' },
    { key: 'newest', label: 'Newest', icon: 'bi-stars' },
];

const activeCategoryLabel = computed(
    () => categories.find((category) => category.value === activeCategory.value)?.label ?? null,
);

const filteredPosts = computed(() => {
    const list = activeCategory.value
        ? posts.filter((post) => post.category === activeCategory.value)
        : posts.slice();

    if (sortBy.value === 'newest') {
        list.sort((a, b) => b.date.localeCompare(a.date));
    } else {
        list.sort(
            (a, b) => effectiveViews(b) - effectiveViews(a) || b.date.localeCompare(a.date),
        );
    }

    return list;
});

const activeSortLabel = computed(
    () => sortOptions.find((option) => option.key === sortBy.value)?.label ?? 'Most Viewed',
);

function countFor(value: string | null): number {
    return value ? posts.filter((post) => post.category === value).length : posts.length;
}

function resetFilters() {
    activeCategory.value = null;
    sortBy.value = 'views';
}

const tickerItems = [
    ...categories.map((category) => category.label),
    ...posts.slice(0, 6).map((post) => post.title),
];
</script>

<template>
    <Head>
        <title>{{ seo.title }}</title>
        <meta head-key="description" name="description" :content="seo.description" />
        <meta head-key="robots" name="robots" :content="seo.robots" />
        <link head-key="canonical" rel="canonical" :href="seo.canonical" />

        <meta head-key="og:site_name" property="og:site_name" :content="seo.site_name" />
        <meta head-key="og:locale" property="og:locale" :content="seo.locale" />
        <meta head-key="og:type" property="og:type" :content="seo.og.type" />
        <meta head-key="og:title" property="og:title" :content="seo.og.title" />
        <meta head-key="og:description" property="og:description" :content="seo.og.description" />
        <meta head-key="og:url" property="og:url" :content="seo.og.url" />
        <meta v-if="seo.og.image" head-key="og:image" property="og:image" :content="seo.og.image" />
        <meta v-if="seo.og.image_width" head-key="og:image:width" property="og:image:width" :content="String(seo.og.image_width)" />
        <meta v-if="seo.og.image_height" head-key="og:image:height" property="og:image:height" :content="String(seo.og.image_height)" />
        <meta v-if="seo.og.image_alt" head-key="og:image:alt" property="og:image:alt" :content="seo.og.image_alt" />

        <meta head-key="twitter:card" name="twitter:card" :content="seo.twitter.card" />
        <meta head-key="twitter:title" name="twitter:title" :content="seo.twitter.title" />
        <meta head-key="twitter:description" name="twitter:description" :content="seo.twitter.description" />
        <meta v-if="seo.twitter.image" head-key="twitter:image" name="twitter:image" :content="seo.twitter.image" />
        <meta v-if="seo.twitter.image_alt" head-key="twitter:image:alt" name="twitter:image:alt" :content="seo.twitter.image_alt" />

        <JsonLdScript
            v-for="schema in seo.schemas"
            :key="schema.key"
            :schema="schema"
        />
    </Head>

    <PageHeader
        title="Blog"
        current="Blog"
        eyebrow="Insights & writing"
        icon="bi-journal-richtext"
        code="05"
        :meta="headerMeta"
    />

    <PageTicker :items="tickerItems" icon="bi-journal-text" label="Journal feed" />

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
            Journal
        </span>
        <div
            class="pointer-events-none absolute -right-24 top-10 h-[380px] w-[380px] rounded-full bg-violet-500/10 blur-[130px]"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute -left-24 bottom-10 h-[360px] w-[360px] rounded-full bg-accent/10 blur-[130px]"
            aria-hidden="true"
        />

        <div class="relative z-10 mx-auto max-w-[1200px] px-[15px] sm:px-6 lg:px-10">
            <!-- Console intro -->
            <Reveal>
                <SectionIntro
                    icon="bi-journals"
                    eyebrow="Knowledge base"
                    code="05"
                    tagline="Notes from the build"
                    :subtitle="subtitle"
                    :stats="stats"
                    tone="border-violet-400/25 bg-violet-400/12 text-violet-300"
                    class="mb-8 lg:mb-10"
                />
            </Reveal>

            <!-- Category + sort console -->
            <Reveal :delay="60">
                <div
                    class="holo-brackets relative mb-8 rounded-[26px] border border-white/[0.08] bg-[#07111e]/45 p-3 text-sky-300/40 backdrop-blur-md sm:p-4"
                >
                    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                        <!-- Category pills -->
                        <div class="flex flex-wrap items-center gap-3">
                            <span
                                class="inline-flex items-center gap-2 rounded-xl border border-violet-400/20 bg-violet-400/[0.08] px-3 py-2 font-nav text-[10px] font-bold uppercase tracking-[0.22em] text-violet-200/85"
                            >
                                <span class="signal-bars flex h-3 items-end gap-[2.5px]" aria-hidden="true">
                                    <span class="h-1.5 w-[3px] rounded-full bg-violet-300" />
                                    <span class="h-2.5 w-[3px] rounded-full bg-violet-300/80" />
                                    <span class="h-2 w-[3px] rounded-full bg-violet-300/60" />
                                    <span class="h-3 w-[3px] rounded-full bg-violet-300" />
                                </span>
                                Category console
                            </span>

                            <div
                                class="inline-flex max-w-full flex-wrap items-center gap-1.5 rounded-[22px] border border-white/[0.08] bg-white/[0.03] p-1.5 backdrop-blur-md sm:rounded-full"
                                role="group"
                                aria-label="Filter articles by category"
                            >
                                <button
                                    v-for="option in categoryOptions"
                                    :key="option.label"
                                    type="button"
                                    class="group/pill inline-flex cursor-pointer items-center gap-2 whitespace-nowrap rounded-full border px-3.5 py-2 font-nav text-[12.5px] font-medium transition-all duration-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                                    :class="
                                        activeCategory === option.key
                                            ? 'border-transparent bg-linear-to-r from-accent to-sky-400 text-white shadow-[0_10px_26px_-10px_rgba(20,157,221,0.9)]'
                                            : 'border-transparent text-white/55 hover:bg-white/[0.06] hover:text-white/90'
                                    "
                                    :aria-pressed="activeCategory === option.key"
                                    @click="activeCategory = option.key"
                                >
                                    <i
                                        :class="[
                                            'bi',
                                            option.icon,
                                            'text-[12px]',
                                            activeCategory === option.key ? 'text-white' : 'text-violet-300/80',
                                        ]"
                                        aria-hidden="true"
                                    />
                                    {{ option.label }}
                                    <span
                                        class="rounded-full px-1.5 py-0.5 text-[10px] font-bold leading-none transition-colors duration-300"
                                        :class="
                                            activeCategory === option.key
                                                ? 'bg-white/20 text-white'
                                                : 'bg-white/[0.07] text-white/45 group-hover/pill:text-white/75'
                                        "
                                    >
                                        {{ countFor(option.key) }}
                                    </span>
                                </button>
                            </div>
                        </div>

                        <!-- Sort control -->
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="font-nav text-[10px] font-bold uppercase tracking-[0.22em] text-white/35">
                                Sort
                            </span>
                            <div
                                class="inline-flex items-center gap-1 rounded-full border border-white/[0.08] bg-white/[0.03] p-1.5"
                                role="group"
                                aria-label="Sort articles"
                            >
                                <button
                                    v-for="option in sortOptions"
                                    :key="option.key"
                                    type="button"
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-transparent px-3.5 py-1.5 font-nav text-[12px] font-semibold transition-all duration-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                                    :class="
                                        sortBy === option.key
                                            ? 'bg-violet-400/20 text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.08)]'
                                            : 'text-white/50 hover:bg-white/[0.05] hover:text-white/85'
                                    "
                                    :aria-pressed="sortBy === option.key"
                                    @click="sortBy = option.key"
                                >
                                    <i
                                        :class="[
                                            'bi',
                                            option.icon,
                                            'text-[12px]',
                                            sortBy === option.key ? 'text-violet-300' : 'text-white/40',
                                        ]"
                                        aria-hidden="true"
                                    />
                                    {{ option.label }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <div
                        class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 border-t border-white/[0.06] px-1 pt-3 font-nav text-[11.5px] text-white/40"
                    >
                        <span class="inline-flex items-center gap-1.5" aria-live="polite">
                            <i class="bi bi-funnel text-[11px] text-accent" aria-hidden="true" />
                            Showing <strong class="font-semibold text-white/75">{{ filteredPosts.length }}</strong>
                            of {{ posts.length }} articles
                        </span>
                        <span class="h-1 w-1 rounded-full bg-white/20" aria-hidden="true" />
                        <span>
                            {{ activeCategoryLabel ? `Category: ${activeCategoryLabel}` : 'All categories' }}
                        </span>
                        <span class="h-1 w-1 rounded-full bg-white/20" aria-hidden="true" />
                        <span>Sorted by {{ activeSortLabel }}</span>
                    </div>
                </div>
            </Reveal>

            <!-- Article grid -->
            <div
                v-if="filteredPosts.length"
                class="grid gap-5 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3"
            >
                <Reveal
                    v-for="(post, index) in filteredPosts"
                    :key="post.slug"
                    :delay="(index % 3) * 80"
                    class="h-full"
                >
                    <BlogCard :post="post" :eager="index < 3" />
                </Reveal>
            </div>

            <!-- Empty state -->
            <div
                v-else
                class="flex flex-col items-center justify-center rounded-[28px] border border-dashed border-white/12 bg-white/[0.02] px-6 py-16 text-center backdrop-blur-md"
            >
                <span
                    class="flex h-14 w-14 items-center justify-center rounded-2xl border border-white/10 bg-violet-400/10 text-[24px] text-violet-300"
                >
                    <i class="bi bi-journal-x" aria-hidden="true" />
                </span>
                <p class="mb-0 mt-4 font-heading text-[19px] font-bold text-white">
                    No articles in this category yet
                </p>
                <p class="mb-0 mt-1.5 font-nav text-[13px] text-white/50">
                    New notes are on the way — try another category or view everything.
                </p>
                <button
                    type="button"
                    class="mt-5 cursor-pointer rounded-full border border-white/15 bg-white/[0.05] px-5 py-2 font-nav text-[12.5px] font-medium text-white/75 transition-all duration-300 hover:border-accent/45 hover:bg-accent/10 hover:text-white"
                    @click="resetFilters"
                >
                    Show all articles
                </button>
            </div>

            <!-- Bottom CTA bar -->
            <Reveal :delay="120">
                <div
                    class="relative mt-10 flex flex-col items-start justify-between gap-5 overflow-hidden rounded-[24px] border border-white/[0.08] bg-linear-to-r from-accent/[0.09] via-white/[0.03] to-violet-400/[0.08] px-5 py-5 backdrop-blur-xl sm:px-6 lg:flex-row lg:items-center"
                >
                    <span
                        class="pointer-events-none absolute -right-14 -top-14 h-36 w-36 rounded-full bg-violet-500/15 blur-[60px]"
                        aria-hidden="true"
                    />
                    <div class="relative flex items-center gap-3.5">
                        <span
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-accent/25 bg-accent/10 text-[18px] text-accent"
                        >
                            <i class="bi bi-lightbulb" aria-hidden="true" />
                        </span>
                        <div>
                            <p class="mb-0 font-heading text-[17px] font-bold text-white">
                                Enjoyed reading? Let's turn ideas into a product.
                            </p>
                            <p class="mb-0 mt-1 font-nav text-[12px] text-white/45">
                                From full-stack builds to AI/ML integration and automation.
                            </p>
                        </div>
                    </div>
                    <div class="relative flex flex-wrap items-center gap-2.5">
                        <Link
                            href="/services"
                            class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.04] px-4 py-2.5 font-nav text-[12.5px] font-semibold text-white/80 no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-accent/45 hover:bg-accent/10 hover:text-white"
                        >
                            <i class="bi bi-grid-3x3-gap text-accent" aria-hidden="true" />
                            Explore services
                        </Link>
                        <Link
                            href="/contact"
                            class="shine group inline-flex items-center gap-2 rounded-full bg-linear-to-r from-accent to-sky-400 px-5 py-2.5 font-nav text-[12.5px] font-semibold text-white no-underline shadow-[0_12px_28px_-10px_rgba(20,157,221,0.85)] transition-all duration-300 hover:-translate-y-0.5 hover:text-white"
                        >
                            <i class="bi bi-send" aria-hidden="true" />
                            Start a project
                            <i
                                class="bi bi-arrow-right text-[12px] transition-transform duration-300 group-hover:translate-x-1"
                                aria-hidden="true"
                            />
                        </Link>
                    </div>
                </div>
            </Reveal>
        </div>
    </section>
</template>
