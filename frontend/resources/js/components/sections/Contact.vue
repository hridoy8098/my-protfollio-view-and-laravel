<script setup lang="ts">
import { computed } from 'vue';
import Reveal from '@/components/ui/Reveal.vue';
import SectionEyebrow from '@/components/ui/SectionEyebrow.vue';
import SectionIntro from '@/components/ui/SectionIntro.vue';
import ContactForm from '@/components/sections/ContactForm.vue';
import { useSpotlight } from '@/composables/useSpotlight';
import type { ContactSettings, Profile, SocialLink } from '@/types/site';

const props = defineProps<{
    profile: Profile;
    socials: SocialLink[];
    subtitle: string;
    contactLabels: ContactSettings;
    pageMode?: boolean;
}>();

const { onMove, onLeave, spotStyle } = useSpotlight();

type InfoItem = {
    icon: string;
    label: string;
    value: string;
    href?: string;
};

const INFO_TONES = [
    { icon: 'bg-accent/12 text-accent', hover: 'hover:border-accent/30' },
    { icon: 'bg-emerald-400/12 text-emerald-300', hover: 'hover:border-emerald-400/30' },
    { icon: 'bg-violet-400/12 text-violet-300', hover: 'hover:border-violet-400/30' },
    { icon: 'bg-sky-400/12 text-sky-300', hover: 'hover:border-sky-400/30' },
    { icon: 'bg-amber-400/12 text-amber-300', hover: 'hover:border-amber-400/30' },
    { icon: 'bg-rose-400/12 text-rose-300', hover: 'hover:border-rose-400/30' },
] as const;

function toneFor(index: number) {
    return INFO_TONES[index % INFO_TONES.length]!;
}

