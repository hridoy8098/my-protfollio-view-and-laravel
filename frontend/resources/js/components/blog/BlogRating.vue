<script setup lang="ts">
import { computed } from 'vue';
import type { BlogPost } from '@/types/site';
import StarPicker from '@/components/blog/StarPicker.vue';
import { useBlogEngagement } from '@/composables/useBlogEngagement';

const props = defineProps<{ post: BlogPost }>();

const { ratingSummary, setUserRating } = useBlogEngagement();

const summary = computed(() => ratingSummary(props.post));

const maxCount = computed(() => Math.max(1, ...summary.value.distribution));

const rows = computed(() =>
    summary.value.distribution.map((count, index) => ({
        stars: 5 - index,
        count,
        width: `${Math.round((count / maxCount.value) * 100)}%`,
    })),
);

const statusText = computed(() =>
    summary.value.userRating !== null
        ? `You rated this article ${summary.value.userRating} out of 5. Tap a star to update it.`
        : 'Tap a star to rate this article.',
);

const averageLabel = computed(() => `${summary.value.average.toFixed(1)} out of 5`);

function rate(value: number) {
    setUserRating(props.post.slug, value);
}
</script>

<template>
    <section
        class="holo-border relative overflow-hidden rounded-[28px] border border-white/[0.08] bg-linear-to-br from-[#0b1a2e]/75 via-[#081422]/70 to-[#060f1c]/80 p-6 backdrop-blur-xl sm:p-8"
        aria-labelledby="rating-heading"
    >
        <span
            class="page-beam pointer-events-none absolute inset-x-0 top-0 h-px opacity-60"
            aria-hidden="true"
        />
        <span
            class="holo-brackets pointer-events-none absolute inset-0 rounded-[28px] text-white/20"
            aria-hidden="true"
        />
        <span
            class="pointer-events-none absolute -right-24 -top-24 h-56 w-56 rounded-full bg-amber-400/10 blur-[80px]"
            aria-hidden="true"
        />

        <!-- Header -->
        <div class="relative flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-amber-400/25 bg-amber-400/12 text-[19px] text-amber-300 shadow-[0_0_28px_-8px_rgba(251,191,36,0.65)]"
                    aria-hidden="true"
                >
                    <i class="bi bi-star-fill" />
                </span>
                <div>
                    <h3 id="rating-heading" class="mb-0 font-heading text-[19px] font-bold text-white">
                        Reader rating
                    </h3>
                    <p class="mb-0 mt-0.5 font-nav text-[11.5px] text-white/45">
                        {{ summary.count }} {{ summary.count === 1 ? 'rating' : 'ratings' }} from the community
                    </p>
                </div>
            </div>
            <span
                class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.04] px-3 py-1.5 font-nav text-[10px] font-semibold uppercase tracking-[0.2em] text-white/50"
            >
                <span class="signal-bars flex h-3 items-end gap-[2.5px]" aria-hidden="true">
                    <span class="h-1.5 w-[3px] rounded-full bg-amber-300" />
                    <span class="h-2.5 w-[3px] rounded-full bg-amber-300/80" />
                    <span class="h-2 w-[3px] rounded-full bg-amber-300/60" />
                    <span class="h-3 w-[3px] rounded-full bg-amber-300" />
                </span>
                Community signal
            </span>
        </div>

        <div class="relative mt-7 grid gap-6 lg:grid-cols-[190px_minmax(0,1fr)_248px] lg:items-center lg:gap-8">
            <!-- Average score -->
            <div class="flex flex-col items-start">
                <p class="mb-0 flex items-baseline gap-1.5">
                    <span class="font-heading text-[58px] font-extrabold leading-none tracking-[-0.03em] text-white">
                        {{ summary.average.toFixed(1) }}
                    </span>
                    <span class="font-nav text-[13px] font-medium text-white/40">/ 5</span>
                </p>
                <div class="relative mt-3 inline-flex" role="img" :aria-label="`Rated ${averageLabel}`">
                    <div class="flex gap-0.5 whitespace-nowrap text-[18px] text-white/15" aria-hidden="true">
                        <i v-for="n in 5" :key="n" class="bi bi-star-fill" />
                    </div>
                    <div
                        class="pointer-events-none absolute inset-y-0 left-0 overflow-hidden"
                        :style="{ width: `${(summary.average / 5) * 100}%` }"
                        aria-hidden="true"
                    >
                        <div
                            class="flex gap-0.5 whitespace-nowrap text-[18px] text-amber-300 drop-shadow-[0_0_10px_rgba(252,211,77,0.45)]"
                        >
                            <i v-for="n in 5" :key="n" class="bi bi-star-fill" />
                        </div>
                    </div>
                </div>
                <p class="mb-0 mt-2 font-nav text-[11.5px] text-white/40">
                    Based on {{ summary.count }} {{ summary.count === 1 ? 'review' : 'reviews' }}
                </p>
            </div>

            <!-- Distribution bars -->
            <div class="grid gap-2.5" role="group" aria-label="Rating distribution">
                <div
                    v-for="row in rows"
                    :key="row.stars"
                    class="flex items-center gap-2.5"
                    :title="`${row.stars} star: ${row.count} ratings`"
                >
                    <span
                        class="flex w-9 shrink-0 items-center gap-1 font-nav text-[11px] font-semibold text-white/55"
                        aria-hidden="true"
                    >
                        {{ row.stars }}
                        <i class="bi bi-star-fill text-[9px] text-amber-300/80" />
                    </span>
                    <span
                        class="h-1.5 flex-1 overflow-hidden rounded-full bg-white/[0.06]"
                        aria-hidden="true"
                    >
                        <span
                            class="block h-full rounded-full bg-linear-to-r from-accent via-sky-400 to-violet-400 transition-[width] duration-700 ease-out"
                            :style="{ width: row.width }"
                        />
                    </span>
                    <span class="w-7 shrink-0 text-right font-nav text-[11px] text-white/40">
                        {{ row.count }}
                    </span>
                    <span class="sr-only">
                        {{ row.stars }} stars: {{ row.count }} ratings
                    </span>
                </div>
            </div>

            <!-- Interactive picker -->
            <div class="rounded-2xl border border-white/[0.08] bg-[#07111e]/60 p-4 backdrop-blur-md">
                <p class="mb-0 flex items-center gap-2 font-nav text-[10px] font-bold uppercase tracking-[0.22em] text-white/40">
                    <i class="bi bi-person-heart text-[12px] text-amber-300" aria-hidden="true" />
                    Your rating
                </p>
                <div class="mt-2.5">
                    <StarPicker
                        :model-value="summary.userRating"
                        size="lg"
                        label="Rate this article from 1 to 5 stars"
                        @update:model-value="rate"
                    />
                </div>
                <p
                    class="mb-0 mt-2 font-nav text-[11.5px] leading-relaxed"
                    :class="summary.userRating !== null ? 'text-emerald-300/90' : 'text-white/45'"
                    role="status"
                    aria-live="polite"
                >
                    {{ statusText }}
                </p>
            </div>
        </div>
    </section>
</template>
