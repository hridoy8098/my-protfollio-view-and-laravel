<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import AdminHero from '@/components/admin/AdminHero.vue';
import AdminPanel from '@/components/admin/AdminPanel.vue';
import AdminField from '@/components/admin/AdminField.vue';
import AdminDrawer from '@/components/admin/AdminDrawer.vue';
import ConfirmDialog from '@/components/admin/ConfirmDialog.vue';
import IconField from '@/components/admin/IconField.vue';
import ToggleSwitch from '@/components/admin/ToggleSwitch.vue';
import type { Skill, SkillCategory } from '@/types/site';
import {
    adminGhostButtonClass,
    adminInputClass,
    adminMiniButtonClass,
    adminPrimaryButtonClass,
} from '@/lib/admin';

const props = defineProps<{
    categories: SkillCategory[];
}>();

const activeCategoryId = ref<number | null>(props.categories[0]?.id ?? null);
const selectNewestCategory = ref(false);

const activeCategory = computed<SkillCategory | null>(() => {
    if (!props.categories.length) return null;
    return props.categories.find((category) => category.id === activeCategoryId.value) ?? props.categories[0] ?? null;
});

const totalSkills = computed(() =>
    props.categories.reduce((sum, category) => sum + category.skills.length, 0),
);
const liveSkills = computed(() =>
    props.categories.reduce(
        (sum, category) => sum + category.skills.filter((skill) => skill.is_published).length,
        0,
    ),
);

watch(
    () => props.categories,
    (categories) => {
        if (selectNewestCategory.value && categories.length) {
            activeCategoryId.value = categories[categories.length - 1]?.id ?? null;
            selectNewestCategory.value = false;
            return;
        }
        if (!categories.some((category) => category.id === activeCategoryId.value)) {
            activeCategoryId.value = categories[0]?.id ?? null;
        }
    },
);

/* ------------------------------ Categories ------------------------------ */

const categoryDrawerOpen = ref(false);
const editingCategory = ref<SkillCategory | null>(null);

const categoryForm = useForm({
    label: '',
    icon: 'bi-stars',
    position: 0,
    is_published: true,
});

function openCreateCategory(): void {
    editingCategory.value = null;
    categoryForm.defaults({
        label: '',
        icon: 'bi-stars',
        position: (props.categories[props.categories.length - 1]?.position ?? 0) + 1,
        is_published: true,
    });
    categoryForm.reset();
    categoryForm.clearErrors();
    categoryDrawerOpen.value = true;
}

function openEditCategory(category: SkillCategory): void {
    editingCategory.value = category;
    categoryForm.defaults({
        label: category.label,
        icon: category.icon,
        position: category.position,
        is_published: category.is_published,
    });
    categoryForm.reset();
    categoryForm.clearErrors();
    categoryDrawerOpen.value = true;
}

function submitCategory(): void {
    if (editingCategory.value) {
        categoryForm.put(`/admin/skills/categories/${editingCategory.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                categoryDrawerOpen.value = false;
            },
        });
        return;
    }

    selectNewestCategory.value = true;
    categoryForm.post('/admin/skills/categories', {
        preserveScroll: true,
        onSuccess: () => {
            categoryDrawerOpen.value = false;
        },
        onError: () => {
            selectNewestCategory.value = false;
        },
    });
}

/* -------------------------------- Skills -------------------------------- */

const skillDrawerOpen = ref(false);
const editingSkill = ref<Skill | null>(null);

const skillForm = useForm({
    skill_category_id: 0,
    name: '',
    icon: 'bi-code-slash',
    position: 0,
    is_published: true,
});

function openCreateSkill(): void {
    if (!activeCategory.value) return;
    editingSkill.value = null;
    skillForm.defaults({
        skill_category_id: activeCategory.value.id,
        name: '',
        icon: 'bi-code-slash',
        position: (activeCategory.value.skills[activeCategory.value.skills.length - 1]?.position ?? 0) + 1,
        is_published: true,
    });
    skillForm.reset();
    skillForm.clearErrors();
    skillDrawerOpen.value = true;
}

function openEditSkill(skill: Skill): void {
    editingSkill.value = skill;
    skillForm.defaults({
        skill_category_id: skill.category_id,
        name: skill.name,
        icon: skill.icon,
        position: skill.position,
        is_published: skill.is_published,
    });
    skillForm.reset();
    skillForm.clearErrors();
    skillDrawerOpen.value = true;
}

function submitSkill(): void {
    if (editingSkill.value) {
        const targetCategory = skillForm.skill_category_id;
        skillForm.put(`/admin/skills/${editingSkill.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                activeCategoryId.value = targetCategory;
                skillDrawerOpen.value = false;
            },
        });
        return;
    }

    const targetCategory = skillForm.skill_category_id;
    skillForm.post('/admin/skills', {
        preserveScroll: true,
        onSuccess: () => {
            activeCategoryId.value = targetCategory;
            skillDrawerOpen.value = false;
        },
    });
}

