<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import type { BlogPost } from '@/types/site';
import { useBlogEngagement } from '@/composables/useBlogEngagement';
import { categoryTone, formatBlogDate, formatCount } from '@/lib/blog';
import { getBlogCategory } from '@/lib/content';

const props = withDefaults(
    defineProps<{
        post: BlogPost;
        /** Load the cover eagerly (used for above-the-fold cards). */
        eager?: boolean;
    }>(),
    { eager: false },
);

const { effectiveViews, ratingSummary, commentCountFor } = useBlogEngagement();

const category = computed(() => getBlogCategory(props.post.category));
const tone = computed(() => categoryTone(props.post.category));
const rating = computed(() => ratingSummary(props.post));
const views = computed(() => effectiveViews(props.post));
const commentCount = computed(() => commentCountFor(props.post));
const href = computed(() => `/blog/${props.post.slug}`);
</script>

<template>
    <article
        class="blog-card group relative flex h-full flex-col overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 backdrop-blur-xl transition-all duration-500 hover:-translate-y-2 hover:border-white/20"
        :class="tone.glow"
    >
        <!-- Top accent line -->
        <span
            class="absolute left-6 top-0 z-30 h-[3px] w-14 rounded-full bg-linear-to-r transition-all duration-500 group-hover:w-24"
            :class="tone.bar"
            aria-hidden="true"
        />

        <!-- Holo brackets -->
        <span
            class="holo-brackets pointer-events-none absolute inset-0 z-20 rounded-[28px] text-white/20 transition-colors duration-500 group-hover:text-white/35"
            aria-hidden="true"
        />

        <!-- Cover -->
        <div class="relative overflow-hidden">
            <Link :href="href" class="block" tabindex="-1" aria-hidden="true">
                <img
                    :src="post.cover"
                    :alt="post.title"
                    width="640"
                    height="360"
                    :loading="eager ? 'eager' : 'lazy'"
                    decoding="async"
                    class="aspect-[16/9] w-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.07]"
                />
            </Link>
            <div
                class="pointer-events-none absolute inset-0 bg-linear-to-t from-[#07111e] via-[#07111e]/35 to-transparent"
                aria-hidden="true"
            />
            <span class="scan-sweep-y" aria-hidden="true" />

            <!-- Category pill -->
            <span
                class="absolute left-4 top-4 z-20 inline-flex items-center gap-1.5 rounded-full border px-3 py-1 font-nav text-[10px] font-bold uppercase tracking-[0.14em] backdrop-blur-md"
                :class="tone.icon"
            >
                <i
                    class="bi text-[11px]"
                    :class="category?.icon ?? 'bi-journal-text'"
                    aria-hidden="true"
                />
                {{ category?.label ?? post.category }}
            </span>

            <!-- Featured / read time -->
            <span
                v-if="post.is_featured"
                class="shine absolute right-4 top-4 z-20 inline-flex items-center gap-1.5 rounded-full bg-linear-to-r from-accent to-sky-400 px-2.5 py-1 font-nav text-[9.5px] font-bold uppercase tracking-[0.12em] text-white shadow-[0_8px_20px_-8px_rgba(20,157,221,0.9)]"
            >
                <i class="bi bi-star-fill text-[9px]" aria-hidden="true" />
                Featured
            </span>
            <span
                v-else
                class="absolute right-4 top-4 z-20 inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-[#07111e]/75 px-2.5 py-1 font-nav text-[10px] font-semibold text-white/80 backdrop-blur-md"
            >
                <i class="bi bi-clock text-[11px] text-accent" aria-hidden="true" />
                {{ post.read_time }} min
            </span>
        </div>

        <!-- Body -->
        <div class="relative flex flex-1 flex-col p-6">
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 font-nav text-[11px] text-white/40">
                <span class="inline-flex items-center gap-1.5">
                    <i class="bi bi-calendar3 text-[11px]" aria-hidden="true" />
                    {{ formatBlogDate(post.date) }}
                </span>
                <span class="h-1 w-1 rounded-full bg-white/20" aria-hidden="true" />
                <span class="inline-flex items-center gap-1.5">
                    <i class="bi bi-clock-history text-[11px]" aria-hidden="true" />
                    {{ post.read_time }} min read
                </span>
            </div>

            <h3 class="mb-0 mt-3 font-heading text-[19px] font-bold leading-snug text-white sm:text-[20px]">
                <Link
                    :href="href"
                    class="text-white no-underline transition-colors duration-300 after:absolute after:inset-0 after:z-10 after:content-[''] hover:text-white"
                >
                    {{ post.title }}
                </Link>
            </h3>

            <p class="mb-0 mt-2.5 line-clamp-2 text-[13.5px] leading-relaxed text-white/55">
                {{ post.excerpt }}
            </p>

            <div class="mt-4 flex flex-wrap gap-1.5">
                <span
                    v-for="tag in post.tags.slice(0, 3)"
                    :key="tag"
                    class="rounded-lg border border-white/[0.07] bg-white/[0.04] px-2.5 py-1 font-nav text-[10.5px] font-medium text-white/50"
                >
                    #{{ tag }}
                </span>
            </div>

            <!-- Footer meta -->
            <div class="relative z-20 mt-auto pt-5">
                <div class="flex items-center justify-between gap-3 border-t border-white/[0.07] pt-4">
                    <div class="flex flex-wrap items-center gap-x-3.5 gap-y-1.5 font-nav text-[11.5px] font-medium text-white/50">
                        <span
                            class="inline-flex items-center gap-1 text-amber-200/90"
                            :aria-label="`Rated ${rating.average.toFixed(1)} out of 5 by ${rating.count} readers`"
                        >
                            <i class="bi bi-star-fill text-[11px] text-amber-300" aria-hidden="true" />
                            {{ rating.average.toFixed(1) }}
                            <span class="text-white/30">({{ rating.count }})</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5" :aria-label="`${views} views`">
                            <i class="bi bi-eye text-[12px] text-accent" aria-hidden="true" />
                            {{ formatCount(views) }}
                        </span>
                        <span class="inline-flex items-center gap-1.5" :aria-label="`${commentCount} comments`">
                            <i class="bi bi-chat-dots text-[12px] text-violet-300" aria-hidden="true" />
                            {{ commentCount }}
                        </span>
                    </div>

                    <Link
                        :href="href"
                        class="relative z-30 flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-[13px] text-white/65 no-underline transition-all duration-300 group-hover:border-transparent group-hover:bg-linear-to-r group-hover:from-accent group-hover:to-sky-400 group-hover:text-white group-hover:shadow-[0_10px_24px_-10px_rgba(20,157,221,0.9)]"
                        :aria-label="`Read ${post.title}`"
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
</template>
