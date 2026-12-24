<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import Reveal from '@/components/ui/Reveal.vue';
import SectionEyebrow from '@/components/ui/SectionEyebrow.vue';
import SectionIntro from '@/components/ui/SectionIntro.vue';
import { getSkillIcon } from '@/lib/skillIcons';
import type { Profile } from '@/types/site';

const props = defineProps<{
    profile: Profile;
    subtitle: string;
    pageMode?: boolean;
}>();

const facts = computed(() => props.profile.facts);

const FACT_VISUALS = [
    { match: /degree|education/i, icon: 'bi-mortarboard', tone: 'bg-accent/15 text-accent', bar: 'from-accent via-sky-400 to-cyan-200' },
    { match: /focus|special/i, icon: 'bi-cpu', tone: 'bg-emerald-400/15 text-emerald-300', bar: 'from-emerald-400 via-teal-300 to-sky-300' },
    { match: /city|location|based/i, icon: 'bi-geo-alt', tone: 'bg-violet-400/15 text-violet-300', bar: 'from-violet-400 via-fuchsia-300 to-pink-300' },
    { match: /github/i, icon: 'bi-github', tone: 'bg-sky-400/15 text-sky-300', bar: 'from-sky-400 via-cyan-300 to-teal-300' },
    { match: /linkedin/i, icon: 'bi-linkedin', tone: 'bg-amber-400/15 text-amber-300', bar: 'from-amber-400 via-orange-300 to-rose-300' },
    { match: /freelance|available|status/i, icon: 'bi-briefcase', tone: 'bg-rose-400/15 text-rose-300', bar: 'from-rose-400 via-pink-300 to-orange-300' },
] as const;

function factMeta(label: string, index: number) {
    return FACT_VISUALS.find((visual) => visual.match.test(label)) ?? FACT_VISUALS[index % FACT_VISUALS.length]!;
}

const coreStack = ['Laravel', 'Vue.js', 'Next.js', 'FastAPI'].map((name) => ({
    name,
    icon: getSkillIcon(name),
}));

const stats = computed(() => [
    {
        label: 'Core Stack',
        value: coreStack.length,
        dot: 'text-accent',
        bar: 'from-accent/80 via-sky-400/40 to-transparent',
    },
    {
        label: 'Highlights',
        value: facts.value.length,
        dot: 'text-emerald-300',
        bar: 'from-emerald-400/80 via-teal-300/40 to-transparent',
    },
]);
</script>

