<script setup lang="ts">
import { computed, ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import AdminHero from '@/components/admin/AdminHero.vue';
import AdminPanel from '@/components/admin/AdminPanel.vue';
import AdminField from '@/components/admin/AdminField.vue';
import AdminDrawer from '@/components/admin/AdminDrawer.vue';
import ConfirmDialog from '@/components/admin/ConfirmDialog.vue';
import IconField from '@/components/admin/IconField.vue';
import ToggleSwitch from '@/components/admin/ToggleSwitch.vue';
import type { NavItem, SocialLink } from '@/types/site';
import {
    adminGhostButtonClass,
    adminInputClass,
    adminMiniButtonClass,
    adminPrimaryButtonClass,
} from '@/lib/admin';

const props = defineProps<{
    navItems: NavItem[];
    socialLinks: SocialLink[];
}>();

const liveNav = computed(() => props.navItems.filter((item) => item.is_published).length);
const liveSocials = computed(() => props.socialLinks.filter((link) => link.is_published).length);

/* ------------------------------ Nav items -------------------------------- */

const navDrawerOpen = ref(false);
const editingNav = ref<NavItem | null>(null);

const navForm = useForm({
    section_id: '',
    label: '',
    icon: 'bi-circle',
    position: 0,
    is_published: true,
});

function onNavLabelInput(event: Event): void {
    if (editingNav.value) return;
    const label = (event.target as HTMLInputElement).value;
    if (navForm.section_id.trim() === '') {
        navForm.section_id = label
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '')
            .slice(0, 60);
    }
}

function openCreateNav(): void {
    editingNav.value = null;
    navForm.defaults({
        section_id: '',
        label: '',
        icon: 'bi-circle',
        position: (props.navItems[props.navItems.length - 1]?.position ?? 0) + 1,
        is_published: true,
    });
    navForm.reset();
    navForm.clearErrors();
    navDrawerOpen.value = true;
}

function openEditNav(item: NavItem): void {
    editingNav.value = item;
    navForm.defaults({
        section_id: item.section_id,
        label: item.label,
        icon: item.icon,
        position: item.position,
        is_published: item.is_published,
    });
    navForm.reset();
    navForm.clearErrors();
    navDrawerOpen.value = true;
}

function submitNav(): void {
    if (editingNav.value) {
        navForm.put(`/admin/navigation/items/${editingNav.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                navDrawerOpen.value = false;
            },
        });
        return;
    }

    navForm.post('/admin/navigation/items', {
        preserveScroll: true,
        onSuccess: () => {
            navDrawerOpen.value = false;
        },
    });
}

/* ------------------------------ Social links ------------------------------ */

const socialDrawerOpen = ref(false);
const editingSocial = ref<SocialLink | null>(null);

const socialForm = useForm({
    label: '',
    icon: 'bi-link-45deg',
    url: '',
    position: 0,
    is_published: true,
});

function openCreateSocial(): void {
    editingSocial.value = null;
    socialForm.defaults({
        label: '',
        icon: 'bi-link-45deg',
        url: '',
        position: (props.socialLinks[props.socialLinks.length - 1]?.position ?? 0) + 1,
        is_published: true,
    });
    socialForm.reset();
    socialForm.clearErrors();
    socialDrawerOpen.value = true;
}

function openEditSocial(link: SocialLink): void {
    editingSocial.value = link;
    socialForm.defaults({
        label: link.label,
        icon: link.icon,
        url: link.url,
        position: link.position,
        is_published: link.is_published,
    });
    socialForm.reset();
    socialForm.clearErrors();
    socialDrawerOpen.value = true;
}

function submitSocial(): void {
    if (editingSocial.value) {
        socialForm.put(`/admin/navigation/socials/${editingSocial.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                socialDrawerOpen.value = false;
            },
        });
        return;
    }

    socialForm.post('/admin/navigation/socials', {
        preserveScroll: true,
        onSuccess: () => {
            socialDrawerOpen.value = false;
        },
    });
}

/* --------------------------- Quick publish toggles ------------------------ */

const togglingKey = ref<string | null>(null);

