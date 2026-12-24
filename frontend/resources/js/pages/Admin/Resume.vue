<script setup lang="ts">
import { computed, ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import AdminHero from '@/components/admin/AdminHero.vue';
import AdminPanel from '@/components/admin/AdminPanel.vue';
import AdminField from '@/components/admin/AdminField.vue';
import AdminDrawer from '@/components/admin/AdminDrawer.vue';
import ConfirmDialog from '@/components/admin/ConfirmDialog.vue';
import ListEditor from '@/components/admin/ListEditor.vue';
import ToggleSwitch from '@/components/admin/ToggleSwitch.vue';
import type { Education, Experience } from '@/types/site';
import {
    adminGhostButtonClass,
    adminInputClass,
    adminMiniButtonClass,
    adminPrimaryButtonClass,
    adminTextareaClass,
} from '@/lib/admin';

const props = defineProps<{
    summary: {
        resume_summary: string;
        resume_bullets: string[];
    };
    education: Education[];
    experience: Experience[];
}>();

const liveEducation = computed(() => props.education.filter((item) => item.is_published).length);
const liveExperience = computed(() => props.experience.filter((item) => item.is_published).length);

/* ------------------------------- Summary -------------------------------- */

const summaryForm = useForm({
    resume_summary: props.summary.resume_summary,
    resume_bullets: [...props.summary.resume_bullets],
});

function submitSummary(): void {
    summaryForm.put('/admin/resume/summary', {
        preserveScroll: true,
    });
}

/* ------------------------------- Education ------------------------------- */

const educationDrawerOpen = ref(false);
const editingEducation = ref<Education | null>(null);

const educationForm = useForm({
    degree: '',
    institution: '',
    description: '',
    position: 0,
    is_published: true,
});

function openCreateEducation(): void {
    editingEducation.value = null;
    educationForm.defaults({
        degree: '',
        institution: '',
        description: '',
        position: (props.education[props.education.length - 1]?.position ?? 0) + 1,
        is_published: true,
    });
    educationForm.reset();
    educationForm.clearErrors();
    educationDrawerOpen.value = true;
}

function openEditEducation(item: Education): void {
    editingEducation.value = item;
    educationForm.defaults({
        degree: item.degree,
        institution: item.institution,
        description: item.description,
        position: item.position,
        is_published: item.is_published,
    });
    educationForm.reset();
    educationForm.clearErrors();
    educationDrawerOpen.value = true;
}

function submitEducation(): void {
    if (editingEducation.value) {
        educationForm.put(`/admin/resume/education/${editingEducation.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                educationDrawerOpen.value = false;
            },
        });
        return;
    }

    educationForm.post('/admin/resume/education', {
        preserveScroll: true,
        onSuccess: () => {
            educationDrawerOpen.value = false;
        },
    });
}

/* ------------------------------- Experience ------------------------------ */

const experienceDrawerOpen = ref(false);
const editingExperience = ref<Experience | null>(null);

const experienceForm = useForm({
    role: '',
    organization: '',
    period: '',
    responsibilities: [] as string[],
    description: '',
    position: 0,
    is_published: true,
});

function openCreateExperience(): void {
    editingExperience.value = null;
    experienceForm.defaults({
        role: '',
        organization: '',
        period: '',
        responsibilities: [],
        description: '',
        position: (props.experience[props.experience.length - 1]?.position ?? 0) + 1,
        is_published: true,
    });
    experienceForm.reset();
    experienceForm.clearErrors();
    experienceDrawerOpen.value = true;
}

function openEditExperience(item: Experience): void {
    editingExperience.value = item;
    experienceForm.defaults({
        role: item.role,
        organization: item.organization,
        period: item.period,
        responsibilities: [...item.responsibilities],
        description: item.description,
        position: item.position,
        is_published: item.is_published,
    });
    experienceForm.reset();
    experienceForm.clearErrors();
    experienceDrawerOpen.value = true;
}

function submitExperience(): void {
    if (editingExperience.value) {
        experienceForm.put(`/admin/resume/experience/${editingExperience.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                experienceDrawerOpen.value = false;
            },
        });
        return;
    }

    experienceForm.post('/admin/resume/experience', {
        preserveScroll: true,
        onSuccess: () => {
            experienceDrawerOpen.value = false;
        },
    });
}

