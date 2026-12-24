<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import AdminPanel from '@/components/admin/AdminPanel.vue';
import type {
    AdminBlogSummary,
    AdminComment,
    AdminMessage,
    AdminPageProps,
} from '@/types/admin';
import type { DashboardStats } from '@/types/admin';
import { adminGhostButtonClass, adminPrimaryButtonClass, formatAdminDate } from '@/lib/admin';

const props = defineProps<{
    stats: DashboardStats;
    recentUsers: Array<{ id: number; name: string; email: string; is_admin: boolean; created_at: string | null }>;
    topPosts: AdminBlogSummary[];
    recentComments: AdminComment[];
    recentMessages: AdminMessage[];
}>();

const page = usePage<AdminPageProps>();
const firstName = computed(() => page.props.auth.user?.name?.split(' ')[0] ?? 'Admin');

function formatNumber(value: number): string {
    return new Intl.NumberFormat('en-US').format(value);
}

const cards = computed(() => [
    {
        label: 'Journal Posts',
        value: formatNumber(props.stats.posts),
        meta: `${props.stats.publishedPosts} published`,
        icon: 'bi-journal-richtext',
        iconClass: 'from-cyan-400 to-blue-600 shadow-[0_0_28px_-8px_rgba(34,211,238,0.8)]',
        bar: 'from-cyan-400 to-sky-500',
        href: '/admin/blog',
    },
    {
        label: 'Total Article Views',
        value: formatNumber(props.stats.blogViews),
        meta: `${formatNumber(props.stats.ratings)} visitor ratings`,
        icon: 'bi-eye-fill',
        iconClass: 'from-violet-400 to-fuchsia-600 shadow-[0_0_28px_-8px_rgba(167,139,250,0.8)]',
        bar: 'from-violet-400 to-fuchsia-500',
        href: '/admin/blog',
    },
    {
        label: 'Discussion',
        value: formatNumber(props.stats.comments),
        meta: `${props.stats.pendingComments} awaiting moderation`,
        icon: 'bi-chat-square-quote-fill',
        iconClass: 'from-emerald-400 to-teal-600 shadow-[0_0_28px_-8px_rgba(52,211,153,0.8)]',
        bar: 'from-emerald-400 to-teal-500',
        href: '/admin/blog-comments',
    },
    {
        label: 'Inbox',
        value: formatNumber(props.stats.unreadMessages),
        meta: `${props.stats.messages} total messages`,
        icon: 'bi-inbox-fill',
        iconClass: 'from-amber-400 to-orange-600 shadow-[0_0_28px_-8px_rgba(251,191,36,0.8)]',
        bar: 'from-amber-400 to-orange-500',
        href: '/admin/messages',
    },
    {
        label: 'Case Studies',
        value: formatNumber(props.stats.projects),
        meta: `${props.stats.publishedProjects} live on site`,
        icon: 'bi-kanban-fill',
        iconClass: 'from-sky-400 to-indigo-600 shadow-[0_0_28px_-8px_rgba(56,189,248,0.8)]',
        bar: 'from-sky-400 to-indigo-500',
        href: '/admin/projects',
    },
    {
        label: 'Capabilities',
        value: `${props.stats.services} / ${props.stats.skills}`,
        meta: 'services / skills',
        icon: 'bi-lightning-charge-fill',
        iconClass: 'from-rose-400 to-pink-600 shadow-[0_0_28px_-8px_rgba(251,113,133,0.8)]',
        bar: 'from-rose-400 to-pink-500',
        href: '/admin/skills',
    },
]);

const maxViews = computed(() => Math.max(1, ...props.topPosts.map((post) => post.views)));

function barWidth(views: number): string {
    return `${Math.max(4, Math.round((views / maxViews.value) * 100))}%`;
}

const systemFacts = computed(() => [
    { label: 'Database', value: `${props.stats.databaseDriver.toUpperCase()} · ${props.stats.databaseName}` },
    { label: 'Engine', value: props.stats.databaseVersion },
    { label: 'Accounts', value: `${props.stats.totalUsers} total · ${props.stats.adminUsers} admin` },
]);
</script>

