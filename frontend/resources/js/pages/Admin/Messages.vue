<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import AdminHero from '@/components/admin/AdminHero.vue';
import AdminPanel from '@/components/admin/AdminPanel.vue';
import ConfirmDialog from '@/components/admin/ConfirmDialog.vue';
import type { AdminMessage } from '@/types/admin';
import {
    adminDangerButtonClass,
    adminGhostButtonClass,
    adminPrimaryButtonClass,
    formatAdminDate,
} from '@/lib/admin';

const props = defineProps<{
    messages: AdminMessage[];
}>();

type FilterKey = 'all' | 'unread' | 'read';

const filter = ref<FilterKey>('all');
const search = ref('');
const selectedId = ref<number | null>(props.messages[0]?.id ?? null);

const counts = computed(() => ({
    all: props.messages.length,
    unread: props.messages.filter((message) => !message.is_read).length,
    read: props.messages.filter((message) => message.is_read).length,
}));

const filters: Array<{ key: FilterKey; label: string }> = [
    { key: 'all', label: 'All' },
    { key: 'unread', label: 'Unread' },
    { key: 'read', label: 'Read' },
];

const filtered = computed(() => {
    const term = search.value.trim().toLowerCase();
    return props.messages.filter((message) => {
        if (filter.value === 'unread' && message.is_read) return false;
        if (filter.value === 'read' && !message.is_read) return false;
        if (!term) return true;
        return (
            message.name.toLowerCase().includes(term) ||
            message.email.toLowerCase().includes(term) ||
            message.subject.toLowerCase().includes(term) ||
            message.message.toLowerCase().includes(term)
        );
    });
});

const selected = computed<AdminMessage | null>(
    () => props.messages.find((message) => message.id === selectedId.value) ?? null,
);

watch(
    () => props.messages,
    (messages) => {
        if (!messages.some((message) => message.id === selectedId.value)) {
            selectedId.value = messages[0]?.id ?? null;
        }
    },
);

function initials(name: string): string {
    return (
        name
            .trim()
            .split(/\s+/)
            .slice(0, 2)
            .map((part) => part.charAt(0).toUpperCase())
            .join('') || '?'
    );
}

/* ------------------------------ Read toggles ------------------------------ */

const togglingId = ref<number | null>(null);

function setRead(message: AdminMessage, value: boolean): void {
    if (togglingId.value !== null || message.is_read === value) return;
    togglingId.value = message.id;
    router.put(
        `/admin/messages/${message.id}`,
        { is_read: value },
        {
            preserveScroll: true,
            preserveState: true,
            onFinish: () => {
                togglingId.value = null;
            },
        },
    );
}

function selectMessage(message: AdminMessage): void {
    selectedId.value = message.id;
    if (!message.is_read) {
        setRead(message, true);
    }
}

/* --------------------------------- Reply ---------------------------------- */

function replyHref(message: AdminMessage): string {
    const subject = message.subject.toLowerCase().startsWith('re:')
        ? message.subject
        : `Re: ${message.subject}`;
    return `mailto:${message.email}?subject=${encodeURIComponent(subject)}`;
}

/* -------------------------------- Deletion -------------------------------- */

const deleteTarget = ref<AdminMessage | null>(null);
const deleting = ref(false);

const deleteMessage = computed(() =>
    deleteTarget.value
        ? `The message from ${deleteTarget.value.name} (“${deleteTarget.value.subject}”) will be permanently deleted from your inbox.`
        : '',
);

function confirmDelete(): void {
    const target = deleteTarget.value;
    if (!target || deleting.value) return;

    deleting.value = true;
    router.delete(`/admin/messages/${target.id}`, {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            deleteTarget.value = null;
        },
    });
}
</script>

