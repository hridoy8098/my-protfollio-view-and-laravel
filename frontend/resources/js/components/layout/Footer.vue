<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import type { FooterSettings, Profile } from '@/types/site';

const props = defineProps<{
    profile: Profile;
    footer: FooterSettings;
}>();

const year = computed(() => new Date().getFullYear());

const quickLinks = [
    { label: 'Home', href: '/' },
    { label: 'About', href: '/about' },
    { label: 'Skills', href: '/skills' },
    { label: 'Work', href: '/featured-projects' },
    { label: 'Services', href: '/services' },
    { label: 'Contact', href: '/contact' },
];
</script>

<template>
    <footer class="desk:ml-[var(--sidebar-width)]">
        <div class="footer-modern relative overflow-hidden border-t border-white/[0.07]">
            <!-- Ambient glow -->
            <div class="footer-bg pointer-events-none absolute inset-0" aria-hidden="true" />
            <div
                class="pointer-events-none absolute left-1/2 top-0 h-[260px] w-[620px] max-w-[90%] -translate-x-1/2 -translate-y-1/2 rounded-full bg-accent/12 blur-[110px]"
                aria-hidden="true"
            />

            <div class="relative z-10 mx-auto max-w-[1200px] px-[15px] py-12 sm:px-6 lg:px-10 lg:py-14">
                <div class="grid gap-10 lg:grid-cols-[1.2fr_0.8fr_0.8fr]">
                    <!-- Brand -->
                    <div>
                        <Link
                            href="/"
                            class="group inline-flex items-center gap-3 no-underline"
                        >
                            <span
                                class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-accent/15 text-[19px] text-accent transition-transform duration-300 group-hover:scale-110"
                            >
                                <i class="bi bi-code-square" />
                            </span>
                            <span class="font-heading text-[19px] font-bold text-white">
                                {{ profile.name }}
                            </span>
                        </Link>

                        <p class="mb-0 mt-5 max-w-[360px] text-[13.5px] leading-relaxed text-white/45">
                            {{ profile.role }} building reliable full-stack products with Laravel, Vue.js
                            and modern AI/ML features.
                        </p>

                        <div class="mt-6 flex flex-wrap gap-2.5">
                            <a
                                :href="`mailto:${profile.email}`"
                                class="group/mail inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.04] px-4 py-2.5 font-nav text-[12.5px] font-medium text-white/75 no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-accent/50 hover:bg-accent/10 hover:text-white"
                            >
                                <i class="bi bi-envelope text-[13px] text-accent" />
                                {{ profile.email }}
                            </a>
                        </div>
                    </div>

                    <!-- Quick links -->
                    <div>
                        <p class="mb-0 font-nav text-[11px] font-semibold uppercase tracking-[0.22em] text-white/35">
                            Navigate
                        </p>
                        <ul class="m-0 mt-5 grid list-none grid-cols-2 gap-x-6 gap-y-2.5 p-0">
                            <li v-for="link in quickLinks" :key="link.href">
                                <Link
                                    :href="link.href"
                                    class="group inline-flex items-center gap-2 text-[13px] text-white/55 no-underline transition-colors duration-300 hover:text-accent"
                                >
                                    <i
                                        class="bi bi-arrow-right text-[11px] text-accent/50 transition-transform duration-300 group-hover:translate-x-0.5"
                                    />
                                    {{ link.label }}
                                </Link>
                            </li>
                        </ul>
                    </div>

                    <!-- Connect -->
                    <div>
                        <p class="mb-0 font-nav text-[11px] font-semibold uppercase tracking-[0.22em] text-white/35">
                            Connect
                        </p>
                        <div class="mt-5 flex flex-wrap gap-2.5">
                            <a
                                :href="profile.github_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                title="GitHub"
                                class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/[0.08] bg-white/[0.04] text-[17px] text-white/60 no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:border-accent/40 hover:bg-accent/10 hover:text-accent"
                            >
                                <i class="bi bi-github" />
                                <span class="sr-only">GitHub</span>
                            </a>
                            <a
                                :href="profile.linkedin_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                title="LinkedIn"
                                class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/[0.08] bg-white/[0.04] text-[17px] text-white/60 no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:border-accent/40 hover:bg-accent/10 hover:text-accent"
                            >
                                <i class="bi bi-linkedin" />
                                <span class="sr-only">LinkedIn</span>
                            </a>
                            <a
                                :href="`mailto:${profile.email}`"
                                title="Email"
                                class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/[0.08] bg-white/[0.04] text-[17px] text-white/60 no-underline backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:border-accent/40 hover:bg-accent/10 hover:text-accent"
                            >
                                <i class="bi bi-envelope" />
                                <span class="sr-only">Email</span>
                            </a>
                        </div>

                        <p class="mb-0 mt-6 flex items-center gap-2 font-nav text-[12px] text-white/40">
                            <span class="relative flex h-2 w-2" aria-hidden="true">
                                <span
                                    class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60"
                                />
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400" />
                            </span>
                            {{ profile.availability }} for freelance
                        </p>
                    </div>
                </div>

                <!-- Bottom bar -->
                <div
                    class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-white/[0.07] pt-6 sm:flex-row"
                >
                    <p class="mb-0 font-nav text-[12.5px] text-white/40">
                        © {{ year }}
                        <strong class="font-semibold text-white/75">{{ profile.name }}</strong>
                        · {{ footer.copyright_text }}
                    </p>

                    <p
                        v-if="footer.show_credit && footer.credit_html"
                        class="mb-0 font-nav text-[12px] text-white/30"
                        v-html="footer.credit_html"
                    />
                </div>
            </div>
        </div>
    </footer>
</template>

<style scoped>
.footer-modern {
  background:
    radial-gradient(60% 60% at 50% 0%, rgba(20, 157, 221, 0.08) 0%, transparent 60%),
    linear-gradient(180deg, #02060d 0%, #040b14 100%);
}

.footer-bg {
  background-image:
    linear-gradient(to right, rgba(255, 255, 255, 0.02) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
  background-size: 58px 58px;
  -webkit-mask-image: radial-gradient(ellipse 70% 90% at 50% 0%, #000 20%, transparent 78%);
  mask-image: radial-gradient(ellipse 70% 90% at 50% 0%, #000 20%, transparent 78%);
}

@media (prefers-reduced-motion: reduce) {
  .group\/mail {
    transition: none;
  }
}
</style>
