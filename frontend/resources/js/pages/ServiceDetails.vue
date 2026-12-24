<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import PageHeader from '@/components/ui/PageHeader.vue';
import PageTicker from '@/components/ui/PageTicker.vue';
import Reveal from '@/components/ui/Reveal.vue';
import { getServices, getSettings } from '@/lib/content';

defineOptions({ layout: AppLayout });

const services = getServices();
const settings = getSettings();
const d = settings.service_details;
const siteTitle = settings.meta.site_title.split(' - ')[0] ?? 'Portfolio';
const pageTitle = `${d.page_title} - ${siteTitle}`;

/* Per-service accent palette */
const ACCENTS = [
    {
        icon: 'bg-accent/15 text-accent',
        bar: 'from-accent via-sky-400 to-cyan-200',
        check: 'text-accent',
        ring: 'shadow-[0_12px_30px_-12px_rgba(20,157,221,0.8)]',
    },
    {
        icon: 'bg-violet-400/15 text-violet-300',
        bar: 'from-violet-400 via-fuchsia-300 to-pink-300',
        check: 'text-violet-300',
        ring: 'shadow-[0_12px_30px_-12px_rgba(167,139,250,0.8)]',
    },
    {
        icon: 'bg-emerald-400/15 text-emerald-300',
        bar: 'from-emerald-400 via-teal-300 to-sky-300',
        check: 'text-emerald-300',
        ring: 'shadow-[0_12px_30px_-12px_rgba(16,185,129,0.8)]',
    },
    {
        icon: 'bg-amber-400/15 text-amber-300',
        bar: 'from-amber-400 via-orange-300 to-rose-300',
        check: 'text-amber-300',
        ring: 'shadow-[0_12px_30px_-12px_rgba(251,191,36,0.75)]',
    },
    {
        icon: 'bg-sky-400/15 text-sky-300',
        bar: 'from-sky-400 via-cyan-300 to-teal-300',
        check: 'text-sky-300',
        ring: 'shadow-[0_12px_30px_-12px_rgba(56,189,248,0.8)]',
    },
    {
        icon: 'bg-rose-400/15 text-rose-300',
        bar: 'from-rose-400 via-pink-300 to-orange-300',
        check: 'text-rose-300',
        ring: 'shadow-[0_12px_30px_-12px_rgba(251,113,133,0.75)]',
    },
] as const;

function accentFor(index: number) {
    return ACCENTS[index % ACCENTS.length]!;
}

const activeId = ref<number>(services[0]?.id ?? 0);
const activeService = computed(
    () => services.find((service) => service.id === activeId.value) ?? services[0] ?? null,
);
const activeIndex = computed(() => {
    const index = services.findIndex((service) => service.id === activeId.value);
    return index >= 0 ? index : 0;
});
const activeAccent = computed(() => accentFor(activeIndex.value));
const tickerItems = [
    ...services.map((service) => service.title),
    ...services.flatMap((service) => service.points),
];
</script>

