<script setup lang="ts">
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import PageHeader from '@/components/ui/PageHeader.vue';
import PageTicker from '@/components/ui/PageTicker.vue';
import Reveal from '@/components/ui/Reveal.vue';
import BlogCard from '@/components/blog/BlogCard.vue';
import BlogRating from '@/components/blog/BlogRating.vue';
import BlogComments from '@/components/blog/BlogComments.vue';
import BlogServices from '@/components/blog/BlogServices.vue';
import {
    getBlogCategory,
    getBlogPostBySlug,
    getBlogPosts,
    getProfile,
    getRelatedBlogPosts,
    getServices,
    getSettings,
} from '@/lib/content';
import type { BlogBlock, BlogCategory, SeoMeta } from '@/types/site';
import JsonLdScript from '@/components/JsonLdScript.vue';
import { useBlogEngagement } from '@/composables/useBlogEngagement';
import {
    avatarToneFor,
    categoryTone,
    formatBlogDate,
    formatCount,
    initialsOf,
} from '@/lib/blog';

const props = defineProps<{
    slug: string;
    seo: SeoMeta;
}>();

defineOptions({ layout: AppLayout });

const settings = getSettings();
const profile = getProfile();
const services = getServices();

const { effectiveViews, ratingSummary, commentsFor, commentCountFor, recordView } = useBlogEngagement();

const post = computed(() => getBlogPostBySlug(props.slug));
const postSections = computed<BlogBlock[]>(() => post.value?.sections ?? []);
const category = computed<BlogCategory | null>(() => (post.value ? getBlogCategory(post.value.category) : null));
const tone = computed(() => categoryTone(post.value?.category ?? 'web-dev'));
const rating = computed(() => (post.value ? ratingSummary(post.value) : null));
const ratingAverage = computed(() => (rating.value?.average ?? 0).toFixed(1));
const ratingCount = computed(() => rating.value?.count ?? 0);
const views = computed(() => (post.value ? effectiveViews(post.value) : 0));
const comments = computed(() => (post.value ? commentsFor(post.value) : []));
const commentCount = computed(() => (post.value ? commentCountFor(post.value) : 0));
const related = computed(() => (post.value ? getRelatedBlogPosts(post.value.slug, 3) : []));

const postIndex = computed(() => getBlogPosts().findIndex((item) => item.slug === props.slug));
const articleCode = computed(() => `B-${pad2(Math.max(0, postIndex.value) + 1)}`);

function pad2(value: number): string {
    return String(value).padStart(2, '0');
}

function blockId(index: number): string {
    return `article-section-${index}`;
}

const headings = computed<Array<{ id: string; text: string }>>(() => {
    const current = post.value;
    if (!current) return [];

    const list: Array<{ id: string; text: string }> = [];
    postSections.value.forEach((block, index) => {
        // FAQ / subheadings (h3) stay out of the table of contents.
        if (block.type === 'heading' && block.text && block.level !== 3) {
            list.push({ id: blockId(index), text: block.text });
        }
    });
    return list;
});

const headerMeta = computed(() => {
    const current = post.value;
    if (!current) return ['Journal'];

    return [
        category.value?.label ?? current.category,
        formatBlogDate(current.date),
        `${current.read_time} min read`,
        `${formatCount(views.value)} views`,
    ];
});

const tickerItems = computed(() => {
    const current = post.value;
    if (!current) return ['Journal', 'Insights', 'Full-Stack', 'AI / ML', 'Writing'];

    return [
        category.value?.label ?? current.category,
        ...current.tags,
        `${current.read_time} min read`,
        `By ${current.author}`,
    ];
});

/* ------------------------------ Copy link ------------------------------ */

const copyState = ref<'idle' | 'copied' | 'failed'>('idle');
let copyTimer: ReturnType<typeof setTimeout> | undefined;

// Count one view per browser per article, then keep it live across navigation.
watch(
    () => post.value?.slug,
    (slug) => {
        if (slug) recordView(slug);
        copyState.value = 'idle';
    },
    { immediate: true },
);

