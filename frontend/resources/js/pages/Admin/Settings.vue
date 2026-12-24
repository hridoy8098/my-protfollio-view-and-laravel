<script setup lang="ts">
import { computed, ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import AdminHero from '@/components/admin/AdminHero.vue';
import AdminPanel from '@/components/admin/AdminPanel.vue';
import AdminField from '@/components/admin/AdminField.vue';
import ListEditor from '@/components/admin/ListEditor.vue';
import MediaField from '@/components/admin/MediaField.vue';
import ToggleSwitch from '@/components/admin/ToggleSwitch.vue';
import type { SectionSubtitles, SiteSettings, ThemeSettings } from '@/types/site';
import {
    adminGhostButtonClass,
    adminInputClass,
    adminPrimaryButtonClass,
    adminSelectClass,
    adminTextareaClass,
    formatAdminDate,
} from '@/lib/admin';

const props = defineProps<{
    theme: ThemeSettings;
    settings: SiteSettings;
    fonts: string[];
}>();

type ThemeForm = Omit<ThemeSettings, 'updated_at'>;
type ThemeColorKey = Exclude<
    keyof ThemeForm,
    'hero_overlay_opacity' | 'font_heading' | 'font_body' | 'font_nav'
>;

function cloneData<T>(value: T): T {
    return JSON.parse(JSON.stringify(value)) as T;
}

/* -------------------------------- Metadata ------------------------------- */

const THEME_COLORS: Array<{ key: ThemeColorKey; label: string; hint: string }> = [
    { key: 'accent', label: 'Accent', hint: 'Primary interactive highlight' },
    { key: 'accent_dark', label: 'Accent Dark', hint: 'Hover states & deep gradients' },
    { key: 'accent_soft', label: 'Accent Soft', hint: 'Soft tints, chips & backgrounds' },
    { key: 'navy', label: 'Navy', hint: 'Sidebar & dark surfaces' },
    { key: 'navy_light', label: 'Navy Light', hint: 'Elevated dark cards' },
    { key: 'heading', label: 'Heading', hint: 'Headings on light areas' },
    { key: 'body', label: 'Body', hint: 'Default reading text' },
    { key: 'light', label: 'Light', hint: 'Light section background' },
    { key: 'navm', label: 'Nav Muted', hint: 'Muted navigation text' },
    { key: 'danger', label: 'Danger', hint: 'Errors & destructive states' },
    { key: 'success', label: 'Success', hint: 'Confirmations & positive states' },
];

const FONT_LABELS: Record<string, string> = {
    raleway: 'Raleway',
    roboto: 'Roboto',
    poppins: 'Poppins',
    inter: 'Inter',
    playfair: 'Playfair Display',
    lora: 'Lora',
    space: 'Space Grotesk',
};

function fontLabel(font: string): string {
    return FONT_LABELS[font] ?? font.charAt(0).toUpperCase() + font.slice(1);
}

const SECTION_SUBTITLE_FIELDS: Array<{
    key: keyof SectionSubtitles;
    label: string;
    icon: string;
}> = [
    { key: 'about', label: 'About', icon: 'bi-person' },
    { key: 'skills', label: 'Skills', icon: 'bi-lightning-charge' },
    { key: 'resume', label: 'Resume', icon: 'bi-file-earmark-text' },
    { key: 'portfolio', label: 'Portfolio', icon: 'bi-kanban' },
    { key: 'blog', label: 'Blog', icon: 'bi-journal-richtext' },
    { key: 'services', label: 'Services', icon: 'bi-briefcase' },
    { key: 'contact', label: 'Contact', icon: 'bi-envelope' },
];

const CONTACT_ERROR_FIELDS: Array<{ key: string; label: string; hint: string }> = [
    { key: 'name_required', label: 'Name · required', hint: 'Shown when the name field is empty.' },
    { key: 'name_min', label: 'Name · too short', hint: 'Shown when the name is under 2 characters.' },
    { key: 'email_required', label: 'Email · required', hint: 'Shown when the email field is empty.' },
    { key: 'email_invalid', label: 'Email · invalid', hint: 'Shown when the email format is invalid.' },
    { key: 'subject_required', label: 'Subject · required', hint: 'Shown when the subject field is empty.' },
    { key: 'subject_min', label: 'Subject · too short', hint: 'Shown when the subject is under 3 characters.' },
    { key: 'message_required', label: 'Message · required', hint: 'Shown when the message field is empty.' },
    { key: 'message_min', label: 'Message · too short', hint: 'Shown when the message is under 10 characters.' },
];

/* --------------------------------- Tabs ---------------------------------- */

type TabKey = 'theme' | 'meta' | 'hero' | 'footer' | 'subtitles' | 'resume' | 'service' | 'contact';

const TABS: Array<{ key: TabKey; label: string; icon: string }> = [
    { key: 'theme', label: 'Theme Studio', icon: 'bi-palette-fill' },
    { key: 'meta', label: 'SEO & Meta', icon: 'bi-google' },
    { key: 'hero', label: 'Hero Copy', icon: 'bi-megaphone-fill' },
    { key: 'footer', label: 'Footer', icon: 'bi-layout-text-window-reverse' },
    { key: 'subtitles', label: 'Subtitles', icon: 'bi-type-h1' },
    { key: 'resume', label: 'Resume Labels', icon: 'bi-file-earmark-person-fill' },
    { key: 'service', label: 'Service Details', icon: 'bi-window-desktop' },
    { key: 'contact', label: 'Contact', icon: 'bi-chat-left-text-fill' },
];

const activeTab = ref<TabKey>('theme');

/* --------------------------------- Form ---------------------------------- */

function initialTheme(): ThemeForm {
    return {
        accent: props.theme.accent,
        accent_dark: props.theme.accent_dark,
        accent_soft: props.theme.accent_soft,
        navy: props.theme.navy,
        navy_light: props.theme.navy_light,
        heading: props.theme.heading,
        body: props.theme.body,
        light: props.theme.light,
        navm: props.theme.navm,
        danger: props.theme.danger,
        success: props.theme.success,
        hero_overlay_opacity: props.theme.hero_overlay_opacity,
        font_heading: props.theme.font_heading,
        font_body: props.theme.font_body,
        font_nav: props.theme.font_nav,
    };
}

function initialSettings(): SiteSettings {
    const source = cloneData(props.settings);
    const fieldErrorRequired: Record<string, string> = {};
    for (const field of CONTACT_ERROR_FIELDS) {
        fieldErrorRequired[field.key] = source.contact.fieldErrorRequired?.[field.key] ?? '';
    }

    return {
        meta: {
            ...source.meta,
            keywords: [...(source.meta.keywords ?? [])],
        },
        hero: { ...source.hero },
        footer: { ...source.footer },
        section_subtitles: { ...source.section_subtitles },
        resume_labels: { ...source.resume_labels },
        service_details: {
            ...source.service_details,
            checklist: [...(source.service_details.checklist ?? [])],
        },
        contact: {
            ...source.contact,
            fieldErrorRequired,
        },
    };
}

const form = useForm({
    theme: initialTheme(),
    settings: initialSettings(),
});

const isDirty = computed<boolean>(() => form.isDirty);

function resetForm(): void {
    form.reset();
    form.clearErrors();
}

function submit(): void {
    form.put('/admin/settings', {
        preserveScroll: true,
        onSuccess: () => {
            form.defaults({
                theme: cloneData(form.theme),
                settings: cloneData(form.settings),
            });
            form.reset();
            form.clearErrors();
        },
    });
}

/* --------------------------------- Colors -------------------------------- */

const HEX_PATTERN = /^#[0-9a-fA-F]{6}$/;

function isValidHex(value: string): boolean {
    return HEX_PATTERN.test(value);
}

function onColorPick(key: ThemeColorKey, event: Event): void {
    form.theme[key] = (event.target as HTMLInputElement).value.toLowerCase();
}

function onColorHex(key: ThemeColorKey, event: Event): void {
    form.theme[key] = (event.target as HTMLInputElement).value.trim();
}

/* --------------------------------- Preview -------------------------------- */

const overlayPreviewStyle = computed(() => ({
    backgroundColor: form.theme.navy,
    opacity: Math.max(0.08, form.theme.hero_overlay_opacity / 100),
}));
</script>

<template>
    <AdminLayout title="Appearance & Settings">
        <form class="mx-auto max-w-[1480px] space-y-6" novalidate @submit.prevent="submit">
            <AdminHero
                eyebrow="System · Configuration Core"
                title="Appearance & Settings"
                subtitle="Fine-tune the public theme, SEO metadata, hero copy, footer, section subtitles, resume labels, service details and contact form strings — everything saves together from one control surface."
                icon="bi-sliders2"
                accent="cyan"
            >
                <template #actions>
                    <button
                        type="button"
                        :class="[adminGhostButtonClass, 'h-11']"
                        :disabled="!isDirty || form.processing"
                        @click="resetForm"
                    >
                        <i class="bi bi-arrow-counterclockwise" aria-hidden="true" /> Reset
                    </button>
                    <button type="submit" :class="[adminPrimaryButtonClass, 'h-11']" :disabled="form.processing">
                        <span
                            v-if="form.processing"
                            class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white"
                            aria-hidden="true"
                        />
                        <i v-else class="bi bi-check2-circle" aria-hidden="true" />
                        {{ form.processing ? 'Saving...' : 'Save Settings' }}
                    </button>
                </template>

                <template #stats>
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50"
                    >
                        <i class="bi bi-palette text-cyan-300" aria-hidden="true" /> Live accent
                        <span
                            class="h-2.5 w-2.5 rounded-full ring-1 ring-white/25"
                            :style="{ backgroundColor: form.theme.accent }"
                            aria-hidden="true"
                        />
                        <span class="font-mono lowercase tracking-normal">{{ form.theme.accent }}</span>
                    </span>
                    <span
                        class="inline-flex items-center gap-2 rounded-full border px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em]"
                        :class="
                            isDirty
                                ? 'border-amber-400/25 bg-amber-400/[0.07] text-amber-200/90'
                                : 'border-emerald-400/20 bg-emerald-400/[0.06] text-emerald-200/80'
                        "
                    >
                        <span
                            class="h-1.5 w-1.5 rounded-full"
                            :class="
                                isDirty
                                    ? 'bg-amber-400 shadow-[0_0_8px_rgba(251,191,36,0.9)]'
                                    : 'bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.9)]'
                            "
                            aria-hidden="true"
                        />
                        {{ form.processing ? 'Saving changes' : isDirty ? 'Unsaved changes' : 'Everything synced' }}
                    </span>
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50"
                    >
                        <i class="bi bi-clock-history text-violet-300" aria-hidden="true" />
                        Last updated {{ formatAdminDate(props.theme.updated_at, true) }}
                    </span>
                </template>
            </AdminHero>

            <!-- Validation errors -->
            <div
                v-if="form.errors.theme || form.errors.settings"
                class="flex items-start gap-3 rounded-2xl border border-rose-400/30 bg-rose-500/10 p-4 text-[12.5px] text-rose-100"
                role="alert"
            >
                <i class="bi bi-exclamation-triangle-fill mt-0.5 shrink-0 text-rose-300" aria-hidden="true" />
                <span>{{ form.errors.theme || form.errors.settings }}</span>
            </div>

            <!-- Tabs -->
            <div class="rounded-2xl border border-white/[0.08] bg-white/[0.022] p-2 backdrop-blur-xl">
                <div class="flex gap-1.5 overflow-x-auto pb-0.5" role="tablist" aria-label="Settings sections">
                    <button
                        v-for="tab in TABS"
                        :key="tab.key"
                        type="button"
                        role="tab"
                        :aria-selected="activeTab === tab.key"
                        class="inline-flex h-10 shrink-0 cursor-pointer items-center gap-2 rounded-xl border px-3.5 text-[12px] font-bold transition-all duration-300"
                        :class="
                            activeTab === tab.key
                                ? 'border-cyan-400/40 bg-cyan-400/12 text-cyan-100 shadow-[0_0_26px_-12px_rgba(34,211,238,0.9)]'
                                : 'border-transparent text-white/45 hover:bg-white/[0.04] hover:text-white/80'
                        "
                        @click="activeTab = tab.key"
                    >
                        <i class="bi" :class="tab.icon" aria-hidden="true" />
                        {{ tab.label }}
                    </button>
                </div>
            </div>

            <!-- ============================= THEME ============================= -->
            <div v-if="activeTab === 'theme'" class="grid gap-6 xl:grid-cols-[1.15fr_0.85fr]" role="tabpanel">
                <div class="space-y-6">
                    <AdminPanel
                        title="Color Palette"
                        subtitle="Eleven CSS variables that drive the public site theme"
                        icon="bi-palette-fill"
                        accent="cyan"
                    >
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div
                                v-for="color in THEME_COLORS"
                                :key="color.key"
                                class="rounded-2xl border border-white/[0.07] bg-white/[0.022] p-3.5 transition-all duration-300 hover:border-white/15 hover:bg-white/[0.04]"
                            >
                                <div class="flex items-center gap-3">
                                    <label
                                        :for="`theme-color-${color.key}`"
                                        class="relative block h-11 w-11 shrink-0 cursor-pointer overflow-hidden rounded-xl border border-white/20 shadow-[inset_0_0_0_1px_rgba(0,0,0,0.25)] transition-transform duration-300 hover:scale-105"
                                        :style="{ backgroundColor: form.theme[color.key] }"
                                    >
                                        <input
                                            :id="`theme-color-${color.key}`"
                                            type="color"
                                            class="absolute inset-0 h-full w-full cursor-pointer opacity-0"
                                            :value="form.theme[color.key]"
                                            :aria-label="`${color.label} color picker`"
                                            @input="onColorPick(color.key, $event)"
                                        />
                                    </label>
                                    <div class="min-w-0 flex-1">
                                        <p class="mb-0 text-[12.5px] font-bold text-white/85">{{ color.label }}</p>
                                        <p class="mb-0 mt-0.5 truncate text-[10.5px] text-white/35">{{ color.hint }}</p>
                                    </div>
                                </div>
                                <input
                                    type="text"
                                    maxlength="7"
                                    spellcheck="false"
                                    :value="form.theme[color.key]"
                                    :aria-label="`${color.label} hex value`"
                                    class="mt-3 h-9 w-full rounded-lg border bg-white/[0.04] px-3 font-mono text-[12px] lowercase text-white/85 outline-none transition-all duration-300 focus:ring-4 focus:ring-cyan-400/10"
                                    :class="
                                        isValidHex(form.theme[color.key])
                                            ? 'border-white/[0.09] focus:border-cyan-400/60'
                                            : 'border-rose-400/55 focus:border-rose-400/70'
                                    "
                                    @input="onColorHex(color.key, $event)"
                                />
                                <p
                                    v-if="!isValidHex(form.theme[color.key])"
                                    class="mb-0 mt-1.5 text-[10.5px] font-medium text-rose-300"
                                >
                                    Use a 6-digit hex code like #149ddd.
                                </p>
                            </div>
                        </div>
                    </AdminPanel>

                    <AdminPanel
                        title="Typography & Hero Overlay"
                        subtitle="Font families and the darkening wash behind the hero image"
                        icon="bi-fonts"
                        accent="violet"
                    >
                        <div class="grid gap-5 lg:grid-cols-3">
                            <AdminField label="Heading font" for-id="theme-font-heading" hint="Titles">
                                <select id="theme-font-heading" v-model="form.theme.font_heading" :class="adminSelectClass">
                                    <option v-for="font in props.fonts" :key="font" :value="font">
                                        {{ fontLabel(font) }}
                                    </option>
                                </select>
                            </AdminField>
                            <AdminField label="Body font" for-id="theme-font-body" hint="Paragraphs">
                                <select id="theme-font-body" v-model="form.theme.font_body" :class="adminSelectClass">
                                    <option v-for="font in props.fonts" :key="font" :value="font">
                                        {{ fontLabel(font) }}
                                    </option>
                                </select>
                            </AdminField>
                            <AdminField label="Nav font" for-id="theme-font-nav" hint="Menus">
                                <select id="theme-font-nav" v-model="form.theme.font_nav" :class="adminSelectClass">
                                    <option v-for="font in props.fonts" :key="font" :value="font">
                                        {{ fontLabel(font) }}
                                    </option>
                                </select>
                            </AdminField>
                        </div>

                        <div class="mt-6 rounded-2xl border border-white/[0.07] bg-white/[0.022] p-4">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <p class="mb-0 text-[12.5px] font-bold text-white/85">Hero overlay opacity</p>
                                    <p class="mb-0 mt-0.5 text-[11px] text-white/35">
                                        Darkening strength over the hero background image.
                                    </p>
                                </div>
                                <span
                                    class="rounded-lg border border-violet-400/25 bg-violet-400/10 px-2.5 py-1 font-mono text-[12px] font-bold text-violet-200"
                                >
                                    {{ form.theme.hero_overlay_opacity }}%
                                </span>
                            </div>
                            <input
                                v-model.number="form.theme.hero_overlay_opacity"
                                type="range"
                                min="0"
                                max="100"
                                step="1"
                                class="mt-4 w-full cursor-pointer accent-cyan-400"
                                aria-label="Hero overlay opacity"
                            />
                            <div
                                class="mt-1 flex justify-between font-nav text-[9.5px] font-bold uppercase tracking-[0.14em] text-white/25"
                            >
                                <span>Transparent</span>
                                <span>Balanced</span>
                                <span>Opaque</span>
                            </div>
                        </div>
                    </AdminPanel>
                </div>

                <!-- Live preview -->
                <div class="space-y-6">
                    <AdminPanel
                        title="Live Theme Preview"
                        subtitle="Your palette applied to a miniature layout"
                        icon="bi-eye-fill"
                        accent="emerald"
                    >
                        <div
                            class="overflow-hidden rounded-2xl border border-white/[0.1] shadow-[0_24px_60px_-30px_rgba(0,0,0,0.85)]"
                            :style="{ backgroundColor: form.theme.light }"
                        >
                            <div class="flex min-h-[252px]">
                                <aside
                                    class="hidden w-24 shrink-0 flex-col items-center gap-2.5 px-3 py-5 sm:flex"
                                    :style="{ backgroundColor: form.theme.navy }"
                                >
                                    <span
                                        class="h-9 w-9 rounded-full"
                                        :style="{ backgroundColor: form.theme.accent }"
                                    />
                                    <span
                                        v-for="n in 4"
                                        :key="n"
                                        class="h-2 w-full rounded-full"
                                        :style="{
                                            backgroundColor: n === 1 ? form.theme.accent : form.theme.navm,
                                            opacity: n === 1 ? 1 : 0.45,
                                        }"
                                    />
                                    <span class="mt-auto flex gap-1.5">
                                        <span
                                            class="h-5 w-5 rounded-full"
                                            :style="{ backgroundColor: form.theme.navy_light }"
                                        />
                                        <span
                                            class="h-5 w-5 rounded-full"
                                            :style="{ backgroundColor: form.theme.accent_dark }"
                                        />
                                    </span>
                                </aside>

                                <div class="min-w-0 flex-1 p-5">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 font-nav text-[9.5px] font-bold uppercase tracking-[0.14em]"
                                        :style="{
                                            backgroundColor: form.theme.accent_soft,
                                            color: form.theme.accent_dark,
                                        }"
                                    >
                                        <span
                                            class="h-1.5 w-1.5 rounded-full"
                                            :style="{ backgroundColor: form.theme.accent }"
                                        />
                                        Live Theme
                                    </span>

                                    <h4
                                        class="mb-0 mt-3 text-[20px] font-bold leading-tight"
                                        :style="{ color: form.theme.heading }"
                                    >
                                        Building digital experiences.
                                    </h4>
                                    <p
                                        class="mb-0 mt-2 text-[12px] leading-relaxed"
                                        :style="{ color: form.theme.body }"
                                    >
                                        Headings, body copy and accent surfaces update live as you tune the palette.
                                    </p>

                                    <div class="mt-4 flex flex-wrap items-center gap-2">
                                        <span
                                            class="rounded-lg px-3 py-1.5 text-[11px] font-bold text-white"
                                            :style="{ backgroundColor: form.theme.accent }"
                                        >
                                            View My Work
                                        </span>
                                        <span
                                            class="rounded-lg border px-3 py-1.5 text-[11px] font-bold"
                                            :style="{
                                                borderColor: form.theme.accent,
                                                color: form.theme.accent_dark,
                                            }"
                                        >
                                            Contact Me
                                        </span>
                                        <span
                                            class="inline-flex items-center gap-1 rounded-md px-2 py-1 text-[10px] font-bold text-white"
                                            :style="{ backgroundColor: form.theme.success }"
                                        >
                                            <i class="bi bi-check2-circle" aria-hidden="true" /> Success
                                        </span>
                                        <span
                                            class="inline-flex items-center gap-1 rounded-md px-2 py-1 text-[10px] font-bold text-white"
                                            :style="{ backgroundColor: form.theme.danger }"
                                        >
                                            <i class="bi bi-exclamation-circle" aria-hidden="true" /> Danger
                                        </span>
                                    </div>

                                    <div
                                        class="mt-4 rounded-xl p-3"
                                        :style="{
                                            backgroundColor: form.theme.navy_light,
                                            color: form.theme.navm,
                                        }"
                                    >
                                        <p class="mb-0 text-[11px] leading-relaxed">
                                            Dark surface preview using Navy Light with muted navigation text.
                                        </p>
                                        <span
                                            class="mt-2 block h-1 w-14 rounded-full"
                                            :style="{ backgroundColor: form.theme.accent }"
                                        />
                                    </div>

                                    <p
                                        class="mb-0 mt-3 text-[9.5px] font-bold uppercase tracking-[0.16em]"
                                        :style="{ color: form.theme.navm }"
                                    >
                                        {{ fontLabel(form.theme.font_heading) }} · {{ fontLabel(form.theme.font_body) }} ·
                                        {{ fontLabel(form.theme.font_nav) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </AdminPanel>

                    <AdminPanel
                        title="Hero Overlay Preview"
                        subtitle="How strongly the navy wash covers the hero backdrop"
                        icon="bi-brightness-high-fill"
                        accent="amber"
                    >
                        <div
                            class="relative flex h-36 items-end overflow-hidden rounded-2xl border border-white/[0.1] bg-[radial-gradient(120%_120%_at_15%_10%,#1d4ed8_0%,#0e7490_38%,#111827_100%)] p-4"
                        >
                            <div
                                class="absolute inset-0"
                                :style="overlayPreviewStyle"
                                aria-hidden="true"
                            />
                            <div class="relative">
                                <p class="mb-1 font-nav text-[9.5px] font-bold uppercase tracking-[0.2em] text-white/60">
                                    Hello, I'm
                                </p>
                                <p class="mb-0 text-[18px] font-bold leading-tight text-white">Your Name</p>
                                <p class="mb-0 mt-1 text-[11.5px] text-white/65">Full-Stack Developer & AI/ML Engineer</p>
                            </div>
                            <span
                                class="absolute right-3 top-3 rounded-lg border border-white/15 bg-black/30 px-2 py-1 font-mono text-[10px] font-bold text-white/75 backdrop-blur-sm"
                            >
                                {{ form.theme.hero_overlay_opacity }}%
                            </span>
                        </div>
                    </AdminPanel>
                </div>
            </div>

            <!-- ============================== META ============================= -->
            <div v-else-if="activeTab === 'meta'" class="grid gap-6 xl:grid-cols-2" role="tabpanel">
                <AdminPanel
                    title="Search Engine Identity"
                    subtitle="Title, description and indexing hints for search engines"
                    icon="bi-google"
                    accent="cyan"
                >
                    <div class="space-y-5">
                        <AdminField label="Site title" for-id="set-site-title" hint="Browser tab & search title">
                            <input
                                id="set-site-title"
                                v-model="form.settings.meta.site_title"
                                type="text"
                                placeholder="Hridoy Hussain - Full-Stack Developer"
                                :class="adminInputClass"
                            />
                        </AdminField>

                        <AdminField label="Meta description" for-id="set-description" hint="~160 chars recommended">
                            <textarea
                                id="set-description"
                                v-model="form.settings.meta.description"
                                rows="4"
                                placeholder="Short description shown under the title in search results..."
                                :class="adminTextareaClass"
                            />
                        </AdminField>

                        <div>
                            <p class="mb-1.5 font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45">
                                Keywords
                            </p>
                            <ListEditor
                                v-model="form.settings.meta.keywords"
                                placeholder="e.g. Laravel developer"
                                add-label="Add keyword"
                                empty-text="No keywords yet."
                            />
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <AdminField label="Canonical URL" for-id="set-canonical" hint="Preferred page address">
                                <input
                                    id="set-canonical"
                                    v-model="form.settings.meta.canonical_url"
                                    type="url"
                                    placeholder="https://example.com"
                                    :class="adminInputClass"
                                />
                            </AdminField>
                            <AdminField label="Language code" for-id="set-lang" hint="e.g. en, bn">
                                <input
                                    id="set-lang"
                                    v-model="form.settings.meta.lang"
                                    type="text"
                                    placeholder="en"
                                    :class="adminInputClass"
                                />
                            </AdminField>
                        </div>
                    </div>
                </AdminPanel>

                <AdminPanel
                    title="Social Share & Icons"
                    subtitle="Open Graph card metadata plus browser and Apple touch icons"
                    icon="bi-share-fill"
                    accent="violet"
                >
                    <div class="space-y-5">
                        <AdminField label="OG title" for-id="set-og-title" hint="Defaults to the site title when blank">
                            <input
                                id="set-og-title"
                                v-model="form.settings.meta.og_title"
                                type="text"
                                placeholder="Hridoy Hussain — Portfolio"
                                :class="adminInputClass"
                            />
                        </AdminField>

                        <AdminField label="OG description" for-id="set-og-desc">
                            <textarea
                                id="set-og-desc"
                                v-model="form.settings.meta.og_description"
                                rows="3"
                                placeholder="Text shown when the site is shared on social platforms..."
                                :class="adminTextareaClass"
                            />
                        </AdminField>

                        <AdminField label="Share image (OG image)" hint="1200 × 630 recommended">
                            <MediaField
                                v-model="form.settings.meta.og_image"
                                folder="settings"
                                preview="banner"
                                placeholder="/og-image.jpg"
                            />
                        </AdminField>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <AdminField label="Favicon" hint="Square PNG / WebP / GIF">
                                <MediaField
                                    v-model="form.settings.meta.favicon_url"
                                    folder="settings"
                                    preview="square"
                                    placeholder="/icon.png"
                                />
                            </AdminField>
                            <AdminField label="Apple touch icon" hint="180 × 180 recommended">
                                <MediaField
                                    v-model="form.settings.meta.apple_icon_url"
                                    folder="settings"
                                    preview="square"
                                    placeholder="/apple-icon.png"
                                />
                            </AdminField>
                        </div>
                    </div>
                </AdminPanel>
            </div>

            <!-- ============================== HERO ============================= -->
            <div v-else-if="activeTab === 'hero'" class="grid gap-6 xl:grid-cols-[1.1fr_0.9fr]" role="tabpanel">
                <AdminPanel
                    title="Hero Copy & Calls to Action"
                    subtitle="Text fragments around the animated hero headline and its action buttons"
                    icon="bi-megaphone-fill"
                    accent="violet"
                >
                    <div class="grid gap-5 sm:grid-cols-2">
                        <AdminField label="Greeting prefix" for-id="set-hello-prefix" hint="Before the name">
                            <input
                                id="set-hello-prefix"
                                v-model="form.settings.hero.hello_prefix"
                                type="text"
                                placeholder="Hello, I'm"
                                :class="adminInputClass"
                            />
                        </AdminField>
                        <AdminField label="Typed prefix" for-id="set-typed-prefix" hint="Before the looping roles">
                            <input
                                id="set-typed-prefix"
                                v-model="form.settings.hero.typed_prefix"
                                type="text"
                                placeholder="I'm a"
                                :class="adminInputClass"
                            />
                        </AdminField>
                        <AdminField label="Primary button label" for-id="set-primary-label">
                            <input
                                id="set-primary-label"
                                v-model="form.settings.hero.primary_label"
                                type="text"
                                placeholder="View My Work"
                                :class="adminInputClass"
                            />
                        </AdminField>
                        <AdminField label="Primary button link" for-id="set-primary-link" hint="Relative or absolute URL">
                            <input
                                id="set-primary-link"
                                v-model="form.settings.hero.primary_link"
                                type="text"
                                placeholder="/#portfolio"
                                :class="adminInputClass"
                            />
                        </AdminField>
                        <AdminField label="CV button label" for-id="set-cv-label">
                            <input
                                id="set-cv-label"
                                v-model="form.settings.hero.cv_label"
                                type="text"
                                placeholder="Download CV"
                                :class="adminInputClass"
                            />
                        </AdminField>
                        <AdminField
                            label="CV fallback label"
                            for-id="set-cv-soon-label"
                            hint="Shown when no CV file is uploaded"
                        >
                            <input
                                id="set-cv-soon-label"
                                v-model="form.settings.hero.cv_soon_label"
                                type="text"
                                placeholder="(soon)"
                                :class="adminInputClass"
                            />
                        </AdminField>
                        <AdminField label="Contact button label" for-id="set-contact-label">
                            <input
                                id="set-contact-label"
                                v-model="form.settings.hero.contact_label"
                                type="text"
                                placeholder="Contact Me"
                                :class="adminInputClass"
                            />
                        </AdminField>
                        <AdminField label="Contact button link" for-id="set-contact-link" hint="Usually the contact section">
                            <input
                                id="set-contact-link"
                                v-model="form.settings.hero.contact_link"
                                type="text"
                                placeholder="/#contact"
                                :class="adminInputClass"
                            />
                        </AdminField>
                    </div>

                    <div
                        class="mt-6 flex items-start gap-3 rounded-2xl border border-white/[0.07] bg-white/[0.022] p-4"
                    >
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-cyan-400/20 bg-cyan-400/10 text-cyan-300"
                        >
                            <i class="bi bi-info-circle" aria-hidden="true" />
                        </span>
                        <div>
                            <p class="mb-0 text-[12px] font-bold text-white/75">Name, roles, subtitle and CV file</p>
                            <p class="mb-0 mt-0.5 text-[11.5px] leading-relaxed text-white/40">
                                These live with the profile record. Update them from
                                <Link href="/admin/hero-profile" class="text-cyan-300/85 no-underline hover:text-cyan-200">
                                    Hero &amp; Profile
                                </Link>
                                .
                            </p>
                        </div>
                    </div>
                </AdminPanel>

                <AdminPanel
                    title="Hero Composition Preview"
                    subtitle="How the copy fragments assemble on the home page"
                    icon="bi-eye-fill"
                    accent="cyan"
                >
                    <div
                        class="relative overflow-hidden rounded-2xl border border-white/[0.08] bg-[linear-gradient(135deg,#071326_0%,#060f1d_55%,#120b24_100%)] p-5 sm:p-6"
                    >
                        <div
                            class="pointer-events-none absolute -right-12 -top-16 h-44 w-44 rounded-full bg-cyan-400/20 blur-[70px]"
                            aria-hidden="true"
                        />
                        <div class="relative">
                            <p class="mb-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.22em] text-cyan-300/70">
                                {{ form.settings.hero.hello_prefix || "Hello, I'm" }}
                            </p>
                            <h3 class="m-0 font-heading text-2xl font-bold leading-tight text-white">
                                Hridoy Hussain
                            </h3>
                            <p class="mb-0 mt-2 font-nav text-[13.5px] text-white/55">
                                {{ form.settings.hero.typed_prefix || "I'm a" }}
                                <span class="font-semibold text-cyan-300">Full-Stack Developer</span>
                                <span class="ml-0.5 inline-block h-[1.05em] w-[2px] translate-y-[2px] bg-cyan-300" aria-hidden="true" />
                            </p>

                            <div class="mt-5 flex flex-wrap items-center gap-2">
                                <span
                                    class="inline-flex h-9 items-center gap-1.5 rounded-full bg-linear-to-r from-cyan-400 to-blue-600 px-4 text-[11.5px] font-bold text-white shadow-[0_10px_26px_-10px_rgba(34,211,238,0.9)]"
                                >
                                    {{ form.settings.hero.primary_label || 'View My Work' }}
                                    <i class="bi bi-arrow-right text-[10px]" aria-hidden="true" />
                                </span>
                                <span
                                    class="inline-flex h-9 items-center gap-1.5 rounded-full border border-white/15 bg-white/[0.04] px-4 text-[11.5px] font-bold text-white/70"
                                >
                                    <i class="bi bi-download text-[11px]" aria-hidden="true" />
                                    {{ form.settings.hero.cv_label || 'Download CV' }}
                                </span>
                                <span
                                    class="inline-flex h-9 items-center gap-1.5 rounded-full border border-white/15 bg-white/[0.04] px-4 text-[11.5px] font-bold text-white/70"
                                >
                                    <i class="bi bi-envelope text-[11px]" aria-hidden="true" />
                                    {{ form.settings.hero.contact_label || 'Contact Me' }}
                                </span>
                            </div>
                            <p class="mb-0 mt-3 font-nav text-[9.5px] font-bold uppercase tracking-[0.14em] text-white/25">
                                CV fallback: {{ form.settings.hero.cv_soon_label || '(soon)' }} · contact →
                                {{ form.settings.hero.contact_link || '/#contact' }}
                            </p>
                        </div>
                    </div>
                </AdminPanel>
            </div>

            <!-- ============================= FOOTER ============================ -->
            <div v-else-if="activeTab === 'footer'" class="grid gap-6 xl:grid-cols-[1.05fr_0.95fr]" role="tabpanel">
                <AdminPanel
                    title="Footer Copy"
                    subtitle="Copyright line and optional credit markup at the bottom of the public site"
                    icon="bi-layout-text-window-reverse"
                    accent="emerald"
                >
                    <div class="space-y-5">
                        <AdminField label="Copyright text" for-id="set-copyright" hint="Shown after the year and name">
                            <input
                                id="set-copyright"
                                v-model="form.settings.footer.copyright_text"
                                type="text"
                                placeholder="All Rights Reserved"
                                :class="adminInputClass"
                            />
                        </AdminField>

                        <div class="rounded-2xl border border-white/[0.07] bg-white/[0.025] px-4 py-3.5">
                            <ToggleSwitch
                                v-model="form.settings.footer.show_credit"
                                label="Show theme credit"
                                description="Keep this off to hide the credit line in the footer."
                            />
                        </div>

                        <AdminField
                            label="Credit HTML"
                            for-id="set-credit-html"
                            hint="Only rendered when the credit toggle is on"
                        >
                            <textarea
                                id="set-credit-html"
                                v-model="form.settings.footer.credit_html"
                                rows="4"
                                placeholder="Optional HTML credit line..."
                                :class="adminTextareaClass"
                            />
                        </AdminField>
                    </div>
                </AdminPanel>

                <AdminPanel
                    title="Footer Preview & Links"
                    subtitle="Approximate public footer rendering with your current copy"
                    icon="bi-eye-fill"
                    accent="cyan"
                >
                    <div
                        class="rounded-2xl border border-white/[0.08] bg-[linear-gradient(135deg,#071326_0%,#050d18_100%)] px-5 py-5"
                    >
                        <div class="flex items-center gap-3">
                            <span
                                class="flex h-9 w-9 items-center justify-center rounded-xl border border-cyan-400/25 bg-cyan-400/10 text-[15px] text-cyan-300"
                            >
                                <i class="bi bi-code-slash" aria-hidden="true" />
                            </span>
                            <div class="min-w-0">
                                <p class="mb-0 text-[13px] font-bold text-white/85">
                                    © {{ new Date().getFullYear() }} Hridoy Hussain
                                </p>
                                <p class="mb-0 mt-0.5 text-[11.5px] text-white/40">
                                    {{ form.settings.footer.copyright_text || 'All Rights Reserved' }}
                                </p>
                            </div>
                        </div>
                        <div
                            v-if="form.settings.footer.show_credit"
                            class="mt-4 flex items-start gap-2 rounded-xl border border-amber-400/20 bg-amber-400/[0.06] px-3.5 py-2.5 text-[11.5px] text-amber-100/85"
                        >
                            <i class="bi bi-exclamation-triangle mt-0.5 text-amber-300" aria-hidden="true" />
                            <span>
                                Credit line is visible:
                                <span class="opacity-80">{{ form.settings.footer.credit_html || '(empty credit HTML)' }}</span>
                            </span>
                        </div>
                        <p v-else class="mb-0 mt-4 text-[11px] text-white/30">
                            Theme credit is hidden — the clean footer is shown.
                        </p>
                    </div>

                    <div class="mt-5 space-y-3">
                        <p class="mb-0 font-nav text-[10px] font-bold uppercase tracking-[0.18em] text-white/35">
                            Related surfaces
                        </p>
                        <div class="grid gap-2 sm:grid-cols-2">
                            <Link
                                href="/admin/navigation"
                                class="flex items-center gap-3 rounded-xl border border-white/[0.07] bg-white/[0.022] px-3.5 py-3 text-[12px] font-semibold text-white/65 no-underline transition-all duration-300 hover:border-cyan-400/30 hover:bg-cyan-400/[0.06] hover:text-cyan-100"
                            >
                                <i class="bi bi-compass text-cyan-300" aria-hidden="true" /> Navigation &amp; socials
                            </Link>
                            <Link
                                href="/admin/hero-profile"
                                class="flex items-center gap-3 rounded-xl border border-white/[0.07] bg-white/[0.022] px-3.5 py-3 text-[12px] font-semibold text-white/65 no-underline transition-all duration-300 hover:border-violet-400/30 hover:bg-violet-400/[0.06] hover:text-violet-100"
                            >
                                <i class="bi bi-person-badge text-violet-300" aria-hidden="true" /> Footer profile identity
                            </Link>
                        </div>
                    </div>
                </AdminPanel>
            </div>

            <!-- ============================ SUBTITLES ========================== -->
            <div v-else-if="activeTab === 'subtitles'" role="tabpanel">
                <AdminPanel
                    title="Section Subtitles"
                    subtitle="Small eyebrow labels that sit above each major heading on the one-page home layout"
                    icon="bi-type-h1"
                    accent="violet"
                >
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div
                            v-for="field in SECTION_SUBTITLE_FIELDS"
                            :key="field.key"
                            class="flex items-center gap-3 rounded-2xl border border-white/[0.07] bg-white/[0.022] p-3.5 transition-all duration-300 hover:border-white/15 focus-within:border-violet-400/35"
                        >
                            <span
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-violet-400/20 bg-violet-400/10 text-[15px] text-violet-200"
                                aria-hidden="true"
                            >
                                <i class="bi" :class="field.icon" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <label
                                    :for="`subtitle-${field.key}`"
                                    class="mb-1 block font-nav text-[10px] font-bold uppercase tracking-[0.16em] text-white/40"
                                >
                                    {{ field.label }} subtitle
                                </label>
                                <input
                                    :id="`subtitle-${field.key}`"
                                    v-model="form.settings.section_subtitles[field.key]"
                                    type="text"
                                    placeholder="Optional subtitle"
                                    :class="[adminInputClass, 'h-10 text-[13px]']"
                                />
                            </div>
                        </div>
                    </div>
                    <p class="mb-0 mt-4 flex items-start gap-2 text-[11.5px] leading-relaxed text-white/35">
                        <i class="bi bi-info-circle mt-0.5 shrink-0 text-violet-300/70" aria-hidden="true" />
                        These labels appear above the About, Skills, Resume, Portfolio, Blog, Services and Contact
                        headings. Leave a field blank to hide that subtitle.
                    </p>
                </AdminPanel>
            </div>

            <!-- ============================== RESUME =========================== -->
            <div v-else-if="activeTab === 'resume'" role="tabpanel">
                <AdminPanel
                    title="Resume Section Labels"
                    subtitle="Rename the three headings inside the resume timeline"
                    icon="bi-file-earmark-person-fill"
                    accent="sky"
                >
                    <div class="grid gap-5 lg:grid-cols-3">
                        <div class="rounded-2xl border border-white/[0.07] bg-white/[0.022] p-4">
                            <div class="mb-4 flex items-center gap-2.5">
                                <span
                                    class="flex h-9 w-9 items-center justify-center rounded-xl border border-sky-400/25 bg-sky-400/10 text-[15px] text-sky-200"
                                    aria-hidden="true"
                                >
                                    <i class="bi bi-body-text" />
                                </span>
                                <p class="mb-0 text-[12.5px] font-bold text-white/80">Summary heading</p>
                            </div>
                            <AdminField label="Heading text" for-id="set-resume-summary-heading">
                                <input
                                    id="set-resume-summary-heading"
                                    v-model="form.settings.resume_labels.summary_heading"
                                    type="text"
                                    placeholder="Summary"
                                    :class="adminInputClass"
                                />
                            </AdminField>
                        </div>

                        <div class="rounded-2xl border border-white/[0.07] bg-white/[0.022] p-4">
                            <div class="mb-4 flex items-center gap-2.5">
                                <span
                                    class="flex h-9 w-9 items-center justify-center rounded-xl border border-emerald-400/25 bg-emerald-400/10 text-[15px] text-emerald-200"
                                    aria-hidden="true"
                                >
                                    <i class="bi bi-mortarboard" />
                                </span>
                                <p class="mb-0 text-[12.5px] font-bold text-white/80">Education heading</p>
                            </div>
                            <AdminField label="Heading text" for-id="set-resume-education-heading">
                                <input
                                    id="set-resume-education-heading"
                                    v-model="form.settings.resume_labels.education_heading"
                                    type="text"
                                    placeholder="Education"
                                    :class="adminInputClass"
                                />
                            </AdminField>
                        </div>

                        <div class="rounded-2xl border border-white/[0.07] bg-white/[0.022] p-4">
                            <div class="mb-4 flex items-center gap-2.5">
                                <span
                                    class="flex h-9 w-9 items-center justify-center rounded-xl border border-violet-400/25 bg-violet-400/10 text-[15px] text-violet-200"
                                    aria-hidden="true"
                                >
                                    <i class="bi bi-briefcase" />
                                </span>
                                <p class="mb-0 text-[12.5px] font-bold text-white/80">Experience heading</p>
                            </div>
                            <AdminField label="Heading text" for-id="set-resume-experience-heading">
                                <input
                                    id="set-resume-experience-heading"
                                    v-model="form.settings.resume_labels.experience_heading"
                                    type="text"
                                    placeholder="Professional Experience"
                                    :class="adminInputClass"
                                />
                            </AdminField>
                        </div>
                    </div>

                    <p class="mb-0 mt-5 flex items-start gap-2 text-[11.5px] leading-relaxed text-white/35">
                        <i class="bi bi-info-circle mt-0.5 shrink-0 text-sky-300/70" aria-hidden="true" />
                        Timeline entries, degrees and responsibilities are edited from the
                        <Link href="/admin/resume" class="mx-1 text-sky-300/85 no-underline hover:text-sky-200">
                            Resume
                        </Link>
                        module.
                    </p>
                </AdminPanel>
            </div>

            <!-- ============================= SERVICE =========================== -->
            <div v-else-if="activeTab === 'service'" class="space-y-6" role="tabpanel">
                <div class="grid gap-6 xl:grid-cols-[1.1fr_0.9fr]">
                    <AdminPanel
                        title="Service Details Page Header"
                        subtitle="Hero copy and imagery for the dedicated service-details template"
                        icon="bi-window-desktop"
                        accent="amber"
                    >
                        <div class="grid gap-5 sm:grid-cols-2">
                            <AdminField label="Page title" for-id="set-service-page-title" hint="Browser tab & hero label">
                                <input
                                    id="set-service-page-title"
                                    v-model="form.settings.service_details.page_title"
                                    type="text"
                                    placeholder="Service Details"
                                    :class="adminInputClass"
                                />
                            </AdminField>
                            <AdminField label="Sidebar heading" for-id="set-service-sidebar-heading">
                                <input
                                    id="set-service-sidebar-heading"
                                    v-model="form.settings.service_details.sidebar_heading"
                                    type="text"
                                    placeholder="Services"
                                    :class="adminInputClass"
                                />
                            </AdminField>
                            <div class="sm:col-span-2">
                                <AdminField label="Hero heading" for-id="set-service-heading">
                                    <input
                                        id="set-service-heading"
                                        v-model="form.settings.service_details.heading"
                                        type="text"
                                        placeholder="Main headline shown on the service details page"
                                        :class="adminInputClass"
                                    />
                                </AdminField>
                            </div>
                            <div class="sm:col-span-2">
                                <AdminField label="Hero image" hint="Wide cover image">
                                    <MediaField
                                        v-model="form.settings.service_details.image_url"
                                        folder="settings"
                                        preview="banner"
                                        placeholder="/service-details.jpg"
                                    />
                                </AdminField>
                            </div>
                        </div>
                    </AdminPanel>

                    <AdminPanel
                        title="Highlight Card"
                        subtitle="Featured callout box inside the service details narrative"
                        icon="bi-stars"
                        accent="violet"
                    >
                        <div class="space-y-5">
                            <AdminField label="Highlight heading" for-id="set-service-highlight-heading">
                                <input
                                    id="set-service-highlight-heading"
                                    v-model="form.settings.service_details.highlight_heading"
                                    type="text"
                                    placeholder="Why work with me"
                                    :class="adminInputClass"
                                />
                            </AdminField>
                            <AdminField label="Highlight body" for-id="set-service-highlight-body">
                                <textarea
                                    id="set-service-highlight-body"
                                    v-model="form.settings.service_details.highlight_body"
                                    rows="5"
                                    placeholder="Short supporting statement for the highlight card..."
                                    :class="adminTextareaClass"
                                />
                            </AdminField>
                        </div>
                    </AdminPanel>
                </div>

                <AdminPanel
                    title="Service Narrative & Checklist"
                    subtitle="Long-form paragraphs and the checkmarked deliverables list"
                    icon="bi-card-text"
                    accent="cyan"
                >
                    <div class="grid gap-5 xl:grid-cols-2">
                        <AdminField label="First paragraph" for-id="set-service-paragraph">
                            <textarea
                                id="set-service-paragraph"
                                v-model="form.settings.service_details.paragraph"
                                rows="5"
                                placeholder="Opening paragraph of the service details copy..."
                                :class="adminTextareaClass"
                            />
                        </AdminField>
                        <AdminField label="Second paragraph" for-id="set-service-paragraph-2">
                            <textarea
                                id="set-service-paragraph-2"
                                v-model="form.settings.service_details.paragraph_2"
                                rows="5"
                                placeholder="Follow-up paragraph..."
                                :class="adminTextareaClass"
                            />
                        </AdminField>
                        <div class="xl:col-span-2">
                            <p class="mb-1.5 font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45">
                                Checklist items
                            </p>
                            <ListEditor
                                v-model="form.settings.service_details.checklist"
                                placeholder="e.g. Discovery workshop & technical scoping"
                                add-label="Add checklist item"
                                empty-text="No checklist items yet."
                            />
                        </div>
                    </div>

                    <p class="mb-0 mt-5 flex items-start gap-2 text-[11.5px] leading-relaxed text-white/35">
                        <i class="bi bi-info-circle mt-0.5 shrink-0 text-amber-300/70" aria-hidden="true" />
                        The individual service cards, icons and deliverables shown in the sidebar are managed in
                        <Link href="/admin/services" class="mx-1 text-amber-200/85 no-underline hover:text-amber-100">
                            Services
                        </Link>
                        .
                    </p>
                </AdminPanel>
            </div>

            <!-- ============================= CONTACT =========================== -->
            <div v-else class="space-y-6" role="tabpanel">
                <div class="grid gap-6 xl:grid-cols-2">
                    <AdminPanel
                        title="Form Labels & Feedback"
                        subtitle="Field labels, button captions and success / error banners"
                        icon="bi-chat-left-text-fill"
                        accent="cyan"
                    >
                        <div class="grid gap-5 sm:grid-cols-2">
                            <AdminField label="Name label" for-id="set-name-label">
                                <input id="set-name-label" v-model="form.settings.contact.name_label" type="text" placeholder="Name" :class="adminInputClass" />
                            </AdminField>
                            <AdminField label="Email label" for-id="set-email-label">
                                <input id="set-email-label" v-model="form.settings.contact.email_label" type="text" placeholder="Email" :class="adminInputClass" />
                            </AdminField>
                            <AdminField label="Subject label" for-id="set-subject-label">
                                <input id="set-subject-label" v-model="form.settings.contact.subject_label" type="text" placeholder="Subject" :class="adminInputClass" />
                            </AdminField>
                            <AdminField label="Message label" for-id="set-message-label">
                                <input id="set-message-label" v-model="form.settings.contact.message_label" type="text" placeholder="Message" :class="adminInputClass" />
                            </AdminField>
                            <AdminField label="Submit button label" for-id="set-submit-label">
                                <input id="set-submit-label" v-model="form.settings.contact.submit_label" type="text" placeholder="Send Message" :class="adminInputClass" />
                            </AdminField>
                            <AdminField label="Sending button label" for-id="set-sending-label" hint="While the request is in flight">
                                <input id="set-sending-label" v-model="form.settings.contact.sending_label" type="text" placeholder="Sending..." :class="adminInputClass" />
                            </AdminField>
                            <div class="sm:col-span-2">
                                <AdminField label="Success message" for-id="set-success-message">
                                    <textarea
                                        id="set-success-message"
                                        v-model="form.settings.contact.success_message"
                                        rows="2"
                                        placeholder="Thanks! Your message has been received."
                                        :class="adminTextareaClass"
                                    />
                                </AdminField>
                            </div>
                            <div class="sm:col-span-2">
                                <AdminField label="Error message" for-id="set-error-message" hint="Shown when sending fails">
                                    <textarea
                                        id="set-error-message"
                                        v-model="form.settings.contact.error_message"
                                        rows="2"
                                        placeholder="Something went wrong while sending your message..."
                                        :class="adminTextareaClass"
                                    />
                                </AdminField>
                            </div>
                        </div>
                    </AdminPanel>

                    <AdminPanel
                        title="Field Placeholders"
                        subtitle="Ghost hint text inside the four empty inputs and textarea"
                        icon="bi-input-cursor-text"
                        accent="violet"
                    >
                        <div class="space-y-5">
                            <AdminField label="Name placeholder" for-id="set-name-placeholder">
                                <input
                                    id="set-name-placeholder"
                                    v-model="form.settings.contact.name_placeholder"
                                    type="text"
                                    placeholder="Your name"
                                    :class="adminInputClass"
                                />
                            </AdminField>
                            <AdminField label="Email placeholder" for-id="set-email-placeholder">
                                <input
                                    id="set-email-placeholder"
                                    v-model="form.settings.contact.email_placeholder"
                                    type="text"
                                    placeholder="you@example.com"
                                    :class="adminInputClass"
                                />
                            </AdminField>
                            <AdminField label="Subject placeholder" for-id="set-subject-placeholder">
                                <input
                                    id="set-subject-placeholder"
                                    v-model="form.settings.contact.subject_placeholder"
                                    type="text"
                                    placeholder="What is this about?"
                                    :class="adminInputClass"
                                />
                            </AdminField>
                            <AdminField label="Message placeholder" for-id="set-message-placeholder">
                                <textarea
                                    id="set-message-placeholder"
                                    v-model="form.settings.contact.message_placeholder"
                                    rows="3"
                                    placeholder="Tell me about your project or question..."
                                    :class="adminTextareaClass"
                                />
                            </AdminField>
                        </div>
                    </AdminPanel>
                </div>

                <AdminPanel
                    title="Validation Messages"
                    subtitle="Inline helper errors shown under each field before the form is submitted"
                    icon="bi-shield-exclamation"
                    accent="emerald"
                >
                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        <AdminField
                            v-for="field in CONTACT_ERROR_FIELDS"
                            :key="field.key"
                            :label="field.label"
                            :for-id="`set-error-${field.key}`"
                            :hint="field.hint"
                        >
                            <input
                                :id="`set-error-${field.key}`"
                                v-model="form.settings.contact.fieldErrorRequired[field.key]"
                                type="text"
                                placeholder="Leave blank to use the default message"
                                :class="[adminInputClass, 'h-10 text-[12.5px]']"
                            />
                        </AdminField>
                    </div>
                </AdminPanel>
            </div>

            <!-- Sticky save dock -->
            <div class="sticky bottom-4 z-20 pt-1">
                <div
                    class="flex flex-col gap-3 rounded-2xl border border-white/[0.1] bg-[#071120]/90 px-4 py-3.5 shadow-[0_24px_80px_-20px_rgba(0,0,0,0.9),0_0_60px_-30px_rgba(34,211,238,0.45)] backdrop-blur-2xl sm:flex-row sm:items-center sm:justify-between sm:px-5"
                >
                    <div class="flex min-w-0 items-center gap-3">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border text-[15px]"
                            :class="
                                form.processing
                                    ? 'border-cyan-400/30 bg-cyan-400/10 text-cyan-300'
                                    : isDirty
                                      ? 'border-amber-400/30 bg-amber-400/10 text-amber-300'
                                      : 'border-emerald-400/25 bg-emerald-400/10 text-emerald-300'
                            "
                            aria-hidden="true"
                        >
                            <span
                                v-if="form.processing"
                                class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white"
                            />
                            <i v-else class="bi" :class="isDirty ? 'bi-exclamation-circle' : 'bi-check2-circle'" />
                        </span>
                        <div class="min-w-0">
                            <p class="mb-0 text-[12.5px] font-bold text-white/85">
                                {{ form.processing ? 'Saving configuration...' : isDirty ? 'Unsaved changes' : 'All changes saved' }}
                            </p>
                            <p class="mb-0 mt-0.5 truncate text-[11px] text-white/35">
                                {{
                                    form.processing
                                        ? 'Writing theme and content settings to MySQL.'
                                        : isDirty
                                          ? 'Save to publish the updated theme and copy to the public site.'
                                          : 'Theme and content settings are in sync with the public site.'
                                }}
                            </p>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-2.5">
                        <button
                            type="button"
                            :class="[adminGhostButtonClass, 'h-10']"
                            :disabled="!isDirty || form.processing"
                            @click="resetForm"
                        >
                            <i class="bi bi-arrow-counterclockwise" aria-hidden="true" /> Reset
                        </button>
                        <button type="submit" :class="[adminPrimaryButtonClass, 'h-10']" :disabled="form.processing">
                            <span
                                v-if="form.processing"
                                class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white"
                                aria-hidden="true"
                            />
                            <i v-else class="bi bi-check2-circle" aria-hidden="true" />
                            {{ form.processing ? 'Saving...' : 'Save Settings' }}
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </AdminLayout>
</template>
