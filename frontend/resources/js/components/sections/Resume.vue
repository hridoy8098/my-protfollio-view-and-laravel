<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import Reveal from '@/components/ui/Reveal.vue';
import SectionEyebrow from '@/components/ui/SectionEyebrow.vue';
import SectionIntro from '@/components/ui/SectionIntro.vue';
import { useSpotlight } from '@/composables/useSpotlight';
import type { Education, Experience, Profile, ResumeLabels } from '@/types/site';

const props = defineProps<{
    profile: Profile;
    education: Education[];
    experience: Experience[];
    subtitle: string;
    resumeLabels: ResumeLabels;
    pageMode?: boolean;
}>();

const { onMove, onLeave, spotStyle } = useSpotlight();

const totalResponsibilities = computed(() =>
    props.experience.reduce((sum, exp) => sum + exp.responsibilities.length, 0),
);

const stats = computed(() => [
    {
        label: 'Roles',
        value: props.experience.length,
        dot: 'text-accent',
        bar: 'from-accent/80 via-sky-400/40 to-transparent',
    },
    {
        label: 'Degrees',
        value: props.education.length,
        dot: 'text-emerald-300',
        bar: 'from-emerald-400/80 via-teal-300/40 to-transparent',
    },
    {
        label: 'Wins',
        value: totalResponsibilities.value,
        dot: 'text-violet-300',
        bar: 'from-violet-400/80 via-fuchsia-300/40 to-transparent',
    },
]);
</script>

