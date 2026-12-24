<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import type { AdminPageProps, AdminUser } from '@/types/admin';
import { adminGhostButtonClass, adminInputClass, adminPrimaryButtonClass } from '@/lib/admin';

const props = withDefaults(
    defineProps<{
        title?: string;
    }>(),
    {
        title: 'Dashboard',
    },
);

interface NavItem {
    label: string;
    href: string;
    icon: string;
    match: string;
    badge?: 'unread';
}

interface NavGroup {
    label: string;
    items: NavItem[];
}

const page = usePage<AdminPageProps>();
const user = computed<AdminUser | null>(() => page.props.auth.user);
const unreadCount = computed(() => page.props.adminBadges?.unreadMessages ?? 0);

const sidebarOpen = ref(false);
const profileOpen = ref(false);
const profileModalOpen = ref(false);
const profileMenu = ref<HTMLElement | null>(null);
const avatarPreview = ref('');

interface ToastState {
    id: number;
    type: 'success' | 'error';
    message: string;
}

const toast = ref<ToastState | null>(null);
let toastTimer: ReturnType<typeof setTimeout> | undefined;

const navGroups: NavGroup[] = [
    {
        label: 'Overview',
        items: [
            { label: 'Command Center', href: '/admin/dashboard', icon: 'bi-grid-1x2-fill', match: '/admin/dashboard' },
        ],
    },
    {
        label: 'Portfolio',
        items: [
            { label: 'Hero & Profile', href: '/admin/hero-profile', icon: 'bi-person-badge-fill', match: '/admin/hero-profile' },
            { label: 'About Story', href: '/admin/about', icon: 'bi-file-person-fill', match: '/admin/about' },
            { label: 'Skills Matrix', href: '/admin/skills', icon: 'bi-lightning-charge-fill', match: '/admin/skills' },
            { label: 'Resume', href: '/admin/resume', icon: 'bi-file-earmark-text-fill', match: '/admin/resume' },
            { label: 'Projects', href: '/admin/projects', icon: 'bi-kanban-fill', match: '/admin/projects' },
            { label: 'Services', href: '/admin/services', icon: 'bi-briefcase-fill', match: '/admin/services' },
        ],
    },
    {
        label: 'Journal',
        items: [
            { label: 'Blog Posts', href: '/admin/blog', icon: 'bi-journal-richtext', match: '/admin/blog' },
            { label: 'Comments', href: '/admin/blog-comments', icon: 'bi-chat-square-quote-fill', match: '/admin/blog-comments' },
        ],
    },
    {
        label: 'System',
        items: [
            { label: 'Inbox', href: '/admin/messages', icon: 'bi-inbox-fill', match: '/admin/messages', badge: 'unread' },
            { label: 'Navigation & Socials', href: '/admin/navigation', icon: 'bi-compass-fill', match: '/admin/navigation' },
            { label: 'Appearance & Settings', href: '/admin/settings', icon: 'bi-sliders2', match: '/admin/settings' },
            { label: 'Admin Profile', href: '/admin/profile', icon: 'bi-person-gear', match: '/admin/profile' },
        ],
    },
];

const profileForm = useForm({
    name: '',
    email: '',
    job_title: '',
    phone: '',
    avatar: null as File | null,
    current_password: '',
    password: '',
    password_confirmation: '',
});

const initials = computed(() => {
    const name = user.value?.name?.trim() ?? 'Admin';

    return name
        .split(/\s+/)
        .slice(0, 2)
        .map((part) => part.charAt(0).toUpperCase())
        .join('');
});

function isActive(match: string): boolean {
    const path = page.url.split(/[?#]/)[0] ?? '';
    return path === match || path.startsWith(`${match}/`);
}

function pushToast(type: 'success' | 'error', message: string): void {
    toast.value = { id: Date.now(), type, message };
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        toast.value = null;
    }, 4200);
}

function closeMenus(): void {
    sidebarOpen.value = false;
    profileOpen.value = false;
}