const copyLabel = computed(() => {
    if (copyState.value === 'copied') return 'Link copied!';
    if (copyState.value === 'failed') return 'Copy failed';
    return 'Copy link';
});

const copyMessage = computed(() => {
    if (copyState.value === 'copied') return 'Article link copied to your clipboard.';
    if (copyState.value === 'failed') {
        return 'Could not copy automatically — please copy the URL from the address bar.';
    }
    return '';
});

function scheduleCopyReset() {
    if (copyTimer) clearTimeout(copyTimer);
    copyTimer = setTimeout(() => {
        copyState.value = 'idle';
    }, 2600);
}

async function copyLink() {
    const current = post.value;
    if (!current) return;

    const url = `${window.location.origin}/blog/${current.slug}`;
    let ok = false;

    try {
        if (navigator.clipboard?.writeText) {
            await navigator.clipboard.writeText(url);
            ok = true;
        }
    } catch {
        ok = false;
    }

    if (!ok) {
        try {
            const area = document.createElement('textarea');
            area.value = url;
            area.setAttribute('readonly', '');
            area.style.position = 'fixed';
            area.style.top = '-1000px';
            area.style.opacity = '0';
            document.body.appendChild(area);
            area.select();
            ok = document.execCommand('copy');
            document.body.removeChild(area);
        } catch {
            ok = false;
        }
    }

    copyState.value = ok ? 'copied' : 'failed';
    scheduleCopyReset();
}