function toggleNavPublished(item: NavItem): void {
    if (togglingKey.value) return;
    togglingKey.value = `nav-${item.id}`;
    router.put(
        `/admin/navigation/items/${item.id}`,
        { is_published: !item.is_published },
        {
            preserveScroll: true,
            preserveState: true,
            onFinish: () => {
                togglingKey.value = null;
            },
        },
    );
}

function toggleSocialPublished(link: SocialLink): void {
    if (togglingKey.value) return;
    togglingKey.value = `social-${link.id}`;
    router.put(
        `/admin/navigation/socials/${link.id}`,
        { is_published: !link.is_published },
        {
            preserveScroll: true,
            preserveState: true,
            onFinish: () => {
                togglingKey.value = null;
            },
        },
    );
}

/* -------------------------------- Deletion -------------------------------- */

interface DeleteTarget {
    kind: 'nav' | 'social';
    id: number;
    label: string;
}

const deleteTarget = ref<DeleteTarget | null>(null);
const deleting = ref(false);

const deleteTitle = computed(() =>
    deleteTarget.value?.kind === 'social' ? 'Delete social link?' : 'Delete navigation item?',
);

const deleteMessage = computed(() => {
    const target = deleteTarget.value;
    if (!target) return '';
    if (target.kind === 'social') {
        return `The “${target.label}” social link will be removed from the sidebar and footer social icons.`;
    }
    return `“${target.label}” will be removed from the sidebar navigation menu on the public site.`;
});

function confirmDelete(): void {
    const target = deleteTarget.value;
    if (!target || deleting.value) return;

    deleting.value = true;
    const url =
        target.kind === 'nav'
            ? `/admin/navigation/items/${target.id}`
            : `/admin/navigation/socials/${target.id}`;

    router.delete(url, {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            deleteTarget.value = null;
        },
    });
}