<template>
    <section
        id="about"
        class="about-modern relative overflow-hidden"
        :class="pageMode ? 'py-14 lg:py-20' : 'py-16 lg:py-24'"
    >
        <!-- Ambient background glows -->
        <div class="about-bg pointer-events-none absolute inset-0" aria-hidden="true" />
        <div
            class="glow-drift pointer-events-none absolute -right-24 -top-24 h-[380px] w-[380px] rounded-full bg-accent/15 blur-[100px]"
            aria-hidden="true"
        />
        <div
            class="glow-drift-slow pointer-events-none absolute -bottom-28 -left-28 h-[340px] w-[340px] rounded-full bg-emerald-500/10 blur-[100px]"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute left-1/2 top-1/3 h-[300px] w-[300px] -translate-x-1/2 rounded-full bg-violet-500/[0.07] blur-[120px]"
            aria-hidden="true"
        />

        <!-- Subtle grid pattern -->
        <div class="about-grid pointer-events-none absolute inset-0" aria-hidden="true" />

        <template v-if="pageMode">
            <div
                class="page-aurora pointer-events-none absolute -left-44 top-1/4 h-[520px] w-[520px] rounded-full opacity-30 blur-[110px]"
                aria-hidden="true"
            />
            <div class="page-scan pointer-events-none absolute inset-0" aria-hidden="true" />
            <span
                class="pointer-events-none absolute -right-2 top-20 hidden select-none font-heading text-[190px] font-extrabold uppercase leading-none text-white/[0.022] lg:block"
                aria-hidden="true"
            >
                About
            </span>
        </template>

        <div class="relative z-10 mx-auto max-w-[1200px] px-[15px] sm:px-6 lg:px-10">
            <!-- Header -->
            <Reveal>
                <SectionIntro
                    v-if="pageMode"
                    icon="bi-person-badge"
                    eyebrow="Profile overview"
                    code="01"
                    tagline="Engineering ideas into products"
                    :subtitle="subtitle"
                    :stats="stats"
                    class="mb-10 lg:mb-14"
                >
                    <div
                        class="mt-4 inline-flex w-fit max-w-full flex-wrap items-center gap-2.5 rounded-full border border-white/10 bg-white/[0.04] px-4 py-2 font-nav text-[12px] text-white/60 backdrop-blur-md lg:ml-[74px]"
                    >
                        <i class="bi bi-geo-alt text-[13px] text-accent" />
                        {{ profile.city }}
                        <span class="h-3.5 w-px bg-white/15" aria-hidden="true" />
                        <span class="relative flex h-1.5 w-1.5" aria-hidden="true">
                            <span
                                class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60"
                            />
                            <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-emerald-400" />
                        </span>
                        <span class="font-semibold text-emerald-200">{{ profile.availability }}</span>
                    </div>
                </SectionIntro>
                <div v-else class="mb-10 lg:mb-14">
                    <div class="flex items-center gap-3">
                        <SectionEyebrow icon="bi-person-badge">Who I am</SectionEyebrow>
                    </div>

                    <div class="mt-4 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <h2
                                class="about-heading relative mb-0 font-heading text-[34px] font-extrabold uppercase leading-none tracking-[-0.01em] sm:text-[44px] lg:text-[52px]"
                            >
                                About Me
                            </h2>
                            <p class="mt-4 max-w-[620px] text-[14.5px] leading-relaxed text-white/55 sm:text-[15.5px]">
                                {{ subtitle }}
                            </p>
                        </div>

                        <div
                            class="inline-flex w-fit shrink-0 flex-wrap items-center gap-2.5 rounded-full border border-white/10 bg-white/[0.04] px-4 py-2 font-nav text-[12px] text-white/60 backdrop-blur-md lg:mb-1"
                        >
                            <i class="bi bi-geo-alt text-[13px] text-accent" />
                            {{ profile.city }}
                            <span class="h-3.5 w-px bg-white/15" aria-hidden="true" />
                            <span class="relative flex h-1.5 w-1.5" aria-hidden="true">
                                <span
                                    class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60"
                                />
                                <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-emerald-400" />
                            </span>
                            <span class="font-semibold text-emerald-200">{{ profile.availability }}</span>
                        </div>
                    </div>
                </div>
            </Reveal>

            <!-- Main grid -->
            <div class="grid gap-6 lg:grid-cols-12 lg:gap-7">
                <!-- LEFT: portrait + core stack -->
                <div class="space-y-5 lg:col-span-5">
                    <Reveal>
                        <div class="group relative">
                            <div
                                class="pointer-events-none absolute -inset-3 rounded-[36px] bg-linear-to-br from-accent/25 via-violet-500/10 to-emerald-400/15 opacity-50 blur-2xl transition-opacity duration-700 group-hover:opacity-80"
                                aria-hidden="true"
                            />
                            <div
                                class="relative overflow-hidden rounded-[32px] border border-white/10 bg-[#0a1524]/60 p-2.5 backdrop-blur-xl"
                                :class="pageMode ? 'holo-border shadow-[0_32px_80px_-34px_rgba(20,157,221,0.6)]' : ''"
                            >
                                <span
                                    v-if="pageMode"
                                    class="holo-brackets pointer-events-none absolute inset-0 z-30 rounded-[32px] text-sky-200/80"
                                    aria-hidden="true"
                                />
                                <div class="relative overflow-hidden rounded-[24px]">
                                    <img
                                        :src="profile.photo_url"
                                        :alt="profile.name"
                                        width="420"
                                        height="525"
                                        class="aspect-[4/5] w-full object-cover object-top transition-transform duration-700 group-hover:scale-[1.04]"
                                    />
                                    <div
                                        class="pointer-events-none absolute inset-0 bg-linear-to-t from-[#040b14] via-[#040b14]/25 to-transparent"
                                        aria-hidden="true"
                                    />
                                    <span v-if="pageMode" class="scan-sweep-y" aria-hidden="true" />

                                    <span
                                        class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-[#07111e]/70 px-3 py-1 font-nav text-[10px] font-semibold uppercase tracking-[0.12em] text-sky-200 backdrop-blur-md"
                                    >
                                        <i class="bi bi-mortarboard text-[11px] text-accent" />
                                        {{ profile.degree }}
                                    </span>

                                    <span
                                        class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full border border-white/15 bg-[#07111e]/70 text-[14px] text-accent backdrop-blur-md"
                                        aria-hidden="true"
                                    >
                                        <i class="bi bi-code-slash" />
                                    </span>

                                    <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-3 p-5">
                                        <div class="min-w-0">
                                            <p
                                                class="mb-0 font-nav text-[10px] font-semibold uppercase tracking-[0.2em] text-accent"
                                            >
                                                Hello, I'm
                                            </p>
                                            <h3
                                                class="mb-0 mt-1 font-heading text-[23px] font-extrabold leading-tight text-white sm:text-[26px]"
                                            >
                                                {{ profile.name }}
                                            </h3>
                                            <p class="mb-0 mt-1 font-nav text-[11.5px] font-medium text-white/60">
                                                {{ profile.role }}
                                            </p>
                                        </div>
                                        <span
                                            class="relative flex h-2.5 w-2.5 shrink-0 items-center justify-center"
                                            aria-hidden="true"
                                        >
                                            <span
                                                class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-50"
                                            />
                                            <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-400" />
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </Reveal>

                    <!-- Core stack strip -->
                    <Reveal :delay="80">
                        <div
                            class="relative overflow-hidden rounded-[24px] border border-white/[0.08] bg-[#0a1524]/55 px-4 py-3.5 backdrop-blur-xl sm:px-5"
                        >
                            <span
                                class="absolute left-5 top-0 h-[2px] w-12 rounded-full bg-linear-to-r from-accent via-sky-400 to-cyan-200"
                                aria-hidden="true"
                            />
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-2.5">
                                <span
                                    class="font-nav text-[10px] font-semibold uppercase tracking-[0.2em] text-white/35"
                                >
                                    Core stack
                                </span>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span
                                        v-for="tech in coreStack"
                                        :key="tech.name"
                                        class="inline-flex items-center gap-1.5 rounded-full border border-white/[0.08] bg-white/[0.04] px-3 py-1.5 font-nav text-[11.5px] font-medium text-white/70 transition-all duration-300 hover:-translate-y-0.5 hover:border-accent/35 hover:bg-accent/10 hover:text-white"
                                    >
                                        <i class="bi text-[12.5px] text-accent" :class="tech.icon" />
                                        {{ tech.name }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </Reveal>
                </div>

                <!-- RIGHT: headline, facts, story, CTA -->
                <div class="space-y-5 lg:col-span-7">
                    <Reveal :delay="60">
                        <article
                            class="group relative overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 p-6 backdrop-blur-xl transition-all duration-500 hover:border-accent/25 hover:shadow-[0_24px_60px_-20px_rgba(20,157,221,0.45)] sm:p-8"
                        >
                            <span
                                class="absolute left-7 top-0 h-[3px] w-20 rounded-full bg-linear-to-r from-accent via-sky-400 to-cyan-200 sm:left-8"
                                aria-hidden="true"
                            />
                            <span
                                v-if="pageMode"
                                class="holo-brackets pointer-events-none absolute inset-0 rounded-[28px] text-sky-300/40"
                                aria-hidden="true"
                            />
                            <span
                                class="pointer-events-none absolute -right-3 -top-6 select-none font-heading text-[96px] font-extrabold leading-none text-white/[0.03]"
                                aria-hidden="true"
                            >
                                01
                            </span>
                            <i
                                class="bi bi-quote pointer-events-none absolute right-8 top-6 text-[44px] leading-none text-accent/15"
                                aria-hidden="true"
                            />

                            <h3
                                class="relative mb-0 max-w-[520px] font-heading text-[23px] font-extrabold leading-tight tracking-[-0.01em] text-white sm:text-[28px]"
                            >
                                {{ profile.about_headline }}
                            </h3>
                            <p
                                class="relative mb-0 mt-4 max-w-[580px] text-[15px] italic leading-relaxed text-white/65 sm:text-[16px]"
                            >
                                {{ profile.about_intro }}
                            </p>
                        </article>
                    </Reveal>

                    <!-- Facts -->
                    <Reveal :delay="90">
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div
                                v-for="(f, index) in facts"
                                :key="f.label"
                                class="group relative overflow-hidden rounded-2xl border border-white/[0.07] bg-[#0a1524]/50 p-4 backdrop-blur-xl transition-all duration-300 hover:-translate-y-0.5 hover:border-white/20 hover:bg-[#0a1524]/75 hover:shadow-[0_14px_34px_-16px_rgba(0,0,0,0.8)]"
                            >
                                <span
                                    class="absolute inset-y-0 left-0 w-[2.5px] bg-linear-to-b opacity-80"
                                    :class="factMeta(f.label, index).bar"
                                    aria-hidden="true"
                                />
                                <span
                                    v-if="pageMode"
                                    class="holo-brackets pointer-events-none absolute inset-0 rounded-2xl text-white/15"
                                    aria-hidden="true"
                                />
                                <span
                                    v-if="pageMode"
                                    class="pointer-events-none absolute right-3 top-2 font-nav text-[8.5px] font-semibold tracking-[0.2em] text-white/20"
                                    aria-hidden="true"
                                >
                                    F0{{ index + 1 }}
                                </span>
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-white/10 text-[15px] transition-transform duration-300 group-hover:scale-110"
                                        :class="factMeta(f.label, index).tone"
                                    >
                                        <i :class="`bi ${factMeta(f.label, index).icon}`" />
                                    </span>
                                    <div class="min-w-0">
                                        <p
                                            class="mb-0 font-nav text-[10px] font-semibold uppercase tracking-[0.16em] text-white/40"
                                        >
                                            {{ f.label }}
                                        </p>
                                        <p
                                            class="mb-0 mt-0.5 break-words text-[13px] font-semibold leading-snug text-white/90"
                                        >
                                            {{ f.value }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </Reveal>

                    <!-- Story -->
                    <Reveal :delay="120">
                        <article
                            class="relative overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 p-6 backdrop-blur-xl sm:p-8"
                        >
                            <span
                                class="absolute left-7 top-0 h-[3px] w-20 rounded-full bg-linear-to-r from-violet-400 via-fuchsia-300 to-pink-300 sm:left-8"
                                aria-hidden="true"
                            />
                            <span
                                v-if="pageMode"
                                class="holo-brackets pointer-events-none absolute inset-0 rounded-[28px] text-violet-300/40"
                                aria-hidden="true"
                            />
                            <div class="space-y-5">
                                <p
                                    v-for="(paragraph, index) in profile.about_body"
                                    :key="index"
                                    class="relative mb-0 pl-5 text-[14.5px] leading-[1.8] text-white/65"
                                >
                                    <span
                                        class="absolute bottom-1.5 left-0 top-1.5 w-[2px] rounded-full bg-linear-to-b"
                                        :class="
                                            index % 2 === 0
                                                ? 'from-accent/80 via-accent/25 to-transparent'
                                                : 'from-violet-400/80 via-violet-400/25 to-transparent'
                                        "
                                        aria-hidden="true"
                                    />
                                    {{ paragraph }}
                                </p>
                            </div>
                        </article>
                    </Reveal>

                    <!-- CTA strip -->
                    <Reveal :delay="160">
                        <div
                            class="relative flex flex-col items-start justify-between gap-4 rounded-[24px] border border-white/[0.08] bg-linear-to-r from-accent/[0.09] via-white/[0.03] to-emerald-400/[0.07] px-5 py-4 backdrop-blur-xl sm:flex-row sm:items-center sm:px-6"
                        >
                            <span
                                v-if="pageMode"
                                class="holo-brackets pointer-events-none absolute inset-0 rounded-[24px] text-emerald-300/45"
                                aria-hidden="true"
                            />
                            <p class="mb-0 flex items-center gap-2.5 font-nav text-[13px] text-white/60">
                                <span class="relative flex h-2 w-2" aria-hidden="true">
                                    <span
                                        class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60"
                                    />
                                    <span
                                        class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"
                                    />
                                </span>
                                Currently
                                <span class="font-semibold text-emerald-200">
                                    {{ profile.availability.toLowerCase() }}
                                </span>
                                for new opportunities
                            </p>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <Link
                                    v-if="pageMode"
                                    href="/contact"
                                    class="shine group inline-flex items-center gap-2 rounded-full bg-linear-to-r from-accent to-sky-400 px-5 py-2.5 font-nav text-[13px] font-semibold text-white no-underline shadow-[0_12px_28px_-10px_rgba(20,157,221,0.85)] transition-all duration-300 hover:-translate-y-0.5 hover:text-white"
                                >
                                    <i class="bi bi-send" />
                                    Start a conversation
                                    <i
                                        class="bi bi-arrow-right text-[12px] transition-transform duration-300 group-hover:translate-x-0.5"
                                    />
                                </Link>
                                <a
                                    :href="profile.linkedin_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="group inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.04] px-5 py-2.5 font-nav text-[13px] font-medium text-white/80 no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-accent/50 hover:bg-accent/10 hover:text-white"
                                >
                                    <i class="bi bi-linkedin" />
                                    Let's connect
                                    <i
                                        class="bi bi-arrow-up-right text-[12px] transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5"
                                    />
                                </a>
                            </div>
                        </div>
                    </Reveal>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
/* About section background — mirrors hero but softer */
.about-modern {
  background:
    radial-gradient(50% 50% at 85% 15%, rgba(20, 157, 221, 0.08) 0%, transparent 55%),
    radial-gradient(40% 40% at 10% 85%, rgba(16, 185, 129, 0.06) 0%, transparent 60%),
    linear-gradient(170deg, #07121f 0%, #040b14 50%, #02060d 100%);
}

.about-bg {
  background-image:
    linear-gradient(to right, rgba(255, 255, 255, 0.025) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(255, 255, 255, 0.025) 1px, transparent 1px);
  background-size: 64px 64px;
  -webkit-mask-image: radial-gradient(ellipse 80% 70% at 50% 50%, #000 30%, transparent 80%);
  mask-image: radial-gradient(ellipse 80% 70% at 50% 50%, #000 30%, transparent 80%);
}

.about-grid {
  background-image:
    linear-gradient(to right, rgba(255, 255, 255, 0.02) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
  background-size: 56px 56px;
  opacity: 0.5;
}

/* Gradient heading */
.about-heading {
  background: linear-gradient(100deg, #ffffff 20%, #7dd3fc 55%, #ffffff 80%);
  background-size: 220% 100%;
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
  animation: about-shimmer 7s ease-in-out infinite;
}

@keyframes about-shimmer {
  0%,
  100% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
}

@media (prefers-reduced-motion: reduce) {
  .about-heading {
    animation: none;
  }
}
</style>
