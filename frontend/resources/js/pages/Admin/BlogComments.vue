<script setup lang="ts">
import { computed, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import AdminHero from '@/components/admin/AdminHero.vue';
import AdminPanel from '@/components/admin/AdminPanel.vue';
import ConfirmDialog from '@/components/admin/ConfirmDialog.vue';
import type { AdminComment } from '@/types/admin';
import { adminDangerButtonClass, adminGhostButtonClass } from '@/lib/admin';

const props = defineProps<{
    comments: AdminComment[];
}>();

type FilterKey = 'all' | 'pending' | 'approved' | 'seeded';

const filter = ref<FilterKey>('all');
const search = ref('');

const counts = computed(() => ({
    all: props.comments.length,
    pending: props.comments.filter((comment) => !comment.is_approved).length,
    approved: props.comments.filter((comment) => comment.is_approved).length,
    seeded: props.comments.filter((comment) => comment.is_seed).length,
}));

const filters: Array<{ key: FilterKey; label: string; icon: string }> = [
    { key: 'all', label: 'All Comments', icon: 'bi-chat-dots' },
    { key: 'pending', label: 'Hidden', icon: 'bi-eye-slash' },
    { key: 'approved', label: 'Approved', icon: 'bi-check2-circle' },
    { key: 'seeded', label: 'Seeded', icon: 'bi-seed' },
];

const filtered = computed(() => {
    const term = search.value.trim().toLowerCase();
    return props.comments.filter((comment) => {
        if (filter.value === 'pending' && comment.is_approved) return false;
        if (filter.value === 'approved' && !comment.is_approved) return false;
        if (filter.value === 'seeded' && !comment.is_seed) return false;
        if (!term) return true;
        return (
            comment.name.toLowerCase().includes(term) ||
            comment.text.toLowerCase().includes(term) ||
            comment.post_title.toLowerCase().includes(term)
        );
    });
});

function initials(name: string): string {
    return name
        .trim()
        .split(/\s+/)
        .slice(0, 2)
        .map((part) => part.charAt(0).toUpperCase())
        .join('') || '?';
}

/* ------------------------------ Moderation ------------------------------ */

const processingId = ref<number | null>(null);

function toggleApproved(comment: AdminComment): void {
    processingId.value = comment.id;
    router.put(
        `/admin/blog-comments/${comment.id}`,
        { is_approved: !comment.is_approved },
        {
            preserveScroll: true,
            preserveState: true,
            onFinish: () => {
                processingId.value = null;
            },
        },
    );
}

/* -------------------------------- Deletion ------------------------------- */

const deleteTarget = ref<AdminComment | null>(null);
const deleting = ref(false);

const deleteMessage = computed(() => {
    const target = deleteTarget.value;
    if (!target) return '';
    return `“${target.name}” on “${target.post_title || 'an article'}” will be permanently deleted from the database. This cannot be undone.`;
});

function confirmDelete(): void {
    const target = deleteTarget.value;
    if (!target || deleting.value) return;

    deleting.value = true;
    router.delete(`/admin/blog-comments/${target.id}`, {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            deleteTarget.value = null;
        },
    });
}
</script>

