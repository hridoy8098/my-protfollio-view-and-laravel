<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { cn } from '@/lib/cn';
import type { NavItem, Profile, SocialLink } from '@/types/site';

const props = defineProps<{
    open: boolean;
    profile: Profile;
    nav: NavItem[];
    socials: SocialLink[];
}>();

const emit = defineEmits<{ close: [] }>();

const page = usePage();
const currentPath = computed(() => page.url.split(/[?#]/)[0] || '/');
const year = new Date().getFullYear();

/* Every sidebar entry is its own page. */
function navHref(id: string): string {
    if (id === 'hero') return '/';
    if (id === 'portfolio') return '/featured-projects';
    if (id === 'blog') return '/blog';
    return `/${id}`;
}

function isActive(id: string): boolean {
    const path = currentPath.value;
    if (id === 'hero') return path === '/';
    if (id === 'portfolio') return path === '/featured-projects' || path.startsWith('/projects/');
    if (id === 'blog') return path === '/blog' || path.startsWith('/blog/');
    if (id === 'services') return path === '/services' || path === '/service-details';
    return path === `/${id}`;
}
</script>

<template>
    <!-- Backdrop (mobile) -->
    <div
        :class="
            cn(
                'fixed inset-0 z-[996] bg-black/60 backdrop-blur-sm transition-opacity duration-300 desk:hidden',
                open ? 'opacity-100' : 'pointer-events-none opacity-0'
            )
        "
        @click="emit('close')"
    />

    <header
        :class="
            cn(
                'sidebar-panel fixed bottom-0 left-0 top-0 z-[997] flex w-[80vw] max-w-[var(--sidebar-width)] flex-col overflow-hidden border-r border-white/[0.06] text-white transition-transform duration-300 ease-out desk:translate-x-0',
                open ? 'translate-x-0' : '-translate-x-full'
            )
        "
    >
        <!-- Ambient glow orbs -->
        <div
            class="pointer-events-none absolute -right-16 -top-24 h-64 w-64 rounded-full bg-accent/25 blur-[80px]"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute -bottom-24 -left-16 h-56 w-56 rounded-full bg-accent/10 blur-[90px]"
            aria-hidden="true"
        />

        <div
            class="sidebar-scroll relative flex min-h-0 flex-1 flex-col overflow-y-auto px-3 pb-3.5 pt-4"
        >
            <!-- Profile -->
            <div class="flex flex-col items-center text-center">
                <Link
                    href="/"
                    class="group relative block shrink-0"
                    :aria-label="profile.name"
                    @click="emit('close')"
                >
                    <span
                        class="block rounded-full bg-linear-to-tr from-accent via-sky-400 to-cyan-200 p-[2px] shadow-[0_0_20px_rgba(20,157,221,0.35)] transition-transform duration-300 group-hover:scale-[1.04]"
                    >
                        <img
                            :src="profile.photo_url"
                            :alt="profile.name"
                            width="60"
                            height="60"
                            class="block h-[60px] w-[60px] rounded-full border-2 border-[#081321] object-cover"
                        />
                    </span>
                    <span
                        class="absolute bottom-0 right-0 flex h-3.5 w-3.5 items-center justify-center rounded-full border-2 border-[#081321] bg-emerald-400"
                        title="Available"
                    >
                        <span
                            class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60"
                        />
                    </span>
                </Link>

                <Link
                    href="/"
                    class="mt-2.5 block font-heading text-[17px] font-bold leading-snug tracking-[-0.01em] text-white no-underline transition-colors hover:text-white"
                    @click="emit('close')"
                >
                    {{ profile.name }}
                </Link>
                <p
                    class="mt-1 max-w-[196px] font-nav text-[10.5px] font-medium uppercase leading-[1.5] tracking-[0.05em] text-white/45"
                >
                    {{ profile.role }}
                </p>

                <span
                    class="mt-2.5 inline-flex items-center gap-1 rounded-full border border-emerald-400/20 bg-emerald-400/10 px-2.5 py-1 font-nav text-[10.5px] font-medium leading-none text-emerald-300"
                >
                    <span class="h-1 w-1 rounded-full bg-emerald-400" />
                    {{ profile.availability }} for freelance
                </span>
            </div>

            <!-- Socials -->
            <div class="mt-3 flex justify-center gap-2">
                <a
                    v-for="s in socials"
                    :key="s.id"
                    :href="s.url"
                    target="_blank"
                    rel="noopener noreferrer"
                    :aria-label="s.label"
                    :title="s.label"
                    class="flex h-8 w-8 items-center justify-center rounded-[10px] border border-white/[0.08] bg-white/[0.04] text-[14.5px] text-white/70 transition-all duration-300 hover:-translate-y-0.5 hover:border-accent/50 hover:bg-accent hover:text-white hover:shadow-[0_8px_20px_-6px_rgba(20,157,221,0.6)]"
                >
                    <i :class="`bi ${s.icon}`" />
                </a>
            </div>

            <!-- Divider -->
            <div
                class="my-3 h-px shrink-0 bg-linear-to-r from-transparent via-white/10 to-transparent"
            />

            <p
                class="mb-1.5 px-2 font-nav text-[10px] font-semibold uppercase tracking-[0.16em] text-white/30"
            >
                Menu
            </p>

            <!-- Navigation -->
            <nav class="flex-1">
                <ul class="m-0 flex list-none flex-col gap-0.5 p-0">
                    <li v-for="item in nav" :key="item.section_id">
                        <Link
                            :href="navHref(item.section_id)"
                            :aria-current="isActive(item.section_id) ? 'page' : undefined"
                            :class="
                                cn(
                                    'group relative flex items-center gap-2.5 rounded-[10px] px-2 py-[6px] font-nav text-[14px] font-medium no-underline transition-all duration-300',
                                    isActive(item.section_id)
                                        ? 'bg-linear-to-r from-accent/25 via-accent/10 to-transparent text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.06)]'
                                        : 'text-white/60 hover:translate-x-0.5 hover:bg-white/[0.05] hover:text-white'
                                )
                            "
                            @click="emit('close')"
                        >
                            <span
                                :class="
                                    cn(
                                        'absolute left-0 top-1/2 h-5 w-[3px] -translate-y-1/2 rounded-r-full bg-accent shadow-[0_0_12px_rgba(20,157,221,0.9)] transition-opacity duration-300',
                                        isActive(item.section_id) ? 'opacity-100' : 'opacity-0'
                                    )
                                "
                            />
                            <span
                                :class="
                                    cn(
                                        'flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-[15px] transition-all duration-300',
                                        isActive(item.section_id)
                                            ? 'bg-accent text-white shadow-[0_6px_16px_-4px_rgba(20,157,221,0.7)]'
                                            : 'bg-white/[0.05] text-white/60 group-hover:bg-accent/15 group-hover:text-accent'
                                    )
                                "
                            >
                                <i :class="`bi ${item.icon}`" />
                            </span>
                            <span class="whitespace-nowrap">{{ item.label }}</span>
                            <span
                                :class="
                                    cn(
                                        'ml-auto h-1.5 w-1.5 shrink-0 rounded-full bg-accent shadow-[0_0_8px_rgba(20,157,221,0.9)] transition-opacity duration-300',
                                        isActive(item.section_id) ? 'opacity-100' : 'opacity-0'
                                    )
                                "
                            />
                        </Link>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- Pinned CTA -->
        <div
            class="relative shrink-0 border-t border-white/[0.06] bg-black/25 px-3 pb-3.5 pt-3 backdrop-blur"
        >
            <Link
                href="/contact"
                class="group flex w-full items-center justify-center gap-2 rounded-[10px] bg-linear-to-r from-accent to-sky-400 px-3 py-2.5 font-nav text-[13.5px] font-semibold text-white no-underline shadow-[0_10px_25px_-8px_rgba(20,157,221,0.8)] transition-all duration-300 hover:-translate-y-0.5 hover:text-white hover:shadow-[0_14px_30px_-8px_rgba(20,157,221,0.95)]"
                @click="emit('close')"
            >
                <i class="bi bi-send" />
                Let's Talk
                <i
                    class="bi bi-arrow-up-right text-[12px] transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5"
                />
            </Link>
            <p class="mb-0 mt-2.5 text-center text-[10px] text-white/30">
                © {{ year }} {{ profile.name }}
            </p>
        </div>
    </header>
</template>
