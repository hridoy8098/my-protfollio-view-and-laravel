<script setup lang="ts">
import { computed, ref } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import AdminHero from '@/components/admin/AdminHero.vue';
import AdminPanel from '@/components/admin/AdminPanel.vue';
import AdminField from '@/components/admin/AdminField.vue';
import AdminDrawer from '@/components/admin/AdminDrawer.vue';
import ConfirmDialog from '@/components/admin/ConfirmDialog.vue';
import IconField from '@/components/admin/IconField.vue';
import ListEditor from '@/components/admin/ListEditor.vue';
import MediaField from '@/components/admin/MediaField.vue';
import ToggleSwitch from '@/components/admin/ToggleSwitch.vue';
import type { PortfolioCategory, PortfolioItem } from '@/types/site';
import {
    adminGhostButtonClass,
    adminInputClass,
    adminMiniButtonClass,
    adminPrimaryButtonClass,
    adminTextareaClass,
} from '@/lib/admin';

const props = defineProps<{
    categories: PortfolioCategory[];
    projects: PortfolioItem[];
}>();

const liveProjects = computed(() => props.projects.filter((project) => project.is_published).length);
const featuredProjects = computed(() => props.projects.filter((project) => project.is_featured).length);

function categoryUsage(value: string): number {
    return props.projects.filter((project) => project.categories.includes(value)).length;
}

/* ------------------------------ Categories ------------------------------- */

const categoryDrawerOpen = ref(false);
const editingCategory = ref<PortfolioCategory | null>(null);

const categoryForm = useForm({
    value: '',
    label: '',
    position: 0,
    is_published: true,
});

function suggestValue(label: string): string {
    return label
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '')
        .slice(0, 80);
}

function onCategoryLabelInput(event: Event): void {
    const label = (event.target as HTMLInputElement).value;
    if (!editingCategory.value) {
        categoryForm.value = suggestValue(label);
    }
}

function openCreateCategory(): void {
    editingCategory.value = null;
    categoryForm.defaults({
        value: '',
        label: '',
        position: (props.categories[props.categories.length - 1]?.position ?? 0) + 1,
        is_published: true,
    });
    categoryForm.reset();
    categoryForm.clearErrors();
    categoryDrawerOpen.value = true;
}

function openEditCategory(category: PortfolioCategory): void {
    editingCategory.value = category;
    categoryForm.defaults({
        value: category.value,
        label: category.label,
        position: category.position,
        is_published: category.is_published,
    });
    categoryForm.reset();
    categoryForm.clearErrors();
    categoryDrawerOpen.value = true;
}

