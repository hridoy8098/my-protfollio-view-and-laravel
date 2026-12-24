<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import type { BlogPost } from '@/types/site';
import Reveal from '@/components/ui/Reveal.vue';
import SectionEyebrow from '@/components/ui/SectionEyebrow.vue';
import { useBlogEngagement, type RatingSummary } from '@/composables/useBlogEngagement';
import { categoryTone, formatBlogDate, formatCount } from '@/lib/blog';
import { getBlogCategories } from '@/lib/content';

const props = defineProps<{
    posts: BlogPost[];
    subtitle: string;
}>();

const { effectiveViews, ratingSummary, commentCountFor } = useBlogEngagement();

const categories = getBlogCategories();

interface RankedEntry {
    post: BlogPost;
    rank: number;
    views: number;
    rating: RatingSummary;
    comments: number;
}

const ranked = computed<RankedEntry[]>(() =>
    props.posts
        .map((post) => ({
            post,
            rank: 0,
            views: effectiveViews(post),
            rating: ratingSummary(post),
            comments: commentCountFor(post),
        }))
        .sort((a, b) => b.views - a.views || b.post.date.localeCompare(a.post.date))
        .slice(0, 10)
        .map((entry, index) => ({ ...entry, rank: index + 1 })),
);

const spotlights = computed(() => ranked.value.slice(0, 3));
const runners = computed(() => ranked.value.slice(3));
const totalReads = computed(() =>
    props.posts.reduce((sum, post) => sum + effectiveViews(post), 0),
);

function categoryLabel(value: string): string {
    return categories.find((category) => category.value === value)?.label ?? value;
}

function categoryIcon(value: string): string {
    return categories.find((category) => category.value === value)?.icon ?? 'bi-journal-text';
}

function pad(value: number): string {
    return String(value).padStart(2, '0');
}
</script>