function handleOutsideClick(event: MouseEvent): void {
    if (profileMenu.value && !profileMenu.value.contains(event.target as Node)) {
        profileOpen.value = false;
    }
}

function openProfileEditor(): void {
    profileOpen.value = false;

    profileForm.defaults({
        name: user.value?.name ?? '',
        email: user.value?.email ?? '',
        job_title: user.value?.job_title ?? '',
        phone: user.value?.phone ?? '',
        avatar: null,
        current_password: '',
        password: '',
        password_confirmation: '',
    });

    profileForm.reset();
    profileForm.clearErrors();
    avatarPreview.value = user.value?.avatar_url ?? '';
    profileModalOpen.value = true;
}

function selectProfileAvatar(event: Event): void {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;

    profileForm.avatar = file;

    if (file) {
        avatarPreview.value = URL.createObjectURL(file);
    }
}

function saveProfile(): void {
    profileForm.post('/admin/profile', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            profileModalOpen.value = false;
            avatarPreview.value = user.value?.avatar_url ?? '';
            profileForm.defaults({
                name: profileForm.name,
                email: profileForm.email,
                job_title: profileForm.job_title,
                phone: profileForm.phone,
                avatar: null,
                current_password: '',
                password: '',
                password_confirmation: '',
            });
            profileForm.reset();
        },
    });
}

function logout(): void {
    profileOpen.value = false;
    router.post('/admin/logout');
}

watch(
    () => [page.props.flashMessages?.success, page.props.flashMessages?.error] as const,
    ([success, error]) => {
        if (error) {
            pushToast('error', error);
        } else if (success) {
            pushToast('success', success);
        }
    },
    { immediate: true },
);

watch(
    () => page.url,
    () => {
        sidebarOpen.value = false;
        profileOpen.value = false;
    },
);

onMounted(() => document.addEventListener('click', handleOutsideClick));
onBeforeUnmount(() => {
    document.removeEventListener('click', handleOutsideClick);
    if (toastTimer) clearTimeout(toastTimer);
});
</script>