function submitCategory(): void {
    if (editingCategory.value) {
        categoryForm.put(`/admin/projects/categories/${editingCategory.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                categoryDrawerOpen.value = false;
            },
        });
        return;
    }

    categoryForm.post('/admin/projects/categories', {
        preserveScroll: true,
        onSuccess: () => {
            categoryDrawerOpen.value = false;
        },
    });
}

const togglingCategoryId = ref<number | null>(null);

function toggleCategoryPublished(category: PortfolioCategory): void {
    togglingCategoryId.value = category.id;
    router.put(
        `/admin/projects/categories/${category.id}`,
        { is_published: !category.is_published },
        {
            preserveScroll: true,
            preserveState: true,
            onFinish: () => {
                togglingCategoryId.value = null;
            },
        },
    );
}

/* -------------------------------- Projects ------------------------------- */

interface SectionDraft {
    id: string;
    title: string;
    icon: string;
    items: string[];
}

const projectDrawerOpen = ref(false);
const editingProjectId = ref<number | null>(null);

const projectForm = useForm({
    title: '',
    slug: '',
    description: '',
    image: '',
    screenshots: [] as string[],
    technologies: [] as string[],
    live_url: '',
    github_url: '',
    detail_category: '',
    detail_client: '',
    detail_date: '',
    detail_status: '',
    is_featured: false,
    is_published: true,
    position: 0,
    categories: [] as string[],
    sections: [] as SectionDraft[],
});

function errorFor(key: string): string {
    const errors = projectForm.errors as Record<string, string | undefined>;
    return errors[key] ?? '';
}

function openCreateProject(): void {
    editingProjectId.value = null;
    projectForm.defaults({
        title: '',
        slug: '',
        description: '',
        image: '',
        screenshots: [],
        technologies: [],
        live_url: '',
        github_url: '',
        detail_category: '',
        detail_client: '',
        detail_date: '',
        detail_status: '',
        is_featured: false,
        is_published: true,
        position: (props.projects[props.projects.length - 1]?.position ?? 0) + 1,
        categories: [],
        sections: [],
    });
    projectForm.reset();
    projectForm.clearErrors();
    projectDrawerOpen.value = true;
}

function openEditProject(project: PortfolioItem): void {
    editingProjectId.value = project.id;
    projectForm.defaults({
        title: project.title,
        slug: project.slug,
        description: project.description,
        image: project.image,
        screenshots: [...project.screenshots],
        technologies: [...project.technologies],
        live_url: project.live_url,
        github_url: project.github_url,
        detail_category: project.detail_category,
        detail_client: project.detail_client,
        detail_date: project.detail_date,
        detail_status: project.detail_status,
        is_featured: project.is_featured,
        is_published: project.is_published,
        position: project.position,
        categories: [...project.categories],
        sections: project.sections.map((section) => ({
            id: section.id,
            title: section.title,
            icon: section.icon,
            items: [...section.items],
        })),
    });
    projectForm.reset();
    projectForm.clearErrors();
    projectDrawerOpen.value = true;
}

function toggleProjectCategory(value: string): void {
    if (projectForm.categories.includes(value)) {
        projectForm.categories = projectForm.categories.filter((item) => item !== value);
    } else {
        projectForm.categories = [...projectForm.categories, value];
    }
}

function addSection(): void {
    projectForm.sections = [
        ...projectForm.sections,
        { id: '', title: '', icon: 'bi-collection', items: [] },
    ];
}

function removeSection(index: number): void {
    projectForm.sections = projectForm.sections.filter((_, i) => i !== index);
}

function moveSection(index: number, direction: -1 | 1): void {
    const target = index + direction;
    if (target < 0 || target >= projectForm.sections.length) return;
    const next = projectForm.sections.slice();
    const [moved] = next.splice(index, 1);
    if (!moved) return;
    next.splice(target, 0, moved);
    projectForm.sections = next;
}

function submitProject(): void {
    if (editingProjectId.value) {
        projectForm.put(`/admin/projects/${editingProjectId.value}`, {
            preserveScroll: true,
            onSuccess: () => {
                projectDrawerOpen.value = false;
            },
        });
        return;
    }

    projectForm.post('/admin/projects', {
        preserveScroll: true,
        onSuccess: () => {
            projectDrawerOpen.value = false;
        },
    });
}

const togglingProjectId = ref<number | null>(null);

function toggleProjectPublished(project: PortfolioItem): void {
    togglingProjectId.value = project.id;
    router.put(
        `/admin/projects/${project.id}`,
        { is_published: !project.is_published },
        {
            preserveScroll: true,
            preserveState: true,
            onFinish: () => {
                togglingProjectId.value = null;
            },
        },
    );
}

/* -------------------------------- Deletion ------------------------------- */

interface DeleteTarget {
    kind: 'project' | 'category';
    id: number;
    label: string;
}

const deleteTarget = ref<DeleteTarget | null>(null);
const deleting = ref(false);

function askDeleteProject(project: PortfolioItem): void {
    deleteTarget.value = { kind: 'project', id: project.id, label: project.title };
}

function askDeleteCategory(category: PortfolioCategory): void {
    deleteTarget.value = { kind: 'category', id: category.id, label: category.label };
}

const deleteTitle = computed(() =>
    deleteTarget.value?.kind === 'category' ? 'Delete project category?' : 'Delete project?',
);

const deleteMessage = computed(() => {
    const target = deleteTarget.value;
    if (!target) return '';
    if (target.kind === 'category') {
        return `“${target.label}” will be removed from the category filter. Projects using it stay published, but lose this tag.`;
    }
    return `“${target.label}” — its case study sections and category links will be permanently deleted.`;
});

function confirmDelete(): void {
    const target = deleteTarget.value;
    if (!target || deleting.value) return;

    deleting.value = true;
    const url =
        target.kind === 'category'
            ? `/admin/projects/categories/${target.id}`
            : `/admin/projects/${target.id}`;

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
    <AdminLayout title="Projects">
        <div class="mx-auto max-w-[1480px] space-y-6">
            <AdminHero
                eyebrow="Portfolio · Case Studies"
                title="Featured Projects"
                subtitle="Manage the case studies shown in the portfolio grid and detail pages — cover art, tech stack, category tags and rich case-study sections."
                icon="bi-kanban-fill"
                accent="sky"
            >
                <template #actions>
                    <button type="button" :class="[adminGhostButtonClass, 'h-11']" @click="openCreateCategory">
                        <i class="bi bi-tags" aria-hidden="true" /> New Category
                    </button>
                    <button type="button" :class="[adminPrimaryButtonClass, 'h-11']" @click="openCreateProject">
                        <i class="bi bi-plus-lg" aria-hidden="true" /> Add Project
                    </button>
                </template>
                <template #stats>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-window-stack text-sky-300" aria-hidden="true" /> {{ props.projects.length }} projects
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/[0.06] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-emerald-200/80">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 shadow-[0_0_10px_rgba(52,211,153,0.9)]" aria-hidden="true" /> {{ liveProjects }} live
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-star-fill text-amber-300" aria-hidden="true" /> {{ featuredProjects }} featured
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-tags-fill text-violet-300" aria-hidden="true" /> {{ props.categories.length }} categories
                    </span>
                </template>
            </AdminHero>

            <!-- Categories -->
            <AdminPanel title="Category Filters" subtitle="Tags that power the portfolio filter pills" icon="bi-tags-fill" accent="violet">
                <template #actions>
                    <button type="button" :class="[adminGhostButtonClass, 'h-9 px-3.5 text-[10.5px]']" @click="openCreateCategory">
                        <i class="bi bi-plus-lg" aria-hidden="true" /> Add Category
                    </button>
                </template>

                <div v-if="props.categories.length" class="flex flex-wrap gap-2.5">
                    <div
                        v-for="category in props.categories"
                        :key="category.id"
                        class="flex items-center gap-2 rounded-2xl border py-1.5 pl-3 pr-1.5 transition-all duration-300"
                        :class="
                            category.is_published
                                ? 'border-violet-400/20 bg-violet-400/[0.07]'
                                : 'border-white/[0.07] bg-white/[0.02]'
                        "
                    >
                        <button
                            type="button"
                            class="flex cursor-pointer items-center gap-2 text-left disabled:cursor-default"
                            :disabled="togglingCategoryId === category.id"
                            :aria-label="`Toggle ${category.label} visibility`"
                            @click="toggleCategoryPublished(category)"
                        >
                            <span
                                class="h-1.5 w-1.5 rounded-full"
                                :class="category.is_published ? 'bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.9)]' : 'bg-white/25'"
                                aria-hidden="true"
                            />
                            <span class="text-[12.5px] font-bold" :class="category.is_published ? 'text-white/85' : 'text-white/40'">
                                {{ category.label }}
                            </span>
                            <span class="font-nav text-[9px] font-bold uppercase tracking-[0.12em] text-white/25">
                                #{{ category.value }} · {{ category.position }} · {{ categoryUsage(category.value) }}
                            </span>
                        </button>
                        <span class="mx-0.5 h-4 w-px bg-white/[0.08]" aria-hidden="true" />
                        <button type="button" :class="[adminMiniButtonClass, 'h-7 w-7 text-[11px]']" aria-label="Edit category" @click="openEditCategory(category)">
                            <i class="bi bi-pencil" aria-hidden="true" />
                        </button>
                        <button
                            type="button"
                            :class="[adminMiniButtonClass, 'h-7 w-7 text-[11px] hover:!border-rose-400/40 hover:!bg-rose-500/10 hover:!text-rose-200']"
                            aria-label="Delete category"
                            @click="askDeleteCategory(category)"
                        >
                            <i class="bi bi-trash3" aria-hidden="true" />
                        </button>
                    </div>
                </div>
                <p v-else class="mb-0 rounded-xl border border-dashed border-white/10 bg-white/[0.015] px-4 py-5 text-center text-[12px] text-white/35">
                    No categories yet. Add one to start tagging projects.
                </p>
            </AdminPanel>

            <!-- Projects grid -->
            <section v-if="props.projects.length" class="grid gap-5 md:grid-cols-2 2xl:grid-cols-3">
                <article
                    v-for="project in props.projects"
                    :key="project.id"
                    class="group relative flex flex-col overflow-hidden rounded-3xl border border-white/[0.08] bg-white/[0.025] shadow-[0_26px_70px_-40px_rgba(0,0,0,0.95)] backdrop-blur-xl transition-all duration-300 hover:-translate-y-0.5 hover:border-sky-400/25 hover:bg-white/[0.04]"
                >
                    <div class="relative aspect-[16/9] overflow-hidden bg-linear-to-br from-[#0a1830] via-[#081222] to-[#100b22]">
                        <img
                            v-if="project.image"
                            :src="project.image"
                            :alt="project.title"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]"
                            loading="lazy"
                        />
                        <div v-else class="flex h-full w-full items-center justify-center">
                            <i class="bi bi-window-stack text-4xl text-white/10" aria-hidden="true" />
                        </div>
                        <div class="absolute inset-0 bg-linear-to-t from-[#040911] via-transparent to-transparent opacity-80" aria-hidden="true" />

                        <div class="absolute left-3 top-3 flex flex-wrap items-center gap-1.5">
                            <span class="inline-flex items-center gap-1 rounded-lg border border-white/10 bg-[#040911]/70 px-2 py-1 font-nav text-[9px] font-bold uppercase tracking-[0.14em] text-white/60 backdrop-blur-md">
                                #{{ project.position }}
                            </span>
                            <span
                                v-if="project.is_featured"
                                class="inline-flex items-center gap-1 rounded-lg border border-amber-300/30 bg-amber-400/15 px-2 py-1 font-nav text-[9px] font-bold uppercase tracking-[0.14em] text-amber-200 backdrop-blur-md"
                            >
                                <i class="bi bi-star-fill text-[8px]" aria-hidden="true" /> Featured
                            </span>
                        </div>

                        <button
                            type="button"
                            class="absolute right-3 top-3 inline-flex cursor-pointer items-center gap-1.5 rounded-lg border px-2.5 py-1 font-nav text-[9px] font-bold uppercase tracking-[0.14em] backdrop-blur-md transition disabled:opacity-50"
                            :class="
                                project.is_published
                                    ? 'border-emerald-400/30 bg-emerald-400/15 text-emerald-200 hover:bg-emerald-400/25'
                                    : 'border-white/15 bg-[#040911]/70 text-white/45 hover:text-white/75'
                            "
                            :disabled="togglingProjectId === project.id"
                            :aria-label="`Toggle ${project.title} visibility`"
                            @click="toggleProjectPublished(project)"
                        >
                            <span
                                class="h-1.5 w-1.5 rounded-full"
                                :class="project.is_published ? 'bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.9)]' : 'bg-white/30'"
                                aria-hidden="true"
                            />
                            {{ project.is_published ? 'Live' : 'Hidden' }}
                        </button>
                    </div>

                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex flex-wrap gap-1.5">
                            <span
                                v-for="tag in project.categories"
                                :key="tag"
                                class="rounded-md border border-violet-400/20 bg-violet-400/10 px-2 py-0.5 font-nav text-[9px] font-bold uppercase tracking-[0.12em] text-violet-200/85"
                            >
                                {{ props.categories.find((c) => c.value === tag)?.label ?? tag }}
                            </span>
                        </div>

                        <h3 class="mb-0 mt-3 font-heading text-lg font-bold leading-snug text-white">{{ project.title }}</h3>
                        <p class="mb-0 mt-2 line-clamp-2 text-[12.5px] leading-relaxed text-white/45">
                            {{ project.description || 'No description yet.' }}
                        </p>

                        <div class="mb-4 mt-3 flex flex-wrap gap-1.5">
                            <span
                                v-for="tech in project.technologies.slice(0, 4)"
                                :key="tech"
                                class="rounded-md border border-white/[0.07] bg-white/[0.03] px-2 py-0.5 text-[10px] font-semibold text-white/45"
                            >
                                {{ tech }}
                            </span>
                            <span v-if="project.technologies.length > 4" class="px-1 py-0.5 text-[10px] font-semibold text-white/30">
                                +{{ project.technologies.length - 4 }} more
                            </span>
                        </div>

                        <div class="mt-auto flex items-center justify-between gap-2 border-t border-white/[0.06] pt-4">
                            <span class="font-nav text-[9.5px] font-bold uppercase tracking-[0.14em] text-white/25">
                                {{ project.sections.length }} section{{ project.sections.length === 1 ? '' : 's' }} · {{ project.screenshots.length }} shots
                            </span>
                            <div class="flex items-center gap-1.5">
                                <Link
                                    v-if="project.is_published"
                                    :href="`/projects/${project.slug}`"
                                    target="_blank"
                                    :class="adminMiniButtonClass"
                                    aria-label="View live project"
                                >
                                    <i class="bi bi-box-arrow-up-right" aria-hidden="true" />
                                </Link>
                                <button type="button" :class="[adminGhostButtonClass, 'h-8 px-3 text-[9.5px]']" @click="openEditProject(project)">
                                    <i class="bi bi-pencil-square" aria-hidden="true" /> Edit
                                </button>
                                <button
                                    type="button"
                                    :class="[adminMiniButtonClass, 'h-8 w-8 hover:!border-rose-400/40 hover:!bg-rose-500/10 hover:!text-rose-200']"
                                    aria-label="Delete project"
                                    @click="askDeleteProject(project)"
                                >
                                    <i class="bi bi-trash3" aria-hidden="true" />
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            </section>

            <section
                v-else
                class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-white/10 bg-white/[0.02] px-6 py-16 text-center"
            >
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl border border-sky-400/20 bg-sky-400/10 text-2xl text-sky-300 shadow-[0_0_30px_-8px_rgba(56,189,248,0.7)]">
                    <i class="bi bi-kanban" aria-hidden="true" />
                </span>
                <h3 class="mb-0 mt-4 font-heading text-lg font-bold text-white">No projects yet</h3>
                <p class="mb-0 mt-1.5 max-w-sm text-[12.5px] leading-relaxed text-white/40">
                    Create your first case study with cover art, tech stack and rich detail sections.
                </p>
                <button type="button" :class="[adminPrimaryButtonClass, 'mt-5']" @click="openCreateProject">
                    <i class="bi bi-plus-lg" aria-hidden="true" /> Add Project
                </button>
            </section>
        </div>

        <!-- Category drawer -->
        <AdminDrawer
            :open="categoryDrawerOpen"
            :title="editingCategory ? 'Edit Project Category' : 'New Project Category'"
            eyebrow="Projects"
            icon="bi-tags"
            size="md"
            @close="categoryDrawerOpen = false"
        >
            <form id="project-category-form" class="space-y-5" @submit.prevent="submitCategory">
                <AdminField label="Label" for-id="pcat-label" :error="categoryForm.errors.label" required>
                    <input
                        id="pcat-label"
                        v-model="categoryForm.label"
                        type="text"
                        placeholder="e.g. AI / ML"
                        :class="adminInputClass"
                        @input="onCategoryLabelInput"
                    />
                </AdminField>
                <AdminField label="Value" for-id="pcat-value" :error="categoryForm.errors.value" hint="Unique slug key used in filters" required>
                    <input id="pcat-value" v-model="categoryForm.value" type="text" placeholder="ai-ml" :class="adminInputClass" />
                </AdminField>
                <div class="grid gap-5 sm:grid-cols-2">
                    <AdminField label="Position" for-id="pcat-position" :error="categoryForm.errors.position" hint="Lower = first">
                        <input id="pcat-position" v-model.number="categoryForm.position" type="number" min="0" max="9999" :class="adminInputClass" />
                    </AdminField>
                    <div class="flex items-end pb-1">
                        <div class="w-full rounded-xl border border-white/[0.07] bg-white/[0.025] px-4 py-3">
                            <ToggleSwitch v-model="categoryForm.is_published" label="Published" description="Show in filters" />
                        </div>
                    </div>
                </div>
            </form>
            <template #footer>
                <div class="flex items-center justify-end gap-2.5">
                    <button type="button" :class="[adminGhostButtonClass, 'h-10']" @click="categoryDrawerOpen = false">Cancel</button>
                    <button type="submit" form="project-category-form" :class="[adminPrimaryButtonClass, 'h-10']" :disabled="categoryForm.processing">
                        <span v-if="categoryForm.processing" class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" aria-hidden="true" />
                        <i v-else class="bi bi-check2-circle" aria-hidden="true" />
                        {{ categoryForm.processing ? 'Saving...' : editingCategory ? 'Update Category' : 'Create Category' }}
                    </button>
                </div>
            </template>
        </AdminDrawer>

        <!-- Project drawer -->
        <AdminDrawer
            :open="projectDrawerOpen"
            :title="editingProjectId ? 'Edit Project' : 'New Project'"
            eyebrow="Case Study Builder"
            icon="bi-kanban"
            size="xl"
            @close="projectDrawerOpen = false"
        >
            <form id="project-form" class="space-y-7" @submit.prevent="submitProject">
                <!-- Basics -->
                <section class="space-y-5">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg border border-cyan-400/25 bg-cyan-400/10 font-nav text-[10px] font-bold text-cyan-200">01</span>
                        <h4 class="m-0 font-nav text-[11px] font-bold uppercase tracking-[0.2em] text-white/60">Core Details</h4>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <AdminField label="Project title" for-id="proj-title" :error="projectForm.errors.title" required>
                            <input id="proj-title" v-model="projectForm.title" type="text" placeholder="e.g. AI Portfolio Platform" :class="adminInputClass" />
                        </AdminField>
                        <AdminField label="Slug" for-id="proj-slug" :error="projectForm.errors.slug" hint="Leave blank to auto-generate">
                            <input id="proj-slug" v-model="projectForm.slug" type="text" placeholder="ai-portfolio-platform" :class="adminInputClass" />
                        </AdminField>
                    </div>

                    <AdminField label="Description" for-id="proj-description" :error="projectForm.errors.description" hint="Shown on cards and at the top of the detail page">
                        <textarea id="proj-description" v-model="projectForm.description" rows="4" placeholder="What the project does, the problem it solves and your role..." :class="adminTextareaClass" />
                    </AdminField>

                    <AdminField label="Cover image" :error="projectForm.errors.image">
                        <MediaField v-model="projectForm.image" folder="projects" preview="banner" placeholder="/projects/my-project.jpg" />
                    </AdminField>
                </section>

                <!-- Links & meta -->
                <section class="space-y-5 border-t border-white/[0.06] pt-6">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg border border-violet-400/25 bg-violet-400/10 font-nav text-[10px] font-bold text-violet-200">02</span>
                        <h4 class="m-0 font-nav text-[11px] font-bold uppercase tracking-[0.2em] text-white/60">Links & Detail Meta</h4>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <AdminField label="Live URL" for-id="proj-live" :error="projectForm.errors.live_url">
                            <input id="proj-live" v-model="projectForm.live_url" type="url" placeholder="https://..." :class="adminInputClass" />
                        </AdminField>
                        <AdminField label="GitHub URL" for-id="proj-github" :error="projectForm.errors.github_url">
                            <input id="proj-github" v-model="projectForm.github_url" type="url" placeholder="https://github.com/..." :class="adminInputClass" />
                        </AdminField>
                        <AdminField label="Detail category" for-id="proj-detail-category" :error="projectForm.errors.detail_category">
                            <input id="proj-detail-category" v-model="projectForm.detail_category" type="text" placeholder="Web Application" :class="adminInputClass" />
                        </AdminField>
                        <AdminField label="Client" for-id="proj-detail-client" :error="projectForm.errors.detail_client">
                            <input id="proj-detail-client" v-model="projectForm.detail_client" type="text" placeholder="Personal / Client name" :class="adminInputClass" />
                        </AdminField>
                        <AdminField label="Date / Year" for-id="proj-detail-date" :error="projectForm.errors.detail_date">
                            <input id="proj-detail-date" v-model="projectForm.detail_date" type="text" placeholder="2025" :class="adminInputClass" />
                        </AdminField>
                        <AdminField label="Status" for-id="proj-detail-status" :error="projectForm.errors.detail_status">
                            <input id="proj-detail-status" v-model="projectForm.detail_status" type="text" placeholder="Completed / In Progress" :class="adminInputClass" />
                        </AdminField>
                    </div>
                </section>

                <!-- Categories & stack -->
                <section class="space-y-5 border-t border-white/[0.06] pt-6">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg border border-sky-400/25 bg-sky-400/10 font-nav text-[10px] font-bold text-sky-200">03</span>
                        <h4 class="m-0 font-nav text-[11px] font-bold uppercase tracking-[0.2em] text-white/60">Categories & Stack</h4>
                    </div>

                    <AdminField label="Categories" :error="errorFor('categories')" hint="Click to toggle filter tags">
                        <div v-if="props.categories.length" class="flex flex-wrap gap-2">
                            <button
                                v-for="category in props.categories"
                                :key="category.id"
                                type="button"
                                class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border px-3 py-1.5 text-[12px] font-semibold transition-all duration-200"
                                :class="
                                    projectForm.categories.includes(category.value)
                                        ? 'border-violet-400/45 bg-violet-400/15 text-violet-100 shadow-[0_0_22px_-10px_rgba(167,139,250,0.9)]'
                                        : 'border-white/[0.08] bg-white/[0.025] text-white/45 hover:border-white/20 hover:text-white/75'
                                "
                                @click="toggleProjectCategory(category.value)"
                            >
                                <i class="bi" :class="projectForm.categories.includes(category.value) ? 'bi-check-circle-fill text-violet-300' : 'bi-circle text-white/25'" aria-hidden="true" />
                                {{ category.label }}
                            </button>
                        </div>
                        <p v-else class="mb-0 text-[11.5px] text-white/30">No categories yet — create them from the Projects page.</p>
                    </AdminField>

                    <div class="grid gap-5 lg:grid-cols-2">
                        <div>
                            <p class="mb-1.5 font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45">Technologies</p>
                            <ListEditor v-model="projectForm.technologies" placeholder="e.g. Laravel" add-label="Add technology" empty-text="No technologies yet." />
                            <p v-if="errorFor('technologies')" class="mb-0 mt-1.5 text-[11.5px] font-medium text-rose-300">{{ errorFor('technologies') }}</p>
                        </div>
                        <div>
                            <p class="mb-1.5 font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45">Gallery screenshots</p>
                            <ListEditor
                                v-model="projectForm.screenshots"
                                placeholder="/projects/screen-1.jpg or https://..."
                                add-label="Add screenshot"
                                empty-text="No screenshots yet."
                            />
                            <p v-if="errorFor('screenshots')" class="mb-0 mt-1.5 text-[11.5px] font-medium text-rose-300">{{ errorFor('screenshots') }}</p>
                        </div>
                    </div>
                </section>

                <!-- Case study sections -->
                <section class="space-y-4 border-t border-white/[0.06] pt-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg border border-emerald-400/25 bg-emerald-400/10 font-nav text-[10px] font-bold text-emerald-200">04</span>
                            <h4 class="m-0 font-nav text-[11px] font-bold uppercase tracking-[0.2em] text-white/60">Case Study Sections</h4>
                        </div>
                        <button type="button" :class="[adminGhostButtonClass, 'h-9 px-3.5 text-[10.5px]']" @click="addSection">
                            <i class="bi bi-plus-lg" aria-hidden="true" /> Add Section
                        </button>
                    </div>

                    <div v-if="projectForm.sections.length" class="space-y-4">
                        <div
                            v-for="(section, index) in projectForm.sections"
                            :key="index"
                            class="rounded-2xl border border-white/[0.07] bg-white/[0.022] p-4"
                        >
                            <div class="mb-4 flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-2 font-nav text-[10px] font-bold uppercase tracking-[0.16em] text-cyan-300/70">
                                    <i class="bi bi-grid-1x2" aria-hidden="true" /> Section {{ String(index + 1).padStart(2, '0') }}
                                </span>
                                <div class="flex items-center gap-1">
                                    <button type="button" :class="[adminMiniButtonClass, 'h-8 w-8']" :disabled="index === 0" aria-label="Move section up" @click="moveSection(index, -1)">
                                        <i class="bi bi-arrow-up" aria-hidden="true" />
                                    </button>
                                    <button type="button" :class="[adminMiniButtonClass, 'h-8 w-8']" :disabled="index === projectForm.sections.length - 1" aria-label="Move section down" @click="moveSection(index, 1)">
                                        <i class="bi bi-arrow-down" aria-hidden="true" />
                                    </button>
                                    <button
                                        type="button"
                                        :class="[adminMiniButtonClass, 'h-8 w-8 hover:!border-rose-400/40 hover:!bg-rose-500/10 hover:!text-rose-200']"
                                        aria-label="Remove section"
                                        @click="removeSection(index)"
                                    >
                                        <i class="bi bi-trash3" aria-hidden="true" />
                                    </button>
                                </div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-[1fr_220px]">
                                <AdminField label="Section title" :for-id="`section-title-${index}`" :error="errorFor(`sections.${index}.title`)" required>
                                    <input
                                        :id="`section-title-${index}`"
                                        v-model="section.title"
                                        type="text"
                                        placeholder="e.g. The Challenge"
                                        :class="adminInputClass"
                                    />
                                </AdminField>
                                <AdminField label="Icon" :for-id="`section-icon-${index}`" :error="errorFor(`sections.${index}.icon`)">
                                    <IconField :id="`section-icon-${index}`" v-model="section.icon" placeholder="bi-lightbulb" />
                                </AdminField>
                            </div>

                            <div class="mt-4">
                                <p class="mb-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.16em] text-white/35">Section points</p>
                                <ListEditor
                                    v-model="section.items"
                                    placeholder="A highlight, feature or outcome..."
                                    add-label="Add point"
                                    empty-text="No points yet."
                                />
                                <p v-if="errorFor(`sections.${index}.items`)" class="mb-0 mt-1.5 text-[11.5px] font-medium text-rose-300">
                                    {{ errorFor(`sections.${index}.items`) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div v-else class="rounded-2xl border border-dashed border-white/10 bg-white/[0.015] px-5 py-8 text-center">
                        <p class="mb-0 text-[12.5px] font-semibold text-white/50">No case-study sections yet</p>
                        <p class="mb-0 mt-1 text-[11.5px] text-white/30">Add sections like “Overview”, “Features” or “Results”.</p>
                        <button type="button" :class="[adminGhostButtonClass, 'mt-3 h-9']" @click="addSection">
                            <i class="bi bi-plus-lg" aria-hidden="true" /> Add First Section
                        </button>
                    </div>
                </section>

                <!-- Visibility -->
                <section class="grid gap-4 border-t border-white/[0.06] pt-6 sm:grid-cols-3">
                    <div class="rounded-xl border border-white/[0.07] bg-white/[0.025] px-4 py-3">
                        <ToggleSwitch v-model="projectForm.is_published" label="Published" description="Live on public site" />
                    </div>
                    <div class="rounded-xl border border-white/[0.07] bg-white/[0.025] px-4 py-3">
                        <ToggleSwitch v-model="projectForm.is_featured" label="Featured" description="Highlight with star" />
                    </div>
                    <AdminField label="Position" for-id="proj-position" :error="projectForm.errors.position" hint="Lower = first">
                        <input id="proj-position" v-model.number="projectForm.position" type="number" min="0" max="9999" :class="adminInputClass" />
                    </AdminField>
                </section>
            </form>

            <template #footer>
                <div class="flex items-center justify-between gap-3">
                    <p class="mb-0 hidden items-center gap-2 text-[11px] text-white/30 sm:flex">
                        <i class="bi bi-shield-check text-cyan-300/70" aria-hidden="true" />
                        Changes publish instantly to the portfolio.
                    </p>
                    <div class="flex items-center gap-2.5">
                        <button type="button" :class="[adminGhostButtonClass, 'h-10']" @click="projectDrawerOpen = false">Cancel</button>
                        <button type="submit" form="project-form" :class="[adminPrimaryButtonClass, 'h-10']" :disabled="projectForm.processing">
                            <span v-if="projectForm.processing" class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" aria-hidden="true" />
                            <i v-else class="bi bi-check2-circle" aria-hidden="true" />
                            {{ projectForm.processing ? 'Saving...' : editingProjectId ? 'Update Project' : 'Create Project' }}
                        </button>
                    </div>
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
