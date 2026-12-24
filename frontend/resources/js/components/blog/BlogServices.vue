<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { Service } from '@/types/site';
import Reveal from '@/components/ui/Reveal.vue';

defineProps<{ services: Service[] }>();

const ACCENTS = [
    {
        icon: 'border-accent/25 bg-accent/15 text-accent',
        bar: 'from-accent via-sky-400 to-cyan-200',
        check: 'text-accent',
        orb: 'bg-accent/20',
        shadow: 'hover:shadow-[0_26px_64px_-24px_rgba(20,157,221,0.5)]',
    },
    {
        icon: 'border-violet-400/25 bg-violet-400/15 text-violet-300',
        bar: 'from-violet-400 via-fuchsia-300 to-pink-300',
        check: 'text-violet-300',
        orb: 'bg-violet-400/20',
        shadow: 'hover:shadow-[0_26px_64px_-24px_rgba(167,139,250,0.5)]',
    },
    {
        icon: 'border-emerald-400/25 bg-emerald-400/15 text-emerald-300',
        bar: 'from-emerald-400 via-teal-300 to-sky-300',
        check: 'text-emerald-300',
        orb: 'bg-emerald-400/20',
        shadow: 'hover:shadow-[0_26px_64px_-24px_rgba(16,185,129,0.45)]',
    },
    {
        icon: 'border-amber-400/25 bg-amber-400/15 text-amber-300',
        bar: 'from-amber-400 via-orange-300 to-rose-300',
        check: 'text-amber-300',
        orb: 'bg-amber-400/20',
        shadow: 'hover:shadow-[0_26px_64px_-24px_rgba(251,191,36,0.45)]',
    },
    {
        icon: 'border-sky-400/25 bg-sky-400/15 text-sky-300',
        bar: 'from-sky-400 via-cyan-300 to-teal-300',
        check: 'text-sky-300',
        orb: 'bg-sky-400/20',
        shadow: 'hover:shadow-[0_26px_64px_-24px_rgba(56,189,248,0.45)]',
    },
    {
        icon: 'border-rose-400/25 bg-rose-400/15 text-rose-300',
        bar: 'from-rose-400 via-pink-300 to-orange-300',
        check: 'text-rose-300',
        orb: 'bg-rose-400/20',
        shadow: 'hover:shadow-[0_26px_64px_-24px_rgba(251,113,133,0.45)]',
    },
] as const;

function accentFor(index: number) {
    return ACCENTS[index % ACCENTS.length]!;
}
</script>