onBeforeUnmount(() => {
    if (copyTimer) clearTimeout(copyTimer);
});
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

        <meta v-if="seo.article?.published_time" head-key="article:published_time" property="article:published_time" :content="seo.article.published_time" />
        <meta v-if="seo.article?.modified_time" head-key="article:modified_time" property="article:modified_time" :content="seo.article.modified_time" />
        <meta v-if="seo.article?.author" head-key="article:author" property="article:author" :content="seo.article.author" />
        <meta v-if="seo.article?.section" head-key="article:section" property="article:section" :content="seo.article.section" />
        <meta v-if="seo.article?.tags.length" head-key="article:tag" property="article:tag" :content="seo.article.tags.join(', ')" />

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

    <template v-if="post">
        <PageHeader
            title="Blog Details"
            title-as="p"
            :current="post.title"
            eyebrow="From the journal"
            :icon="category?.icon ?? 'bi-journal-richtext'"
            :code="articleCode"
            :meta="headerMeta"
        />

        <PageTicker :items="tickerItems" icon="bi-journal-text" label="Article feed" />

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
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-7">
                    <!-- MAIN COLUMN -->
                    <div class="min-w-0 space-y-6 lg:col-span-8">
                        <!-- Article hero -->
                        <Reveal>
                            <article
                                id="article-top"
                                class="holo-border relative scroll-mt-6 overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/60 backdrop-blur-xl"
                            >
                                <div class="relative overflow-hidden">
                                    <img
                                        :src="post.cover"
                                        :alt="`${post.title} - cover image`"
                                        width="1200"
                                        height="630"
                                        decoding="async"
                                        fetchpriority="high"
                                        class="aspect-[16/10] w-full object-cover sm:aspect-[16/8]"
                                    />
                                    <div
                                        class="pointer-events-none absolute inset-0 bg-linear-to-t from-[#0a1524] via-[#0a1524]/35 to-transparent"
                                        aria-hidden="true"
                                    />
                                    <span class="scan-sweep-y" aria-hidden="true" />
                                    <span
                                        class="holo-brackets pointer-events-none absolute inset-3 z-10 rounded-[20px] text-white/40"
                                        aria-hidden="true"
                                    />

                                    <div class="absolute inset-x-4 bottom-4 z-20 flex flex-wrap items-center gap-2 sm:left-6 sm:right-6 sm:bottom-5">
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 font-nav text-[10.5px] font-bold uppercase tracking-[0.14em] backdrop-blur-md"
                                            :class="tone.icon"
                                        >
                                            <i
                                                class="bi text-[11px]"
                                                :class="category?.icon ?? 'bi-journal-text'"
                                                aria-hidden="true"
                                            />
                                            {{ category?.label ?? post.category }}
                                        </span>
                                        <span
                                            v-if="post.is_featured"
                                            class="shine inline-flex items-center gap-1.5 rounded-full bg-linear-to-r from-accent to-sky-400 px-3 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.12em] text-white shadow-[0_8px_20px_-8px_rgba(20,157,221,0.9)]"
                                        >
                                            <i class="bi bi-star-fill text-[9px]" aria-hidden="true" />
                                            Featured story
                                        </span>
                                        <span
                                            class="ml-auto inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-[#07111e]/80 px-3 py-1.5 font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/80 backdrop-blur-md"
                                        >
                                            <span class="text-accent">//</span>
                                            {{ articleCode }}
                                        </span>
                                    </div>
                                </div>

                                <div class="relative p-6 sm:p-8">
                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-3">
                                        <span class="inline-flex items-center gap-2.5">
                                            <span
                                                class="flex h-9 w-9 items-center justify-center rounded-full border font-nav text-[11px] font-bold"
                                                :class="avatarToneFor(post.author)"
                                                aria-hidden="true"
                                            >
                                                {{ initialsOf(post.author) }}
                                            </span>
                                            <span class="text-left">
                                                <span class="block font-nav text-[12.5px] font-semibold text-white">
                                                    {{ post.author }}
                                                </span>
                                                <span class="block font-nav text-[10.5px] text-white/40">
                                                    {{ profile.role }}
                                                </span>
                                            </span>
                                        </span>
                                        <span class="hidden h-8 w-px bg-white/10 sm:block" aria-hidden="true" />
                                        <span class="inline-flex items-center gap-1.5 font-nav text-[11.5px] text-white/45">
                                            <i class="bi bi-calendar3 text-accent" aria-hidden="true" />
                                            {{ formatBlogDate(post.date) }}
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 font-nav text-[11.5px] text-white/45">
                                            <i class="bi bi-clock text-accent" aria-hidden="true" />
                                            {{ post.read_time }} min read
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 font-nav text-[11.5px] text-white/45">
                                            <i class="bi bi-eye text-accent" aria-hidden="true" />
                                            {{ formatCount(views) }} views
                                        </span>
                                    </div>

                                    <h1
                                        class="mb-0 mt-5 font-heading text-[26px] font-extrabold leading-[1.15] tracking-[-0.02em] text-white sm:text-[34px] lg:text-[38px]"
                                    >
                                        {{ post.title }}
                                    </h1>

                                    <p class="mb-0 mt-4 text-[15px] leading-relaxed text-white/65 sm:text-[16px]">
                                        {{ post.excerpt }}
                                    </p>
                                </div>
                            </article>
                        </Reveal>

                        <!-- Article body -->
                        <Reveal :delay="60">
                            <div
                                class="relative overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#081422]/60 p-5 backdrop-blur-xl sm:p-8 lg:p-10"
                            >
                                <span
                                    class="absolute left-7 top-0 h-[3px] w-16 rounded-full bg-linear-to-r from-accent via-sky-400 to-cyan-200"
                                    aria-hidden="true"
                                />
                                <span
                                    class="holo-brackets pointer-events-none absolute inset-0 rounded-[28px] text-white/15"
                                    aria-hidden="true"
                                />

                                <div class="blog-prose relative">
                                    <template
                                        v-for="(block, index) in post.sections"
                                        :key="`${index}-${block.type}`"
                                    >
                                        <p v-if="block.type === 'paragraph'">{{ block.text }}</p>

                                        <h3
                                            v-else-if="block.type === 'heading' && block.level === 3"
                                            :id="blockId(index)"
                                            class="blog-h blog-h-sub"
                                        >
                                            {{ block.text }}
                                        </h3>

                                        <h2
                                            v-else-if="block.type === 'heading'"
                                            :id="blockId(index)"
                                            class="blog-h"
                                        >
                                            {{ block.text }}
                                        </h2>

                                        <ol
                                            v-else-if="block.type === 'list' && block.ordered"
                                            class="blog-list blog-list-ordered"
                                        >
                                            <li v-for="(item, itemIndex) in block.items ?? []" :key="itemIndex">
                                                {{ item }}
                                            </li>
                                        </ol>

                                        <ul v-else-if="block.type === 'list'" class="blog-list">
                                            <li v-for="(item, itemIndex) in block.items ?? []" :key="itemIndex">
                                                {{ item }}
                                            </li>
                                        </ul>

                                        <blockquote v-else-if="block.type === 'quote'" class="blog-quote">
                                            <p>{{ block.text }}</p>
                                            <cite v-if="block.cite">{{ block.cite }}</cite>
                                        </blockquote>

                                        <figure v-else-if="block.type === 'code'" class="blog-code">
                                            <figcaption class="blog-code-bar">
                                                <span class="flex items-center gap-1.5" aria-hidden="true">
                                                    <span class="h-2 w-2 rounded-full bg-rose-400/70" />
                                                    <span class="h-2 w-2 rounded-full bg-amber-300/70" />
                                                    <span class="h-2 w-2 rounded-full bg-emerald-400/70" />
                                                </span>
                                                <span
                                                    class="ml-auto font-nav text-[9.5px] font-semibold uppercase tracking-[0.22em] text-white/35"
                                                >
                                                    {{ block.language ?? 'code' }}
                                                </span>
                                            </figcaption>
                                            <pre class="blog-code-pre"><code>{{ block.code }}</code></pre>
                                        </figure>

                                        <aside v-else-if="block.type === 'callout'" class="blog-callout">
                                            <span class="blog-callout-icon" aria-hidden="true">
                                                <i class="bi bi-lightbulb" />
                                            </span>
                                            <div class="min-w-0">
                                                <p class="blog-callout-title">{{ block.title }}</p>
                                                <p class="blog-callout-text">{{ block.text }}</p>
                                            </div>
                                        </aside>

                                        <figure v-else-if="block.type === 'image'" class="blog-figure">
                                            <img
                                                :src="block.url"
                                                :alt="block.alt ?? ''"
                                                :width="block.width ?? 1200"
                                                :height="block.height ?? 675"
                                                loading="lazy"
                                                decoding="async"
                                                class="blog-figure-img"
                                            />
                                            <figcaption v-if="block.caption" class="blog-figure-caption">
                                                <i class="bi bi-card-image mr-1.5 text-accent" aria-hidden="true" />{{ block.caption }}
                                            </figcaption>
                                        </figure>
                                    </template>
                                </div>

                                <!-- Tags + actions -->
                                <div
                                    class="relative mt-9 flex flex-col gap-4 border-t border-white/[0.07] pt-6 lg:flex-row lg:items-center lg:justify-between"
                                >
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span
                                            class="font-nav text-[10px] font-bold uppercase tracking-[0.22em] text-white/35"
                                        >
                                            Tags
                                        </span>
                                        <span
                                            v-for="tag in post.tags"
                                            :key="tag"
                                            class="rounded-lg border border-white/[0.08] bg-white/[0.04] px-2.5 py-1 font-nav text-[11px] font-medium text-white/60"
                                        >
                                            #{{ tag }}
                                        </span>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">
                                        <button
                                            type="button"
                                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-white/12 bg-white/[0.04] px-4 py-2 font-nav text-[12px] font-semibold text-white/75 backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-accent/45 hover:bg-accent/10 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                                            @click="copyLink"
                                        >
                                            <i
                                                :class="[
                                                    'text-[12px]',
                                                    copyState === 'copied'
                                                        ? 'bi bi-check2 text-emerald-300'
                                                        : copyState === 'failed'
                                                          ? 'bi bi-exclamation-triangle text-rose-300'
                                                          : 'bi bi-link-45deg text-accent',
                                                ]"
                                                aria-hidden="true"
                                            />
                                            {{ copyLabel }}
                                        </button>
                                        <Link
                                            href="/blog"
                                            class="inline-flex items-center gap-1.5 rounded-full border border-white/12 bg-white/[0.04] px-4 py-2 font-nav text-[12px] font-semibold text-white/75 no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-white/25 hover:bg-white/[0.08] hover:text-white"
                                        >
                                            <i class="bi bi-arrow-left text-[12px]" aria-hidden="true" />
                                            All blogs
                                        </Link>
                                    </div>
                                </div>

                                <p
                                    v-if="copyMessage"
                                    class="relative mb-0 mt-3 font-nav text-[11.5px]"
                                    :class="copyState === 'copied' ? 'text-emerald-300' : 'text-rose-300'"
                                    role="status"
                                    aria-live="polite"
                                >
                                    {{ copyMessage }}
                                </p>
                            </div>
                        </Reveal>

                        <!-- Rating -->
                        <Reveal :delay="60">
                            <BlogRating :post="post" />
                        </Reveal>

                        <!-- Comments -->
                        <Reveal :delay="80">
                            <BlogComments :post="post" />
                        </Reveal>
                    </div>

                    <!-- SIDEBAR -->
                    <aside class="min-w-0 lg:col-span-4">
                        <div class="space-y-5 lg:sticky lg:top-6">
                            <!-- Table of contents -->
                            <Reveal>
                                <nav
                                    aria-label="On this page"
                                    class="relative overflow-hidden rounded-[26px] border border-white/[0.08] bg-[#0a1524]/60 p-5 backdrop-blur-xl sm:p-6"
                                >
                                    <span
                                        class="absolute left-5 top-0 h-[3px] w-14 rounded-full bg-linear-to-r from-violet-400 via-fuchsia-300 to-pink-300"
                                        aria-hidden="true"
                                    />
                                    <span
                                        class="holo-brackets pointer-events-none absolute inset-0 rounded-[26px] text-white/15"
                                        aria-hidden="true"
                                    />
                                    <div class="relative flex items-center gap-2.5">
                                        <span
                                            class="flex h-8 w-8 items-center justify-center rounded-xl border border-violet-400/25 bg-violet-400/12 text-[14px] text-violet-300"
                                            aria-hidden="true"
                                        >
                                            <i class="bi bi-list-nested" />
                                        </span>
                                        <div>
                                            <p class="mb-0 font-nav text-[10px] font-bold uppercase tracking-[0.24em] text-white/45">
                                                On this page
                                            </p>
                                            <p class="mb-0 mt-0.5 font-nav text-[10.5px] text-white/30">
                                                {{ headings.length + 1 }} sections · {{ post.read_time }} min read
                                            </p>
                                        </div>
                                    </div>

                                    <ol class="relative m-0 mt-4 flex list-none flex-col gap-1 p-0">
                                        <li>
                                            <a
                                                href="#article-top"
                                                class="group flex items-center gap-3 rounded-xl border border-transparent px-3 py-2 font-nav text-[12.5px] font-medium text-white/60 no-underline transition-all duration-300 hover:border-white/[0.08] hover:bg-white/[0.04] hover:text-white"
                                            >
                                                <span class="font-nav text-[10px] font-bold tracking-[0.16em] text-violet-300/80">
                                                    00
                                                </span>
                                                Overview
                                            </a>
                                        </li>
                                        <li v-for="(heading, index) in headings" :key="heading.id">
                                            <a
                                                :href="`#${heading.id}`"
                                                class="group flex items-start gap-3 rounded-xl border border-transparent px-3 py-2 font-nav text-[12.5px] font-medium leading-snug text-white/60 no-underline transition-all duration-300 hover:border-white/[0.08] hover:bg-white/[0.04] hover:text-white"
                                            >
                                                <span class="mt-px font-nav text-[10px] font-bold tracking-[0.16em] text-accent/75">
                                                    {{ pad2(index + 1) }}
                                                </span>
                                                <span>{{ heading.text }}</span>
                                            </a>
                                        </li>
                                    </ol>
                                </nav>
                            </Reveal>

                            <!-- Article info -->
                            <Reveal :delay="60">
                                <div
                                    class="relative overflow-hidden rounded-[26px] border border-white/[0.08] bg-[#0a1524]/60 p-5 backdrop-blur-xl sm:p-6"
                                >
                                    <span
                                        class="absolute left-5 top-0 h-[3px] w-14 rounded-full bg-linear-to-r from-emerald-400 via-teal-300 to-sky-300"
                                        aria-hidden="true"
                                    />
                                    <span
                                        class="holo-brackets pointer-events-none absolute inset-0 rounded-[26px] text-white/15"
                                        aria-hidden="true"
                                    />

                                    <div class="relative flex items-center gap-3">
                                        <span class="relative shrink-0">
                                            <img
                                                :src="profile.photo_url"
                                                :alt="post.author"
                                                width="48"
                                                height="48"
                                                class="h-12 w-12 rounded-full border border-white/15 object-cover"
                                            />
                                            <span
                                                class="absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full border-2 border-[#0a1524] bg-emerald-400"
                                                aria-hidden="true"
                                            />
                                        </span>
                                        <div class="min-w-0">
                                            <p class="mb-0 font-heading text-[15px] font-bold text-white">
                                                {{ post.author }}
                                            </p>
                                            <p class="mb-0 mt-0.5 font-nav text-[11px] leading-snug text-white/45">
                                                {{ profile.role }}
                                            </p>
                                        </div>
                                    </div>

                                    <dl class="relative m-0 mt-4 border-t border-white/[0.06] pt-1">
                                        <div class="flex items-center justify-between gap-3 border-b border-white/[0.05] py-2.5">
                                            <dt class="inline-flex items-center gap-2 font-nav text-[10.5px] font-semibold uppercase tracking-[0.16em] text-white/35">
                                                <i class="bi bi-calendar3 text-[11px] text-accent" aria-hidden="true" />
                                                Published
                                            </dt>
                                            <dd class="m-0 font-nav text-[12px] font-medium text-white/80">
                                                {{ formatBlogDate(post.date) }}
                                            </dd>
                                        </div>
                                        <div class="flex items-center justify-between gap-3 border-b border-white/[0.05] py-2.5">
                                            <dt class="inline-flex items-center gap-2 font-nav text-[10.5px] font-semibold uppercase tracking-[0.16em] text-white/35">
                                                <i class="bi bi-clock text-[11px] text-violet-300" aria-hidden="true" />
                                                Read time
                                            </dt>
                                            <dd class="m-0 font-nav text-[12px] font-medium text-white/80">
                                                {{ post.read_time }} minutes
                                            </dd>
                                        </div>
                                        <div class="flex items-center justify-between gap-3 border-b border-white/[0.05] py-2.5">
                                            <dt class="inline-flex items-center gap-2 font-nav text-[10.5px] font-semibold uppercase tracking-[0.16em] text-white/35">
                                                <i class="bi bi-eye text-[11px] text-emerald-300" aria-hidden="true" />
                                                Views
                                            </dt>
                                            <dd class="m-0 font-nav text-[12px] font-medium text-white/80">
                                                {{ formatCount(views) }}
                                            </dd>
                                        </div>
                                        <div class="flex items-center justify-between gap-3 border-b border-white/[0.05] py-2.5">
                                            <dt class="inline-flex items-center gap-2 font-nav text-[10.5px] font-semibold uppercase tracking-[0.16em] text-white/35">
                                                <i class="bi bi-chat-dots text-[11px] text-violet-300" aria-hidden="true" />
                                                Comments
                                            </dt>
                                            <dd class="m-0 font-nav text-[12px] font-medium text-white/80">
                                                {{ comments.length }}
                                            </dd>
                                        </div>
                                        <div class="flex items-center justify-between gap-3 py-2.5">
                                            <dt class="inline-flex items-center gap-2 font-nav text-[10.5px] font-semibold uppercase tracking-[0.16em] text-white/35">
                                                <i class="bi bi-star-fill text-[11px] text-amber-300" aria-hidden="true" />
                                                Rating
                                            </dt>
                                            <dd class="m-0 font-nav text-[12px] font-medium text-white/80">
                                                {{ ratingAverage }} / 5
                                                <span class="text-white/35">({{ ratingCount }})</span>
                                            </dd>
                                        </div>
                                    </dl>
                                </div>
                            </Reveal>

                            <!-- CTA -->
                            <Reveal :delay="120">
                                <div
                                    class="holo-border relative overflow-hidden rounded-[26px] border border-white/[0.08] bg-linear-to-br from-[#0d2138]/85 via-[#081524]/90 to-[#120f2e]/85 p-5 backdrop-blur-xl sm:p-6"
                                >
                                    <span
                                        class="pointer-events-none absolute -right-16 -top-16 h-44 w-44 rounded-full bg-accent/20 blur-[60px]"
                                        aria-hidden="true"
                                    />
                                    <span
                                        class="pointer-events-none absolute -bottom-16 -left-12 h-40 w-40 rounded-full bg-violet-500/20 blur-[60px]"
                                        aria-hidden="true"
                                    />
                                    <span
                                        class="relative flex h-11 w-11 items-center justify-center rounded-2xl border border-accent/25 bg-accent/12 text-[19px] text-accent shadow-[0_0_28px_-8px_rgba(20,157,221,0.7)]"
                                        aria-hidden="true"
                                    >
                                        <i class="bi bi-chat-square-heart" />
                                    </span>
                                    <h3 class="relative mb-0 mt-4 font-heading text-[18px] font-bold text-white">
                                        Have a project like this in mind?
                                    </h3>
                                    <p class="relative mb-0 mt-2 text-[13px] leading-relaxed text-white/55">
                                        I build full-stack products and AI features end-to-end. Tell me what
                                        you're working on.
                                    </p>
                                    <div class="relative mt-5 flex flex-col gap-2.5">
                                        <Link
                                            href="/contact"
                                            class="shine group/cta inline-flex items-center justify-center gap-2 rounded-full bg-linear-to-r from-accent to-sky-400 px-5 py-3 font-nav text-[13px] font-semibold text-white no-underline shadow-[0_14px_34px_-12px_rgba(20,157,221,0.9)] transition-all duration-300 hover:-translate-y-0.5 hover:text-white hover:brightness-110"
                                        >
                                            <i class="bi bi-send" aria-hidden="true" />
                                            Start a project
                                            <i
                                                class="bi bi-arrow-right text-[12px] transition-transform duration-300 group-hover/cta:translate-x-1"
                                                aria-hidden="true"
                                            />
                                        </Link>
                                        <Link
                                            href="/services"
                                            class="inline-flex items-center justify-center gap-2 rounded-full border border-white/15 bg-white/[0.04] px-5 py-3 font-nav text-[13px] font-semibold text-white/80 no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-accent/40 hover:bg-accent/10 hover:text-white"
                                        >
                                            <i class="bi bi-grid-3x3-gap" aria-hidden="true" />
                                            Explore services
                                        </Link>
                                    </div>
                                </div>
                            </Reveal>
                        </div>
                    </aside>
                </div>

                <!-- Related posts -->
                <div v-if="related.length" class="mt-12 lg:mt-16">
                    <Reveal>
                        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <div class="flex items-center gap-2.5">
                                    <span
                                        class="h-px w-6 bg-linear-to-r from-accent to-transparent"
                                        aria-hidden="true"
                                    />
                                    <span
                                        class="inline-flex items-center gap-2 font-nav text-[10.5px] font-bold uppercase tracking-[0.26em] text-white/45"
                                    >
                                        <i class="bi bi-collection text-accent" aria-hidden="true" />
                                        Keep reading
                                    </span>
                                </div>
                                <h2
                                    class="mb-0 mt-3 font-heading text-[28px] font-extrabold tracking-[-0.02em] sm:text-[34px]"
                                >
                                    <span class="shimmer-text">Related reading</span>
                                </h2>
                            </div>
                            <Link
                                href="/blog"
                                class="inline-flex w-fit items-center gap-2 rounded-full border border-white/12 bg-white/[0.04] px-4 py-2.5 font-nav text-[12.5px] font-semibold text-white/75 no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-accent/40 hover:bg-accent/10 hover:text-white"
                            >
                                <i class="bi bi-grid text-accent" aria-hidden="true" />
                                View all articles
                            </Link>
                        </div>
                    </Reveal>

                    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                        <Reveal
                            v-for="(item, index) in related"
                            :key="item.slug"
                            :delay="(index % 3) * 80"
                            class="h-full"
                        >
                            <BlogCard :post="item" />
                        </Reveal>
                    </div>
                </div>

                <!-- Services -->
                <BlogServices :services="services" />
            </div>
        </section>
    </template>

    <template v-else>
        <PageHeader
            title="Article Not Found"
            current="404"
            eyebrow="Error 404"
            icon="bi-journal-x"
            code="00"
            :meta="['Journal', '404', 'Keep exploring']"
        />
        <PageTicker :items="tickerItems" icon="bi-exclamation-diamond" label="Signal lost" />

        <section class="page-surface relative overflow-hidden py-16 lg:py-24">
            <div class="page-grid pointer-events-none absolute inset-0" aria-hidden="true" />
            <div
                class="pointer-events-none absolute left-1/2 top-1/2 h-[360px] w-[360px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-violet-500/10 blur-[120px]"
                aria-hidden="true"
            />
            <div class="relative z-10 mx-auto max-w-[1200px] px-[15px] sm:px-6 lg:px-10">
                <Reveal>
                    <div
                        class="holo-brackets relative mx-auto max-w-[560px] overflow-hidden rounded-[32px] border border-white/[0.08] bg-[#0a1524]/55 px-6 py-12 text-center text-sky-300/40 backdrop-blur-xl sm:px-10 sm:py-14"
                    >
                        <span
                            class="absolute left-1/2 top-0 h-[3px] w-24 -translate-x-1/2 rounded-full bg-linear-to-r from-violet-400 via-accent to-sky-400"
                            aria-hidden="true"
                        />
                        <span
                            class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-violet-500/15 blur-[70px]"
                            aria-hidden="true"
                        />
                        <p class="shimmer-text relative mb-0 font-heading text-[84px] font-extrabold leading-none sm:text-[104px]">
                            404
                        </p>
                        <span
                            class="relative mx-auto mt-4 flex h-14 w-14 items-center justify-center rounded-2xl border border-white/10 bg-violet-400/12 text-[24px] text-violet-300"
                            aria-hidden="true"
                        >
                            <i class="bi bi-journal-x" />
                        </span>
                        <h2 class="relative mb-0 mt-5 font-heading text-[24px] font-bold text-white sm:text-[28px]">
                            Story not found
                        </h2>
                        <p class="relative mx-auto mb-0 mt-3 max-w-[420px] text-[14.5px] leading-relaxed text-white/55">
                            The article you are looking for does not exist, was moved or is still a draft.
                            Browse the journal for more insights instead.
                        </p>
                        <div class="relative mt-8 flex flex-wrap items-center justify-center gap-3">
                            <Link
                                href="/blog"
                                class="shine inline-flex items-center gap-2 rounded-full bg-linear-to-r from-accent to-sky-400 px-5 py-3 font-nav text-[13.5px] font-semibold text-white no-underline shadow-[0_14px_34px_-12px_rgba(20,157,221,0.9)] transition-all duration-300 hover:-translate-y-0.5 hover:text-white hover:brightness-110"
                            >
                                <i class="bi bi-arrow-left" aria-hidden="true" />
                                Back to Blog
                            </Link>
                            <Link
                                href="/"
                                class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.04] px-5 py-3 font-nav text-[13.5px] font-semibold text-white/80 no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-white/30 hover:bg-white/[0.08] hover:text-white"
                            >
                                <i class="bi bi-house-door" aria-hidden="true" />
                                Home
                            </Link>
                        </div>
                    </div>
                </Reveal>
            </div>
        </section>
    </template>
</template>