<template>
    <section id="blog" class="blog-modern relative overflow-hidden py-16 lg:py-24">
        <!-- Top hairline glow -->
        <span
            class="pointer-events-none absolute inset-x-0 top-0 mx-auto h-px w-2/3 bg-linear-to-r from-transparent via-violet-400/45 to-transparent"
            aria-hidden="true"
        />

        <!-- Ambient background -->
        <div class="blog-bg pointer-events-none absolute inset-0" aria-hidden="true" />
        <div class="about-grid pointer-events-none absolute inset-0" aria-hidden="true" />
        <div
            class="glow-drift pointer-events-none absolute -left-28 top-10 h-[400px] w-[400px] rounded-full bg-violet-500/12 blur-[130px]"
            aria-hidden="true"
        />
        <div
            class="glow-drift-slow pointer-events-none absolute -right-28 bottom-10 h-[400px] w-[400px] rounded-full bg-accent/12 blur-[130px]"
            aria-hidden="true"
        />
        <span
            class="pointer-events-none absolute -right-3 top-20 hidden select-none font-heading text-[170px] font-extrabold uppercase leading-none text-white/[0.022] lg:block"
            aria-hidden="true"
        >
            Journal
        </span>

        <div class="relative z-10 mx-auto max-w-[1200px] px-[15px] sm:px-6 lg:px-10">
            <!-- Header -->
            <Reveal>
                <div class="mb-9 lg:mb-11">
                    <SectionEyebrow icon="bi-journal-richtext">From the journal</SectionEyebrow>

                    <div class="mt-4 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                        <div class="min-w-0">
                            <h2
                                class="blog-heading relative mb-0 font-heading text-[30px] font-extrabold uppercase leading-[1.04] tracking-[-0.01em] sm:text-[40px] lg:text-[48px]"
                            >
                                Latest Insights
                            </h2>
                            <p class="mt-4 max-w-[620px] text-[14.5px] leading-relaxed text-white/55 sm:text-[15.5px]">
                                {{ subtitle }}
                            </p>
                            <p class="mb-0 mt-4 inline-flex items-center gap-2 rounded-full border border-violet-400/20 bg-violet-400/[0.08] px-3.5 py-1.5 font-nav text-[10.5px] font-semibold uppercase tracking-[0.2em] text-violet-200/85">
                                <span class="beacon-pulse h-1.5 w-1.5 rounded-full bg-violet-300" aria-hidden="true" />
                                Top 10 most-read articles
                            </p>
                        </div>

                        <!-- Stats -->
                        <div class="flex shrink-0 flex-wrap items-center gap-3 lg:pb-1">
                            <div
                                class="relative min-w-[92px] overflow-hidden rounded-2xl border border-white/[0.08] bg-white/[0.035] px-4 py-3 text-center backdrop-blur-md sm:px-5"
                            >
                                <span
                                    class="absolute inset-x-0 top-0 h-[2px] bg-linear-to-r from-violet-400/80 via-fuchsia-300/40 to-transparent"
                                    aria-hidden="true"
                                />
                                <p class="mb-0 font-heading text-[28px] font-extrabold leading-none text-white">
                                    {{ posts.length }}<span class="text-violet-300">.</span>
                                </p>
                                <p class="mb-0 mt-1.5 font-nav text-[10px] font-medium uppercase tracking-[0.2em] text-white/40">
                                    Articles
                                </p>
                            </div>
                            <div
                                class="relative min-w-[92px] overflow-hidden rounded-2xl border border-white/[0.08] bg-white/[0.035] px-4 py-3 text-center backdrop-blur-md sm:px-5"
                            >
                                <span
                                    class="absolute inset-x-0 top-0 h-[2px] bg-linear-to-r from-accent/80 via-sky-400/40 to-transparent"
                                    aria-hidden="true"
                                />
                                <p class="mb-0 font-heading text-[28px] font-extrabold leading-none text-white">
                                    {{ categories.length }}<span class="text-accent">.</span>
                                </p>
                                <p class="mb-0 mt-1.5 font-nav text-[10px] font-medium uppercase tracking-[0.2em] text-white/40">
                                    Categories
                                </p>
                            </div>
                            <div
                                class="relative min-w-[92px] overflow-hidden rounded-2xl border border-white/[0.08] bg-white/[0.035] px-4 py-3 text-center backdrop-blur-md sm:px-5"
                            >
                                <span
                                    class="absolute inset-x-0 top-0 h-[2px] bg-linear-to-r from-emerald-400/80 via-teal-300/40 to-transparent"
                                    aria-hidden="true"
                                />
                                <p class="mb-0 font-heading text-[28px] font-extrabold leading-none text-white">
                                    {{ formatCount(totalReads) }}
                                </p>
                                <p class="mb-0 mt-1.5 font-nav text-[10px] font-medium uppercase tracking-[0.2em] text-white/40">
                                    Reads
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </Reveal>

            <!-- Top 3 spotlight cards -->
            <div v-if="spotlights.length" class="grid gap-5 md:grid-cols-3 lg:gap-6">
                <Reveal
                    v-for="(entry, index) in spotlights"
                    :key="entry.post.slug"
                    :delay="index * 80"
                    class="h-full"
                >
                    <article
                        class="blog-card group relative flex h-full flex-col overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/60 backdrop-blur-xl transition-all duration-500 hover:-translate-y-2 hover:border-white/20"
                        :class="categoryTone(entry.post.category).glow"
                    >
                        <span
                            class="absolute left-6 top-0 z-30 h-[3px] w-14 rounded-full bg-linear-to-r transition-all duration-500 group-hover:w-24"
                            :class="categoryTone(entry.post.category).bar"
                            aria-hidden="true"
                        />
                        <span
                            class="holo-brackets pointer-events-none absolute inset-0 z-20 rounded-[28px] text-white/20 transition-colors duration-500 group-hover:text-white/35"
                            aria-hidden="true"
                        />

                        <div class="relative overflow-hidden">
                            <Link
                                :href="`/blog/${entry.post.slug}`"
                                class="block"
                                tabindex="-1"
                                aria-hidden="true"
                            >
                                <img
                                    :src="entry.post.cover"
                                    :alt="entry.post.title"
                                    width="640"
                                    height="400"
                                    loading="lazy"
                                    decoding="async"
                                    class="aspect-[16/10] w-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.07]"
                                />
                            </Link>
                            <div
                                class="pointer-events-none absolute inset-0 bg-linear-to-t from-[#0a1524] via-[#0a1524]/35 to-transparent"
                                aria-hidden="true"
                            />
                            <span class="scan-sweep-y" aria-hidden="true" />

                            <span
                                class="absolute left-4 top-4 z-20 inline-flex items-center gap-1.5 rounded-full border px-3 py-1 font-nav text-[10px] font-bold uppercase tracking-[0.14em] backdrop-blur-md"
                                :class="categoryTone(entry.post.category).icon"
                            >
                                <i
                                    class="bi text-[11px]"
                                    :class="categoryIcon(entry.post.category)"
                                    aria-hidden="true"
                                />
                                {{ categoryLabel(entry.post.category) }}
                            </span>

                            <span
                                class="absolute right-4 top-4 z-20 inline-flex items-center gap-1 rounded-full border border-white/15 bg-[#07111e]/80 px-2.5 py-1 font-nav text-[10.5px] font-bold text-white backdrop-blur-md"
                                :title="`Ranked #${entry.rank} by views`"
                            >
                                <span class="text-accent">#</span>{{ pad(entry.rank) }}
                            </span>
                        </div>

                        <div class="relative flex flex-1 flex-col p-5 sm:p-6">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 font-nav text-[11px] text-white/40">
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="bi bi-eye text-[12px] text-accent" aria-hidden="true" />
                                    {{ formatCount(entry.views) }} views
                                </span>
                                <span class="h-1 w-1 rounded-full bg-white/20" aria-hidden="true" />
                                <span
                                    class="inline-flex items-center gap-1 text-amber-200/90"
                                    :aria-label="`Rated ${entry.rating.average.toFixed(1)} out of 5`"
                                >
                                    <i class="bi bi-star-fill text-[10px] text-amber-300" aria-hidden="true" />
                                    {{ entry.rating.average.toFixed(1) }}
                                    <span class="text-white/30">({{ entry.rating.count }})</span>
                                </span>
                                <span class="h-1 w-1 rounded-full bg-white/20" aria-hidden="true" />
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="bi bi-chat-dots text-[11px] text-violet-300" aria-hidden="true" />
                                    {{ entry.comments }}
                                </span>
                            </div>

                            <h3 class="mb-0 mt-3 font-heading text-[18px] font-bold leading-snug text-white">
                                <Link
                                    :href="`/blog/${entry.post.slug}`"
                                    class="text-white no-underline transition-colors duration-300 after:absolute after:inset-0 after:z-10 after:content-[''] hover:text-white"
                                >
                                    {{ entry.post.title }}
                                </Link>
                            </h3>

                            <p class="mb-0 mt-2.5 line-clamp-2 text-[13px] leading-relaxed text-white/55">
                                {{ entry.post.excerpt }}
                            </p>

                            <div class="relative z-20 mt-auto pt-5">
                                <div class="flex items-center justify-between gap-3 border-t border-white/[0.07] pt-4">
                                    <span class="inline-flex items-center gap-1.5 font-nav text-[11px] text-white/40">
                                        <i class="bi bi-calendar3 text-[11px]" aria-hidden="true" />
                                        {{ formatBlogDate(entry.post.date) }}
                                        <span class="h-1 w-1 rounded-full bg-white/20" aria-hidden="true" />
                                        {{ entry.post.read_time }} min
                                    </span>
                                    <Link
                                        :href="`/blog/${entry.post.slug}`"
                                        class="relative z-30 flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-[13px] text-white/65 no-underline transition-all duration-300 group-hover:border-transparent group-hover:bg-linear-to-r group-hover:from-accent group-hover:to-sky-400 group-hover:text-white group-hover:shadow-[0_10px_24px_-10px_rgba(20,157,221,0.9)]"
                                        :aria-label="`Read ${entry.post.title}`"
                                    >
                                        <i
                                            class="bi bi-arrow-right transition-transform duration-300 group-hover:translate-x-0.5"
                                            aria-hidden="true"
                                        />
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </article>
                </Reveal>
            </div>

            <!-- Ranks 4–10 -->
            <Reveal v-if="runners.length" :delay="80">
                <div
                    class="holo-brackets relative mt-6 overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#07111e]/55 p-4 text-sky-300/40 backdrop-blur-xl sm:p-6"
                >
                    <div class="relative flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span
                                class="flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/[0.04] text-[17px] text-violet-300"
                                aria-hidden="true"
                            >
                                <i class="bi bi-bar-chart-line" />
                            </span>
                            <div>
                                <p class="mb-0 font-heading text-[18px] font-bold text-white">
                                    Most read this season
                                </p>
                                <p class="mb-0 mt-0.5 font-nav text-[11.5px] text-white/40">
                                    Ranks #04 – #{{ pad(ranked.length) }} · sorted live by views
                                </p>
                            </div>
                        </div>
                        <span
                            class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.04] px-3 py-1.5 font-nav text-[10px] font-semibold uppercase tracking-[0.2em] text-white/45"
                        >
                            <span class="signal-bars flex h-3 items-end gap-[2.5px]" aria-hidden="true">
                                <span class="h-1.5 w-[3px] rounded-full bg-accent" />
                                <span class="h-2.5 w-[3px] rounded-full bg-accent/80" />
                                <span class="h-2 w-[3px] rounded-full bg-accent/60" />
                                <span class="h-3 w-[3px] rounded-full bg-accent" />
                            </span>
                            Reader signal
                        </span>
                    </div>

                    <div class="relative mt-5 grid gap-2.5 md:grid-cols-2">
                        <Link
                            v-for="(entry, index) in runners"
                            :key="entry.post.slug"
                            :href="`/blog/${entry.post.slug}`"
                            class="group relative flex items-center gap-3.5 rounded-2xl border border-white/[0.05] bg-white/[0.02] px-3 py-3 no-underline transition-all duration-300 hover:-translate-y-0.5 hover:border-white/[0.12] hover:bg-white/[0.05] sm:gap-4 sm:px-4"
                            :class="[
                                categoryTone(entry.post.category).ring,
                                index === runners.length - 1 && runners.length % 2 === 1 ? 'md:col-span-2' : '',
                            ]"
                        >
                            <span
                                class="w-7 shrink-0 text-center font-heading text-[22px] font-extrabold leading-none text-white/20 transition-colors duration-300 group-hover:text-white/50"
                                aria-hidden="true"
                            >
                                {{ pad(entry.rank) }}
                            </span>

                            <span
                                class="relative block h-[58px] w-[86px] shrink-0 overflow-hidden rounded-xl border border-white/10"
                            >
                                <img
                                    :src="entry.post.cover"
                                    :alt="entry.post.title"
                                    width="172"
                                    height="116"
                                    loading="lazy"
                                    decoding="async"
                                    class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110"
                                />
                                <span
                                    class="pointer-events-none absolute inset-0 bg-linear-to-t from-[#07111e]/75 to-transparent"
                                    aria-hidden="true"
                                />
                            </span>

                            <span class="min-w-0 flex-1">
                                <span
                                    class="flex flex-wrap items-center gap-x-2 gap-y-0.5 font-nav text-[10px] font-bold uppercase tracking-[0.16em]"
                                    :class="categoryTone(entry.post.category).text"
                                >
                                    <span class="inline-flex items-center gap-1">
                                        <i
                                            :class="`bi ${categoryIcon(entry.post.category)}`"
                                            aria-hidden="true"
                                        />
                                        {{ categoryLabel(entry.post.category) }}
                                    </span>
                                    <span class="font-medium normal-case tracking-normal text-white/30">
                                        · {{ formatBlogDate(entry.post.date) }}
                                    </span>
                                </span>

                                <span
                                    class="mt-1 block line-clamp-2 font-heading text-[14px] font-bold leading-snug text-white sm:text-[15px]"
                                >
                                    {{ entry.post.title }}
                                </span>

                                <span
                                    class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-0.5 font-nav text-[11px] text-white/40"
                                >
                                    <span class="inline-flex items-center gap-1">
                                        <i class="bi bi-eye text-accent" aria-hidden="true" />
                                        {{ formatCount(entry.views) }} views
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <i class="bi bi-star-fill text-[10px] text-amber-300" aria-hidden="true" />
                                        {{ entry.rating.average.toFixed(1) }}
                                        <span class="text-white/25">({{ entry.rating.count }})</span>
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <i class="bi bi-chat-dots text-violet-300" aria-hidden="true" />
                                        {{ entry.comments }}
                                    </span>
                                </span>
                            </span>

                            <span
                                class="hidden h-8 w-8 shrink-0 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-[12px] text-white/50 transition-all duration-300 group-hover:border-transparent group-hover:bg-accent group-hover:text-white sm:flex"
                                aria-hidden="true"
                            >
                                <i class="bi bi-arrow-up-right" />
                            </span>
                        </Link>
                    </div>
                </div>
            </Reveal>

            <!-- Bottom CTA bar -->
            <Reveal :delay="120">
                <div
                    class="relative mt-10 flex flex-col items-start justify-between gap-4 overflow-hidden rounded-[24px] border border-white/[0.08] bg-linear-to-r from-violet-400/[0.09] via-white/[0.03] to-accent/[0.09] px-5 py-4 backdrop-blur-xl sm:flex-row sm:items-center sm:px-6"
                >
                    <span
                        class="pointer-events-none absolute -right-14 -top-14 h-36 w-36 rounded-full bg-violet-500/15 blur-[60px]"
                        aria-hidden="true"
                    />
                    <p class="relative mb-0 flex items-center gap-3 font-nav text-[13px] text-white/60">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-violet-400/25 bg-violet-400/10 text-[15px] text-violet-300"
                        >
                            <i class="bi bi-journal-richtext" aria-hidden="true" />
                        </span>
                        <span>
                            {{ posts.length }} articles across {{ categories.length }} categories ·
                            <span class="font-semibold text-white/85">{{ formatCount(totalReads) }} reads</span>
                        </span>
                    </p>
                    <Link
                        href="/blog"
                        class="shine group relative inline-flex items-center gap-2 rounded-full bg-linear-to-r from-accent to-sky-400 px-5 py-2.5 font-nav text-[13px] font-semibold text-white no-underline shadow-[0_12px_28px_-10px_rgba(20,157,221,0.85)] transition-all duration-300 hover:-translate-y-0.5 hover:text-white"
                    >
                        Explore all blogs
                        <i
                            class="bi bi-arrow-right text-[12px] transition-transform duration-300 group-hover:translate-x-1"
                            aria-hidden="true"
                        />
                    </Link>
                </div>
            </Reveal>
        </div>
    </section>