/* --------------------------- Quick publish toggles --------------------------- */

const togglingIds = ref<number[]>([]);

function toggleCategoryPublished(category: SkillCategory): void {
    togglingIds.value.push(category.id);
    router.put(
        `/admin/skills/categories/${category.id}`,
        { is_published: !category.is_published },
        {
            preserveScroll: true,
            preserveState: true,
            onFinish: () => {
                togglingIds.value = togglingIds.value.filter((id) => id !== category.id);
            },
        },
    );
}

function toggleSkillPublished(skill: Skill): void {
    togglingIds.value.push(skill.id);
    router.put(
        `/admin/skills/${skill.id}`,
        { is_published: !skill.is_published },
        {
            preserveScroll: true,
            preserveState: true,
            onFinish: () => {
                togglingIds.value = togglingIds.value.filter((id) => id !== skill.id);
            },
        },
    );
}

/* -------------------------------- Deletion -------------------------------- */

interface DeleteTarget {
    kind: 'category' | 'skill';
    id: number;
    label: string;
    note: string;
}

const deleteTarget = ref<DeleteTarget | null>(null);
const deleting = ref(false);

function askDeleteCategory(category: SkillCategory): void {
    deleteTarget.value = {
        kind: 'category',
        id: category.id,
        label: category.label,
        note:
            category.skills.length > 0
                ? `This will permanently remove the category and its ${category.skills.length} skill${category.skills.length === 1 ? '' : 's'}.`
                : 'This will permanently remove the category.',
    };
}

function askDeleteSkill(skill: Skill): void {
    deleteTarget.value = {
        kind: 'skill',
        id: skill.id,
        label: skill.name,
        note: 'This skill will be removed from the public skills grid.',
    };
}

const deleteTitle = computed(() =>
    deleteTarget.value?.kind === 'category' ? 'Delete skill category?' : 'Delete skill?',
);
const deleteMessage = computed(() =>
    deleteTarget.value
        ? `“${deleteTarget.value.label}” — ${deleteTarget.value.note}`
        : '',
);