<template>
    <Head>
        <title>{{ pageTitle }}</title>
        <meta head-key="description" name="description" content="Details of the services offered." />
    </Head>

    <PageHeader :title="d.page_title" :current="d.page_title" eyebrow="What I offer" icon="bi-stars" code="SD" :meta="[`${services.length} services`, ...services.slice(0, 2).map((service) => service.title)]" />

    <PageTicker :items="tickerItems" icon="bi-lightning-charge" />

    <section class="page-surface relative overflow-hidden py-14 lg:py-20">
        <div class="page-grid pointer-events-none absolute inset-0" aria-hidden="true" />
        <div
            class="page-aurora pointer-events-none absolute -left-40 top-1/3 h-[520px] w-[520px] rounded-full opacity-25 blur-[110px]"
            aria-hidden="true"
        />
        <div class="page-scan pointer-events-none absolute inset-0" aria-hidden="true" />
        <span
            class="pointer-events-none absolute -right-2 top-10 hidden select-none font-heading text-[170px] font-extrabold uppercase leading-none text-white/[0.022] lg:block"
            aria-hidden="true"
        >
            Services
        </span>
        <div
            class="pointer-events-none absolute -left-24 top-10 h-[380px] w-[380px] rounded-full bg-accent/12 blur-[130px]"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute -right-24 bottom-10 h-[380px] w-[380px] rounded-full bg-violet-500/10 blur-[130px]"
            aria-hidden="true"
        />

        <div class="relative z-10 mx-auto max-w-[1200px] px-[15px] sm:px-6 lg:px-10">
            <div class="grid gap-6 lg:grid-cols-12 lg:gap-7">
                <!-- LEFT: service selector + highlight -->
                <div class="space-y-5 lg:col-span-4">
                    <Reveal>
                        <div
                            class="relative overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 p-5 backdrop-blur-xl sm:p-6"
                        >
                            <span
                                class="absolute left-6 top-0 h-[3px] w-16 rounded-full bg-linear-to-r from-accent via-sky-400 to-cyan-200"
                                aria-hidden="true"
                            />
                            <span
                                class="holo-brackets pointer-events-none absolute inset-0 rounded-[28px] text-sky-300/40"
                                aria-hidden="true"
                            />

                            <div class="flex items-center gap-3">
                                <span
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-accent/15 text-[17px] text-accent"
                                >
                                    <i class="bi bi-hdd-stack" />
                                </span>
                                <div class="min-w-0">
                                    <h2 class="mb-0 font-heading text-[17px] font-bold text-white">
                                        {{ d.sidebar_heading }}
                                    </h2>
                                    <p class="mb-0 mt-0.5 font-nav text-[11.5px] font-medium text-white/40">
                                        {{ services.length }} services · pick one to explore
                                    </p>
                                </div>
                            </div>

                            <div class="mt-5 grid gap-2">
                                <button
                                    v-for="(service, index) in services"
                                    :key="service.id"
                                    type="button"
                                    :aria-pressed="service.id === activeId"
                                    class="group flex w-full cursor-pointer items-center gap-3 rounded-2xl border px-3.5 py-3 text-left transition-all duration-300"
                                    :class="
                                        service.id === activeId
                                            ? 'border-accent/45 bg-accent/12 text-white shadow-[0_14px_34px_-18px_rgba(20,157,221,0.8)]'
                                            : 'border-white/[0.06] bg-white/[0.03] text-white/60 hover:border-white/15 hover:bg-white/[0.06] hover:text-white'
                                    "
                                    @click="activeId = service.id"
                                >
                                    <span
                                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-white/10 text-[15px] transition-transform duration-300 group-hover:scale-110"
                                        :class="accentFor(index).icon"
                                    >
                                        <i :class="`bi ${service.icon}`" />
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate font-nav text-[13px] font-semibold">
                                            {{ service.title }}
                                        </span>
                                        <span class="mt-0.5 block font-nav text-[11px] text-white/35">
                                            {{ service.points.length }} key areas
                                        </span>
                                    </span>
                                    <i
                                        class="bi bi-arrow-right text-[12px] transition-all duration-300"
                                        :class="
                                            service.id === activeId
                                                ? 'translate-x-0.5 text-accent'
                                                : 'text-white/20 group-hover:translate-x-0.5 group-hover:text-white/50'
                                        "
                                        aria-hidden="true"
                                    />
                                </button>
                            </div>
                        </div>
                    </Reveal>

                    <Reveal :delay="90">
                        <div
                            class="relative overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 p-6 backdrop-blur-xl sm:p-7"
                        >
                            <span
                                class="absolute left-7 top-0 h-[3px] w-16 rounded-full bg-linear-to-r from-emerald-400 via-teal-300 to-sky-300"
                                aria-hidden="true"
                            />
                            <span
                                class="pointer-events-none absolute -right-3 -top-5 select-none font-heading text-[84px] font-extrabold leading-none text-white/[0.03]"
                                aria-hidden="true"
                            >
                                02
                            </span>

                            <span
                                class="relative flex h-12 w-12 items-center justify-center rounded-2xl border border-white/10 bg-emerald-400/15 text-[21px] text-emerald-300"
                            >
                                <i class="bi bi-stars" />
                            </span>
                            <h3 class="relative mb-0 mt-4 font-heading text-[20px] font-bold text-white">
                                {{ d.highlight_heading }}
                            </h3>
                            <p class="relative mb-0 mt-3 text-[13.5px] leading-relaxed text-white/60">
                                {{ d.highlight_body }}
                            </p>

                            <div class="relative mt-6 flex flex-col gap-2.5">
                                <Link
                                    href="/contact"
                                    class="group/btn inline-flex items-center justify-center gap-2 rounded-full bg-linear-to-r from-accent to-sky-400 px-5 py-3 font-nav text-[13px] font-semibold text-white no-underline shadow-[0_14px_34px_-12px_rgba(20,157,221,0.9)] transition-all duration-300 hover:-translate-y-0.5 hover:brightness-110 hover:text-white"
                                >
                                    <i class="bi bi-send" />
                                    Start a project
                                    <i
                                        class="bi bi-arrow-right text-[12px] transition-transform duration-300 group-hover/btn:translate-x-1"
                                    />
                                </Link>
                                <Link
                                    href="/featured-projects"
                                    class="inline-flex items-center justify-center gap-2 rounded-full border border-white/15 bg-white/[0.04] px-5 py-3 font-nav text-[13px] font-semibold text-white/80 no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-white/30 hover:bg-white/[0.08] hover:text-white"
                                >
                                    <i class="bi bi-grid-3x3-gap" />
                                    See projects
                                </Link>
                            </div>
                        </div>
                    </Reveal>
                </div>

                <!-- RIGHT: active service showcase + how I work -->
                <div class="space-y-6 lg:col-span-8">
                    <Reveal :delay="60">
                        <article
                            class="holo-border relative overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 backdrop-blur-xl"
                        >
                            <div class="relative overflow-hidden">
                                <img
                                    :src="d.image_url"
                                    alt="Services"
                                    width="900"
                                    height="500"
                                    class="aspect-[16/8] w-full object-cover"
                                />
                                <div
                                    class="pointer-events-none absolute inset-0 bg-linear-to-t from-[#0a1524] via-[#0a1524]/35 to-transparent"
                                    aria-hidden="true"
                                />
                                <span class="scan-sweep-y" aria-hidden="true" />
                                <span
                                    class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-[#07111e]/70 px-3 py-1 font-nav text-[10.5px] font-semibold uppercase tracking-[0.14em] text-white/80 backdrop-blur-md sm:left-6 sm:top-6"
                                >
                                    <span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true" />
                                    Selected service
                                </span>

                                <div
                                    v-if="activeService"
                                    class="absolute inset-x-0 bottom-0 flex items-end gap-3 p-5 sm:gap-4 sm:p-6"
                                >
                                    <span
                                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-white/15 text-[22px] backdrop-blur-md sm:h-14 sm:w-14 sm:text-[25px]"
                                        :class="[activeAccent.icon, activeAccent.ring]"
                                    >
                                        <i :class="`bi ${activeService.icon}`" />
                                    </span>
                                    <div class="min-w-0">
                                        <p
                                            class="mb-0 font-nav text-[10.5px] font-semibold uppercase tracking-[0.18em] text-white/45"
                                        >
                                            Service {{ String(activeIndex + 1).padStart(2, '0') }}
                                        </p>
                                        <h2
                                            class="mb-0 mt-1 font-heading text-[20px] font-extrabold leading-tight text-white sm:text-[26px]"
                                        >
                                            {{ activeService.title }}
                                        </h2>
                                    </div>
                                </div>
                            </div>

                            <div v-if="activeService" class="relative p-6 sm:p-8">
                                <span
                                    class="absolute left-7 top-0 h-[3px] w-24 rounded-full bg-linear-to-r"
                                    :class="activeAccent.bar"
                                    aria-hidden="true"
                                />

                                <p class="mb-0 text-[14.5px] leading-relaxed text-white/65">
                                    {{ activeService.description }}
                                </p>

                                <ul class="m-0 mt-6 grid list-none gap-2.5 p-0 sm:grid-cols-2">
                                    <li
                                        v-for="point in activeService.points"
                                        :key="point"
                                        class="group/point flex items-center gap-2.5 rounded-xl border border-white/[0.06] bg-white/[0.03] px-3.5 py-3 text-[13px] leading-snug text-white/75 transition-all duration-300 hover:-translate-y-0.5 hover:border-white/15 hover:bg-white/[0.06] hover:text-white"
                                    >
                                        <i
                                            class="bi bi-check2-circle shrink-0 text-[15px] transition-transform duration-300 group-hover/point:scale-110"
                                            :class="activeAccent.check"
                                        />
                                        <span>{{ point }}</span>
                                    </li>
                                </ul>
                            </div>
                        </article>
                    </Reveal>

                    <Reveal :delay="120">
                        <article
                            class="relative overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 p-6 backdrop-blur-xl sm:p-8"
                        >
                            <span
                                class="absolute left-7 top-0 h-[3px] w-24 rounded-full bg-linear-to-r from-violet-400 via-fuchsia-300 to-pink-300 sm:left-8"
                                aria-hidden="true"
                            />
                            <span
                                class="holo-brackets pointer-events-none absolute inset-0 rounded-[28px] text-violet-300/45"
                                aria-hidden="true"
                            />
                            <span
                                class="pointer-events-none absolute -right-3 -top-6 select-none font-heading text-[96px] font-extrabold leading-none text-white/[0.03]"
                                aria-hidden="true"
                            >
                                03
                            </span>

                            <div class="relative flex items-start gap-4">
                                <span
                                    class="flex h-[52px] w-[52px] shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-violet-400/15 text-[22px] text-violet-300"
                                >
                                    <i class="bi bi-lightning-charge" />
                                </span>
                                <div>
                                    <h3
                                        class="mb-0 font-heading text-[21px] font-extrabold leading-snug text-white sm:text-[25px]"
                                    >
                                        {{ d.heading }}
                                    </h3>
                                </div>
                            </div>

                            <div class="relative my-6 h-px w-full bg-white/[0.07]" aria-hidden="true">
                                <span
                                    class="absolute left-0 top-1/2 h-[2px] w-20 -translate-y-1/2 rounded-full bg-linear-to-r from-violet-400 to-transparent"
                                />
                            </div>

                            <p class="relative mb-0 text-[14.5px] leading-relaxed text-white/65">
                                {{ d.paragraph }}
                            </p>

                            <ul class="relative m-0 mt-6 grid list-none gap-2.5 p-0 sm:grid-cols-2">
                                <li
                                    v-for="item in d.checklist"
                                    :key="item"
                                    class="group/item flex items-start gap-2.5 rounded-xl border border-white/[0.06] bg-white/[0.03] px-3.5 py-3 text-[13px] leading-snug text-white/75 transition-all duration-300 hover:-translate-y-0.5 hover:border-violet-400/25 hover:bg-white/[0.06] hover:text-white"
                                >
                                    <i
                                        class="bi bi-check2-circle mt-px shrink-0 text-[15px] text-violet-300 transition-transform duration-300 group-hover/item:scale-110"
                                    />
                                    <span>{{ item }}</span>
                                </li>
                            </ul>

                            <p class="relative mb-0 mt-6 text-[14px] leading-relaxed text-white/55">
                                {{ d.paragraph_2 }}
                            </p>

                            <div
                                class="relative mt-7 flex flex-col items-start justify-between gap-4 border-t border-white/[0.07] pt-6 sm:flex-row sm:items-center"
                            >
                                <p class="mb-0 flex items-center gap-2.5 font-nav text-[13px] text-white/45">
                                    <i class="bi bi-chat-square-dots text-accent" />
                                    Have a project in mind?
                                    <span class="font-semibold text-white/75">Let's build it together</span>
                                </p>
                                <Link
                                    href="/contact"
                                    class="group inline-flex items-center gap-2 rounded-full border border-white/12 bg-white/[0.04] px-5 py-2.5 font-nav text-[13px] font-medium text-white/75 no-underline backdrop-blur-md transition-all duration-300 hover:border-accent/50 hover:bg-accent/10 hover:text-white"
                                >
                                    Get a quote
                                    <i
                                        class="bi bi-arrow-right text-[12px] transition-transform duration-300 group-hover:translate-x-1"
                                    />
                                </Link>
                            </div>
                        </article>
                    </Reveal>
                </div>
            </div>
        </div>
    </section>
</template>