</template>

<style scoped>
.blog-modern {
  background:
    radial-gradient(50% 42% at 12% 8%, rgba(167, 139, 250, 0.1) 0%, transparent 62%),
    radial-gradient(48% 42% at 88% 82%, rgba(20, 157, 221, 0.1) 0%, transparent 62%),
    linear-gradient(180deg, #040b14 0%, #050e1a 38%, #071120 74%, #040b14 100%);
}

.blog-bg {
  background-image:
    linear-gradient(to right, rgba(255, 255, 255, 0.022) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(255, 255, 255, 0.022) 1px, transparent 1px);
  background-size: 58px 58px;
  -webkit-mask-image: radial-gradient(ellipse 78% 62% at 50% 42%, #000 26%, transparent 82%);
  mask-image: radial-gradient(ellipse 78% 62% at 50% 42%, #000 26%, transparent 82%);
}

.blog-heading {
  background: linear-gradient(100deg, #ffffff 20%, #c4b5fd 52%, #7dd3fc 74%, #ffffff 92%);
  background-size: 220% 100%;
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
  animation: blog-heading-shimmer 7s ease-in-out infinite;
}

@keyframes blog-heading-shimmer {
  0%,
  100% {
    background-position: 0% 50%;
  }

  50% {
    background-position: 100% 50%;
  }
}

@media (prefers-reduced-motion: reduce) {
  .blog-heading {
    animation: none;
  }

  .blog-card {
    transition: none;
  }
}
</style>