function handleFrom(url: string): string {
    return url.replace(/^https?:\/\//, '').replace(/^www\./, '').replace(/\/$/, '');
}

const infoItems = computed<InfoItem[]>(() => {
    const items: InfoItem[] = [
        { icon: 'bi-geo-alt', label: 'Location', value: props.profile.city },
        {
            icon: 'bi-lightning-charge',
            label: 'Availability',
            value: `${props.profile.availability} for freelance projects`,
        },
    ];

    if (props.profile.email) {
        items.push({
            icon: 'bi-envelope',
            label: 'Email',
            value: props.profile.email,
            href: `mailto:${props.profile.email}`,
        });
    }

    props.socials.forEach((s) => {
        items.push({
            icon: s.icon,
            label: s.label,
            value: handleFrom(s.url),
            href: s.url,
        });
    });

    return items;
});

const stats = computed(() => [
    {
        label: 'Channels',
        value: infoItems.value.length,
        dot: 'text-accent',
        bar: 'from-accent/80 via-sky-400/40 to-transparent',
    },
    {
        label: 'Socials',
        value: props.socials.length,
        dot: 'text-emerald-300',
        bar: 'from-emerald-400/80 via-teal-300/40 to-transparent',
    },
]);

function externalLinkAttrs(href: string): Record<string, string> {
    return href.startsWith('mailto:') ? {} : { target: '_blank', rel: 'noopener noreferrer' };
}
</script>

<template>
    <section
        id="contact"
        class="contact-modern relative overflow-hidden"
        :class="pageMode ? 'py-14 lg:py-20' : 'py-16 lg:py-24'"
    >
        <!-- Top hairline glow -->
        <span
            class="pointer-events-none absolute inset-x-0 top-0 mx-auto h-px w-2/3 bg-linear-to-r from-transparent via-accent/45 to-transparent"
            aria-hidden="true"
        />

        <!-- Ambient background -->
        <div class="contact-bg pointer-events-none absolute inset-0" aria-hidden="true" />
        <div
            class="glow-drift pointer-events-none absolute -left-28 top-0 h-[420px] w-[420px] rounded-full bg-accent/16 blur-[130px]"
            aria-hidden="true"
        />
        <div
            class="glow-drift-slow pointer-events-none absolute -right-24 bottom-0 h-[400px] w-[400px] rounded-full bg-emerald-500/10 blur-[130px]"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute left-1/2 top-1/2 h-[360px] w-[360px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-violet-500/10 blur-[130px]"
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
                Contact
            </span>
        </template>

        <div class="relative z-10 mx-auto max-w-[1200px] px-[15px] sm:px-6 lg:px-10">
            <!-- Header -->
            <Reveal>
                <SectionIntro
                    v-if="pageMode"
                    icon="bi-chat-dots"
                    eyebrow="Let's talk"
                    code="07"
                    tagline="Tell me what you're building"
                    :subtitle="subtitle"
                    :stats="stats"
                    tone="border-violet-400/25 bg-violet-400/12 text-violet-300"
                    class="mb-9 lg:mb-11"
                />
                <div v-else class="mb-9 lg:mb-11">
                    <SectionEyebrow icon="bi-chat-dots">Let's talk</SectionEyebrow>

                    <div class="mt-4 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <h2
                                class="contact-heading relative mb-0 font-heading text-[34px] font-extrabold uppercase leading-none tracking-[-0.01em] sm:text-[44px] lg:text-[52px]"
                            >
                                Contact
                            </h2>
                            <p class="mt-4 max-w-[620px] text-[14.5px] leading-relaxed text-white/55 sm:text-[15.5px]">
                                {{ subtitle }}
                            </p>
                        </div>

                        <!-- Availability pill -->
                        <div
                            class="inline-flex w-fit shrink-0 items-center gap-2.5 rounded-full border border-emerald-400/25 bg-emerald-400/10 px-4 py-2 shadow-[0_0_28px_-10px_rgba(16,185,129,0.8)] backdrop-blur-md lg:mb-1"
                        >
                            <span class="relative flex h-2 w-2" aria-hidden="true">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60" />
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400" />
                            </span>
                            <span class="font-nav text-[12px] font-semibold uppercase tracking-[0.14em] text-emerald-200">
                                {{ profile.availability }}
                            </span>
                        </div>
                    </div>
                </div>
            </Reveal>

            <!-- Comms console status strip (page mode only) -->
            <Reveal v-if="pageMode" :delay="40">
                <div
                    class="holo-brackets relative mb-8 grid gap-3 overflow-hidden rounded-[24px] border border-white/[0.08] bg-[#07111e]/50 p-4 text-sky-300/45 backdrop-blur-md sm:grid-cols-3"
                >
                    <span
                        class="pointer-events-none absolute -right-16 -top-20 h-44 w-44 rounded-full bg-accent/15 blur-[70px]"
                        aria-hidden="true"
                    />
                    <div class="relative flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-emerald-400/25 bg-emerald-400/10 text-[16px] text-emerald-300">
                            <i class="bi bi-broadcast-pin" />
                        </span>
                        <span class="min-w-0">
                            <span class="block font-nav text-[9.5px] font-bold uppercase tracking-[0.22em] text-white/40">Channel status</span>
                            <span class="mt-0.5 flex items-center gap-2 font-nav text-[13px] font-semibold text-white/85">
                                <span class="relative flex h-1.5 w-1.5">
                                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60" />
                                    <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-emerald-400" />
                                </span>
                                Online — accepting new work
                            </span>
                        </span>
                    </div>
                    <div class="relative flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-accent/25 bg-accent/10 text-[16px] text-accent">
                            <i class="bi bi-stopwatch" />
                        </span>
                        <span class="min-w-0">
                            <span class="block font-nav text-[9.5px] font-bold uppercase tracking-[0.22em] text-white/40">Response time</span>
                            <span class="mt-0.5 flex items-center gap-2 font-nav text-[13px] font-semibold text-white/85">
                                <span class="signal-bars flex h-3 items-end gap-[2.5px]" aria-hidden="true">
                                    <span class="h-1.5 w-[3px] rounded-full bg-accent" />
                                    <span class="h-2.5 w-[3px] rounded-full bg-accent/80" />
                                    <span class="h-2 w-[3px] rounded-full bg-accent/60" />
                                    <span class="h-3 w-[3px] rounded-full bg-accent" />
                                </span>
                                Usually within 24 hours
                            </span>
                        </span>
                    </div>
                    <div class="relative flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-violet-400/25 bg-violet-400/10 text-[16px] text-violet-300">
                            <i class="bi bi-envelope-at" />
                        </span>
                        <span class="min-w-0">
                            <span class="block font-nav text-[9.5px] font-bold uppercase tracking-[0.22em] text-white/40">Direct relay</span>
                            <span class="mt-0.5 block truncate font-nav text-[13px] font-semibold text-white/85">{{ profile.email }}</span>
                        </span>
                    </div>
                </div>
            </Reveal>

            <!-- Main grid -->
            <div class="grid gap-6 lg:grid-cols-12 lg:gap-7">
                <!-- LEFT: Info cards -->
                <div class="space-y-5 lg:col-span-5">
                    <Reveal>
                        <article
                            class="contact-card group relative overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 p-6 backdrop-blur-xl transition-all duration-500 hover:-translate-y-1.5 hover:border-accent/30 hover:shadow-[0_28px_70px_-22px_rgba(20,157,221,0.5)] sm:p-7"
                            @pointermove="onMove($event, 'contact-info')"
                            @pointerleave="onLeave('contact-info')"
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
                                class="pointer-events-none absolute -right-3 -top-5 select-none font-heading text-[84px] font-extrabold leading-none text-white/[0.03]"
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
                                :style="spotStyle('contact-info')"
                                aria-hidden="true"
                            />

                            <div class="relative flex items-center gap-4">
                                <span
                                    class="flex h-[56px] w-[56px] shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-accent/15 text-[26px] text-accent transition-all duration-500 group-hover:scale-110 group-hover:shadow-[0_0_28px_-6px_rgba(20,157,221,0.9)]"
                                >
                                    <i class="bi bi-chat-dots" />
                                </span>
                                <div>
                                    <h3 class="mb-0 font-heading text-[21px] font-bold text-white sm:text-[23px]">
                                        Contact details
                                    </h3>
                                    <p class="mb-0 mt-1 font-nav text-[12px] font-medium text-white/45">
                                        {{ infoItems.length }} ways to reach me
                                    </p>
                                </div>
                            </div>

                            <div class="relative my-6 h-px w-full bg-white/[0.07]" aria-hidden="true">
                                <span class="absolute left-0 top-1/2 h-[2px] w-20 -translate-y-1/2 rounded-full bg-linear-to-r from-accent to-transparent" />
                            </div>

                            <ul class="relative m-0 grid list-none gap-2.5 p-0">
                                <li
                                    v-for="(item, index) in infoItems"
                                    :key="item.label"
                                    class="group/item flex items-center gap-3.5 rounded-xl border border-white/[0.06] bg-white/[0.03] px-3.5 py-3 transition-all duration-300 hover:-translate-y-0.5 hover:bg-white/[0.06]"
                                    :class="toneFor(index).hover"
                                >
                                    <span
                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-[16px] transition-transform duration-300 group-hover/item:scale-110"
                                        :class="toneFor(index).icon"
                                    >
                                        <i :class="`bi ${item.icon}`" />
                                    </span>
                                    <span class="min-w-0">
                                        <span class="mb-0 block font-nav text-[10.5px] font-medium uppercase tracking-[0.16em] text-white/35">
                                            {{ item.label }}
                                        </span>
                                        <span class="mb-0 mt-0.5 block break-all text-[13px] font-medium text-white/85">
                                            <a
                                                v-if="item.href"
                                                :href="item.href"
                                                v-bind="externalLinkAttrs(item.href)"
                                                class="text-white/85 no-underline transition-colors duration-300 hover:text-accent"
                                            >
                                                {{ item.value }}
                                            </a>
                                            <template v-else>{{ item.value }}</template>
                                        </span>
                                    </span>
                                    <i
                                        v-if="item.href"
                                        class="bi bi-arrow-up-right ml-auto shrink-0 text-[13px] text-white/25 transition-all duration-300 group-hover/item:translate-x-0.5 group-hover/item:text-accent"
                                        aria-hidden="true"
                                    />
                                </li>
                            </ul>
                        </article>
                    </Reveal>

                    <!-- Social cards -->
                    <Reveal :delay="90">
                        <article
                            class="contact-card group relative overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 p-6 backdrop-blur-xl transition-all duration-500 hover:-translate-y-1.5 hover:border-emerald-400/30 hover:shadow-[0_28px_70px_-22px_rgba(16,185,129,0.45)] sm:p-7"
                            @pointermove="onMove($event, 'contact-social')"
                            @pointerleave="onLeave('contact-social')"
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
                                class="pointer-events-none absolute -right-3 -top-5 select-none font-heading text-[84px] font-extrabold leading-none text-white/[0.03]"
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
                                :style="spotStyle('contact-social')"
                                aria-hidden="true"
                            />

                            <div class="relative flex items-center gap-4">
                                <span
                                    class="flex h-[56px] w-[56px] shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-emerald-400/15 text-[26px] text-emerald-300 transition-all duration-500 group-hover:scale-110 group-hover:shadow-[0_0_28px_-6px_rgba(16,185,129,0.85)]"
                                >
                                    <i class="bi bi-share" />
                                </span>
                                <div>
                                    <h3 class="mb-0 font-heading text-[21px] font-bold text-white sm:text-[23px]">
                                        Find me online
                                    </h3>
                                    <p class="mb-0 mt-1 font-nav text-[12px] font-medium text-white/45">
                                        {{ socials.length }} social profiles
                                    </p>
                                </div>
                            </div>

                            <div class="relative my-6 h-px w-full bg-white/[0.07]" aria-hidden="true">
                                <span class="absolute left-0 top-1/2 h-[2px] w-20 -translate-y-1/2 rounded-full bg-linear-to-r from-emerald-400 to-transparent" />
                            </div>

                            <div class="relative flex flex-wrap gap-2.5">
                                <a
                                    v-for="social in socials"
                                    :key="social.id"
                                    :href="social.url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    :title="social.label"
                                    class="group/social flex h-12 w-12 items-center justify-center rounded-2xl border border-white/[0.08] bg-white/[0.04] text-[18px] text-white/65 no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:border-emerald-400/40 hover:bg-emerald-400/10 hover:text-emerald-300 hover:shadow-[0_12px_28px_-12px_rgba(16,185,129,0.8)]"
                                >
                                    <i :class="`bi ${social.icon}`" />
                                    <span class="sr-only">{{ social.label }}</span>
                                </a>
                            </div>
                        </article>
                    </Reveal>
                </div>

                <!-- RIGHT: Form -->
                <div class="lg:col-span-7">
                    <Reveal :delay="60">
                        <article
                            class="contact-card group relative h-full overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#0a1524]/55 p-6 backdrop-blur-xl transition-all duration-500 hover:border-violet-400/30 hover:shadow-[0_28px_70px_-22px_rgba(167,139,250,0.5)] sm:p-8"
                            @pointermove="onMove($event, 'contact-form')"
                            @pointerleave="onLeave('contact-form')"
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
                                class="pointer-events-none absolute -right-3 -top-5 select-none font-heading text-[84px] font-extrabold leading-none text-white/[0.03]"
                                aria-hidden="true"
                            >
                                03
                            </span>
                            <span
                                class="pointer-events-none absolute -right-20 -top-20 h-56 w-56 rounded-full bg-violet-500/20 opacity-0 blur-[80px] transition-opacity duration-500 group-hover:opacity-100"
                                aria-hidden="true"
                            />
                            <span
                                class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 group-hover:opacity-100"
                                :style="spotStyle('contact-form')"
                                aria-hidden="true"
                            />

                            <div class="relative flex items-center gap-4">
                                <span
                                    class="flex h-[56px] w-[56px] shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-violet-400/15 text-[26px] text-violet-300 transition-all duration-500 group-hover:scale-110 group-hover:shadow-[0_0_28px_-6px_rgba(167,139,250,0.85)]"
                                >
                                    <i class="bi bi-send" />
                                </span>
                                <div>
                                    <h3 class="mb-0 font-heading text-[21px] font-bold text-white sm:text-[23px]">
                                        Send a message
                                    </h3>
                                    <p class="mb-0 mt-1 font-nav text-[12px] font-medium text-white/45">
                                        Fill the form and it opens your mail app
                                    </p>
                                </div>
                            </div>

                            <div class="relative my-6 h-px w-full bg-white/[0.07]" aria-hidden="true">
                                <span class="absolute left-0 top-1/2 h-[2px] w-20 -translate-y-1/2 rounded-full bg-linear-to-r from-violet-400 to-transparent" />
                            </div>

                            <div class="relative">
                                <ContactForm
                                    :labels="contactLabels"
                                    :contact-email="profile.email"
                                />
                            </div>
                        </article>
                    </Reveal>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
/* Contact section background */
.contact-modern {
  background:
    radial-gradient(50% 42% at 12% 10%, rgba(20, 157, 221, 0.12) 0%, transparent 60%),
    radial-gradient(48% 42% at 90% 80%, rgba(16, 185, 129, 0.09) 0%, transparent 62%),
    linear-gradient(180deg, #02060d 0%, #040b14 42%, #07121f 78%, #02060d 100%);
}

.contact-bg {
  background-image:
    linear-gradient(to right, rgba(255, 255, 255, 0.022) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(255, 255, 255, 0.022) 1px, transparent 1px);
  background-size: 58px 58px;
  -webkit-mask-image: radial-gradient(ellipse 78% 62% at 50% 42%, #000 26%, transparent 82%);
  mask-image: radial-gradient(ellipse 78% 62% at 50% 42%, #000 26%, transparent 82%);
}

/* Gradient heading */
.contact-heading {
  background: linear-gradient(100deg, #ffffff 20%, #7dd3fc 55%, #ffffff 80%);
  background-size: 220% 100%;
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
  animation: contact-shimmer 7s ease-in-out infinite;
}

@keyframes contact-shimmer {
  0%,
  100% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
}

@media (prefers-reduced-motion: reduce) {
  .contact-heading {
    animation: none;
  }

  .contact-card,
  .group\/item,
  .group\/social {
    transition: none;
  }
}
</style>