<template>
    <section
        id="resume"
        class="resume-modern relative overflow-hidden"
        :class="pageMode ? 'py-14 lg:py-20' : 'py-16 lg:py-24'"
    >
        <!-- Top hairline glow -->
        <span
            class="pointer-events-none absolute inset-x-0 top-0 mx-auto h-px w-2/3 bg-linear-to-r from-transparent via-accent/45 to-transparent"
            aria-hidden="true"
        />

        <!-- Ambient background -->
        <div class="resume-bg pointer-events-none absolute inset-0" aria-hidden="true" />
        <div
            class="glow-drift pointer-events-none absolute -left-28 top-10 h-[400px] w-[400px] rounded-full bg-accent/14 blur-[130px]"
            aria-hidden="true"
        />
        <div
            class="glow-drift-slow pointer-events-none absolute -right-28 bottom-10 h-[380px] w-[380px] rounded-full bg-emerald-500/10 blur-[130px]"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute left-1/2 top-1/2 h-[320px] w-[320px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-violet-500/[0.07] blur-[130px]"
            aria-hidden="true"
        />
        <div class="about-grid pointer-events-none absolute inset-0" aria-hidden="true" />

        <template v-if="pageMode">
            <div
                class="page-aurora pointer-events-none absolute -right-40 top-1/4 h-[520px] w-[520px] rounded-full opacity-25 blur-[110px]"
                aria-hidden="true"
            />
            <div class="page-scan pointer-events-none absolute inset-0" aria-hidden="true" />
            <span
                class="pointer-events-none absolute -right-2 top-16 hidden select-none font-heading text-[180px] font-extrabold uppercase leading-none text-white/[0.022] lg:block"
                aria-hidden="true"
            >
                Resume
            </span>
        </template>

        <div class="relative z-10 mx-auto max-w-[1200px] px-[15px] sm:px-6 lg:px-10">
            <!-- Header -->
            <Reveal>
                <SectionIntro
                    v-if="pageMode"
                    icon="bi-signpost-split"
                    eyebrow="Career timeline"
                    code="03"
                    tagline="Experience & education"
                    :subtitle="subtitle"
                    :stats="stats"
                    class="mb-10 lg:mb-14"
                />
                <div v-else class="mb-10 lg:mb-14">
                    <SectionEyebrow icon="bi-signpost-split">My journey</SectionEyebrow>

                    <div class="mt-4 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <h2
                                class="resume-heading relative mb-0 font-heading text-[34px] font-extrabold uppercase leading-none tracking-[-0.01em] sm:text-[44px] lg:text-[52px]"
                            >
                                Resume
                            </h2>
                            <p class="mt-4 max-w-[620px] text-[14.5px] leading-relaxed text-white/55 sm:text-[15.5px]">
                                {{ subtitle }}
                            </p>
                        </div>

                        <!-- Stats -->
                        <div class="flex shrink-0 flex-wrap items-center gap-3 lg:pb-1">
                            <div
                                v-for="stat in stats"
                                :key="stat.label"
                                class="group relative min-w-[92px] overflow-hidden rounded-2xl border border-white/[0.08] bg-white/[0.035] px-4 py-3 text-center backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-white/20 hover:bg-white/[0.06] sm:px-5"
                            >
                                <span
                                    class="absolute inset-x-0 top-0 h-[2px] bg-linear-to-r"
                                    :class="stat.bar"
                                    aria-hidden="true"
                                />
                                <p
                                    class="mb-0 font-heading text-[28px] font-extrabold leading-none text-white"
                                >
                                    {{ stat.value }}<span :class="stat.dot">.</span>
                                </p>
                                <p
                                    class="mb-0 mt-1.5 font-nav text-[10px] font-medium uppercase tracking-[0.2em] text-white/40"
                                >
                                    {{ stat.label }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </Reveal>

            <!-- Bento grid: summary + education (left) / experience (right) -->
            <div class="grid gap-6 lg:grid-cols-12 lg:gap-7">
                <!-- LEFT COLUMN -->
                <div class="space-y-6 lg:col-span-5">
                    <!-- Summary card -->
                    <Reveal>
                        <article
                            class="resume-card group relative overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 p-6 backdrop-blur-xl transition-all duration-500 hover:-translate-y-1.5 hover:border-accent/30 hover:shadow-[0_24px_60px_-18px_rgba(20,157,221,0.5)] sm:p-7"
                            @pointermove="onMove($event, 'summary')"
                            @pointerleave="onLeave('summary')"
                        >
                            <span
                                class="absolute left-7 top-0 h-[3px] w-16 rounded-full bg-linear-to-r from-accent via-sky-400 to-cyan-200 transition-all duration-500 group-hover:w-24"
                                aria-hidden="true"
                            />
                            <span
                                v-if="pageMode"
                                class="holo-brackets pointer-events-none absolute inset-0 rounded-[28px] text-sky-300/45"
                                aria-hidden="true"
                            />
                            <span
                                class="pointer-events-none absolute -right-4 -top-6 select-none font-heading text-[86px] font-extrabold leading-none text-white/[0.035]"
                                aria-hidden="true"
                            >
                                01
                            </span>
                            <span
                                class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-accent/20 opacity-0 blur-[70px] transition-opacity duration-500 group-hover:opacity-100"
                                aria-hidden="true"
                            />
                            <span
                                class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 group-hover:opacity-100"
                                :style="spotStyle('summary')"
                                aria-hidden="true"
                            />

                            <div class="relative flex items-center gap-4">
                                <span
                                    class="flex h-[56px] w-[56px] shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-accent/15 text-[26px] text-accent transition-all duration-500 group-hover:scale-110 group-hover:shadow-[0_0_28px_-6px_rgba(20,157,221,0.9)]"
                                >
                                    <i class="bi bi-person-badge" />
                                </span>
                                <div>
                                    <h3 class="mb-0 font-heading text-[21px] font-bold text-white sm:text-[23px]">
                                        {{ resumeLabels.summary_heading }}
                                    </h3>
                                    <p class="mb-0 mt-1 font-nav text-[12px] font-medium text-white/45">
                                        {{ profile.name }}
                                    </p>
                                </div>
                            </div>

                            <div class="relative my-6 h-px w-full bg-white/[0.07]" aria-hidden="true">
                                <span class="absolute left-0 top-1/2 h-[2px] w-20 -translate-y-1/2 rounded-full bg-linear-to-r from-accent to-transparent" />
                            </div>

                            <p class="relative mb-0 text-[14.5px] italic leading-relaxed text-white/70">
                                {{ profile.resume_summary }}
                            </p>

                            <ul class="relative m-0 mt-5 grid list-none gap-2.5 p-0">
                                <li
                                    v-for="item in profile.resume_bullets"
                                    :key="item"
                                    class="flex items-start gap-2.5 rounded-xl border border-white/[0.06] bg-white/[0.03] px-3.5 py-2.5 text-[13px] leading-snug text-white/70 transition-all duration-300 hover:translate-x-0.5 hover:border-accent/25 hover:bg-white/[0.06] hover:text-white/90"
                                >
                                    <i class="bi bi-check2 mt-px shrink-0 text-[13px] text-accent" />
                                    <span>{{ item }}</span>
                                </li>
                            </ul>
                        </article>
                    </Reveal>

                    <!-- Education card -->
                    <Reveal :delay="90">
                        <article
                            class="resume-card group relative overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 p-6 backdrop-blur-xl transition-all duration-500 hover:-translate-y-1.5 hover:border-emerald-400/30 hover:shadow-[0_24px_60px_-18px_rgba(16,185,129,0.45)] sm:p-7"
                            @pointermove="onMove($event, 'education')"
                            @pointerleave="onLeave('education')"
                        >
                            <span
                                class="absolute left-7 top-0 h-[3px] w-16 rounded-full bg-linear-to-r from-emerald-400 via-teal-300 to-sky-300 transition-all duration-500 group-hover:w-24"
                                aria-hidden="true"
                            />
                            <span
                                v-if="pageMode"
                                class="holo-brackets pointer-events-none absolute inset-0 rounded-[28px] text-emerald-300/45"
                                aria-hidden="true"
                            />
                            <span
                                class="pointer-events-none absolute -right-4 -top-6 select-none font-heading text-[86px] font-extrabold leading-none text-white/[0.035]"
                                aria-hidden="true"
                            >
                                02
                            </span>
                            <span
                                class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-emerald-400/20 opacity-0 blur-[70px] transition-opacity duration-500 group-hover:opacity-100"
                                aria-hidden="true"
                            />
                            <span
                                class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 group-hover:opacity-100"
                                :style="spotStyle('education')"
                                aria-hidden="true"
                            />

                            <div class="relative flex items-center gap-4">
                                <span
                                    class="flex h-[56px] w-[56px] shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-emerald-400/15 text-[26px] text-emerald-300 transition-all duration-500 group-hover:scale-110 group-hover:shadow-[0_0_28px_-6px_rgba(16,185,129,0.85)]"
                                >
                                    <i class="bi bi-mortarboard" />
                                </span>
                                <div>
                                    <h3 class="mb-0 font-heading text-[21px] font-bold text-white sm:text-[23px]">
                                        {{ resumeLabels.education_heading }}
                                    </h3>
                                    <p class="mb-0 mt-1 font-nav text-[12px] font-medium text-white/45">
                                        {{ education.length }}
                                        {{ education.length === 1 ? 'qualification' : 'qualifications' }}
                                    </p>
                                </div>
                            </div>

                            <div class="relative my-6 h-px w-full bg-white/[0.07]" aria-hidden="true">
                                <span class="absolute left-0 top-1/2 h-[2px] w-20 -translate-y-1/2 rounded-full bg-linear-to-r from-emerald-400 to-transparent" />
                            </div>

                            <!-- Education timeline -->
                            <ol class="relative m-0 list-none space-y-7 p-0">
                                <span
                                    v-if="pageMode"
                                    class="timeline-flow pointer-events-none absolute -left-px top-2 h-[calc(100%-16px)] w-[2px]"
                                    aria-hidden="true"
                                />
                                <li
                                    v-for="(ed, index) in education"
                                    :key="ed.id"
                                    class="relative border-l border-emerald-400/25 pl-7"
                                    :class="pageMode ? 'border-emerald-400/35' : ''"
                                >
                                    <span
                                        class="absolute -left-[5.5px] top-1.5 flex h-3 w-3 items-center justify-center"
                                        aria-hidden="true"
                                    >
                                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-40" />
                                        <span
                                            v-if="pageMode"
                                            class="absolute inline-flex h-[18px] w-[18px] rounded-full border border-emerald-400/40"
                                            aria-hidden="true"
                                        />
                                        <span class="relative inline-flex h-[9px] w-[9px] rounded-full bg-emerald-400 shadow-[0_0_12px_rgba(16,185,129,0.9)]" />
                                    </span>
                                    <span
                                        v-if="pageMode"
                                        class="pointer-events-none absolute right-0 top-0 select-none rounded-md border border-emerald-400/20 bg-emerald-400/[0.08] px-1.5 py-0.5 font-nav text-[8.5px] font-semibold uppercase tracking-[0.2em] text-emerald-200/70"
                                        aria-hidden="true"
                                    >
                                        EDU-0{{ index + 1 }}
                                    </span>
                                    <h4
                                        class="mb-0 font-heading text-[17px] font-bold leading-snug text-white"
                                        :class="pageMode ? 'pr-14' : ''"
                                    >
                                        {{ ed.degree }}
                                    </h4>
                                    <p class="mb-0 mt-2 inline-flex items-center gap-1.5 rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3 py-1 font-nav text-[11.5px] font-semibold uppercase tracking-[0.1em] text-emerald-200">
                                        <i class="bi bi-building text-[11px]" />
                                        {{ ed.institution }}
                                    </p>
                                    <p class="mb-0 mt-3 text-[13.5px] leading-relaxed text-white/55">
                                        {{ ed.description }}
                                    </p>
                                </li>
                            </ol>
                        </article>
                    </Reveal>
                </div>

                <!-- RIGHT COLUMN — Experience -->
                <div class="lg:col-span-7">
                    <Reveal :delay="60">
                        <article
                            class="resume-card group relative h-full overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 p-6 backdrop-blur-xl transition-all duration-500 hover:border-violet-400/30 hover:shadow-[0_24px_60px_-18px_rgba(167,139,250,0.5)] sm:p-8"
                            @pointermove="onMove($event, 'experience')"
                            @pointerleave="onLeave('experience')"
                        >
                            <span
                                class="absolute left-7 top-0 h-[3px] w-16 rounded-full bg-linear-to-r from-violet-400 via-fuchsia-300 to-pink-300 transition-all duration-500 group-hover:w-24 sm:left-8"
                                aria-hidden="true"
                            />
                            <span
                                v-if="pageMode"
                                class="holo-brackets pointer-events-none absolute inset-0 rounded-[28px] text-violet-300/45"
                                aria-hidden="true"
                            />
                            <span
                                class="pointer-events-none absolute -right-4 -top-6 select-none font-heading text-[86px] font-extrabold leading-none text-white/[0.035]"
                                aria-hidden="true"
                            >
                                03
                            </span>
                            <span
                                class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-violet-500/20 opacity-0 blur-[80px] transition-opacity duration-500 group-hover:opacity-100"
                                aria-hidden="true"
                            />
                            <span
                                class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 group-hover:opacity-100"
                                :style="spotStyle('experience')"
                                aria-hidden="true"
                            />

                            <div class="relative flex items-center gap-4">
                                <span
                                    class="flex h-[56px] w-[56px] shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-violet-400/15 text-[26px] text-violet-300 transition-all duration-500 group-hover:scale-110 group-hover:shadow-[0_0_28px_-6px_rgba(167,139,250,0.85)]"
                                >
                                    <i class="bi bi-briefcase" />
                                </span>
                                <div>
                                    <h3 class="mb-0 font-heading text-[21px] font-bold text-white sm:text-[23px]">
                                        {{ resumeLabels.experience_heading }}
                                    </h3>
                                    <p class="mb-0 mt-1 font-nav text-[12px] font-medium text-white/45">
                                        {{ experience.length }}
                                        {{ experience.length === 1 ? 'role' : 'roles' }}
                                    </p>
                                </div>
                            </div>

                            <div class="relative my-6 h-px w-full bg-white/[0.07]" aria-hidden="true">
                                <span class="absolute left-0 top-1/2 h-[2px] w-20 -translate-y-1/2 rounded-full bg-linear-to-r from-violet-400 to-transparent" />
                            </div>

                            <!-- Experience timeline -->
                            <ol class="relative m-0 list-none space-y-8 p-0">
                                <span
                                    v-if="pageMode"
                                    class="timeline-flow pointer-events-none absolute -left-px top-2 h-[calc(100%-16px)] w-[2px]"
                                    aria-hidden="true"
                                />
                                <li
                                    v-for="(exp, expIndex) in experience"
                                    :key="exp.id"
                                    class="relative border-l border-violet-400/25 pl-7"
                                    :class="pageMode ? 'border-violet-400/35' : ''"
                                >
                                    <span
                                        class="absolute -left-[5.5px] top-2 flex h-3 w-3 items-center justify-center"
                                        aria-hidden="true"
                                    >
                                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-violet-400 opacity-40" />
                                        <span
                                            v-if="pageMode"
                                            class="absolute inline-flex h-[18px] w-[18px] rounded-full border border-violet-400/40"
                                            aria-hidden="true"
                                        />
                                        <span class="relative inline-flex h-[9px] w-[9px] rounded-full bg-violet-400 shadow-[0_0_12px_rgba(167,139,250,0.9)]" />
                                    </span>


                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <h4 class="mb-0 font-heading text-[18px] font-bold leading-snug text-white sm:text-[20px]">
                                            {{ exp.role }}
                                        </h4>
                                        <span
                                            class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3 py-1 font-nav text-[11px] font-semibold uppercase tracking-[0.12em] text-emerald-200 shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]"
                                        >
                                            <span class="relative flex h-1.5 w-1.5" aria-hidden="true">
                                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60" />
                                                <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-emerald-400" />
                                            </span>
                                            {{ exp.period }}
                                        </span>
                                    </div>

                                    <p class="mb-0 mt-2 flex flex-wrap items-center gap-1.5 font-nav text-[13px] font-medium text-violet-200/90">
                                        <i class="bi bi-buildings text-[12px]" />
                                        {{ exp.organization }}
                                        <span
                                            v-if="pageMode"
                                            class="ml-1 rounded-md border border-violet-400/20 bg-violet-400/[0.08] px-1.5 py-0.5 text-[8.5px] font-semibold uppercase tracking-[0.2em] text-violet-200/70"
                                            aria-hidden="true"
                                        >
                                            XP-0{{ expIndex + 1 }}
                                        </span>
                                    </p>

                                    <p class="mb-0 mt-4 text-[13.5px] leading-relaxed text-white/55">
                                        {{ exp.description }}
                                    </p>

                                    <!-- Responsibility grid -->
                                    <ul class="m-0 mt-5 grid list-none gap-2.5 p-0 sm:grid-cols-2">
                                        <li
                                            v-for="item in exp.responsibilities"
                                            :key="item"
                                            class="group/item flex items-start gap-2.5 rounded-xl border border-white/[0.06] bg-white/[0.03] px-3.5 py-2.5 text-[12.5px] leading-snug text-white/65 transition-all duration-300 hover:-translate-y-0.5 hover:border-violet-400/30 hover:bg-violet-400/[0.07] hover:text-white/90"
                                        >
                                            <i
                                                class="bi bi-arrow-return-right mt-px shrink-0 text-[12px] text-violet-300/70 transition-transform duration-300 group-hover/item:translate-x-0.5"
                                            />
                                            <span>{{ item }}</span>
                                        </li>
                                    </ul>
                                </li>
                            </ol>
                        </article>
                    </Reveal>
                </div>
            </div>

            <!-- Bottom CTA bar -->
            <Reveal :delay="120">
                <div
                    class="mt-10 flex flex-col items-start justify-between gap-4 rounded-[24px] border border-white/[0.08] bg-linear-to-r from-accent/[0.09] via-white/[0.03] to-violet-400/[0.08] px-5 py-4 backdrop-blur-xl sm:flex-row sm:items-center sm:px-6"
                    :class="pageMode ? 'holo-brackets relative overflow-hidden text-emerald-300/45' : ''"
                >
                    <span
                        v-if="pageMode"
                        class="pointer-events-none absolute -right-14 -top-14 h-36 w-36 rounded-full bg-emerald-400/15 blur-[60px]"
                        aria-hidden="true"
                    />
                    <p class="mb-0 flex items-center gap-3 font-nav text-[13px] text-white/60">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-accent/25 bg-accent/10 text-[15px] text-accent"
                        >
                            <i class="bi bi-rocket-takeoff" />
                        </span>
                        <span>
                            Open to
                            <span class="font-semibold text-white/85">freelance &amp; full-time roles</span>
                        </span>
                    </p>
                    <component
                        :is="pageMode ? Link : 'a'"
                        :href="pageMode ? '/contact' : '#contact'"
                        class="shine group inline-flex items-center gap-2 rounded-full bg-linear-to-r from-accent to-sky-400 px-5 py-2.5 font-nav text-[13px] font-semibold text-white no-underline shadow-[0_12px_28px_-10px_rgba(20,157,221,0.85)] transition-all duration-300 hover:-translate-y-0.5 hover:text-white"
                    >
                        Let's work together
                        <i class="bi bi-arrow-right text-[12px] transition-transform duration-300 group-hover:translate-x-1" />
                    </component>
                </div>
            </Reveal>
        </div>
    </section>
</template>

<style scoped>
/* Resume section background — layered, deep */
.resume-modern {
  background:
    radial-gradient(50% 42% at 10% 12%, rgba(20, 157, 221, 0.1) 0%, transparent 60%),
    radial-gradient(48% 42% at 92% 78%, rgba(16, 185, 129, 0.08) 0%, transparent 62%),
    linear-gradient(180deg, #040b14 0%, #07121f 40%, #02060d 100%);
}

.resume-bg {
  background-image:
    linear-gradient(to right, rgba(255, 255, 255, 0.022) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(255, 255, 255, 0.022) 1px, transparent 1px);
  background-size: 58px 58px;
  -webkit-mask-image: radial-gradient(ellipse 78% 62% at 50% 42%, #000 26%, transparent 82%);
  mask-image: radial-gradient(ellipse 78% 62% at 50% 42%, #000 26%, transparent 82%);
}

/* Gradient heading */
.resume-heading {
  background: linear-gradient(100deg, #ffffff 20%, #7dd3fc 55%, #ffffff 80%);
  background-size: 220% 100%;
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
  animation: resume-shimmer 7s ease-in-out infinite;
}

@keyframes resume-shimmer {
  0%,
  100% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
}

@media (prefers-reduced-motion: reduce) {
  .resume-heading {
    animation: none;
  }

  .resume-card,
  .group\/item {
    transition: none;
  }
}
</style>
