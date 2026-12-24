<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import PageHeader from '@/components/ui/PageHeader.vue';
import PageTicker from '@/components/ui/PageTicker.vue';
import Reveal from '@/components/ui/Reveal.vue';

defineOptions({ layout: AppLayout });

const buildingBlocks = [
    {
        icon: 'bi-window-stack',
        title: 'PageHeader',
        text: 'Every inner page opens with the same dark hero band, eyebrow label and glass breadcrumb.',
        tone: 'bg-accent/15 text-accent',
        bar: 'from-accent via-sky-400 to-cyan-200',
    },
    {
        icon: 'bi-stars',
        title: 'Glass + Glow',
        text: 'Cards use translucent navy glass, soft borders, accent top bars and colored hover glows.',
        tone: 'bg-violet-400/15 text-violet-300',
        bar: 'from-violet-400 via-fuchsia-300 to-pink-300',
    },
    {
        icon: 'bi-lightning-charge',
        title: 'Reveal',
        text: 'Wrap content in Reveal to animate it in gently as it scrolls into view.',
        tone: 'bg-emerald-400/15 text-emerald-300',
        bar: 'from-emerald-400 via-teal-300 to-sky-300',
    },
] as const;

const tickerItems = [
    'Glass + Glow',
    'PageHeader hero band',
    'PageTicker motion strip',
    'Reveal scroll animation',
    ...buildingBlocks.map((block) => block.title),
];
</script>

<template>
    <Head>
        <title>Starter Page - Hridoy Hussain</title>
        <meta
            head-key="description"
            name="description"
            content="Use this page as a starter for your own custom pages."
        />
    </Head>

    <PageHeader title="Starter Page" current="Starter Page" eyebrow="Template" icon="bi-window-stack" code="00" :meta="['Glass + Glow', 'Futuristic layers', 'Inertia page']" />

    <PageTicker :items="tickerItems" icon="bi-stars" />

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
            Starter
        </span>
        <div
            class="pointer-events-none absolute -right-24 top-10 h-[360px] w-[360px] rounded-full bg-accent/10 blur-[130px]"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute -left-24 bottom-10 h-[360px] w-[360px] rounded-full bg-emerald-500/10 blur-[130px]"
            aria-hidden="true"
        />

        <div class="relative z-10 mx-auto max-w-[1200px] px-[15px] sm:px-6 lg:px-10">
            <Reveal>
                <div
                    class="holo-border relative overflow-hidden rounded-[32px] border border-white/[0.08] bg-[#0a1524]/55 p-7 backdrop-blur-xl sm:p-10"
                >
                    <span
                        class="absolute left-8 top-0 h-[3px] w-24 rounded-full bg-linear-to-r from-accent via-sky-400 to-cyan-200"
                        aria-hidden="true"
                    />
                    <span
                        class="holo-brackets pointer-events-none absolute inset-0 rounded-[32px] text-sky-300/50"
                        aria-hidden="true"
                    />
                    <span
                        class="pointer-events-none absolute -right-4 -top-8 select-none font-heading text-[120px] font-extrabold leading-none text-white/[0.03] sm:text-[150px]"
                        aria-hidden="true"
                    >
                        00
                    </span>

                    <div class="relative max-w-[640px]">
                        <div class="flex items-center gap-3">
                            <span
                                class="h-px w-8 bg-linear-to-r from-accent to-transparent"
                                aria-hidden="true"
                            />
                            <span
                                class="font-nav text-[11.5px] font-semibold uppercase tracking-[0.28em] text-accent"
                            >
                                Starter Section
                            </span>
                        </div>

                        <h2
                            class="mt-4 font-heading text-[28px] font-extrabold leading-tight tracking-[-0.01em] text-white sm:text-[36px]"
                        >
                            Get started building here
                        </h2>
                        <p class="mb-0 mt-4 text-[15px] leading-relaxed text-white/60">
                            Use this page as a starter for your own custom pages. It inherits the shared
                            sidebar, mobile header and footer from the site layout, so new pages only need
                            their own content.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-3">
                            <Link
                                href="/"
                                class="group inline-flex items-center gap-2 rounded-full bg-linear-to-r from-accent to-sky-400 px-5 py-3 font-nav text-[13.5px] font-semibold text-white no-underline shadow-[0_14px_34px_-12px_rgba(20,157,221,0.9)] transition-all duration-300 hover:-translate-y-0.5 hover:brightness-110 hover:text-white"
                            >
                                <i class="bi bi-house-door" />
                                Back to Home
                                <i
                                    class="bi bi-arrow-right text-[12px] transition-transform duration-300 group-hover:translate-x-1"
                                />
                            </Link>
                            <Link
                                href="/featured-projects"
                                class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.04] px-5 py-3 font-nav text-[13.5px] font-semibold text-white/80 no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-white/30 hover:bg-white/[0.08] hover:text-white"
                            >
                                <i class="bi bi-grid-3x3-gap" />
                                View Featured Projects
                            </Link>
                        </div>
                    </div>
                </div>
            </Reveal>

            <div class="mt-6 grid gap-5 md:grid-cols-3 lg:gap-6">
                <Reveal
                    v-for="(block, index) in buildingBlocks"
                    :key="block.title"
                    :delay="index * 90"
                >
                    <article
                        class="group relative h-full overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 p-6 backdrop-blur-xl transition-all duration-500 hover:-translate-y-1.5 hover:border-white/20 hover:shadow-[0_24px_60px_-20px_rgba(0,0,0,0.85)] sm:p-7"
                    >
                        <span
                            class="absolute left-6 top-0 h-[3px] w-14 rounded-full bg-linear-to-r sm:left-7"
                            :class="block.bar"
                            aria-hidden="true"
                        />
                        <span
                            class="holo-brackets pointer-events-none absolute inset-0 rounded-[28px] text-white/20"
                            aria-hidden="true"
                        />
                        <span
                            class="flex h-[52px] w-[52px] items-center justify-center rounded-2xl border border-white/10 text-[23px] transition-transform duration-500 group-hover:scale-110"
                            :class="block.tone"
                        >
                            <i :class="`bi ${block.icon}`" />
                        </span>
                        <h3 class="mb-0 mt-5 font-heading text-[19px] font-bold text-white">
                            {{ block.title }}
                        </h3>
                        <p class="mb-0 mt-2.5 text-[13.5px] leading-relaxed text-white/55">
                            {{ block.text }}
                        </p>
                    </article>
                </Reveal>
            </div>
        </div>
    </section>
</template>