/* --------------------------- Quick publish toggles --------------------------- */

const togglingKey = ref<string | null>(null);

function toggleEducationPublished(item: Education): void {
    togglingKey.value = `education-${item.id}`;
    router.put(
        `/admin/resume/education/${item.id}`,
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

function toggleExperiencePublished(item: Experience): void {
    togglingKey.value = `experience-${item.id}`;
    router.put(
        `/admin/resume/experience/${item.id}`,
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

/* -------------------------------- Deletion -------------------------------- */

interface DeleteTarget {
    kind: 'education' | 'experience';
    id: number;
    label: string;
}

const deleteTarget = ref<DeleteTarget | null>(null);
const deleting = ref(false);

function askDelete(kind: DeleteTarget['kind'], id: number, label: string): void {
    deleteTarget.value = { kind, id, label };
}

const deleteMessage = computed(() =>
    deleteTarget.value
        ? `“${deleteTarget.value.label}” will be permanently removed from your resume${deleteTarget.value.kind === 'education' ? ' education' : ' experience'} timeline.`
        : '',
);

function confirmDelete(): void {
    const target = deleteTarget.value;
    if (!target || deleting.value) return;

    deleting.value = true;
    const url =
        target.kind === 'education'
            ? `/admin/resume/education/${target.id}`
            : `/admin/resume/experience/${target.id}`;

    router.delete(url, {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            deleteTarget.value = null;
        },
    });
}
</script>

<template>
    <AdminLayout title="Resume">
        <div class="mx-auto max-w-[1480px] space-y-6">
            <AdminHero
                eyebrow="Portfolio · Career Timeline"
                title="Resume & Experience"
                subtitle="Craft the resume summary, education history and professional experience timeline shown on the resume page and downloadable CV."
                icon="bi-file-earmark-text-fill"
                accent="sky"
            >
                <template #actions>
                    <button type="button" :class="[adminGhostButtonClass, 'h-11']" @click="openCreateEducation">
                        <i class="bi bi-mortarboard" aria-hidden="true" /> Add Education
                    </button>
                    <button type="button" :class="[adminPrimaryButtonClass, 'h-11']" @click="openCreateExperience">
                        <i class="bi bi-plus-lg" aria-hidden="true" /> Add Experience
                    </button>
                </template>
                <template #stats>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-mortarboard text-sky-300" aria-hidden="true" /> {{ props.education.length }} education · {{ liveEducation }} live
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-briefcase text-violet-300" aria-hidden="true" /> {{ props.experience.length }} experience · {{ liveExperience }} live
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-list-check text-cyan-300" aria-hidden="true" /> {{ props.summary.resume_bullets.length }} summary highlights
                    </span>
                </template>
            </AdminHero>

            <!-- Summary -->
            <AdminPanel title="Resume Summary" subtitle="Opening statement and quick highlight bullets at the top of the resume page" icon="bi-file-earmark-person" accent="cyan">
                <form class="space-y-5" @submit.prevent="submitSummary">
                    <div class="grid gap-5 xl:grid-cols-2">
                        <AdminField label="Summary paragraph" for-id="resume-summary" :error="summaryForm.errors.resume_summary" hint="Max 2000 characters">
                            <textarea
                                id="resume-summary"
                                v-model="summaryForm.resume_summary"
                                rows="6"
                                placeholder="A concise overview of your professional profile..."
                                :class="adminTextareaClass"
                            />
                        </AdminField>

                        <div>
                            <p class="mb-1.5 font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45">
                                Highlight bullets
                            </p>
                            <ListEditor
                                v-model="summaryForm.resume_bullets"
                                placeholder="e.g. 3+ years building full-stack products"
                                add-label="Add highlight"
                                empty-text="No highlight bullets yet."
                            />
                            <p v-if="summaryForm.errors.resume_bullets" class="mb-0 mt-1.5 text-[11.5px] font-medium text-rose-300">
                                {{ summaryForm.errors.resume_bullets }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-white/[0.06] pt-4">
                        <p class="mb-0 flex items-center gap-2 text-[11.5px] text-white/30">
                            <i class="bi bi-info-circle text-cyan-300/70" aria-hidden="true" />
                            Section headings (Summary / Education / Experience) can be renamed in Settings → Resume Labels.
                        </p>
                        <button type="submit" :class="[adminPrimaryButtonClass, 'h-10 shrink-0']" :disabled="summaryForm.processing">
                            <span v-if="summaryForm.processing" class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" aria-hidden="true" />
                            <i v-else class="bi bi-check2-circle" aria-hidden="true" />
                            {{ summaryForm.processing ? 'Saving...' : 'Save Summary' }}
                        </button>
                    </div>
                </form>
            </AdminPanel>

            <div class="grid gap-6 xl:grid-cols-2">
                <!-- Education -->
                <AdminPanel title="Education Timeline" :subtitle="`${props.education.length} entr${props.education.length === 1 ? 'y' : 'ies'} · ordered by position`" icon="bi-mortarboard-fill" accent="sky">
                    <template #actions>
                        <button type="button" :class="[adminPrimaryButtonClass, 'h-9 px-4 text-[10.5px]']" @click="openCreateEducation">
                            <i class="bi bi-plus-lg" aria-hidden="true" /> Add
                        </button>
                    </template>

                    <div v-if="props.education.length" class="space-y-3">
                        <article
                            v-for="(item, index) in props.education"
                            :key="item.id"
                            class="group relative overflow-hidden rounded-2xl border border-white/[0.07] bg-white/[0.022] p-4 pl-5 transition-all duration-300 hover:border-sky-400/25 hover:bg-white/[0.04]"
                        >
                            <span class="absolute inset-y-4 left-0 w-[3px] rounded-r-full bg-linear-to-b from-sky-400 to-cyan-500 shadow-[0_0_12px_rgba(56,189,248,0.7)]" aria-hidden="true" />
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 items-start gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-sky-400/25 bg-sky-400/10 font-nav text-[11px] font-bold text-sky-200">
                                        {{ String(index + 1).padStart(2, '0') }}
                                    </span>
                                    <div class="min-w-0">
                                        <h4 class="m-0 text-[14px] font-bold leading-snug text-white">{{ item.degree }}</h4>
                                        <p class="mb-0 mt-0.5 text-[12px] font-semibold text-sky-200/70">{{ item.institution }}</p>
                                    </div>
                                </div>
                                <div class="flex shrink-0 items-center gap-1">
                                    <button
                                        type="button"
                                        class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-lg border px-2.5 font-nav text-[9px] font-bold uppercase tracking-[0.12em] transition disabled:opacity-50"
                                        :class="
                                            item.is_published
                                                ? 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200 hover:bg-emerald-400/20'
                                                : 'border-white/[0.08] bg-white/[0.03] text-white/35 hover:border-white/20 hover:text-white/70'
                                        "
                                        :disabled="togglingKey === `education-${item.id}`"
                                        :aria-label="`Toggle ${item.degree} visibility`"
                                        @click="toggleEducationPublished(item)"
                                    >
                                        <span
                                            class="h-1.5 w-1.5 rounded-full"
                                            :class="item.is_published ? 'bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.9)]' : 'bg-white/30'"
                                            aria-hidden="true"
                                        />
                                        {{ item.is_published ? 'Live' : 'Hidden' }}
                                    </button>
                                    <button type="button" :class="adminMiniButtonClass" aria-label="Edit education" @click="openEditEducation(item)">
                                        <i class="bi bi-pencil" aria-hidden="true" />
                                    </button>
                                    <button
                                        type="button"
                                        :class="[adminMiniButtonClass, 'hover:!border-rose-400/40 hover:!bg-rose-500/10 hover:!text-rose-200']"
                                        aria-label="Delete education"
                                        @click="askDelete('education', item.id, item.degree)"
                                    >
                                        <i class="bi bi-trash3" aria-hidden="true" />
                                    </button>
                                </div>
                            </div>
                            <p v-if="item.description" class="mb-0 mt-3 whitespace-pre-line text-[12.5px] leading-relaxed text-white/45">
                                {{ item.description }}
                            </p>
                            <p class="mb-0 mt-2.5 font-nav text-[9.5px] font-bold uppercase tracking-[0.14em] text-white/25">
                                Position #{{ item.position }}
                            </p>
                        </article>
                    </div>

                    <div v-else class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-white/10 bg-white/[0.015] px-6 py-12 text-center">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl border border-white/[0.08] bg-white/[0.03] text-xl text-sky-300/50">
                            <i class="bi bi-mortarboard" aria-hidden="true" />
                        </span>
                        <p class="mb-0 mt-3 text-[13px] font-semibold text-white/60">No education entries yet</p>
                        <p class="mb-0 mt-1 text-[11.5px] text-white/30">Add your degrees and academic background.</p>
                        <button type="button" :class="[adminGhostButtonClass, 'mt-4 h-9']" @click="openCreateEducation">
                            <i class="bi bi-plus-lg" aria-hidden="true" /> Add Education
                        </button>
                    </div>
                </AdminPanel>

                <!-- Experience -->
                <AdminPanel title="Professional Experience" :subtitle="`${props.experience.length} role${props.experience.length === 1 ? '' : 's'} · ordered by position`" icon="bi-briefcase-fill" accent="violet">
                    <template #actions>
                        <button type="button" :class="[adminPrimaryButtonClass, 'h-9 px-4 text-[10.5px]']" @click="openCreateExperience">
                            <i class="bi bi-plus-lg" aria-hidden="true" /> Add
                        </button>
                    </template>

                    <div v-if="props.experience.length" class="space-y-3">
                        <article
                            v-for="(item, index) in props.experience"
                            :key="item.id"
                            class="group relative overflow-hidden rounded-2xl border border-white/[0.07] bg-white/[0.022] p-4 pl-5 transition-all duration-300 hover:border-violet-400/25 hover:bg-white/[0.04]"
                        >
                            <span class="absolute inset-y-4 left-0 w-[3px] rounded-r-full bg-linear-to-b from-violet-400 to-fuchsia-500 shadow-[0_0_12px_rgba(167,139,250,0.7)]" aria-hidden="true" />
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 items-start gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-violet-400/25 bg-violet-400/10 font-nav text-[11px] font-bold text-violet-200">
                                        {{ String(index + 1).padStart(2, '0') }}
                                    </span>
                                    <div class="min-w-0">
                                        <h4 class="m-0 text-[14px] font-bold leading-snug text-white">{{ item.role }}</h4>
                                        <p class="mb-0 mt-0.5 text-[12px] font-semibold text-violet-200/75">
                                            {{ item.organization }}
                                            <span v-if="item.period" class="text-white/30"> · {{ item.period }}</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="flex shrink-0 items-center gap-1">
                                    <button
                                        type="button"
                                        class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-lg border px-2.5 font-nav text-[9px] font-bold uppercase tracking-[0.12em] transition disabled:opacity-50"
                                        :class="
                                            item.is_published
                                                ? 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200 hover:bg-emerald-400/20'
                                                : 'border-white/[0.08] bg-white/[0.03] text-white/35 hover:border-white/20 hover:text-white/70'
                                        "
                                        :disabled="togglingKey === `experience-${item.id}`"
                                        :aria-label="`Toggle ${item.role} visibility`"
                                        @click="toggleExperiencePublished(item)"
                                    >
                                        <span
                                            class="h-1.5 w-1.5 rounded-full"
                                            :class="item.is_published ? 'bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.9)]' : 'bg-white/30'"
                                            aria-hidden="true"
                                        />
                                        {{ item.is_published ? 'Live' : 'Hidden' }}
                                    </button>
                                    <button type="button" :class="adminMiniButtonClass" aria-label="Edit experience" @click="openEditExperience(item)">
                                        <i class="bi bi-pencil" aria-hidden="true" />
                                    </button>
                                    <button
                                        type="button"
                                        :class="[adminMiniButtonClass, 'hover:!border-rose-400/40 hover:!bg-rose-500/10 hover:!text-rose-200']"
                                        aria-label="Delete experience"
                                        @click="askDelete('experience', item.id, item.role)"
                                    >
                                        <i class="bi bi-trash3" aria-hidden="true" />
                                    </button>
                                </div>
                            </div>
                            <p v-if="item.description" class="mb-0 mt-3 whitespace-pre-line text-[12.5px] leading-relaxed text-white/45">
                                {{ item.description }}
                            </p>
                            <ul v-if="item.responsibilities.length" class="mb-0 mt-3 list-none space-y-1.5 p-0">
                                <li
                                    v-for="(point, pointIndex) in item.responsibilities"
                                    :key="pointIndex"
                                    class="flex items-start gap-2 text-[12px] leading-relaxed text-white/50"
                                >
                                    <i class="bi bi-check2-circle mt-0.5 shrink-0 text-[12px] text-violet-300/80" aria-hidden="true" />
                                    <span>{{ point }}</span>
                                </li>
                            </ul>
                            <p class="mb-0 mt-2.5 font-nav text-[9.5px] font-bold uppercase tracking-[0.14em] text-white/25">
                                Position #{{ item.position }}
                            </p>
                        </article>
                    </div>

                    <div v-else class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-white/10 bg-white/[0.015] px-6 py-12 text-center">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl border border-white/[0.08] bg-white/[0.03] text-xl text-violet-300/50">
                            <i class="bi bi-briefcase" aria-hidden="true" />
                        </span>
                        <p class="mb-0 mt-3 text-[13px] font-semibold text-white/60">No experience entries yet</p>
                        <p class="mb-0 mt-1 text-[11.5px] text-white/30">Add roles, organizations and key responsibilities.</p>
                        <button type="button" :class="[adminGhostButtonClass, 'mt-4 h-9']" @click="openCreateExperience">
                            <i class="bi bi-plus-lg" aria-hidden="true" /> Add Experience
                        </button>
                    </div>
                </AdminPanel>
            </div>
        </div>

        <!-- Education drawer -->
        <AdminDrawer
            :open="educationDrawerOpen"
            :title="editingEducation ? 'Edit Education' : 'Add Education'"
            eyebrow="Resume Timeline"
            icon="bi-mortarboard"
            @close="educationDrawerOpen = false"
        >
            <form id="education-form" class="space-y-5" @submit.prevent="submitEducation">
                <AdminField label="Degree / Program" for-id="edu-degree" :error="educationForm.errors.degree" required>
                    <input id="edu-degree" v-model="educationForm.degree" type="text" placeholder="B.Sc. in Computer Science & Engineering" :class="adminInputClass" />
                </AdminField>
                <AdminField label="Institution" for-id="edu-institution" :error="educationForm.errors.institution" required>
                    <input id="edu-institution" v-model="educationForm.institution" type="text" placeholder="University name" :class="adminInputClass" />
                </AdminField>
                <AdminField label="Description" for-id="edu-description" :error="educationForm.errors.description" hint="Optional details, coursework or achievements">
                    <textarea id="edu-description" v-model="educationForm.description" rows="4" :class="adminTextareaClass" placeholder="Focus areas, honors, thesis..." />
                </AdminField>
                <div class="grid gap-5 sm:grid-cols-2">
                    <AdminField label="Position" for-id="edu-position" :error="educationForm.errors.position" hint="Lower = first">
                        <input id="edu-position" v-model.number="educationForm.position" type="number" min="0" max="9999" :class="adminInputClass" />
                    </AdminField>
                    <div class="flex items-end pb-1">
                        <div class="w-full rounded-xl border border-white/[0.07] bg-white/[0.025] px-4 py-3">
                            <ToggleSwitch v-model="educationForm.is_published" label="Published" description="Visible on site" />
                        </div>
                    </div>
                </div>
            </form>
            <template #footer>
                <div class="flex items-center justify-end gap-2.5">
                    <button type="button" :class="[adminGhostButtonClass, 'h-10']" @click="educationDrawerOpen = false">Cancel</button>
                    <button type="submit" form="education-form" :class="[adminPrimaryButtonClass, 'h-10']" :disabled="educationForm.processing">
                        <span v-if="educationForm.processing" class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" aria-hidden="true" />
                        <i v-else class="bi bi-check2-circle" aria-hidden="true" />
                        {{ educationForm.processing ? 'Saving...' : editingEducation ? 'Update Education' : 'Add Education' }}
                    </button>
                </div>
            </template>
        </AdminDrawer>

        <!-- Experience drawer -->
        <AdminDrawer
            :open="experienceDrawerOpen"
            :title="editingExperience ? 'Edit Experience' : 'Add Experience'"
            eyebrow="Resume Timeline"
            icon="bi-briefcase"
            size="xl"
            @close="experienceDrawerOpen = false"
        >
            <form id="experience-form" class="space-y-5" @submit.prevent="submitExperience">
                <div class="grid gap-5 sm:grid-cols-2">
                    <AdminField label="Role / Position" for-id="exp-role" :error="experienceForm.errors.role" required>
                        <input id="exp-role" v-model="experienceForm.role" type="text" placeholder="Full-Stack Developer" :class="adminInputClass" />
                    </AdminField>
                    <AdminField label="Organization" for-id="exp-organization" :error="experienceForm.errors.organization" required>
                        <input id="exp-organization" v-model="experienceForm.organization" type="text" placeholder="Company / Studio / Freelance" :class="adminInputClass" />
                    </AdminField>
                </div>
                <AdminField label="Period" for-id="exp-period" :error="experienceForm.errors.period" hint="e.g. 2023 — Present">
                    <input id="exp-period" v-model="experienceForm.period" type="text" placeholder="Jan 2023 — Present" :class="adminInputClass" />
                </AdminField>
                <AdminField label="Description" for-id="exp-description" :error="experienceForm.errors.description" hint="Short overview of the role">
                    <textarea id="exp-description" v-model="experienceForm.description" rows="3" :class="adminTextareaClass" placeholder="What the role focused on..." />
                </AdminField>
                <div>
                    <p class="mb-1.5 font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45">
                        Responsibilities & achievements
                    </p>
                    <ListEditor
                        v-model="experienceForm.responsibilities"
                        placeholder="e.g. Built REST APIs with Laravel serving 10k+ monthly users"
                        add-label="Add responsibility"
                        empty-text="No responsibilities added yet."
                    />
                    <p v-if="experienceForm.errors.responsibilities" class="mb-0 mt-1.5 text-[11.5px] font-medium text-rose-300">
                        {{ experienceForm.errors.responsibilities }}
                    </p>
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <AdminField label="Position" for-id="exp-position" :error="experienceForm.errors.position" hint="Lower = first">
                        <input id="exp-position" v-model.number="experienceForm.position" type="number" min="0" max="9999" :class="adminInputClass" />
                    </AdminField>
                    <div class="flex items-end pb-1">
                        <div class="w-full rounded-xl border border-white/[0.07] bg-white/[0.025] px-4 py-3">
                            <ToggleSwitch v-model="experienceForm.is_published" label="Published" description="Visible on site" />
                        </div>
                    </div>
                </div>
            </form>
            <template #footer>
                <div class="flex items-center justify-end gap-2.5">
                    <button type="button" :class="[adminGhostButtonClass, 'h-10']" @click="experienceDrawerOpen = false">Cancel</button>
                    <button type="submit" form="experience-form" :class="[adminPrimaryButtonClass, 'h-10']" :disabled="experienceForm.processing">
                        <span v-if="experienceForm.processing" class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" aria-hidden="true" />
                        <i v-else class="bi bi-check2-circle" aria-hidden="true" />
                        {{ experienceForm.processing ? 'Saving...' : editingExperience ? 'Update Experience' : 'Add Experience' }}
                    </button>
                </div>
            </template>
        </AdminDrawer>

        <ConfirmDialog
            :open="deleteTarget !== null"
            :title="deleteTarget?.kind === 'education' ? 'Delete education entry?' : 'Delete experience entry?'"
            :message="deleteMessage"
            :processing="deleting"
            @confirm="confirmDelete"
            @cancel="deleteTarget = null"
        />
    </AdminLayout>
</template>