function displayUrl(url: string): string {
    return url.replace(/^https?:\/\//i, '').replace(/^www\./i, '').replace(/\/$/, '');
}
</script>

<template>
    <AdminLayout title="Navigation & Socials">
        <div class="mx-auto max-w-[1480px] space-y-6">
            <AdminHero
                eyebrow="System · Wayfinding"
                title="Navigation & Socials"
                subtitle="Control the fixed sidebar section menu and social profile links. Position numbers decide display order — lower numbers appear first."
                icon="bi-compass-fill"
                accent="cyan"
            >
                <template #actions>
                    <button type="button" :class="[adminGhostButtonClass, 'h-11']" @click="openCreateSocial">
                        <i class="bi bi-link-45deg" aria-hidden="true" /> Add Social Link
                    </button>
                    <button type="button" :class="[adminPrimaryButtonClass, 'h-11']" @click="openCreateNav">
                        <i class="bi bi-plus-lg" aria-hidden="true" /> Add Nav Item
                    </button>
                </template>
                <template #stats>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-compass text-cyan-300" aria-hidden="true" /> {{ props.navItems.length }} nav items · {{ liveNav }} live
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-share text-violet-300" aria-hidden="true" /> {{ props.socialLinks.length }} social links · {{ liveSocials }} live
                    </span>
                </template>
            </AdminHero>

            <div class="grid items-start gap-6 xl:grid-cols-2">
                <!-- Navigation -->
                <AdminPanel title="Sidebar Navigation" subtitle="Section links inside the public sidebar menu" icon="bi-compass" accent="cyan">
                    <template #actions>
                        <button type="button" :class="[adminPrimaryButtonClass, 'h-9 px-4 text-[10.5px]']" @click="openCreateNav">
                            <i class="bi bi-plus-lg" aria-hidden="true" /> Add Item
                        </button>
                    </template>

                    <div v-if="props.navItems.length" class="space-y-2.5">
                        <article
                            v-for="item in props.navItems"
                            :key="item.id"
                            class="group flex items-center gap-3 rounded-2xl border border-white/[0.07] bg-white/[0.022] p-3 transition-all duration-300 hover:border-cyan-400/25 hover:bg-white/[0.04]"
                        >
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-white/[0.07] bg-white/[0.03] font-nav text-[10px] font-bold tabular-nums text-white/35">
                                {{ String(item.position).padStart(2, '0') }}
                            </span>
                            <span
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border text-[16px] transition-all duration-300"
                                :class="
                                    item.is_published
                                        ? 'border-cyan-400/25 bg-cyan-400/10 text-cyan-200 shadow-[0_0_22px_-8px_rgba(34,211,238,0.8)]'
                                        : 'border-white/[0.07] bg-white/[0.03] text-white/30'
                                "
                                aria-hidden="true"
                            >
                                <i class="bi" :class="item.icon" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="mb-0 truncate text-[13.5px] font-bold" :class="item.is_published ? 'text-white/90' : 'text-white/45'">
                                    {{ item.label }}
                                </p>
                                <p class="mb-0 mt-0.5 truncate font-nav text-[9.5px] font-bold uppercase tracking-[0.14em] text-white/25">
                                    section #{{ item.section_id }} · pos {{ item.position }}
                                </p>
                            </div>
                            <div class="flex shrink-0 items-center gap-1.5">
                                <button
                                    type="button"
                                    class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-lg border px-2.5 font-nav text-[9px] font-bold uppercase tracking-[0.12em] transition disabled:opacity-50"
                                    :class="
                                        item.is_published
                                            ? 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200 hover:bg-emerald-400/20'
                                            : 'border-white/[0.08] bg-white/[0.03] text-white/35 hover:border-white/20 hover:text-white/70'
                                    "
                                    :disabled="togglingKey === `nav-${item.id}`"
                                    :aria-label="`Toggle ${item.label} visibility`"
                                    @click="toggleNavPublished(item)"
                                >
                                    <span class="h-1.5 w-1.5 rounded-full" :class="item.is_published ? 'bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.9)]' : 'bg-white/30'" aria-hidden="true" />
                                    {{ item.is_published ? 'Live' : 'Hidden' }}
                                </button>
                                <button type="button" :class="adminMiniButtonClass" aria-label="Edit navigation item" @click="openEditNav(item)">
                                    <i class="bi bi-pencil" aria-hidden="true" />
                                </button>
                                <button
                                    type="button"
                                    :class="[adminMiniButtonClass, 'hover:!border-rose-400/40 hover:!bg-rose-500/10 hover:!text-rose-200']"
                                    aria-label="Delete navigation item"
                                    @click="deleteTarget = { kind: 'nav', id: item.id, label: item.label }"
                                >
                                    <i class="bi bi-trash3" aria-hidden="true" />
                                </button>
                            </div>
                        </article>
                    </div>

                    <div v-else class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-white/10 bg-white/[0.015] px-6 py-12 text-center">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl border border-white/[0.08] bg-white/[0.03] text-xl text-cyan-300/50">
                            <i class="bi bi-compass" aria-hidden="true" />
                        </span>
                        <p class="mb-0 mt-3 text-[13px] font-semibold text-white/60">No navigation items</p>
                        <p class="mb-0 mt-1 text-[11.5px] text-white/30">Add section links like Home, About, Skills and Contact.</p>
                        <button type="button" :class="[adminPrimaryButtonClass, 'mt-4 h-9']" @click="openCreateNav">
                            <i class="bi bi-plus-lg" aria-hidden="true" /> Add Nav Item
                        </button>
                    </div>
                </AdminPanel>

                <!-- Socials -->
                <AdminPanel title="Social Links" subtitle="Profile links shown as social icons on the public site" icon="bi-share" accent="violet">
                    <template #actions>
                        <button type="button" :class="[adminPrimaryButtonClass, 'h-9 px-4 text-[10.5px]']" @click="openCreateSocial">
                            <i class="bi bi-plus-lg" aria-hidden="true" /> Add Link
                        </button>
                    </template>

                    <div v-if="props.socialLinks.length" class="space-y-2.5">
                        <article
                            v-for="link in props.socialLinks"
                            :key="link.id"
                            class="group flex items-center gap-3 rounded-2xl border border-white/[0.07] bg-white/[0.022] p-3 transition-all duration-300 hover:border-violet-400/25 hover:bg-white/[0.04]"
                        >
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-white/[0.07] bg-white/[0.03] font-nav text-[10px] font-bold tabular-nums text-white/35">
                                {{ String(link.position).padStart(2, '0') }}
                            </span>
                            <span
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border text-[17px] transition-all duration-300"
                                :class="
                                    link.is_published
                                        ? 'border-violet-400/25 bg-violet-400/10 text-violet-200 shadow-[0_0_22px_-8px_rgba(167,139,250,0.8)]'
                                        : 'border-white/[0.07] bg-white/[0.03] text-white/30'
                                "
                                aria-hidden="true"
                            >
                                <i class="bi" :class="link.icon" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="mb-0 truncate text-[13.5px] font-bold" :class="link.is_published ? 'text-white/90' : 'text-white/45'">
                                    {{ link.label }}
                                </p>
                                <p class="mb-0 mt-0.5 truncate text-[11px] text-white/30">{{ displayUrl(link.url) }}</p>
                            </div>
                            <div class="flex shrink-0 items-center gap-1.5">
                                <a
                                    v-if="link.is_published && link.url"
                                    :href="link.url"
                                    target="_blank"
                                    rel="noopener"
                                    :class="adminMiniButtonClass"
                                    aria-label="Open social link"
                                >
                                    <i class="bi bi-box-arrow-up-right" aria-hidden="true" />
                                </a>
                                <button
                                    type="button"
                                    class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-lg border px-2.5 font-nav text-[9px] font-bold uppercase tracking-[0.12em] transition disabled:opacity-50"
                                    :class="
                                        link.is_published
                                            ? 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200 hover:bg-emerald-400/20'
                                            : 'border-white/[0.08] bg-white/[0.03] text-white/35 hover:border-white/20 hover:text-white/70'
                                    "
                                    :disabled="togglingKey === `social-${link.id}`"
                                    :aria-label="`Toggle ${link.label} visibility`"
                                    @click="toggleSocialPublished(link)"
                                >
                                    <span class="h-1.5 w-1.5 rounded-full" :class="link.is_published ? 'bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.9)]' : 'bg-white/30'" aria-hidden="true" />
                                    {{ link.is_published ? 'Live' : 'Hidden' }}
                                </button>
                                <button type="button" :class="adminMiniButtonClass" aria-label="Edit social link" @click="openEditSocial(link)">
                                    <i class="bi bi-pencil" aria-hidden="true" />
                                </button>
                                <button
                                    type="button"
                                    :class="[adminMiniButtonClass, 'hover:!border-rose-400/40 hover:!bg-rose-500/10 hover:!text-rose-200']"
                                    aria-label="Delete social link"
                                    @click="deleteTarget = { kind: 'social', id: link.id, label: link.label }"
                                >
                                    <i class="bi bi-trash3" aria-hidden="true" />
                                </button>
                            </div>
                        </article>
                    </div>

                    <div v-else class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-white/10 bg-white/[0.015] px-6 py-12 text-center">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl border border-white/[0.08] bg-white/[0.03] text-xl text-violet-300/50">
                            <i class="bi bi-share" aria-hidden="true" />
                        </span>
                        <p class="mb-0 mt-3 text-[13px] font-semibold text-white/60">No social links</p>
                        <p class="mb-0 mt-1 text-[11.5px] text-white/30">Add GitHub, LinkedIn or any profile you want to showcase.</p>
                        <button type="button" :class="[adminPrimaryButtonClass, 'mt-4 h-9']" @click="openCreateSocial">
                            <i class="bi bi-plus-lg" aria-hidden="true" /> Add Social Link
                        </button>
                    </div>
                </AdminPanel>
            </div>
        </div>

        <!-- Nav item drawer -->
        <AdminDrawer
            :open="navDrawerOpen"
            :title="editingNav ? 'Edit Navigation Item' : 'New Navigation Item'"
            eyebrow="Sidebar Menu"
            icon="bi-compass"
            size="md"
            @close="navDrawerOpen = false"
        >
            <form id="nav-form" class="space-y-5" @submit.prevent="submitNav">
                <AdminField label="Label" for-id="nav-label" :error="navForm.errors.label" required>
                    <input id="nav-label" v-model="navForm.label" type="text" placeholder="e.g. Portfolio" :class="adminInputClass" @input="onNavLabelInput" />
                </AdminField>
                <AdminField
                    label="Section ID"
                    for-id="nav-section"
                    :error="navForm.errors.section_id"
                    hint="Anchor / nav key, lowercase with dashes"
                    required
                >
                    <input id="nav-section" v-model="navForm.section_id" type="text" placeholder="portfolio" :class="adminInputClass" />
                </AdminField>
                <AdminField label="Icon (Bootstrap Icons class)" for-id="nav-icon" :error="navForm.errors.icon">
                    <IconField id="nav-icon" v-model="navForm.icon" placeholder="bi-briefcase" />
                </AdminField>
                <div class="grid gap-5 sm:grid-cols-2">
                    <AdminField label="Position" for-id="nav-position" :error="navForm.errors.position" hint="Lower = first">
                        <input id="nav-position" v-model.number="navForm.position" type="number" min="0" max="9999" :class="adminInputClass" />
                    </AdminField>
                    <div class="flex items-end pb-1">
                        <div class="w-full rounded-xl border border-white/[0.07] bg-white/[0.025] px-4 py-3">
                            <ToggleSwitch v-model="navForm.is_published" label="Published" description="Visible in sidebar" />
                        </div>
                    </div>
                </div>
            </form>
            <template #footer>
                <div class="flex items-center justify-end gap-2.5">
                    <button type="button" :class="[adminGhostButtonClass, 'h-10']" @click="navDrawerOpen = false">Cancel</button>
                    <button type="submit" form="nav-form" :class="[adminPrimaryButtonClass, 'h-10']" :disabled="navForm.processing">
                        <span v-if="navForm.processing" class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" aria-hidden="true" />
                        <i v-else class="bi bi-check2-circle" aria-hidden="true" />
                        {{ navForm.processing ? 'Saving...' : editingNav ? 'Update Item' : 'Create Item' }}
                    </button>
                </div>
            </template>
        </AdminDrawer>

        <!-- Social link drawer -->
        <AdminDrawer
            :open="socialDrawerOpen"
            :title="editingSocial ? 'Edit Social Link' : 'New Social Link'"
            eyebrow="Social Presence"
            icon="bi-share"
            size="md"
            @close="socialDrawerOpen = false"
        >
            <form id="social-form" class="space-y-5" @submit.prevent="submitSocial">
                <div class="grid gap-5 sm:grid-cols-2">
                    <AdminField label="Label" for-id="social-label" :error="socialForm.errors.label" required>
                        <input id="social-label" v-model="socialForm.label" type="text" placeholder="e.g. GitHub" :class="adminInputClass" />
                    </AdminField>
                    <AdminField label="Icon" for-id="social-icon" :error="socialForm.errors.icon">
                        <IconField id="social-icon" v-model="socialForm.icon" placeholder="bi-github" />
                    </AdminField>
                </div>
                <AdminField label="Profile URL" for-id="social-url" :error="socialForm.errors.url" required>
                    <input id="social-url" v-model="socialForm.url" type="url" placeholder="https://github.com/username" :class="adminInputClass" />
                </AdminField>
                <div class="grid gap-5 sm:grid-cols-2">
                    <AdminField label="Position" for-id="social-position" :error="socialForm.errors.position" hint="Lower = first">
                        <input id="social-position" v-model.number="socialForm.position" type="number" min="0" max="9999" :class="adminInputClass" />
                    </AdminField>
                    <div class="flex items-end pb-1">
                        <div class="w-full rounded-xl border border-white/[0.07] bg-white/[0.025] px-4 py-3">
                            <ToggleSwitch v-model="socialForm.is_published" label="Published" description="Show on public site" />
                        </div>
                    </div>
                </div>
            </form>
            <template #footer>
                <div class="flex items-center justify-end gap-2.5">
                    <button type="button" :class="[adminGhostButtonClass, 'h-10']" @click="socialDrawerOpen = false">Cancel</button>
                    <button type="submit" form="social-form" :class="[adminPrimaryButtonClass, 'h-10']" :disabled="socialForm.processing">
                        <span v-if="socialForm.processing" class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" aria-hidden="true" />
                        <i v-else class="bi bi-check2-circle" aria-hidden="true" />
                        {{ socialForm.processing ? 'Saving...' : editingSocial ? 'Update Link' : 'Create Link' }}
                    </button>
                </div>
            </template>
        </AdminDrawer>

        <ConfirmDialog
            :open="deleteTarget !== null"
            :title="deleteTitle"
            :message="deleteMessage"
            :processing="deleting"
            @confirm="confirmDelete"
            @cancel="deleteTarget = null"
        />
    </AdminLayout>
</template>