<template>
    <section class="relative mt-12 lg:mt-16" aria-labelledby="blog-services-heading">
        <!-- Section heading -->
        <Reveal>
            <div class="mb-7 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="min-w-0">
                    <div class="flex items-center gap-2.5">
                        <span class="h-px w-6 bg-linear-to-r from-accent to-transparent" aria-hidden="true" />
                        <span
                            class="inline-flex items-center gap-2 font-nav text-[10.5px] font-bold uppercase tracking-[0.26em] text-white/45"
                        >
                            <i class="bi bi-stars text-accent" aria-hidden="true" />
                            Work with me
                        </span>
                    </div>
                    <h2
                        id="blog-services-heading"
                        class="mb-0 mt-3 font-heading text-[28px] font-extrabold leading-tight tracking-[-0.02em] sm:text-[34px]"
                    >
                        <span class="shimmer-text">Services I offer</span>
                    </h2>
                    <p class="mb-0 mt-3 max-w-[560px] text-[14px] leading-relaxed text-white/55">
                        Like what you read? I can help you design, build and ship it — from the API
                        and database to the interface and the AI features in between.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <Link
                        href="/service-details"
                        class="inline-flex items-center gap-2 rounded-full border border-white/12 bg-white/[0.04] px-4 py-2.5 font-nav text-[12.5px] font-semibold text-white/75 no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-accent/40 hover:bg-accent/10 hover:text-white"
                    >
                        <i class="bi bi-grid-3x3-gap text-accent" aria-hidden="true" />
                        Service showcase
                    </Link>
                    <Link
                        href="/contact"
                        class="shine group inline-flex items-center gap-2 rounded-full bg-linear-to-r from-accent to-sky-400 px-5 py-2.5 font-nav text-[12.5px] font-semibold text-white no-underline shadow-[0_12px_30px_-12px_rgba(20,157,221,0.9)] transition-all duration-300 hover:-translate-y-0.5 hover:text-white hover:brightness-110"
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

        <!-- Service cards -->
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <Reveal
                v-for="(service, index) in services"
                :key="service.id"
                :delay="(index % 3) * 70"
                class="h-full"
            >
                <article
                    class="holo-border group relative flex h-full flex-col overflow-hidden rounded-[26px] border border-white/[0.08] bg-[#0a1524]/60 p-5 backdrop-blur-xl transition-all duration-500 hover:-translate-y-1.5 hover:border-white/20 sm:p-6"
                    :class="accentFor(index).shadow"
                >
                    <!-- Top accent + brackets -->
                    <span
                        class="absolute left-6 top-0 h-[3px] w-14 rounded-full bg-linear-to-r transition-all duration-500 group-hover:w-24"
                        :class="accentFor(index).bar"
                        aria-hidden="true"
                    />
                    <span
                        class="holo-brackets pointer-events-none absolute inset-0 rounded-[26px] text-white/15 transition-colors duration-500 group-hover:text-white/30"
                        aria-hidden="true"
                    />
                    <span
                        class="pointer-events-none absolute -right-12 -top-14 h-36 w-36 rounded-full opacity-0 blur-[50px] transition-opacity duration-500 group-hover:opacity-100"
                        :class="accentFor(index).orb"
                        aria-hidden="true"
                    />
                    <span
                        class="pointer-events-none absolute -right-2 -top-4 select-none font-heading text-[68px] font-extrabold leading-none text-white/[0.03] transition-colors duration-500 group-hover:text-white/[0.06]"
                        aria-hidden="true"
                    >
                        0{{ index + 1 }}
                    </span>

                    <div class="relative flex items-center justify-between gap-3">
                        <span
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border text-[22px] transition-transform duration-500 group-hover:scale-110"
                            :class="accentFor(index).icon"
                            aria-hidden="true"
                        >
                            <i :class="`bi ${service.icon}`" />
                        </span>
                        <span
                            class="rounded-md border border-white/[0.09] bg-white/[0.04] px-2 py-1 font-nav text-[9.5px] font-semibold uppercase tracking-[0.2em] text-sky-200/70"
                        >
                            MOD-0{{ index + 1 }}
                        </span>
                    </div>

                    <h3 class="relative mb-0 mt-4 font-heading text-[18px] font-bold leading-snug text-white">
                        {{ service.title }}
                    </h3>
                    <p class="relative mb-0 mt-2.5 text-[13px] leading-relaxed text-white/55">
                        {{ service.description }}
                    </p>

                    <ul class="relative m-0 mt-4 grid list-none gap-2 p-0">
                        <li
                            v-for="point in service.points"
                            :key="point"
                            class="flex items-start gap-2 rounded-xl border border-white/[0.06] bg-white/[0.03] px-3 py-2 text-[12px] leading-snug text-white/65"
                        >
                            <i
                                class="bi bi-check2-circle mt-0.5 shrink-0 text-[13px]"
                                :class="accentFor(index).check"
                                aria-hidden="true"
                            />
                            <span>{{ point }}</span>
                        </li>
                    </ul>

                    <div class="relative mt-auto flex items-center justify-between gap-3 border-t border-white/[0.07] pt-5">
                        <Link
                            href="/service-details"
                            class="group/link inline-flex items-center gap-1.5 font-nav text-[12px] font-semibold text-white/70 no-underline transition-colors duration-300 hover:text-white"
                        >
                            Explore service
                            <i
                                class="bi bi-arrow-right text-[11px] transition-transform duration-300 group-hover/link:translate-x-1"
                                aria-hidden="true"
                            />
                        </Link>
                        <Link
                            href="/contact"
                            class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/[0.04] px-3.5 py-2 font-nav text-[11.5px] font-semibold text-white/70 no-underline transition-all duration-300 hover:-translate-y-0.5 hover:border-accent/40 hover:bg-accent/10 hover:text-white"
                        >
                            <i class="bi bi-chat-dots text-[11px] text-accent" aria-hidden="true" />
                            Enquire
                        </Link>
                    </div>
                </article>
            </Reveal>
        </div>
    </section>
</template>