<template>
    <AdminLayout title="Comment Moderation">
        <div class="mx-auto max-w-[1480px] space-y-6">
            <AdminHero
                eyebrow="Journal · Community Thread"
                title="Comment Moderation"
                subtitle="Visitor comments posted to journal articles land here. Hide a comment to remove it from the public thread instantly, or delete it permanently."
                icon="bi-chat-square-quote-fill"
                accent="emerald"
            >
                <template #actions>
                    <a href="/admin/blog" class="inline-flex h-11 items-center justify-center gap-2 rounded-xl border border-white/[0.1] bg-white/[0.04] px-5 text-xs font-bold uppercase tracking-[0.12em] text-white/65 no-underline transition-all duration-300 hover:border-white/20 hover:bg-white/[0.08] hover:text-white">
                        <i class="bi bi-journal-richtext" aria-hidden="true" /> Manage Posts
                    </a>
                </template>
                <template #stats>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-chat-dots text-emerald-300" aria-hidden="true" /> {{ counts.all }} total
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/[0.06] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-emerald-200/80">
                        <i class="bi bi-check2-circle" aria-hidden="true" /> {{ counts.approved }} approved
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-eye-slash text-rose-300" aria-hidden="true" /> {{ counts.pending }} hidden
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-seed text-cyan-300" aria-hidden="true" /> {{ counts.seeded }} seeded
                    </span>
                </template>
            </AdminHero>

            <AdminPanel padded>
                <!-- Controls -->
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex flex-wrap gap-2">
                        <button
                            v-for="item in filters"
                            :key="item.key"
                            type="button"
                            class="inline-flex cursor-pointer items-center gap-2 rounded-xl border px-3.5 py-2 text-[11.5px] font-bold transition-all duration-300"
                            :class="
                                filter === item.key
                                    ? 'border-emerald-400/40 bg-emerald-400/12 text-emerald-100 shadow-[0_0_26px_-12px_rgba(52,211,153,0.9)]'
                                    : 'border-white/[0.08] bg-white/[0.025] text-white/45 hover:border-white/20 hover:text-white/75'
                            "
                            @click="filter = item.key"
                        >
                            <i class="bi" :class="item.icon" aria-hidden="true" />
                            {{ item.label }}
                            <span
                                class="rounded-md px-1.5 py-0.5 font-nav text-[9px] font-bold tabular-nums"
                                :class="filter === item.key ? 'bg-emerald-400/20 text-emerald-100' : 'bg-white/[0.06] text-white/35'"
                            >
                                {{ counts[item.key] }}
                            </span>
                        </button>
                    </div>

                    <div class="relative w-full lg:max-w-xs">
                        <i class="bi bi-search pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[13px] text-white/25" aria-hidden="true" />
                        <input
                            v-model="search"
                            type="search"
                            placeholder="Search comments, authors or posts..."
                            aria-label="Search comments"
                            class="h-10 w-full rounded-xl border border-white/[0.09] bg-white/[0.04] pl-10 pr-3.5 text-[12.5px] text-white placeholder-white/25 outline-none transition-all duration-300 hover:border-white/20 focus:border-emerald-400/50 focus:bg-white/[0.06] focus:ring-4 focus:ring-emerald-400/10"
                        />
                    </div>
                </div>

                <!-- Comments list -->
                <div v-if="filtered.length" class="mt-5 space-y-3">
                    <article
                        v-for="comment in filtered"
                        :key="comment.id"
                        class="group relative overflow-hidden rounded-2xl border p-4 transition-all duration-300 sm:p-5"
                        :class="
                            comment.is_approved
                                ? 'border-white/[0.07] bg-white/[0.022] hover:border-emerald-400/25 hover:bg-white/[0.04]'
                                : 'border-rose-400/20 bg-rose-500/[0.045] hover:border-rose-400/35'
                        "
                    >
                        <span
                            class="absolute inset-y-4 left-0 w-[3px] rounded-r-full"
                            :class="
                                comment.is_approved
                                    ? 'bg-linear-to-b from-emerald-400 to-teal-500 shadow-[0_0_12px_rgba(52,211,153,0.6)]'
                                    : 'bg-linear-to-b from-rose-400 to-pink-500 shadow-[0_0_12px_rgba(251,113,133,0.6)]'
                            "
                            aria-hidden="true"
                        />

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                            <span
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border text-[13px] font-bold"
                                :class="
                                    comment.is_seed
                                        ? 'border-cyan-400/25 bg-cyan-400/10 text-cyan-200'
                                        : 'border-violet-400/25 bg-violet-400/10 text-violet-200'
                                "
                                aria-hidden="true"
                            >
                                {{ initials(comment.name) }}
                            </span>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1.5">
                                    <span class="text-[13.5px] font-bold text-white">{{ comment.name }}</span>

                                    <span v-if="comment.rating !== null" class="inline-flex items-center gap-0.5" :aria-label="`${comment.rating} star rating`">
                                        <i
                                            v-for="star in 5"
                                            :key="star"
                                            class="bi text-[10px]"
                                            :class="star <= (comment.rating ?? 0) ? 'bi-star-fill text-amber-300' : 'bi-star text-white/15'"
                                            aria-hidden="true"
                                        />
                                    </span>

                                    <span
                                        v-if="comment.is_seed"
                                        class="rounded-md border border-cyan-400/25 bg-cyan-400/10 px-1.5 py-0.5 font-nav text-[8.5px] font-bold uppercase tracking-[0.14em] text-cyan-200"
                                    >
                                        Seeded
                                    </span>
                                    <span
                                        class="rounded-md border px-1.5 py-0.5 font-nav text-[8.5px] font-bold uppercase tracking-[0.14em]"
                                        :class="
                                            comment.is_approved
                                                ? 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200'
                                                : 'border-rose-400/25 bg-rose-400/10 text-rose-200'
                                        "
                                    >
                                        {{ comment.is_approved ? 'Approved' : 'Hidden' }}
                                    </span>

                                    <span class="ml-auto inline-flex items-center gap-1.5 font-nav text-[9.5px] font-bold uppercase tracking-[0.12em] text-white/25" :title="comment.created_at">
                                        <i class="bi bi-clock" aria-hidden="true" /> {{ comment.date_label }}
                                    </span>
                                </div>

                                <p class="mb-0 mt-2 whitespace-pre-line text-[13px] leading-relaxed text-white/65">{{ comment.text }}</p>

                                <div class="mt-2.5 flex flex-wrap items-center gap-2 text-[11px]">
                                    <span class="inline-flex items-center gap-1.5 font-nav text-[9.5px] font-bold uppercase tracking-[0.12em] text-white/25">
                                        <i class="bi bi-journal-text" aria-hidden="true" /> on
                                    </span>
                                    <a
                                        v-if="comment.post_slug"
                                        :href="`/blog/${comment.post_slug}`"
                                        target="_blank"
                                        rel="noopener"
                                        class="inline-flex items-center gap-1 font-semibold text-emerald-200/80 no-underline transition hover:text-emerald-100"
                                    >
                                        {{ comment.post_title || comment.post_slug }}
                                        <i class="bi bi-box-arrow-up-right text-[10px]" aria-hidden="true" />
                                    </a>
                                    <span v-else class="font-semibold text-white/45">{{ comment.post_title || 'Unknown article' }}</span>
                                </div>
                            </div>

                            <div class="flex shrink-0 flex-wrap items-center gap-1.5 sm:flex-col sm:items-stretch">
                                <button
                                    type="button"
                                    class="inline-flex h-9 cursor-pointer items-center justify-center gap-1.5 rounded-xl border px-3 text-[10px] font-bold uppercase tracking-[0.1em] transition-all duration-300 disabled:opacity-50"
                                    :class="
                                        comment.is_approved
                                            ? 'border-white/[0.09] bg-white/[0.04] text-white/55 hover:border-rose-400/35 hover:bg-rose-500/10 hover:text-rose-200'
                                            : 'border-emerald-400/30 bg-emerald-400/10 text-emerald-200 hover:bg-emerald-400/20'
                                    "
                                    :disabled="processingId === comment.id"
                                    @click="toggleApproved(comment)"
                                >
                                    <span v-if="processingId === comment.id" class="inline-block h-3.5 w-3.5 animate-spin rounded-full border-2 border-white/30 border-t-white" aria-hidden="true" />
                                    <i v-else class="bi" :class="comment.is_approved ? 'bi-eye-slash' : 'bi-check2-circle'" aria-hidden="true" />
                                    {{ comment.is_approved ? 'Hide' : 'Approve' }}
                                </button>
                                <button
                                    type="button"
                                    :class="[adminDangerButtonClass, 'h-9 justify-center px-3 text-[10px]']"
                                    @click="deleteTarget = comment"
                                >
                                    <i class="bi bi-trash3" aria-hidden="true" /> Delete
                                </button>
                            </div>
                        </div>
                    </article>
                </div>

                <div v-else class="mt-5 flex flex-col items-center justify-center rounded-2xl border border-dashed border-white/10 bg-white/[0.015] px-6 py-14 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl border border-white/[0.08] bg-white/[0.03] text-xl text-white/25">
                        <i class="bi" :class="search.trim() || filter !== 'all' ? 'bi-search' : 'bi-chat-square-quote'" aria-hidden="true" />
                    </span>
                    <p class="mb-0 mt-3 text-[13px] font-semibold text-white/60">
                        {{ search.trim() || filter !== 'all' ? 'No comments match this view' : 'No comments yet' }}
                    </p>
                    <p class="mb-0 mt-1 text-[11.5px] text-white/30">
                        {{ search.trim() || filter !== 'all' ? 'Try a different filter or clear the search.' : 'Visitor comments from journal articles will appear here.' }}
                    </p>
                    <button
                        v-if="search.trim() || filter !== 'all'"
                        type="button"
                        :class="[adminGhostButtonClass, 'mt-4 h-9']"
                        @click="filter = 'all'; search = ''"
                    >
                        <i class="bi bi-arrow-counterclockwise" aria-hidden="true" /> Reset Filters
                    </button>
                </div>
            </AdminPanel>
        </div>

        <ConfirmDialog
            :open="deleteTarget !== null"
            title="Delete this comment?"
            :message="deleteMessage"
            confirm-label="Delete Comment"
            :processing="deleting"
            @confirm="confirmDelete"
            @cancel="deleteTarget = null"
        />
    </AdminLayout>
</template>