<template>
    <Head :title="`${props.title} · Command Deck`" />

    <div class="admin-shell relative min-h-screen overflow-x-clip bg-[#040911] font-sans text-slate-200">
        <!-- Ambient command deck backdrop -->
        <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden" aria-hidden="true">
            <div class="absolute inset-0 bg-[radial-gradient(60%_45%_at_82%_-5%,rgba(34,211,238,0.12),transparent_65%),radial-gradient(45%_40%_at_8%_100%,rgba(124,58,237,0.12),transparent_70%)]" />
            <div class="absolute inset-0 opacity-[0.035] [background-image:linear-gradient(rgba(255,255,255,0.5)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.5)_1px,transparent_1px)] [background-size:56px_56px]" />
        </div>

        <!-- Mobile overlay -->
        <button
            v-if="sidebarOpen"
            type="button"
            class="fixed inset-0 z-40 cursor-pointer bg-[#02060d]/70 backdrop-blur-sm lg:hidden"
            aria-label="Close sidebar"
            @click="sidebarOpen = false"
        />

        <!-- Sidebar -->
        <aside
            class="fixed inset-y-0 left-0 z-50 flex w-[284px] -translate-x-full flex-col overflow-hidden border-r border-white/[0.06] bg-[#050c17]/95 text-white shadow-[24px_0_80px_-40px_rgba(0,0,0,0.9)] backdrop-blur-2xl transition-transform duration-300 ease-out lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : ''"
            aria-label="Admin navigation"
        >
            <div class="pointer-events-none absolute -left-24 -top-20 h-64 w-64 rounded-full bg-cyan-400/15 blur-[90px]" aria-hidden="true" />
            <div class="pointer-events-none absolute -bottom-28 -right-16 h-64 w-64 rounded-full bg-violet-600/15 blur-[90px]" aria-hidden="true" />
            <span
                class="pointer-events-none absolute inset-y-0 right-0 w-px bg-linear-to-b from-transparent via-cyan-400/40 to-transparent"
                aria-hidden="true"
            />

            <!-- Brand -->
            <div class="relative flex h-[78px] shrink-0 items-center justify-between border-b border-white/[0.06] px-5">
                <Link href="/admin/dashboard" class="flex items-center gap-3 no-underline" @click="closeMenus">
                    <span class="relative flex h-11 w-11 items-center justify-center rounded-2xl bg-linear-to-br from-cyan-400 to-blue-600 text-[19px] text-white shadow-[0_0_28px_-4px_rgba(34,211,238,0.75)]">
                        <i class="bi bi-command" aria-hidden="true" />
                        <span class="absolute -right-0.5 -top-0.5 h-2.5 w-2.5 rounded-full border-2 border-[#050c17] bg-emerald-400" aria-hidden="true" />
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate font-heading text-[15px] font-bold tracking-wide text-white">
                            {{ user?.name?.split(' ')[0] ?? 'Hridoy' }} <span class="text-cyan-300">OS</span>
                        </span>
                        <span class="block font-nav text-[9.5px] font-bold uppercase tracking-[0.24em] text-white/35">
                            Command Deck
                        </span>
                    </span>
                </Link>

                <button
                    type="button"
                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-white/[0.08] text-white/60 transition hover:bg-white/10 hover:text-white lg:hidden"
                    aria-label="Close sidebar"
                    @click="sidebarOpen = false"
                >
                    <i class="bi bi-x-lg" aria-hidden="true" />
                </button>
            </div>

            <!-- Nav groups -->
            <nav class="sidebar-scroll relative min-h-0 flex-1 overflow-y-auto px-3.5 py-5">
                <div v-for="group in navGroups" :key="group.label" class="mb-5 last:mb-0">
                    <p class="mb-2 px-3 font-nav text-[9.5px] font-bold uppercase tracking-[0.24em] text-white/25">
                        {{ group.label }}
                    </p>
                    <div class="space-y-1">
                        <Link
                            v-for="item in group.items"
                            :key="item.href"
                            :href="item.href"
                            class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-semibold no-underline transition-all duration-300"
                            :class="
                                isActive(item.match)
                                    ? 'bg-linear-to-r from-cyan-400/20 via-cyan-400/[0.06] to-transparent text-white shadow-[inset_0_0_0_1px_rgba(34,211,238,0.16)]'
                                    : 'text-white/50 hover:bg-white/[0.04] hover:text-white'
                            "
                            @click="closeMenus"
                        >
                            <span
                                v-if="isActive(item.match)"
                                class="absolute left-0 top-1/2 h-6 w-[3px] -translate-y-1/2 rounded-full bg-cyan-300 shadow-[0_0_12px_rgba(34,211,238,0.95)]"
                                aria-hidden="true"
                            />
                            <span
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-[14px] transition-all duration-300"
                                :class="
                                    isActive(item.match)
                                        ? 'bg-linear-to-br from-cyan-400 to-blue-500 text-white shadow-[0_0_18px_-4px_rgba(34,211,238,0.85)]'
                                        : 'bg-white/[0.04] text-white/40 group-hover:bg-cyan-400/10 group-hover:text-cyan-300'
                                "
                            >
                                <i class="bi" :class="item.icon" aria-hidden="true" />
                            </span>
                            <span class="min-w-0 flex-1 truncate">{{ item.label }}</span>
                            <span
                                v-if="item.badge === 'unread' && unreadCount > 0"
                                class="inline-flex min-w-[22px] items-center justify-center rounded-full border border-amber-300/30 bg-amber-400/15 px-1.5 py-0.5 text-[10px] font-bold text-amber-200"
                            >
                                {{ unreadCount > 99 ? '99+' : unreadCount }}
                            </span>
                            <i
                                v-if="isActive(item.match)"
                                class="bi bi-chevron-right text-[10px] text-cyan-300"
                                aria-hidden="true"
                            />
                        </Link>
                    </div>
                </div>
            </nav>

            <!-- Sidebar footer -->
            <div class="relative shrink-0 border-t border-white/[0.06] p-3.5">
                <Link
                    href="/"
                    class="group flex items-center gap-3 rounded-2xl border border-white/[0.07] bg-white/[0.03] p-3 no-underline transition-all duration-300 hover:border-cyan-400/30 hover:bg-cyan-400/[0.06]"
                >
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-emerald-400/25 bg-emerald-400/10 text-emerald-300">
                        <i class="bi bi-broadcast-pin" aria-hidden="true" />
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-[12px] font-bold text-white/85">Live Portfolio</span>
                        <span class="mt-0.5 flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-emerald-300/80">
                            <span class="relative flex h-1.5 w-1.5">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-70" />
                                <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-emerald-400" />
                            </span>
                            Online · view site
                        </span>
                    </span>
                    <i class="bi bi-arrow-up-right text-[12px] text-white/25 transition group-hover:text-cyan-300" aria-hidden="true" />
                </Link>
            </div>
        </aside>

        <!-- Main shell -->
        <div class="relative z-10 flex min-h-screen flex-col lg:pl-[284px]">
            <!-- Topbar -->
            <header
                class="sticky top-0 z-30 flex h-[78px] items-center justify-between gap-3 border-b border-white/[0.06] bg-[#040911]/80 px-4 backdrop-blur-2xl sm:px-6 lg:px-8"
            >
                <div class="flex min-w-0 items-center gap-3">
                    <button
                        type="button"
                        class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-white/[0.09] bg-white/[0.04] text-white/65 transition hover:border-cyan-400/40 hover:text-cyan-300 lg:hidden"
                        aria-label="Open sidebar"
                        @click="sidebarOpen = true"
                    >
                        <i class="bi bi-list text-xl" aria-hidden="true" />
                    </button>

                    <div class="min-w-0">
                        <p class="mb-0.5 hidden items-center gap-2 font-nav text-[9.5px] font-bold uppercase tracking-[0.22em] text-white/30 sm:flex">
                            <span>Command Deck</span>
                            <i class="bi bi-chevron-right text-[8px]" aria-hidden="true" />
                            <span class="text-cyan-300/70">{{ props.title }}</span>
                        </p>
                        <h1 class="m-0 truncate font-heading text-lg font-bold tracking-tight text-white sm:text-[22px]">
                            {{ props.title }}
                        </h1>
                    </div>
                </div>

                <!-- Topbar actions -->
                <div class="flex shrink-0 items-center gap-2 sm:gap-2.5">
                    <Link
                        href="/"
                        class="group hidden h-10 items-center gap-2 rounded-xl border border-white/[0.09] bg-white/[0.04] px-3.5 text-[11px] font-bold uppercase tracking-[0.12em] text-white/60 no-underline transition-all duration-300 hover:border-cyan-400/40 hover:bg-cyan-400/10 hover:text-cyan-200 sm:inline-flex"
                    >
                        <i class="bi bi-globe2 text-[14px]" aria-hidden="true" />
                        <span class="hidden md:inline">Visit Site</span>
                    </Link>

                    <Link
                        href="/admin/messages"
                        class="relative flex h-10 w-10 items-center justify-center rounded-xl border border-white/[0.09] bg-white/[0.04] text-[15px] text-white/60 no-underline transition-all duration-300 hover:border-amber-300/40 hover:bg-amber-400/10 hover:text-amber-200"
                        aria-label="Open inbox"
                    >
                        <i class="bi bi-bell" aria-hidden="true" />
                        <span
                            v-if="unreadCount > 0"
                            class="absolute -right-1 -top-1 inline-flex min-w-[18px] items-center justify-center rounded-full border border-[#040911] bg-linear-to-r from-amber-400 to-orange-500 px-1 text-[9.5px] font-bold text-[#1b1202] shadow-[0_0_14px_-2px_rgba(251,191,36,0.9)]"
                        >
                            {{ unreadCount > 99 ? '99+' : unreadCount }}
                        </span>
                    </Link>

                    <!-- Admin profile dropdown (top-right) -->
                    <div ref="profileMenu" class="relative">
                        <button
                            type="button"
                            class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-white/[0.08] bg-white/[0.035] p-1.5 pr-2 transition-all duration-300 hover:border-cyan-400/30 hover:bg-white/[0.06] sm:gap-3 sm:pr-3"
                            :aria-expanded="profileOpen"
                            aria-haspopup="menu"
                            @click.stop="profileOpen = !profileOpen"
                        >
                            <span class="flex h-8 w-8 items-center justify-center overflow-hidden rounded-lg bg-linear-to-br from-cyan-400 to-blue-600 text-[11px] font-bold text-white shadow-[0_0_18px_-4px_rgba(34,211,238,0.8)]">
                                <img
                                    v-if="user?.avatar_url"
                                    :src="user.avatar_url"
                                    :alt="user.name"
                                    class="h-full w-full object-cover"
                                />
                                <span v-else>{{ initials }}</span>
                            </span>

                            <span class="hidden min-w-0 text-left md:block">
                                <span class="block max-w-[150px] truncate text-[12.5px] font-bold text-white/90">{{ user?.name }}</span>
                                <span class="block font-nav text-[9.5px] font-semibold uppercase tracking-[0.16em] text-cyan-300/60">
                                    Administrator
                                </span>
                            </span>

                            <i
                                class="bi bi-chevron-down hidden text-[10px] text-white/35 transition-transform duration-300 sm:block"
                                :class="profileOpen ? 'rotate-180' : ''"
                                aria-hidden="true"
                            />
                        </button>

                        <Transition
                            enter-active-class="transition duration-150 ease-out"
                            enter-from-class="translate-y-1 opacity-0"
                            enter-to-class="translate-y-0 opacity-100"
                            leave-active-class="transition duration-100 ease-in"
                            leave-from-class="translate-y-0 opacity-100"
                            leave-to-class="translate-y-1 opacity-0"
                        >
                            <div
                                v-if="profileOpen"
                                class="absolute right-0 mt-2.5 w-72 overflow-hidden rounded-2xl border border-white/[0.1] bg-[#071120]/95 shadow-[0_30px_80px_-20px_rgba(0,0,0,0.9),0_0_40px_-20px_rgba(34,211,238,0.5)] backdrop-blur-2xl"
                                role="menu"
                            >
                                <div class="border-b border-white/[0.07] bg-white/[0.025] p-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-linear-to-br from-cyan-400 to-blue-600 text-sm font-bold text-white">
                                            <img v-if="user?.avatar_url" :src="user.avatar_url" :alt="user.name" class="h-full w-full object-cover" />
                                            <span v-else>{{ initials }}</span>
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block truncate text-sm font-bold text-white">{{ user?.name }}</span>
                                            <span class="block truncate text-xs text-white/45">{{ user?.email }}</span>
                                        </span>
                                    </div>
                                    <span class="mt-3 inline-flex items-center gap-1.5 rounded-full border border-emerald-400/25 bg-emerald-400/10 px-2.5 py-1 text-[9.5px] font-bold uppercase tracking-[0.16em] text-emerald-300">
                                        <i class="bi bi-shield-check" aria-hidden="true" /> Secure session
                                    </span>
                                </div>

                                <div class="p-2">
                                    <button
                                        type="button"
                                        class="flex w-full cursor-pointer items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-semibold text-white/65 transition hover:bg-cyan-400/10 hover:text-cyan-200"
                                        role="menuitem"
                                        @click="openProfileEditor"
                                    >
                                        <i class="bi bi-pencil-square" aria-hidden="true" /> Edit Admin Profile
                                    </button>
                                    <Link
                                        href="/admin/profile"
                                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-semibold text-white/65 no-underline transition hover:bg-cyan-400/10 hover:text-cyan-200"
                                        role="menuitem"
                                        @click="profileOpen = false"
                                    >
                                        <i class="bi bi-person-gear" aria-hidden="true" /> Profile Settings
                                    </Link>
                                    <Link
                                        href="/"
                                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-semibold text-white/65 no-underline transition hover:bg-cyan-400/10 hover:text-cyan-200"
                                        role="menuitem"
                                        @click="profileOpen = false"
                                    >
                                        <i class="bi bi-globe2" aria-hidden="true" /> View Live Portfolio
                                    </Link>
                                    <button
                                        type="button"
                                        class="mt-1 flex w-full cursor-pointer items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-semibold text-rose-300 transition hover:bg-rose-500/10 hover:text-rose-200"
                                        role="menuitem"
                                        @click="logout"
                                    >
                                        <i class="bi bi-box-arrow-right" aria-hidden="true" /> Log Out
                                    </button>
                                </div>
                            </div>
                        </Transition>
                    </div>
                </div>
            </header>

            <!-- Page content -->
            <main class="relative flex-1 p-4 sm:p-6 lg:p-8">
                <slot />
            </main>

            <footer class="relative flex flex-wrap items-center justify-between gap-2 px-4 pb-6 text-[10.5px] font-medium text-white/25 sm:px-6 lg:px-8">
                <span class="inline-flex items-center gap-2">
                    <i class="bi bi-shield-lock text-cyan-400/60" aria-hidden="true" />
                    Protected administrator workspace
                </span>
                <span class="font-nav uppercase tracking-[0.18em]">{{ props.title }} · Hridoy OS</span>
            </footer>
        </div>
    </div>

    <!-- Flash toast -->
    <Teleport to="body">
        <Transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="translate-y-3 opacity-0"
            enter-to-class="translate-y-0 opacity-100"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="translate-y-0 opacity-100"
            leave-to-class="translate-y-3 opacity-0"
        >
            <div
                v-if="toast"
                :key="toast.id"
                class="admin-shell fixed bottom-5 right-5 z-[220] w-[min(92vw,380px)]"
                role="status"
                aria-live="polite"
            >
                <div
                    class="flex items-start gap-3 rounded-2xl border p-4 shadow-2xl backdrop-blur-2xl"
                    :class="
                        toast.type === 'success'
                            ? 'border-emerald-400/25 bg-[#061a16]/95 text-emerald-100 shadow-[0_24px_60px_-20px_rgba(16,185,129,0.55)]'
                            : 'border-rose-400/25 bg-[#1c0a11]/95 text-rose-100 shadow-[0_24px_60px_-20px_rgba(244,63,94,0.55)]'
                    "
                >
                    <span
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border text-[15px]"
                        :class="
                            toast.type === 'success'
                                ? 'border-emerald-400/30 bg-emerald-400/10 text-emerald-300'
                                : 'border-rose-400/30 bg-rose-400/10 text-rose-300'
                        "
                    >
                        <i class="bi" :class="toast.type === 'success' ? 'bi-check2-circle' : 'bi-exclamation-triangle'" aria-hidden="true" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="mb-0 font-nav text-[10px] font-bold uppercase tracking-[0.18em]" :class="toast.type === 'success' ? 'text-emerald-300/80' : 'text-rose-300/80'">
                            {{ toast.type === 'success' ? 'Synced' : 'Action needed' }}
                        </p>
                        <p class="mb-0 mt-1 text-[12.5px] leading-relaxed text-white/80">{{ toast.message }}</p>
                    </div>
                    <button
                        type="button"
                        class="flex h-7 w-7 shrink-0 cursor-pointer items-center justify-center rounded-lg text-white/40 transition hover:bg-white/10 hover:text-white"
                        aria-label="Dismiss notification"
                        @click="toast = null"
                    >
                        <i class="bi bi-x-lg text-[11px]" aria-hidden="true" />
                    </button>
                </div>
            </div>
        </Transition>
    </Teleport>

    <!-- Edit admin profile modal -->
    <Teleport to="body">
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="profileModalOpen"
                class="admin-shell fixed inset-0 z-[160] flex items-center justify-center overflow-y-auto bg-[#02060d]/75 p-4 backdrop-blur-sm"
                role="dialog"
                aria-modal="true"
                aria-label="Edit admin profile"
                @click.self="profileModalOpen = false"
                @keydown.esc.window="profileModalOpen = false"
            >
                <div
                    class="relative my-6 w-full max-w-2xl overflow-hidden rounded-3xl border border-white/[0.1] bg-[#071120] shadow-[0_40px_120px_-30px_rgba(0,0,0,0.95),0_0_80px_-40px_rgba(34,211,238,0.5)]"
                >
                    <span class="pointer-events-none absolute inset-x-0 top-0 h-px bg-linear-to-r from-cyan-400 via-violet-400/70 to-transparent" aria-hidden="true" />
                    <span class="pointer-events-none absolute -right-24 -top-24 h-64 w-64 rounded-full bg-cyan-400/10 blur-[80px]" aria-hidden="true" />

                    <div class="relative flex items-center justify-between gap-4 border-b border-white/[0.07] px-5 py-4 sm:px-6">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-cyan-400/25 bg-cyan-400/10 text-cyan-300 shadow-[0_0_24px_-8px_rgba(34,211,238,0.8)]">
                                <i class="bi bi-person-gear" aria-hidden="true" />
                            </span>
                            <div>
                                <h2 class="m-0 font-heading text-base font-bold text-white">Edit Admin Profile</h2>
                                <p class="mb-0 mt-0.5 text-xs text-white/40">Update your administrator account</p>
                            </div>
                        </div>
                        <button
                            type="button"
                            class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-xl border border-white/[0.08] bg-white/[0.03] text-white/50 transition hover:border-white/20 hover:bg-white/[0.08] hover:text-white"
                            aria-label="Close profile editor"
                            @click="profileModalOpen = false"
                        >
                            <i class="bi bi-x-lg" aria-hidden="true" />
                        </button>
                    </div>

                    <form @submit.prevent="saveProfile">
                        <div class="relative max-h-[calc(90vh-9.5rem)] space-y-6 overflow-y-auto p-5 sm:p-6">
                            <!-- Photo -->
                            <div class="flex flex-col items-start gap-4 rounded-2xl border border-white/[0.07] bg-white/[0.025] p-4 sm:flex-row sm:items-center">
                                <img
                                    :src="avatarPreview || user?.avatar_url"
                                    :alt="profileForm.name"
                                    class="h-20 w-20 rounded-2xl bg-white/5 object-cover ring-4 ring-cyan-400/15"
                                />
                                <div class="min-w-0 flex-1">
                                    <label
                                        for="topbar-avatar"
                                        class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-cyan-400/25 bg-cyan-400/10 px-4 py-2.5 text-xs font-bold text-cyan-200 transition hover:bg-cyan-400/20"
                                    >
                                        <i class="bi bi-camera" aria-hidden="true" /> Update Photo
                                    </label>
                                    <input
                                        id="topbar-avatar"
                                        type="file"
                                        name="avatar"
                                        accept="image/jpeg,image/png,image/webp"
                                        class="sr-only"
                                        @change="selectProfileAvatar"
                                    />
                                    <p class="mb-0 mt-2 text-[11px] text-white/35">
                                        {{ profileForm.avatar?.name || 'JPG, PNG or WebP — maximum 2 MB' }}
                                    </p>
                                    <p v-if="profileForm.errors.avatar" class="mb-0 mt-1 text-xs font-medium text-rose-300">
                                        {{ profileForm.errors.avatar }}
                                    </p>
                                </div>
                            </div>

                            <!-- Account information -->
                            <div>
                                <p class="mb-4 font-nav text-[10px] font-bold uppercase tracking-[0.2em] text-white/30">
                                    Account information
                                </p>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="topbar-name" class="mb-2 block font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45">Name</label>
                                        <input
                                            id="topbar-name"
                                            v-model="profileForm.name"
                                            type="text"
                                            name="name"
                                            autocomplete="name"
                                            required
                                            :class="[adminInputClass, profileForm.errors.name ? '!border-rose-400/60' : '']"
                                        />
                                        <p v-if="profileForm.errors.name" class="mb-0 mt-1.5 text-xs font-medium text-rose-300">{{ profileForm.errors.name }}</p>
                                    </div>

                                    <div>
                                        <label for="topbar-email" class="mb-2 block font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45">Email</label>
                                        <input
                                            id="topbar-email"
                                            v-model="profileForm.email"
                                            type="email"
                                            name="email"
                                            autocomplete="email"
                                            required
                                            :class="[adminInputClass, profileForm.errors.email ? '!border-rose-400/60' : '']"
                                        />
                                        <p v-if="profileForm.errors.email" class="mb-0 mt-1.5 text-xs font-medium text-rose-300">{{ profileForm.errors.email }}</p>
                                    </div>

                                    <div>
                                        <label for="topbar-job-title" class="mb-2 block font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45">Job title</label>
                                        <input
                                            id="topbar-job-title"
                                            v-model="profileForm.job_title"
                                            type="text"
                                            name="job_title"
                                            placeholder="Full-Stack Developer"
                                            :class="[adminInputClass, profileForm.errors.job_title ? '!border-rose-400/60' : '']"
                                        />
                                    </div>

                                    <div>
                                        <label for="topbar-phone" class="mb-2 block font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45">Phone</label>
                                        <input
                                            id="topbar-phone"
                                            v-model="profileForm.phone"
                                            type="tel"
                                            name="phone"
                                            autocomplete="tel"
                                            placeholder="+880..."
                                            :class="[adminInputClass, profileForm.errors.phone ? '!border-rose-400/60' : '']"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="border-t border-white/[0.07] pt-6">
                                <div class="mb-4 flex items-center justify-between gap-3">
                                    <div>
                                        <p class="m-0 font-nav text-[10px] font-bold uppercase tracking-[0.2em] text-white/30">Change password</p>
                                        <p class="mb-0 mt-1 text-xs text-white/35">Leave blank to keep the current password</p>
                                    </div>
                                    <i class="bi bi-key text-lg text-amber-300/80" aria-hidden="true" />
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <label for="topbar-current-password" class="mb-2 block font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45">Current password</label>
                                        <input
                                            id="topbar-current-password"
                                            v-model="profileForm.current_password"
                                            type="password"
                                            name="current_password"
                                            autocomplete="current-password"
                                            :class="[adminInputClass, profileForm.errors.current_password ? '!border-rose-400/60' : '']"
                                        />
                                        <p v-if="profileForm.errors.current_password" class="mb-0 mt-1.5 text-xs font-medium text-rose-300">{{ profileForm.errors.current_password }}</p>
                                    </div>

                                    <div>
                                        <label for="topbar-password" class="mb-2 block font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45">New password</label>
                                        <input
                                            id="topbar-password"
                                            v-model="profileForm.password"
                                            type="password"
                                            name="password"
                                            autocomplete="new-password"
                                            minlength="12"
                                            :class="[adminInputClass, profileForm.errors.password ? '!border-rose-400/60' : '']"
                                        />
                                        <p v-if="profileForm.errors.password" class="mb-0 mt-1.5 text-xs font-medium text-rose-300">{{ profileForm.errors.password }}</p>
                                    </div>

                                    <div>
                                        <label for="topbar-password-confirmation" class="mb-2 block font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45">Confirm password</label>
                                        <input
                                            id="topbar-password-confirmation"
                                            v-model="profileForm.password_confirmation"
                                            type="password"
                                            name="password_confirmation"
                                            autocomplete="new-password"
                                            minlength="12"
                                            :class="[adminInputClass, 'border-white/[0.09]']"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="relative flex items-center justify-end gap-3 border-t border-white/[0.07] bg-white/[0.02] px-5 py-4 sm:px-6">
                            <button
                                type="button"
                                :class="[adminGhostButtonClass]"
                                @click="profileModalOpen = false"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                :class="[adminPrimaryButtonClass]"
                                :disabled="profileForm.processing"
                            >
                                <span v-if="profileForm.processing" class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" aria-hidden="true" />
                                <i v-else class="bi bi-check2-circle" aria-hidden="true" />
                                {{ profileForm.processing ? 'Saving...' : 'Save Changes' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