function confirmDelete(): void {
    const target = deleteTarget.value;
    if (!target || deleting.value) return;

    deleting.value = true;
    const url =
        target.kind === 'category'
            ? `/admin/skills/categories/${target.id}`
            : `/admin/skills/${target.id}`;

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
    <AdminLayout title="Skills Matrix">
        <div class="mx-auto max-w-[1480px] space-y-6">
            <AdminHero
                eyebrow="Portfolio · Capabilities"
                title="Skills Matrix"
                subtitle="Organize the tech stack shown on the home page into categories and skill chips. Toggle visibility instantly or open an editor for details."
                icon="bi-lightning-charge-fill"
                accent="cyan"
            >
                <template #actions>
                    <button type="button" :class="[adminGhostButtonClass, 'h-11']" @click="openCreateCategory">
                        <i class="bi bi-folder-plus" aria-hidden="true" /> New Category
                    </button>
                    <button type="button" :class="[adminPrimaryButtonClass, 'h-11']" :disabled="!activeCategory" @click="openCreateSkill">
                        <i class="bi bi-plus-lg" aria-hidden="true" /> Add Skill
                    </button>
                </template>
                <template #stats>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-collection text-cyan-300" aria-hidden="true" /> {{ props.categories.length }} categories
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-stars text-violet-300" aria-hidden="true" /> {{ totalSkills }} skills
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/[0.06] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-emerald-200/80">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 shadow-[0_0_10px_rgba(52,211,153,0.9)]" aria-hidden="true" /> {{ liveSkills }} live on site
                    </span>
                </template>
            </AdminHero>

            <!-- Category selector -->
            <section v-if="props.categories.length" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div
                    v-for="category in props.categories"
                    :key="category.id"
                    role="button"
                    tabindex="0"
                    class="group relative cursor-pointer overflow-hidden rounded-2xl border p-4 text-left transition-all duration-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-400"
                    :class="
                        activeCategory?.id === category.id
                            ? 'border-cyan-400/45 bg-linear-to-br from-cyan-400/[0.12] via-white/[0.03] to-transparent shadow-[0_20px_60px_-30px_rgba(34,211,238,0.75)]'
                            : 'border-white/[0.07] bg-white/[0.025] hover:-translate-y-0.5 hover:border-white/20 hover:bg-white/[0.045]'
                    "
                    @click="activeCategoryId = category.id"
                    @keydown.enter.prevent="activeCategoryId = category.id"
                    @keydown.space.prevent="activeCategoryId = category.id"
                >
                    <span
                        v-if="activeCategory?.id === category.id"
                        class="pointer-events-none absolute inset-x-0 top-0 h-px bg-linear-to-r from-cyan-400 via-sky-400/50 to-transparent"
                        aria-hidden="true"
                    />
                    <div class="flex items-start justify-between gap-3">
                        <span
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border text-[16px] transition-all duration-300"
                            :class="
                                activeCategory?.id === category.id
                                    ? 'border-cyan-400/30 bg-cyan-400/15 text-cyan-200 shadow-[0_0_24px_-6px_rgba(34,211,238,0.8)]'
                                    : 'border-white/[0.08] bg-white/[0.04] text-white/45 group-hover:text-cyan-200'
                            "
                            aria-hidden="true"
                        >
                            <i class="bi" :class="category.icon" />
                        </span>
                        <div class="flex items-center gap-1">
                            <button
                                type="button"
                                :class="adminMiniButtonClass"
                                aria-label="Edit category"
                                @click.stop="openEditCategory(category)"
                            >
                                <i class="bi bi-pencil" aria-hidden="true" />
                            </button>
                            <button
                                type="button"
                                :class="[adminMiniButtonClass, 'hover:!border-rose-400/40 hover:!bg-rose-500/10 hover:!text-rose-200']"
                                aria-label="Delete category"
                                @click.stop="askDeleteCategory(category)"
                            >
                                <i class="bi bi-trash3" aria-hidden="true" />
                            </button>
                        </div>
                    </div>

                    <p class="mb-0 mt-3 truncate font-heading text-[15px] font-bold text-white">{{ category.label }}</p>
                    <div class="mt-2.5 flex items-center justify-between gap-2">
                        <span class="font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/35">
                            {{ category.skills.length }} skill{{ category.skills.length === 1 ? '' : 's' }} · #{{ category.position }}
                        </span>
                        <button
                            type="button"
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border px-2 py-0.5 font-nav text-[9px] font-bold uppercase tracking-[0.12em] transition disabled:opacity-50"
                            :class="
                                category.is_published
                                    ? 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200 hover:bg-emerald-400/20'
                                    : 'border-white/10 bg-white/[0.04] text-white/35 hover:text-white/60'
                            "
                            :disabled="togglingIds.includes(category.id)"
                            aria-label="Toggle category visibility"
                            @click.stop="toggleCategoryPublished(category)"
                        >
                            <span
                                class="h-1.5 w-1.5 rounded-full"
                                :class="category.is_published ? 'bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.9)]' : 'bg-white/30'"
                                aria-hidden="true"
                            />
                            {{ category.is_published ? 'Live' : 'Hidden' }}
                        </button>
                    </div>
                </div>

                <button
                    type="button"
                    class="group flex min-h-[128px] cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border border-dashed border-white/[0.12] bg-white/[0.015] text-white/35 transition-all duration-300 hover:border-cyan-400/40 hover:bg-cyan-400/[0.05] hover:text-cyan-200"
                    @click="openCreateCategory"
                >
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-white/[0.08] bg-white/[0.03] text-[16px] transition group-hover:border-cyan-400/30 group-hover:bg-cyan-400/10">
                        <i class="bi bi-plus-lg" aria-hidden="true" />
                    </span>
                    <span class="font-nav text-[10px] font-bold uppercase tracking-[0.16em]">New Category</span>
                </button>
            </section>

            <!-- Active category skills -->
            <AdminPanel
                v-if="activeCategory"
                :title="`${activeCategory.label} · Skills`"
                :subtitle="`${activeCategory.skills.length} skill${activeCategory.skills.length === 1 ? '' : 's'} in this category — drag-free ordering via position number`"
                :icon="activeCategory.icon"
                accent="violet"
            >
                <template #actions>
                    <button type="button" :class="[adminPrimaryButtonClass, 'h-9 px-4 text-[10.5px]']" @click="openCreateSkill">
                        <i class="bi bi-plus-lg" aria-hidden="true" /> Add Skill
                    </button>
                </template>

                <div v-if="activeCategory.skills.length" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    <div
                        v-for="skill in activeCategory.skills"
                        :key="skill.id"
                        class="group flex items-center gap-3.5 rounded-2xl border border-white/[0.07] bg-white/[0.022] p-3.5 transition-all duration-300 hover:border-violet-400/25 hover:bg-white/[0.04]"
                    >
                        <span
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border text-[18px] transition-all duration-300"
                            :class="
                                skill.is_published
                                    ? 'border-violet-400/25 bg-violet-400/10 text-violet-200 shadow-[0_0_22px_-8px_rgba(167,139,250,0.8)]'
                                    : 'border-white/[0.07] bg-white/[0.03] text-white/30'
                            "
                            aria-hidden="true"
                        >
                            <i class="bi" :class="skill.icon" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="mb-0 truncate text-[13.5px] font-bold text-white/90">{{ skill.name }}</p>
                            <p class="mb-0 mt-0.5 font-nav text-[9.5px] font-bold uppercase tracking-[0.14em] text-white/30">
                                position {{ skill.position }}
                            </p>
                        </div>
                        <div class="flex shrink-0 items-center gap-1.5">
                            <button
                                type="button"
                                class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-lg border px-2.5 font-nav text-[9.5px] font-bold uppercase tracking-[0.12em] transition disabled:opacity-50"
                                :class="
                                    skill.is_published
                                        ? 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200 hover:bg-emerald-400/20'
                                        : 'border-white/[0.08] bg-white/[0.03] text-white/35 hover:border-white/20 hover:text-white/70'
                                "
                                :disabled="togglingIds.includes(skill.id)"
                                :aria-label="`Toggle ${skill.name} visibility`"
                                @click="toggleSkillPublished(skill)"
                            >
                                <span
                                    class="h-1.5 w-1.5 rounded-full"
                                    :class="skill.is_published ? 'bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.9)]' : 'bg-white/30'"
                                    aria-hidden="true"
                                />
                                {{ skill.is_published ? 'Live' : 'Hidden' }}
                            </button>
                            <button
                                type="button"
                                :class="adminMiniButtonClass"
                                aria-label="Edit skill"
                                @click="openEditSkill(skill)"
                            >
                                <i class="bi bi-pencil" aria-hidden="true" />
                            </button>
                            <button
                                type="button"
                                :class="[adminMiniButtonClass, 'hover:!border-rose-400/40 hover:!bg-rose-500/10 hover:!text-rose-200']"
                                aria-label="Delete skill"
                                @click="askDeleteSkill(skill)"
                            >
                                <i class="bi bi-trash3" aria-hidden="true" />
                            </button>
                        </div>
                    </div>
                </div>

                <div
                    v-else
                    class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-white/10 bg-white/[0.015] px-6 py-12 text-center"
                >
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl border border-white/[0.08] bg-white/[0.03] text-xl text-white/25">
                        <i class="bi bi-stars" aria-hidden="true" />
                    </span>
                    <p class="mb-0 mt-3 text-[13px] font-semibold text-white/60">No skills in this category yet</p>
                    <p class="mb-0 mt-1 text-[11.5px] text-white/30">Add your first skill to start building this stack.</p>
                    <button type="button" :class="[adminPrimaryButtonClass, 'mt-4 h-10']" @click="openCreateSkill">
                        <i class="bi bi-plus-lg" aria-hidden="true" /> Add Skill
                    </button>
                </div>
            </AdminPanel>

            <section
                v-else
                class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-white/10 bg-white/[0.02] px-6 py-16 text-center"
            >
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl border border-cyan-400/20 bg-cyan-400/10 text-2xl text-cyan-300 shadow-[0_0_30px_-8px_rgba(34,211,238,0.7)]">
                    <i class="bi bi-lightning-charge" aria-hidden="true" />
                </span>
                <h3 class="mb-0 mt-4 font-heading text-lg font-bold text-white">Build your skills matrix</h3>
                <p class="mb-0 mt-1.5 max-w-sm text-[12.5px] leading-relaxed text-white/40">
                    Create a category like “Backend” or “AI / ML”, then add skill chips with icons. Everything appears on the home page instantly.
                </p>
                <button type="button" :class="[adminPrimaryButtonClass, 'mt-5']" @click="openCreateCategory">
                    <i class="bi bi-folder-plus" aria-hidden="true" /> Create First Category
                </button>
            </section>
        </div>

        <!-- Category drawer -->
        <AdminDrawer
            :open="categoryDrawerOpen"
            :title="editingCategory ? 'Edit Category' : 'New Skill Category'"
            eyebrow="Skills Matrix"
            icon="bi-collection"
            size="md"
            @close="categoryDrawerOpen = false"
        >
            <form id="category-form" class="space-y-5" @submit.prevent="submitCategory">
                <AdminField label="Category label" for-id="category-label" :error="categoryForm.errors.label" required>
                    <input
                        id="category-label"
                        v-model="categoryForm.label"
                        type="text"
                        placeholder="e.g. Backend Engineering"
                        :class="adminInputClass"
                    />
                </AdminField>

                <AdminField label="Icon (Bootstrap Icons class)" for-id="category-icon" :error="categoryForm.errors.icon">
                    <IconField id="category-icon" v-model="categoryForm.icon" placeholder="bi-hdd-stack" />
                </AdminField>

                <div class="grid gap-5 sm:grid-cols-2">
                    <AdminField label="Position" for-id="category-position" :error="categoryForm.errors.position" hint="Lower = first">
                        <input
                            id="category-position"
                            v-model.number="categoryForm.position"
                            type="number"
                            min="0"
                            max="9999"
                            class="h-11 w-full rounded-xl border border-white/[0.09] bg-white/[0.04] px-3.5 text-sm text-white outline-none transition-all duration-300 hover:border-white/20 focus:border-cyan-400/60 focus:bg-white/[0.06] focus:ring-4 focus:ring-cyan-400/10"
                        />
                    </AdminField>
                    <div class="flex items-end pb-1">
                        <div class="w-full rounded-xl border border-white/[0.07] bg-white/[0.025] px-4 py-3">
                            <ToggleSwitch v-model="categoryForm.is_published" label="Published" description="Visible on site" />
                        </div>
                    </div>
                </div>
            </form>

            <template #footer>
                <div class="flex items-center justify-end gap-2.5">
                    <button type="button" :class="[adminGhostButtonClass, 'h-10']" @click="categoryDrawerOpen = false">Cancel</button>
                    <button type="submit" form="category-form" :class="[adminPrimaryButtonClass, 'h-10']" :disabled="categoryForm.processing">
                        <span v-if="categoryForm.processing" class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" aria-hidden="true" />
                        <i v-else class="bi bi-check2-circle" aria-hidden="true" />
                        {{ categoryForm.processing ? 'Saving...' : editingCategory ? 'Update Category' : 'Create Category' }}
                    </button>
                </div>
            </template>
        </AdminDrawer>

        <!-- Skill drawer -->
        <AdminDrawer
            :open="skillDrawerOpen"
            :title="editingSkill ? 'Edit Skill' : 'Add Skill'"
            eyebrow="Skills Matrix"
            icon="bi-stars"
            size="md"
            @close="skillDrawerOpen = false"
        >
            <form id="skill-form" class="space-y-5" @submit.prevent="submitSkill">
                <AdminField label="Skill name" for-id="skill-name" :error="skillForm.errors.name" required>
                    <input
                        id="skill-name"
                        v-model="skillForm.name"
                        type="text"
                        placeholder="e.g. Laravel / PHP"
                        class="h-11 w-full rounded-xl border border-white/[0.09] bg-white/[0.04] px-3.5 text-sm text-white placeholder-white/25 outline-none transition-all duration-300 hover:border-white/20 focus:border-cyan-400/60 focus:bg-white/[0.06] focus:ring-4 focus:ring-cyan-400/10"
                    />
                </AdminField>

                <AdminField label="Category" for-id="skill-category" :error="skillForm.errors.skill_category_id" required>
                    <select
                        id="skill-category"
                        v-model.number="skillForm.skill_category_id"
                        class="h-11 w-full cursor-pointer rounded-xl border border-white/[0.09] bg-[#0a1424] px-3.5 text-sm text-white outline-none transition-all duration-300 hover:border-white/20 focus:border-cyan-400/60 focus:ring-4 focus:ring-cyan-400/10"
                    >
                        <option v-for="category in props.categories" :key="category.id" :value="category.id">
                            {{ category.label }}
                        </option>
                    </select>
                </AdminField>

                <AdminField label="Icon (Bootstrap Icons class)" for-id="skill-icon" :error="skillForm.errors.icon">
                    <IconField id="skill-icon" v-model="skillForm.icon" placeholder="bi-code-slash" />
                </AdminField>

                <div class="grid gap-5 sm:grid-cols-2">
                    <AdminField label="Position" for-id="skill-position" :error="skillForm.errors.position" hint="Lower = first">
                        <input
                            id="skill-position"
                            v-model.number="skillForm.position"
                            type="number"
                            min="0"
                            max="9999"
                            class="h-11 w-full rounded-xl border border-white/[0.09] bg-white/[0.04] px-3.5 text-sm text-white outline-none transition-all duration-300 hover:border-white/20 focus:border-cyan-400/60 focus:bg-white/[0.06] focus:ring-4 focus:ring-cyan-400/10"
                        />
                    </AdminField>
                    <div class="flex items-end pb-1">
                        <div class="w-full rounded-xl border border-white/[0.07] bg-white/[0.025] px-4 py-3">
                            <ToggleSwitch v-model="skillForm.is_published" label="Published" description="Visible on site" />
                        </div>
                    </div>
                </div>
            </form>

            <template #footer>
                <div class="flex items-center justify-end gap-2.5">
                    <button type="button" :class="[adminGhostButtonClass, 'h-10']" @click="skillDrawerOpen = false">Cancel</button>
                    <button type="submit" form="skill-form" :class="[adminPrimaryButtonClass, 'h-10']" :disabled="skillForm.processing">
                        <span v-if="skillForm.processing" class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" aria-hidden="true" />
                        <i v-else class="bi bi-check2-circle" aria-hidden="true" />
                        {{ skillForm.processing ? 'Saving...' : editingSkill ? 'Update Skill' : 'Add Skill' }}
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