<template>
    <AdminLayout title="Inbox">
        <div class="mx-auto max-w-[1480px] space-y-6">
            <AdminHero
                eyebrow="System · Communication"
                title="Contact Inbox"
                subtitle="Messages submitted through the public contact form land here in real time. Read, reply by email and clear out your inbox."
                icon="bi-inbox-fill"
                accent="amber"
            >
                <template #actions>
                    <a href="/#contact" target="_blank" rel="noopener" class="inline-flex h-11 items-center justify-center gap-2 rounded-xl border border-white/[0.1] bg-white/[0.04] px-5 text-xs font-bold uppercase tracking-[0.12em] text-white/65 no-underline transition-all duration-300 hover:border-white/20 hover:bg-white/[0.08] hover:text-white">
                        <i class="bi bi-box-arrow-up-right" aria-hidden="true" /> Open Contact Form
                    </a>
                </template>
                <template #stats>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-envelope-paper text-amber-300" aria-hidden="true" /> {{ counts.all }} messages
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-amber-400/25 bg-amber-400/[0.07] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-amber-200/90">
                        <span class="relative flex h-1.5 w-1.5">
                            <span v-if="counts.unread > 0" class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-400 opacity-70" />
                            <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-amber-400" />
                        </span>
                        {{ counts.unread }} unread
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-check2-all text-emerald-300" aria-hidden="true" /> {{ counts.read }} read
                    </span>
                </template>
            </AdminHero>

            <div class="grid items-start gap-6 xl:grid-cols-[minmax(340px,410px)_1fr]">
                <!-- Inbox list -->
                <AdminPanel title="Message Stream" :subtitle="`${filtered.length} of ${counts.all} shown`" icon="bi-envelope-open" accent="amber" :padded="false">
                    <div class="border-b border-white/[0.06] p-4">
                        <div class="grid grid-cols-3 gap-1.5 rounded-xl border border-white/[0.07] bg-white/[0.025] p-1">
                            <button
                                v-for="item in filters"
                                :key="item.key"
                                type="button"
                                class="inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg px-2 py-2 font-nav text-[10px] font-bold uppercase tracking-[0.12em] transition-all duration-300"
                                :class="
                                    filter === item.key
                                        ? 'bg-amber-400/15 text-amber-100 shadow-[inset_0_0_0_1px_rgba(251,191,36,0.3)]'
                                        : 'text-white/35 hover:bg-white/[0.04] hover:text-white/70'
                                "
                                @click="filter = item.key"
                            >
                                {{ item.label }}
                                <span class="rounded px-1 text-[9px] tabular-nums" :class="filter === item.key ? 'bg-amber-400/20' : 'bg-white/[0.06]'">
                                    {{ counts[item.key] }}
                                </span>
                            </button>
                        </div>

                        <div class="relative mt-3">
                            <i class="bi bi-search pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[13px] text-white/25" aria-hidden="true" />
                            <input
                                v-model="search"
                                type="search"
                                placeholder="Search messages..."
                                aria-label="Search messages"
                                class="h-10 w-full rounded-xl border border-white/[0.09] bg-white/[0.04] pl-10 pr-3.5 text-[12.5px] text-white placeholder-white/25 outline-none transition-all duration-300 hover:border-white/20 focus:border-amber-300/50 focus:bg-white/[0.06] focus:ring-4 focus:ring-amber-400/10"
                            />
                        </div>
                    </div>

                    <div v-if="filtered.length" class="inbox-scroll max-h-[640px] overflow-y-auto">
                        <button
                            v-for="message in filtered"
                            :key="message.id"
                            type="button"
                            class="relative flex w-full cursor-pointer items-start gap-3 border-b border-white/[0.05] px-4 py-4 text-left transition-all duration-300 last:border-b-0"
                            :class="
                                selectedId === message.id
                                    ? 'bg-linear-to-r from-amber-400/[0.12] via-amber-400/[0.04] to-transparent'
                                    : 'hover:bg-white/[0.035]'
                            "
                            @click="selectMessage(message)"
                        >
                            <span
                                v-if="selectedId === message.id"
                                class="absolute inset-y-3 left-0 w-[3px] rounded-r-full bg-amber-300 shadow-[0_0_12px_rgba(251,191,36,0.9)]"
                                aria-hidden="true"
                            />
                            <span
                                class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border text-[11px] font-bold"
                                :class="
                                    message.is_read
                                        ? 'border-white/[0.08] bg-white/[0.03] text-white/40'
                                        : 'border-amber-300/30 bg-amber-400/10 text-amber-200 shadow-[0_0_20px_-8px_rgba(251,191,36,0.8)]'
                                "
                                aria-hidden="true"
                            >
                                {{ initials(message.name) }}
                                <span
                                    v-if="!message.is_read"
                                    class="absolute -right-1 -top-1 h-2.5 w-2.5 rounded-full border-2 border-[#071120] bg-amber-400 shadow-[0_0_8px_rgba(251,191,36,0.9)]"
                                />
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="flex items-baseline justify-between gap-2">
                                    <span
                                        class="truncate text-[13px] font-bold"
                                        :class="message.is_read ? 'text-white/65' : 'text-white'"
                                    >
                                        {{ message.name }}
                                    </span>
                                    <span class="shrink-0 font-nav text-[8.5px] font-bold uppercase tracking-[0.1em] text-white/25">
                                        {{ formatAdminDate(message.created_at) }}
                                    </span>
                                </span>
                                <span
                                    class="mt-0.5 block truncate text-[12px] font-semibold"
                                    :class="message.is_read ? 'text-white/40' : 'text-amber-200/85'"
                                >
                                    {{ message.subject }}
                                </span>
                                <span class="mt-1 block truncate text-[11.5px] leading-relaxed text-white/30">
                                    {{ message.excerpt }}
                                </span>
                            </span>
                        </button>
                    </div>

                    <div v-else class="flex flex-col items-center justify-center px-6 py-14 text-center">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl border border-white/[0.08] bg-white/[0.03] text-xl text-white/25">
                            <i class="bi" :class="search.trim() || filter !== 'all' ? 'bi-search' : 'bi-inbox'" aria-hidden="true" />
                        </span>
                        <p class="mb-0 mt-3 text-[13px] font-semibold text-white/60">
                            {{ search.trim() || filter !== 'all' ? 'No messages match' : 'Inbox is empty' }}
                        </p>
                        <p class="mb-0 mt-1 text-[11.5px] text-white/30">
                            {{ search.trim() || filter !== 'all' ? 'Try another filter or search term.' : 'New contact form submissions will appear here.' }}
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

                <!-- Detail view -->
                <AdminPanel v-if="selected" :title="selected.subject || 'No subject'" :subtitle="`Received ${formatAdminDate(selected.created_at, true)}`" icon="bi-envelope-paper-fill" accent="cyan">
                    <template #actions>
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 font-nav text-[9px] font-bold uppercase tracking-[0.14em]"
                            :class="
                                selected.is_read
                                    ? 'border-white/10 bg-white/[0.04] text-white/40'
                                    : 'border-amber-400/30 bg-amber-400/10 text-amber-200'
                            "
                        >
                            <span class="h-1.5 w-1.5 rounded-full" :class="selected.is_read ? 'bg-white/30' : 'bg-amber-400 shadow-[0_0_8px_rgba(251,191,36,0.9)]'" aria-hidden="true" />
                            {{ selected.is_read ? 'Read' : 'Unread' }}
                        </span>
                    </template>

                    <div class="relative overflow-hidden rounded-2xl border border-white/[0.07] bg-linear-to-br from-white/[0.035] to-transparent p-5 sm:p-6">
                        <span class="pointer-events-none absolute -right-16 -top-16 h-44 w-44 rounded-full bg-cyan-400/[0.07] blur-[50px]" aria-hidden="true" />

                        <div class="relative flex flex-col gap-4 border-b border-white/[0.06] pb-5 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex min-w-0 items-center gap-3.5">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-amber-300/25 bg-linear-to-br from-amber-400/25 to-orange-500/10 text-[15px] font-bold text-amber-100 shadow-[0_0_26px_-10px_rgba(251,191,36,0.85)]">
                                    {{ initials(selected.name) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="mb-0 truncate text-[15px] font-bold text-white">{{ selected.name }}</p>
                                    <a
                                        :href="`mailto:${selected.email}`"
                                        class="mt-0.5 inline-flex max-w-full items-center gap-1.5 truncate text-[12px] font-semibold text-cyan-300/85 no-underline transition hover:text-cyan-200"
                                    >
                                        <i class="bi bi-envelope text-[11px]" aria-hidden="true" />
                                        {{ selected.email }}
                                    </a>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <a :href="replyHref(selected)" :class="[adminPrimaryButtonClass, 'h-10 no-underline hover:text-white']">
                                    <i class="bi bi-reply-fill" aria-hidden="true" /> Reply
                                </a>
                                <button
                                    type="button"
                                    :class="[adminGhostButtonClass, 'h-10']"
                                    :disabled="togglingId === selected.id"
                                    @click="setRead(selected, !selected.is_read)"
                                >
                                    <span v-if="togglingId === selected.id" class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" aria-hidden="true" />
                                    <i v-else class="bi" :class="selected.is_read ? 'bi-envelope' : 'bi-envelope-open'" aria-hidden="true" />
                                    {{ selected.is_read ? 'Mark Unread' : 'Mark Read' }}
                                </button>
                                <button type="button" :class="[adminDangerButtonClass, 'h-10 px-3.5']" aria-label="Delete message" @click="deleteTarget = selected">
                                    <i class="bi bi-trash3" aria-hidden="true" />
                                </button>
                            </div>
                        </div>

                        <div class="relative mt-5">
                            <p class="mb-2 font-nav text-[9.5px] font-bold uppercase tracking-[0.18em] text-white/25">Subject</p>
                            <h3 class="m-0 font-heading text-[19px] font-bold leading-snug text-white">{{ selected.subject || 'No subject' }}</h3>
                            <div class="mt-4 rounded-2xl border border-white/[0.06] bg-[#040a14]/55 p-5">
                                <p class="mb-0 whitespace-pre-line text-[13.5px] leading-[1.8] text-white/70">{{ selected.message }}</p>
                            </div>
                        </div>

                        <div class="relative mt-5 flex flex-wrap items-center gap-x-5 gap-y-1.5 font-nav text-[9.5px] font-bold uppercase tracking-[0.14em] text-white/25">
                            <span class="inline-flex items-center gap-1.5"><i class="bi bi-clock-history text-[11px] text-cyan-300/60" aria-hidden="true" /> {{ formatAdminDate(selected.created_at, true) }}</span>
                            <span class="inline-flex items-center gap-1.5"><i class="bi bi-hash text-[11px] text-cyan-300/60" aria-hidden="true" /> Message ID {{ selected.id }}</span>
                            <span class="inline-flex items-center gap-1.5"><i class="bi bi-globe2 text-[11px] text-cyan-300/60" aria-hidden="true" /> contact form</span>
                        </div>
                    </div>
                </AdminPanel>

                <AdminPanel v-else-if="!counts.all" title="Inbox Detail" subtitle="Nothing selected" icon="bi-envelope-paper" accent="cyan">
                    <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-white/10 bg-white/[0.015] px-6 py-16 text-center">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl border border-amber-400/20 bg-amber-400/10 text-2xl text-amber-300 shadow-[0_0_30px_-8px_rgba(251,191,36,0.7)]">
                            <i class="bi bi-inbox" aria-hidden="true" />
                        </span>
                        <h3 class="mb-0 mt-4 font-heading text-lg font-bold text-white">Your inbox is clear</h3>
                        <p class="mb-0 mt-1.5 max-w-sm text-[12.5px] leading-relaxed text-white/40">
                            When a visitor sends a message from the contact section, it is stored in MySQL and appears here with an unread badge.
                        </p>
                        <a href="/#contact" target="_blank" rel="noopener" :class="[adminGhostButtonClass, 'mt-5 h-10 no-underline hover:text-white']">
                            <i class="bi bi-box-arrow-up-right" aria-hidden="true" /> Preview Contact Form
                        </a>
                    </div>
                </AdminPanel>
            </div>
        </div>

        <ConfirmDialog
            :open="deleteTarget !== null"
            title="Delete this message?"
            :message="deleteMessage"
            confirm-label="Delete Message"
            :processing="deleting"
            @confirm="confirmDelete"
            @cancel="deleteTarget = null"
        />
    </AdminLayout>
</template>