<template>
    <AdminLayout title="Command Center">
        <div class="mx-auto max-w-[1480px] space-y-6">
            <!-- Hero -->
            <section
                class="relative overflow-hidden rounded-3xl border border-white/[0.08] bg-linear-to-br from-[#071326] via-[#060f1d] to-[#0a0c1c] px-6 py-7 shadow-[0_30px_90px_-40px_rgba(0,0,0,0.9)] sm:px-8 sm:py-8"
            >
                <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full bg-cyan-400/20 blur-[90px]" aria-hidden="true" />
                <div class="pointer-events-none absolute -bottom-28 left-1/3 h-64 w-64 rounded-full bg-violet-600/20 blur-[90px]" aria-hidden="true" />
                <div
                    class="pointer-events-none absolute inset-0 opacity-[0.05] [background-image:linear-gradient(rgba(255,255,255,0.5)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.5)_1px,transparent_1px)] [background-size:46px_46px]"
                    aria-hidden="true"
                />
                <span class="pointer-events-none absolute inset-x-0 top-0 h-px bg-linear-to-r from-cyan-400 via-violet-400/60 to-transparent" aria-hidden="true" />

                <div class="relative flex flex-col justify-between gap-6 xl:flex-row xl:items-end">
                    <div class="min-w-0">
                        <span
                            class="mb-4 inline-flex items-center gap-2 rounded-full border border-emerald-400/25 bg-emerald-400/10 px-3 py-1 font-nav text-[10px] font-bold uppercase tracking-[0.18em] text-emerald-300"
                        >
                            <span class="relative flex h-1.5 w-1.5">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-70" />
                                <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-emerald-400" />
                            </span>
                            All systems live
                        </span>
                        <h2 class="m-0 font-heading text-2xl font-bold tracking-tight text-white sm:text-[32px]">
                            Welcome back, {{ firstName }}.
                        </h2>
                        <p class="mb-0 mt-2 max-w-2xl text-[13.5px] leading-relaxed text-white/50">
                            Every section of your public portfolio now reads straight from MySQL. Edit content, publish
                            articles and moderate the community from one command deck.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <Link href="/admin/blog" :class="[adminPrimaryButtonClass, 'no-underline hover:text-white']">
                            <i class="bi bi-plus-lg" aria-hidden="true" /> New Journal Post
                        </Link>
                        <Link href="/admin/hero-profile" :class="[adminGhostButtonClass, 'no-underline hover:text-white']">
                            <i class="bi bi-person-badge" aria-hidden="true" /> Edit Hero
                        </Link>
                        <Link href="/admin/settings" :class="[adminGhostButtonClass, 'no-underline hover:text-white']">
                            <i class="bi bi-sliders2" aria-hidden="true" /> Appearance
                        </Link>
                    </div>
                </div>
            </section>

            <!-- Stats -->
            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-6">
                <Link
                    v-for="card in cards"
                    :key="card.label"
                    :href="card.href"
                    class="group relative overflow-hidden rounded-2xl border border-white/[0.08] bg-white/[0.028] p-5 no-underline shadow-[0_24px_60px_-40px_rgba(0,0,0,0.9)] backdrop-blur-xl transition-all duration-300 hover:-translate-y-0.5 hover:border-cyan-400/25 hover:bg-white/[0.045]"
                >
                    <span class="pointer-events-none absolute inset-x-0 top-0 h-[2px] bg-linear-to-r opacity-70" :class="card.bar" aria-hidden="true" />
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="mb-2 font-nav text-[10px] font-bold uppercase tracking-[0.16em] text-white/35">
                                {{ card.label }}
                            </p>
                            <p class="m-0 truncate font-heading text-[26px] font-bold leading-none tracking-tight text-white">
                                {{ card.value }}
                            </p>
                        </div>
                        <span
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-linear-to-br text-[16px] text-white"
                            :class="card.iconClass"
                        >
                            <i class="bi" :class="card.icon" aria-hidden="true" />
                        </span>
                    </div>
                    <p class="mb-0 mt-3 truncate text-[11.5px] font-medium text-white/35">{{ card.meta }}</p>
                </Link>
            </section>

            <div class="grid gap-6 xl:grid-cols-[1.5fr_1fr]">
                <!-- Most viewed posts -->
                <AdminPanel title="Signal — Most Read Articles" subtitle="Live view counts from the blog_posts table" icon="bi-broadcast" accent="violet">
                    <template #actions>
                        <Link
                            href="/admin/blog"
                            class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-white/[0.09] bg-white/[0.03] px-3 text-[10.5px] font-bold uppercase tracking-[0.12em] text-white/55 no-underline transition hover:border-violet-400/35 hover:text-violet-200"
                        >
                            Manage all <i class="bi bi-arrow-right" aria-hidden="true" />
                        </Link>
                    </template>

                    <div v-if="props.topPosts.length" class="space-y-4">
                        <div v-for="(post, index) in props.topPosts" :key="post.id" class="group">
                            <div class="mb-1.5 flex items-center justify-between gap-3">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-white/[0.08] bg-white/[0.03] font-nav text-[10px] font-bold text-white/45">
                                        {{ String(index + 1).padStart(2, '0') }}
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block truncate text-[13px] font-semibold text-white/85 transition group-hover:text-cyan-200">
                                            {{ post.title }}
                                        </span>
                                        <span class="mt-0.5 flex flex-wrap items-center gap-2 font-nav text-[10px] font-semibold uppercase tracking-[0.12em] text-white/30">
                                            <span>{{ post.category?.label ?? 'Journal' }}</span>
                                            <span aria-hidden="true">·</span>
                                            <span>{{ post.comments_count }} comments</span>
                                            <span aria-hidden="true">·</span>
                                            <span>{{ post.is_published ? 'Published' : 'Draft' }}</span>
                                            <span v-if="post.rating_average" class="inline-flex items-center gap-1 text-amber-300/80">
                                                <i class="bi bi-star-fill text-[9px]" aria-hidden="true" />
                                                {{ post.rating_average.toFixed(1) }}
                                            </span>
                                        </span>
                                    </span>
                                </div>
                                <span class="shrink-0 font-heading text-sm font-bold tabular-nums text-white">
                                    {{ formatNumber(post.views) }}
                                    <span class="ml-1 font-nav text-[9.5px] font-semibold uppercase tracking-[0.14em] text-white/30">views</span>
                                </span>
                            </div>
                            <div class="ml-10 h-1.5 overflow-hidden rounded-full bg-white/[0.05]">
                                <div
                                    class="h-full rounded-full bg-linear-to-r from-violet-400 via-fuchsia-400 to-cyan-300 shadow-[0_0_14px_rgba(167,139,250,0.6)] transition-[width] duration-700"
                                    :style="{ width: barWidth(post.views) }"
                                />
                            </div>
                        </div>
                    </div>
                    <p v-else class="mb-0 py-10 text-center text-[12.5px] text-white/35">No articles yet. Create your first post.</p>
                </AdminPanel>

                <!-- Inbox preview -->
                <AdminPanel title="Inbox Stream" subtitle="Latest contact form submissions" icon="bi-inbox" accent="amber">
                    <template #actions>
                        <Link
                            href="/admin/messages"
                            class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-white/[0.09] bg-white/[0.03] px-3 text-[10.5px] font-bold uppercase tracking-[0.12em] text-white/55 no-underline transition hover:border-amber-300/35 hover:text-amber-200"
                        >
                            Open inbox <i class="bi bi-arrow-right" aria-hidden="true" />
                        </Link>
                    </template>

                    <div v-if="props.recentMessages.length" class="space-y-3">
                        <Link
                            v-for="message in props.recentMessages"
                            :key="message.id"
                            href="/admin/messages"
                            class="block rounded-xl border border-white/[0.06] bg-white/[0.022] p-3.5 no-underline transition hover:border-amber-300/25 hover:bg-white/[0.04]"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <span class="flex min-w-0 items-center gap-2">
                                    <span
                                        v-if="!message.is_read"
                                        class="h-1.5 w-1.5 shrink-0 rounded-full bg-amber-300 shadow-[0_0_10px_rgba(251,191,36,0.9)]"
                                        aria-hidden="true"
                                    />
                                    <span class="truncate text-[12.5px] font-bold" :class="message.is_read ? 'text-white/60' : 'text-white'">
                                        {{ message.name }}
                                    </span>
                                </span>
                                <span class="shrink-0 font-nav text-[9.5px] font-semibold uppercase tracking-[0.1em] text-white/25">
                                    {{ formatAdminDate(message.created_at) }}
                                </span>
                            </div>
                            <p class="mb-0 mt-1 truncate text-[12px] font-semibold text-amber-200/80">{{ message.subject }}</p>
                            <p class="mb-0 mt-0.5 line-clamp-2 text-[11.5px] leading-relaxed text-white/40">{{ message.excerpt }}</p>
                        </Link>
                    </div>
                    <div v-else class="rounded-xl border border-dashed border-white/10 bg-white/[0.02] px-4 py-10 text-center">
                        <i class="bi bi-inbox text-2xl text-white/15" aria-hidden="true" />
                        <p class="mb-0 mt-2 text-[12px] text-white/35">Inbox is quiet. New messages land here.</p>
                    </div>
                </AdminPanel>
            </div>

            <div class="grid gap-6 xl:grid-cols-[1.5fr_1fr]">
                <!-- Recent comments -->
                <AdminPanel title="Community Thread" subtitle="Newest comments across all journal posts" icon="bi-chat-square-quote" accent="emerald">
                    <template #actions>
                        <Link
                            href="/admin/blog-comments"
                            class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-white/[0.09] bg-white/[0.03] px-3 text-[10.5px] font-bold uppercase tracking-[0.12em] text-white/55 no-underline transition hover:border-emerald-400/35 hover:text-emerald-200"
                        >
                            Moderate <i class="bi bi-arrow-right" aria-hidden="true" />
                        </Link>
                    </template>

                    <ul v-if="props.recentComments.length" class="m-0 list-none space-y-3 p-0">
                        <li
                            v-for="comment in props.recentComments"
                            :key="comment.id"
                            class="flex gap-3 rounded-xl border border-white/[0.06] bg-white/[0.022] p-3.5"
                        >
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-emerald-400/20 bg-emerald-400/10 text-[12px] font-bold text-emerald-200">
                                {{ comment.name.slice(0, 2).toUpperCase() }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                    <span class="text-[12.5px] font-bold text-white/85">{{ comment.name }}</span>
                                    <span
                                        v-if="comment.is_seed"
                                        class="rounded-md border border-white/10 bg-white/[0.04] px-1.5 py-0.5 font-nav text-[8.5px] font-bold uppercase tracking-[0.14em] text-white/35"
                                    >
                                        Seeded
                                    </span>
                                    <span
                                        v-if="!comment.is_approved"
                                        class="rounded-md border border-rose-400/25 bg-rose-400/10 px-1.5 py-0.5 font-nav text-[8.5px] font-bold uppercase tracking-[0.14em] text-rose-300"
                                    >
                                        Hidden
                                    </span>
                                    <span class="ml-auto font-nav text-[9.5px] font-semibold uppercase tracking-[0.1em] text-white/25">
                                        {{ comment.date_label }}
                                    </span>
                                </div>
                                <p class="mb-0 mt-1 line-clamp-2 text-[12px] leading-relaxed text-white/45">{{ comment.text }}</p>
                                <p class="mb-0 mt-1.5 truncate font-nav text-[10px] font-semibold uppercase tracking-[0.1em] text-cyan-300/55">
                                    on {{ comment.post_title || 'Journal article' }}
                                </p>
                            </div>
                        </li>
                    </ul>
                    <p v-else class="mb-0 py-10 text-center text-[12.5px] text-white/35">No comments yet.</p>
                </AdminPanel>

                <!-- System -->
                <AdminPanel title="System Core" subtitle="Runtime + account status" icon="bi-cpu" accent="cyan">
                    <div class="space-y-3">
                        <div
                            v-for="fact in systemFacts"
                            :key="fact.label"
                            class="flex items-center justify-between gap-3 rounded-xl border border-white/[0.06] bg-white/[0.022] px-4 py-3"
                        >
                            <span class="font-nav text-[10px] font-bold uppercase tracking-[0.16em] text-white/35">{{ fact.label }}</span>
                            <span class="min-w-0 truncate text-[12px] font-semibold text-white/70">{{ fact.value }}</span>
                        </div>
                    </div>

                    <div class="mt-4 rounded-2xl border border-cyan-400/15 bg-linear-to-br from-cyan-400/[0.08] to-transparent p-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl border border-cyan-400/25 bg-cyan-400/10 text-cyan-300">
                                <i class="bi bi-database-check" aria-hidden="true" />
                            </span>
                            <div>
                                <p class="mb-0 text-[12.5px] font-bold text-white">MySQL content engine</p>
                                <p class="mb-0 mt-0.5 text-[11px] leading-relaxed text-white/40">
                                    Sidebar, hero, skills, projects, journal, services, theme and labels are all DB driven.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <p class="mb-2 font-nav text-[10px] font-bold uppercase tracking-[0.18em] text-white/30">Recent accounts</p>
                        <div class="space-y-2">
                            <div
                                v-for="account in props.recentUsers.slice(0, 4)"
                                :key="account.id"
                                class="flex items-center justify-between gap-3 rounded-xl border border-white/[0.05] bg-white/[0.02] px-3.5 py-2.5"
                            >
                                <div class="min-w-0">
                                    <p class="mb-0 truncate text-[12px] font-semibold text-white/75">{{ account.name }}</p>
                                    <p class="mb-0 truncate text-[10.5px] text-white/30">{{ account.email }}</p>
                                </div>
                                <span
                                    class="shrink-0 rounded-full border px-2 py-0.5 font-nav text-[8.5px] font-bold uppercase tracking-[0.14em]"
                                    :class="account.is_admin ? 'border-cyan-400/25 bg-cyan-400/10 text-cyan-200' : 'border-white/10 bg-white/[0.04] text-white/35'"
                                >
                                    {{ account.is_admin ? 'Admin' : 'User' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </AdminPanel>
            </div>
        </div>
    </AdminLayout>
</template>
