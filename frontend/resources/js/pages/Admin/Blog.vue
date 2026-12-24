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
import type { BlogCategory } from '@/types/site';
import type { AdminBlogBlock, AdminBlogPost, BlogBlockType } from '@/types/admin';
import {
    adminGhostButtonClass,
    adminInputClass,
    adminMiniButtonClass,
    adminPrimaryButtonClass,
    adminTextareaClass,
    formatAdminDate,
} from '@/lib/admin';

const props = defineProps<{
    categories: BlogCategory[];
    posts: AdminBlogPost[];
}>();

const livePosts = computed(() => props.posts.filter((post) => post.is_published).length);
const totalViews = computed(() => props.posts.reduce((sum, post) => sum + post.views, 0));

function formatNumber(value: number): string {
    return new Intl.NumberFormat('en-US').format(value);
}

function categoryFor(post: AdminBlogPost): BlogCategory | null {
    return props.categories.find((category) => category.id === post.blog_category_id) ?? null;
}

function categoryPostCount(categoryId: number): number {
    return props.posts.filter((post) => post.blog_category_id === categoryId).length;
}

function todayIso(): string {
    const now = new Date();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');
    return `${now.getFullYear()}-${month}-${day}`;
}

/* ------------------------------ Categories ------------------------------- */

const categoryDrawerOpen = ref(false);
const editingCategory = ref<BlogCategory | null>(null);

const categoryForm = useForm({
    value: '',
    label: '',
    icon: 'bi-journal-text',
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
        icon: 'bi-journal-text',
        position: (props.categories[props.categories.length - 1]?.position ?? 0) + 1,
        is_published: true,
    });
    categoryForm.reset();
    categoryForm.clearErrors();
    categoryDrawerOpen.value = true;
}

function openEditCategory(category: BlogCategory): void {
    editingCategory.value = category;
    categoryForm.defaults({
        value: category.value,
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
        categoryForm.put(`/admin/blog/categories/${editingCategory.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                categoryDrawerOpen.value = false;
            },
        });
        return;
    }

    categoryForm.post('/admin/blog/categories', {
        preserveScroll: true,
        onSuccess: () => {
            categoryDrawerOpen.value = false;
        },
    });
}

const togglingCategoryId = ref<number | null>(null);

function toggleCategoryPublished(category: BlogCategory): void {
    togglingCategoryId.value = category.id;
    router.put(
        `/admin/blog/categories/${category.id}`,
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

/* ------------------------------- Post editor ------------------------------ */

const postDrawerOpen = ref(false);
const editingPostId = ref<number | null>(null);

interface BlockDraft {
    type: BlogBlockType;
    text: string;
    items: string[];
    ordered: boolean;
    code: string;
    language: string;
    title: string;
    cite: string;
    level: 2 | 3;
    url: string;
    alt: string;
    caption: string;
    width: number;
    height: number;
}

const BLOCK_TYPES: Array<{ value: BlogBlockType; label: string; icon: string }> = [
    { value: 'paragraph', label: 'Paragraph', icon: 'bi-paragraph' },
    { value: 'heading', label: 'Heading', icon: 'bi-type-h2' },
    { value: 'list', label: 'List', icon: 'bi-list-ul' },
    { value: 'quote', label: 'Quote', icon: 'bi-quote' },
    { value: 'code', label: 'Code', icon: 'bi-code-slash' },
    { value: 'callout', label: 'Callout', icon: 'bi-lightbulb' },
    { value: 'image', label: 'Image', icon: 'bi-image' },
];

function blockMeta(type: BlogBlockType): { label: string; icon: string } {
    return BLOCK_TYPES.find((item) => item.value === type) ?? BLOCK_TYPES[0]!;
}

function makeBlock(type: BlogBlockType): BlockDraft {
    return {
        type,
        text: '',
        items: [],
        ordered: false,
        code: '',
        language: type === 'code' ? 'php' : '',
        title: '',
        cite: '',
        level: 2,
        url: '',
        alt: '',
        caption: '',
        width: 1200,
        height: type === 'image' ? 675 : 675,
    };
}

function draftFromBlock(block: AdminBlogBlock): BlockDraft {
    const draft = makeBlock(block.type);
    return {
        ...draft,
        text: block.text ?? '',
        items: [...(block.items ?? [])],
        ordered: Boolean(block.ordered),
        code: block.code ?? '',
        language: block.language ?? draft.language,
        title: block.title ?? '',
        cite: block.cite ?? '',
        level: block.level === 3 ? 3 : 2,
        url: block.url ?? '',
        alt: block.alt ?? '',
        caption: block.caption ?? '',
        width: block.width ?? 1200,
        height: block.height ?? 675,
    };
}

const postForm = useForm({
    title: '',
    slug: '',
    excerpt: '',
    blog_category_id: props.categories[0]?.id ?? 0,
    tags: [] as string[],
    cover: '',
    author: 'Hridoy Hussain',
    published_at: todayIso(),
    read_time: 5,
    views: 0,
    rating_distribution: [0, 0, 0, 0, 0] as number[],
    sections: [] as BlockDraft[],
    is_featured: false,
    is_published: true,
    position: 0,
});

function errorFor(key: string): string {
    const errors = postForm.errors as Record<string, string | undefined>;
    return errors[key] ?? '';
}

function openCreatePost(): void {
    editingPostId.value = null;
    postForm.defaults({
        title: '',
        slug: '',
        excerpt: '',
        blog_category_id: props.categories[0]?.id ?? 0,
        tags: [],
        cover: '',
        author: 'Hridoy Hussain',
        published_at: todayIso(),
        read_time: 5,
        views: 0,
        rating_distribution: [0, 0, 0, 0, 0],
        sections: [],
        is_featured: false,
        is_published: true,
        position: (props.posts[props.posts.length - 1]?.position ?? 0) + 1,
    });
    postForm.reset();
    postForm.clearErrors();
    postDrawerOpen.value = true;
}

const loadingPostId = ref<number | null>(null);

/**
 * List payloads ship lightweight summaries; the full article body is fetched
 * on demand when the editor drawer opens.
 */
async function openEditPost(post: AdminBlogPost): Promise<void> {
    if (loadingPostId.value) return;
    loadingPostId.value = post.id;
    editingPostId.value = post.id;

    let full: AdminBlogPost = post;
    try {
        const response = await fetch(`/admin/blog/${post.id}`, {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        });
        const data = (await response.json()) as { post?: AdminBlogPost } | null;
        if (response.ok && data?.post) {
            full = data.post;
        }
    } catch {
        // Fall back to the summary row if the fetch fails.
    } finally {
        loadingPostId.value = null;
    }

    postForm.defaults({
        title: full.title,
        slug: full.slug,
        excerpt: full.excerpt,
        blog_category_id: full.blog_category_id,
        tags: [...full.tags],
        cover: full.cover,
        author: full.author,
        published_at: full.published_at,
        read_time: full.read_time,
        views: full.views,
        rating_distribution: [...full.rating_distribution],
        sections: (full.sections ?? []).map((block) => draftFromBlock(block)),
        is_featured: full.is_featured,
        is_published: full.is_published,
        position: full.position,
    });
    postForm.reset();
    postForm.clearErrors();
    postDrawerOpen.value = true;
}

/* ------------------------------ Block builder ----------------------------- */

function addBlock(type: BlogBlockType): void {
    postForm.sections = [...postForm.sections, makeBlock(type)];
}

function removeBlock(index: number): void {
    postForm.sections = postForm.sections.filter((_, i) => i !== index);
}

function moveBlock(index: number, direction: -1 | 1): void {
    const target = index + direction;
    if (target < 0 || target >= postForm.sections.length) return;
    const next = postForm.sections.slice();
    const [moved] = next.splice(index, 1);
    if (!moved) return;
    next.splice(target, 0, moved);
    postForm.sections = next;
}

function changeBlockType(index: number, rawType: string): void {
    const type = rawType as BlogBlockType;
    if (!BLOCK_TYPES.some((item) => item.value === type)) return;
    const previous = postForm.sections[index];
    if (!previous) return;
    const next = makeBlock(type);
    if ((type === 'paragraph' || type === 'heading' || type === 'quote' || type === 'callout') && previous.text) {
        next.text = previous.text;
    }
    if (type === 'list' && previous.items.length) {
        next.items = [...previous.items];
        next.ordered = previous.ordered;
    }
    if (type === 'quote' && previous.cite) {
        next.cite = previous.cite;
    }
    postForm.sections = postForm.sections.map((block, i) => (i === index ? next : block));
}

function onBlockTypeChange(index: number, event: Event): void {
    changeBlockType(index, (event.target as HTMLSelectElement).value);
}

function serializeSections(): AdminBlogBlock[] {
    return postForm.sections.map((block) => {
        switch (block.type) {
            case 'heading': {
                const payload: AdminBlogBlock = { type: 'heading', text: block.text };
                if (block.level === 3) payload.level = 3;
                return payload;
            }
            case 'list':
                return {
                    type: 'list',
                    items: block.items.filter((item) => item.trim() !== ''),
                    ordered: block.ordered,
                };
            case 'quote': {
                const payload: AdminBlogBlock = { type: 'quote', text: block.text };
                if (block.cite.trim() !== '') payload.cite = block.cite.trim();
                return payload;
            }
            case 'code': {
                const payload: AdminBlogBlock = { type: 'code', code: block.code };
                if (block.language.trim() !== '') payload.language = block.language.trim();
                return payload;
            }
            case 'callout': {
                const payload: AdminBlogBlock = { type: 'callout', text: block.text };
                if (block.title.trim() !== '') payload.title = block.title.trim();
                return payload;
            }
            case 'image': {
                const payload: AdminBlogBlock = {
                    type: 'image',
                    url: block.url.trim(),
                    alt: block.alt.trim(),
                    width: Number(block.width) > 0 ? Math.round(Number(block.width)) : 1200,
                    height: Number(block.height) > 0 ? Math.round(Number(block.height)) : 675,
                };
                if (block.caption.trim() !== '') payload.caption = block.caption.trim();
                return payload;
            }
            default:
                return { type: 'paragraph', text: block.text };
        }
    });
}

function submitPost(): void {
    postForm.transform((data) => ({
        ...data,
        sections: serializeSections(),
    }));

    if (editingPostId.value) {
        postForm.put(`/admin/blog/${editingPostId.value}`, {
            preserveScroll: true,
            onSuccess: () => {
                postDrawerOpen.value = false;
            },
        });
        return;
    }

    postForm.post('/admin/blog', {
        preserveScroll: true,
        onSuccess: () => {
            postDrawerOpen.value = false;
        },
    });
}

const togglingPostId = ref<number | null>(null);

function togglePostPublished(post: AdminBlogPost): void {
    togglingPostId.value = post.id;
    router.put(
        `/admin/blog/${post.id}`,
        { is_published: !post.is_published },
        {
            preserveScroll: true,
            preserveState: true,
            onFinish: () => {
                togglingPostId.value = null;
            },
        },
    );
}

/* -------------------------------- Deletion ------------------------------- */

interface DeleteTarget {
    kind: 'post' | 'category';
    id: number;
    label: string;
}

const deleteTarget = ref<DeleteTarget | null>(null);
const deleting = ref(false);

function askDeletePost(post: AdminBlogPost): void {
    deleteTarget.value = { kind: 'post', id: post.id, label: post.title };
}

function askDeleteCategory(category: BlogCategory): void {
    deleteTarget.value = { kind: 'category', id: category.id, label: category.label };
}

const deleteTitle = computed(() =>
    deleteTarget.value?.kind === 'category' ? 'Delete blog category?' : 'Delete blog post?',
);

const deleteMessage = computed(() => {
    const target = deleteTarget.value;
    if (!target) return '';
    if (target.kind === 'category') {
        return `“${target.label}” will be removed. Categories that still have posts cannot be deleted — move or delete those posts first.`;
    }
    return `“${target.label}” — the article, its comments, ratings and view records will be permanently deleted.`;
});

function confirmDelete(): void {
    const target = deleteTarget.value;
    if (!target || deleting.value) return;

    deleting.value = true;
    const url =
        target.kind === 'category'
            ? `/admin/blog/categories/${target.id}`
            : `/admin/blog/${target.id}`;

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
    <AdminLayout title="Blog Posts">
        <div class="mx-auto max-w-[1480px] space-y-6">
            <AdminHero
                eyebrow="Journal · Editorial Studio"
                title="Blog & Articles"
                subtitle="Write long-form journal entries with a rich block editor, manage categories, control visibility and track views and comments."
                icon="bi-journal-richtext"
                accent="violet"
            >
                <template #actions>
                    <button type="button" :class="[adminGhostButtonClass, 'h-11']" @click="openCreateCategory">
                        <i class="bi bi-folder-plus" aria-hidden="true" /> New Category
                    </button>
                    <button type="button" :class="[adminPrimaryButtonClass, 'h-11']" @click="openCreatePost">
                        <i class="bi bi-plus-lg" aria-hidden="true" /> New Article
                    </button>
                </template>
                <template #stats>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-journal-text text-violet-300" aria-hidden="true" /> {{ props.posts.length }} articles
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/[0.06] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-emerald-200/80">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 shadow-[0_0_10px_rgba(52,211,153,0.9)]" aria-hidden="true" /> {{ livePosts }} published
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-eye-fill text-cyan-300" aria-hidden="true" /> {{ formatNumber(totalViews) }} total views
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-chat-square-quote-fill text-amber-300" aria-hidden="true" /> {{ props.posts.reduce((sum, post) => sum + post.comments_count, 0) }} comments
                    </span>
                </template>
            </AdminHero>

            <!-- Categories -->
            <AdminPanel title="Journal Categories" subtitle="Topic filters used on the blog listing page" icon="bi-folder2-open" accent="cyan">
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
                                ? 'border-cyan-400/20 bg-cyan-400/[0.07]'
                                : 'border-white/[0.07] bg-white/[0.02]'
                        "
                    >
                        <span
                            class="flex h-7 w-7 items-center justify-center rounded-lg text-[12px]"
                            :class="category.is_published ? 'bg-cyan-400/10 text-cyan-200' : 'bg-white/[0.04] text-white/30'"
                            aria-hidden="true"
                        >
                            <i class="bi" :class="category.icon" />
                        </span>
                        <button
                            type="button"
                            class="flex cursor-pointer items-center gap-2 text-left disabled:cursor-default"
                            :disabled="togglingCategoryId === category.id"
                            :aria-label="`Toggle ${category.label} visibility`"
                            @click="toggleCategoryPublished(category)"
                        >
                            <span class="text-[12.5px] font-bold" :class="category.is_published ? 'text-white/85' : 'text-white/40'">
                                {{ category.label }}
                            </span>
                            <span class="font-nav text-[9px] font-bold uppercase tracking-[0.12em] text-white/25">
                                #{{ category.value }} · {{ categoryPostCount(category.id) }} posts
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
                    No blog categories yet. Create one before writing your first article.
                </p>
            </AdminPanel>

            <!-- Posts -->
            <section v-if="props.posts.length" class="grid gap-5 xl:grid-cols-2">
                <article
                    v-for="post in props.posts"
                    :key="post.id"
                    class="group relative flex flex-col overflow-hidden rounded-3xl border border-white/[0.08] bg-white/[0.025] shadow-[0_26px_70px_-40px_rgba(0,0,0,0.95)] backdrop-blur-xl transition-all duration-300 hover:-translate-y-0.5 hover:border-violet-400/25 hover:bg-white/[0.04] sm:flex-row"
                >
                    <div class="relative h-44 w-full shrink-0 overflow-hidden bg-linear-to-br from-[#0e1430] via-[#0a1022] to-[#170c2a] sm:h-auto sm:w-48">
                        <img
                            v-if="post.cover"
                            :src="post.cover"
                            :alt="post.title"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                            loading="lazy"
                        />
                        <div v-else class="flex h-full w-full items-center justify-center">
                            <i class="bi bi-journal-richtext text-3xl text-white/10" aria-hidden="true" />
                        </div>
                        <span class="absolute left-2.5 top-2.5 inline-flex items-center gap-1 rounded-lg border border-white/10 bg-[#040911]/70 px-2 py-1 font-nav text-[9px] font-bold uppercase tracking-[0.14em] text-white/60 backdrop-blur-md">
                            #{{ post.position }}
                        </span>
                        <span
                            v-if="post.is_featured"
                            class="absolute bottom-2.5 left-2.5 inline-flex items-center gap-1 rounded-lg border border-amber-300/30 bg-amber-400/20 px-2 py-1 font-nav text-[9px] font-bold uppercase tracking-[0.14em] text-amber-100 backdrop-blur-md"
                        >
                            <i class="bi bi-star-fill text-[8px]" aria-hidden="true" /> Featured
                        </span>
                    </div>

                    <div class="flex min-w-0 flex-1 flex-col p-5">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span
                                v-if="categoryFor(post)"
                                class="inline-flex items-center gap-1.5 rounded-md border border-cyan-400/20 bg-cyan-400/10 px-2 py-0.5 font-nav text-[9px] font-bold uppercase tracking-[0.12em] text-cyan-200/85"
                            >
                                <i class="bi" :class="categoryFor(post)?.icon" aria-hidden="true" />
                                {{ categoryFor(post)?.label }}
                            </span>
                            <span class="rounded-md border border-white/[0.07] bg-white/[0.03] px-2 py-0.5 font-nav text-[9px] font-bold uppercase tracking-[0.12em] text-white/40">
                                {{ formatAdminDate(post.published_at) }}
                            </span>
                            <span
                                v-if="post.rating_average"
                                class="inline-flex items-center gap-1 rounded-md border border-amber-300/20 bg-amber-400/10 px-2 py-0.5 font-nav text-[9px] font-bold uppercase tracking-[0.12em] text-amber-200"
                            >
                                <i class="bi bi-star-fill text-[8px]" aria-hidden="true" /> {{ post.rating_average.toFixed(1) }} · {{ post.rating_count }}
                            </span>
                        </div>

                        <h3 class="mb-0 mt-2.5 line-clamp-2 font-heading text-[16.5px] font-bold leading-snug text-white">
                            {{ post.title }}
                        </h3>
                        <p class="mb-0 mt-1.5 line-clamp-2 text-[12px] leading-relaxed text-white/40">
                            {{ post.excerpt || 'No excerpt yet.' }}
                        </p>

                        <div class="mb-4 mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 font-nav text-[9.5px] font-bold uppercase tracking-[0.12em] text-white/30">
                            <span class="inline-flex items-center gap-1"><i class="bi bi-person text-[10px]" aria-hidden="true" /> {{ post.author }}</span>
                            <span class="inline-flex items-center gap-1"><i class="bi bi-eye text-[10px]" aria-hidden="true" /> {{ formatNumber(post.views) }}</span>
                            <span class="inline-flex items-center gap-1"><i class="bi bi-chat-square-quote text-[10px]" aria-hidden="true" /> {{ post.comments_count }}</span>
                            <span class="inline-flex items-center gap-1"><i class="bi bi-clock text-[10px]" aria-hidden="true" /> {{ post.read_time }} min</span>
                            <span class="inline-flex items-center gap-1"><i class="bi bi-boxes text-[10px]" aria-hidden="true" /> {{ post.blocks_count ?? post.sections?.length ?? 0 }} blocks</span>
                        </div>

                        <div class="mt-auto flex flex-wrap items-center justify-between gap-2 border-t border-white/[0.06] pt-4">
                            <button
                                type="button"
                                class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-lg border px-2.5 font-nav text-[9px] font-bold uppercase tracking-[0.12em] transition disabled:opacity-50"
                                :class="
                                    post.is_published
                                        ? 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200 hover:bg-emerald-400/20'
                                        : 'border-white/[0.08] bg-white/[0.03] text-white/35 hover:border-white/20 hover:text-white/70'
                                "
                                :disabled="togglingPostId === post.id"
                                :aria-label="`Toggle ${post.title} visibility`"
                                @click="togglePostPublished(post)"
                            >
                                <span
                                    class="h-1.5 w-1.5 rounded-full"
                                    :class="post.is_published ? 'bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.9)]' : 'bg-white/30'"
                                    aria-hidden="true"
                                />
                                {{ post.is_published ? 'Published' : 'Draft' }}
                            </button>

                            <div class="flex items-center gap-1.5">
                                <Link
                                    v-if="post.is_published"
                                    :href="`/blog/${post.slug}`"
                                    target="_blank"
                                    :class="adminMiniButtonClass"
                                    aria-label="View live article"
                                >
                                    <i class="bi bi-box-arrow-up-right" aria-hidden="true" />
                                </Link>
                                <button type="button" :class="[adminGhostButtonClass, 'h-8 px-3 text-[9.5px]']" @click="openEditPost(post)">
                                    <i class="bi bi-pencil-square" aria-hidden="true" /> Edit
                                </button>
                                <button
                                    type="button"
                                    :class="[adminMiniButtonClass, 'h-8 w-8 hover:!border-rose-400/40 hover:!bg-rose-500/10 hover:!text-rose-200']"
                                    aria-label="Delete post"
                                    @click="askDeletePost(post)"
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
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl border border-violet-400/20 bg-violet-400/10 text-2xl text-violet-300 shadow-[0_0_30px_-8px_rgba(167,139,250,0.7)]">
                    <i class="bi bi-journal-richtext" aria-hidden="true" />
                </span>
                <h3 class="mb-0 mt-4 font-heading text-lg font-bold text-white">Start your journal</h3>
                <p class="mb-0 mt-1.5 max-w-sm text-[12.5px] leading-relaxed text-white/40">
                    Write your first article with paragraphs, headings, lists, quotes, code snippets and callouts.
                </p>
                <button type="button" :class="[adminPrimaryButtonClass, 'mt-5']" :disabled="!props.categories.length" @click="openCreatePost">
                    <i class="bi bi-plus-lg" aria-hidden="true" /> New Article
                </button>
                <p v-if="!props.categories.length" class="mb-0 mt-2 text-[11px] text-amber-200/70">Create a category first to unlock the editor.</p>
            </section>
        </div>

        <!-- Category drawer -->
        <AdminDrawer
            :open="categoryDrawerOpen"
            :title="editingCategory ? 'Edit Blog Category' : 'New Blog Category'"
            eyebrow="Journal"
            icon="bi-folder2-open"
            size="md"
            @close="categoryDrawerOpen = false"
        >
            <form id="blog-category-form" class="space-y-5" @submit.prevent="submitCategory">
                <AdminField label="Label" for-id="bcat-label" :error="categoryForm.errors.label" required>
                    <input id="bcat-label" v-model="categoryForm.label" type="text" placeholder="e.g. AI / ML" :class="adminInputClass" @input="onCategoryLabelInput" />
                </AdminField>
                <AdminField label="Value" for-id="bcat-value" :error="categoryForm.errors.value" hint="Unique slug key stored on posts" required>
                    <input id="bcat-value" v-model="categoryForm.value" type="text" placeholder="ai-ml" :class="adminInputClass" />
                </AdminField>
                <AdminField label="Icon" for-id="bcat-icon" :error="categoryForm.errors.icon">
                    <IconField id="bcat-icon" v-model="categoryForm.icon" placeholder="bi-cpu" />
                </AdminField>
                <div class="grid gap-5 sm:grid-cols-2">
                    <AdminField label="Position" for-id="bcat-position" :error="categoryForm.errors.position" hint="Lower = first">
                        <input id="bcat-position" v-model.number="categoryForm.position" type="number" min="0" max="9999" :class="adminInputClass" />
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
                    <button type="submit" form="blog-category-form" :class="[adminPrimaryButtonClass, 'h-10']" :disabled="categoryForm.processing">
                        <span v-if="categoryForm.processing" class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" aria-hidden="true" />
                        <i v-else class="bi bi-check2-circle" aria-hidden="true" />
                        {{ categoryForm.processing ? 'Saving...' : editingCategory ? 'Update Category' : 'Create Category' }}
                    </button>
                </div>
            </template>
        </AdminDrawer>

        <!-- Post editor drawer -->
        <AdminDrawer
            :open="postDrawerOpen"
            :title="editingPostId ? 'Edit Article' : 'Write New Article'"
            eyebrow="Block Editor"
            icon="bi-vector-pen"
            size="xl"
            @close="postDrawerOpen = false"
        >
            <form id="blog-post-form" class="space-y-7" @submit.prevent="submitPost">
                <!-- Story basics -->
                <section class="space-y-5">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg border border-violet-400/25 bg-violet-400/10 font-nav text-[10px] font-bold text-violet-200">01</span>
                        <h4 class="m-0 font-nav text-[11px] font-bold uppercase tracking-[0.2em] text-white/60">Article Identity</h4>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <AdminField label="Title" for-id="post-title" :error="postForm.errors.title" required>
                            <input id="post-title" v-model="postForm.title" type="text" placeholder="Article headline" :class="adminInputClass" />
                        </AdminField>
                        <AdminField label="Slug" for-id="post-slug" :error="postForm.errors.slug" hint="Leave blank to auto-generate">
                            <input id="post-slug" v-model="postForm.slug" type="text" placeholder="building-ai-agents-laravel" :class="adminInputClass" />
                        </AdminField>
                    </div>

                    <AdminField label="Excerpt" for-id="post-excerpt" :error="postForm.errors.excerpt" hint="Short summary shown on cards and meta">
                        <textarea id="post-excerpt" v-model="postForm.excerpt" rows="3" placeholder="One or two sentences that hook the reader..." :class="adminTextareaClass" />
                    </AdminField>

                    <AdminField label="Cover image" :error="postForm.errors.cover">
                        <MediaField v-model="postForm.cover" folder="blog" preview="banner" placeholder="/blog/my-cover.jpg" />
                    </AdminField>
                </section>

                <!-- Publishing -->
                <section class="space-y-5 border-t border-white/[0.06] pt-6">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg border border-cyan-400/25 bg-cyan-400/10 font-nav text-[10px] font-bold text-cyan-200">02</span>
                        <h4 class="m-0 font-nav text-[11px] font-bold uppercase tracking-[0.2em] text-white/60">Publishing & Metadata</h4>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        <AdminField label="Category" for-id="post-category" :error="postForm.errors.blog_category_id" required>
                            <select id="post-category" v-model.number="postForm.blog_category_id" :class="adminInputClass">
                                <option v-for="category in props.categories" :key="category.id" :value="category.id">{{ category.label }}</option>
                            </select>
                        </AdminField>
                        <AdminField label="Author" for-id="post-author" :error="postForm.errors.author">
                            <input id="post-author" v-model="postForm.author" type="text" :class="adminInputClass" />
                        </AdminField>
                        <AdminField label="Publish date" for-id="post-date" :error="postForm.errors.published_at" required>
                            <input id="post-date" v-model="postForm.published_at" type="date" :class="adminInputClass" />
                        </AdminField>
                        <AdminField label="Read time (min)" for-id="post-read" :error="postForm.errors.read_time">
                            <input id="post-read" v-model.number="postForm.read_time" type="number" min="1" max="240" :class="adminInputClass" />
                        </AdminField>
                        <AdminField label="Position" for-id="post-position" :error="postForm.errors.position" hint="Lower = first">
                            <input id="post-position" v-model.number="postForm.position" type="number" min="0" max="9999" :class="adminInputClass" />
                        </AdminField>
                        <AdminField label="Base views" for-id="post-views" :error="postForm.errors.views" hint="Seeded count">
                            <input id="post-views" v-model.number="postForm.views" type="number" min="0" :class="adminInputClass" />
                        </AdminField>
                        <div class="rounded-xl border border-white/[0.07] bg-white/[0.025] px-4 py-3">
                            <ToggleSwitch v-model="postForm.is_published" label="Published" description="Live on blog" />
                        </div>
                        <div class="rounded-xl border border-white/[0.07] bg-white/[0.025] px-4 py-3">
                            <ToggleSwitch v-model="postForm.is_featured" label="Featured" description="Highlight badge" />
                        </div>
                    </div>

                    <div>
                        <p class="mb-1.5 font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45">Tags</p>
                        <ListEditor v-model="postForm.tags" placeholder="e.g. laravel" add-label="Add tag" empty-text="No tags yet." />
                        <p v-if="errorFor('tags')" class="mb-0 mt-1.5 text-[11.5px] font-medium text-rose-300">{{ errorFor('tags') }}</p>
                    </div>
                </section>

                <!-- Block content -->
                <section class="space-y-4 border-t border-white/[0.06] pt-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg border border-emerald-400/25 bg-emerald-400/10 font-nav text-[10px] font-bold text-emerald-200">03</span>
                            <h4 class="m-0 font-nav text-[11px] font-bold uppercase tracking-[0.2em] text-white/60">Article Content</h4>
                        </div>
                        <span class="font-nav text-[9.5px] font-bold uppercase tracking-[0.14em] text-white/25">
                            {{ postForm.sections.length }} block{{ postForm.sections.length === 1 ? '' : 's' }}
                        </span>
                    </div>

                    <!-- Add block toolbar -->
                    <div class="flex flex-wrap gap-2 rounded-2xl border border-white/[0.07] bg-white/[0.022] p-3">
                        <button
                            v-for="item in BLOCK_TYPES"
                            :key="item.value"
                            type="button"
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-white/[0.08] bg-white/[0.03] px-3 py-2 text-[11px] font-bold text-white/55 transition-all duration-200 hover:-translate-y-0.5 hover:border-violet-400/35 hover:bg-violet-400/10 hover:text-violet-100"
                            @click="addBlock(item.value)"
                        >
                            <i class="bi" :class="item.icon" aria-hidden="true" /> {{ item.label }}
                        </button>
                    </div>

                    <div v-if="postForm.sections.length" class="space-y-4">
                        <div
                            v-for="(block, index) in postForm.sections"
                            :key="index"
                            class="rounded-2xl border border-white/[0.07] bg-white/[0.022] p-4"
                        >
                            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg border border-white/[0.08] bg-white/[0.04] font-nav text-[10px] font-bold text-white/45">
                                        {{ String(index + 1).padStart(2, '0') }}
                                    </span>
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg border border-violet-400/20 bg-violet-400/10 text-[13px] text-violet-200" aria-hidden="true">
                                        <i class="bi" :class="blockMeta(block.type).icon" />
                                    </span>
                                    <select
                                        :value="block.type"
                                        class="h-8 cursor-pointer rounded-lg border border-white/[0.08] bg-[#0a1424] px-2.5 font-nav text-[10px] font-bold uppercase tracking-[0.1em] text-white/70 outline-none transition hover:border-violet-400/35 focus:border-violet-400/60"
                                        :aria-label="`Block ${index + 1} type`"
                                        @change="onBlockTypeChange(index, $event)"
                                    >
                                        <option v-for="item in BLOCK_TYPES" :key="item.value" :value="item.value">{{ item.label }}</option>
                                    </select>
                                </div>
                                <div class="flex items-center gap-1">
                                    <button type="button" :class="[adminMiniButtonClass, 'h-8 w-8']" :disabled="index === 0" aria-label="Move block up" @click="moveBlock(index, -1)">
                                        <i class="bi bi-arrow-up" aria-hidden="true" />
                                    </button>
                                    <button type="button" :class="[adminMiniButtonClass, 'h-8 w-8']" :disabled="index === postForm.sections.length - 1" aria-label="Move block down" @click="moveBlock(index, 1)">
                                        <i class="bi bi-arrow-down" aria-hidden="true" />
                                    </button>
                                    <button
                                        type="button"
                                        :class="[adminMiniButtonClass, 'h-8 w-8 hover:!border-rose-400/40 hover:!bg-rose-500/10 hover:!text-rose-200']"
                                        aria-label="Remove block"
                                        @click="removeBlock(index)"
                                    >
                                        <i class="bi bi-trash3" aria-hidden="true" />
                                    </button>
                                </div>
                            </div>

                            <!-- Paragraph -->
                            <textarea
                                v-if="block.type === 'paragraph'"
                                v-model="block.text"
                                rows="4"
                                placeholder="Write a paragraph..."
                                :class="adminTextareaClass"
                            />

                            <!-- Heading -->
                            <div v-else-if="block.type === 'heading'" class="grid gap-3 sm:grid-cols-[1fr_210px]">
                                <input
                                    v-model="block.text"
                                    type="text"
                                    placeholder="Section heading..."
                                    :class="[adminInputClass, 'font-heading text-[15px] font-bold']"
                                    aria-label="Heading text"
                                />
                                <select
                                    v-model.number="block.level"
                                    :class="[adminInputClass, 'cursor-pointer']"
                                    aria-label="Heading level"
                                >
                                    <option :value="2">H2 · Section heading</option>
                                    <option :value="3">H3 · Subheading / FAQ</option>
                                </select>
                            </div>

                            <!-- List -->
                            <div v-else-if="block.type === 'list'" class="grid gap-4 md:grid-cols-[180px_1fr]">
                                <div class="rounded-xl border border-white/[0.07] bg-white/[0.02] px-4 py-3">
                                    <ToggleSwitch v-model="block.ordered" label="Numbered" description="Ordered list" />
                                </div>
                                <div>
                                    <ListEditor v-model="block.items" placeholder="List item..." add-label="Add item" empty-text="No list items yet." />
                                    <p v-if="errorFor(`sections.${index}.items`)" class="mb-0 mt-1.5 text-[11.5px] font-medium text-rose-300">
                                        {{ errorFor(`sections.${index}.items`) }}
                                    </p>
                                </div>
                            </div>

                            <!-- Quote -->
                            <div v-else-if="block.type === 'quote'" class="space-y-3">
                                <textarea v-model="block.text" rows="3" placeholder="A memorable quote..." :class="[adminTextareaClass, 'italic']" />
                                <input v-model="block.cite" type="text" placeholder="Source / attribution (optional)" :class="adminInputClass" />
                            </div>

                            <!-- Code -->
                            <div v-else-if="block.type === 'code'" class="space-y-3">
                                <input v-model="block.language" type="text" placeholder="Language (e.g. php, ts, bash)" :class="[adminInputClass, 'sm:max-w-[220px]']" />
                                <textarea
                                    v-model="block.code"
                                    rows="7"
                                    spellcheck="false"
                                    placeholder="// code snippet"
                                    :class="[adminTextareaClass, 'bg-[#040a14] font-mono text-[12px] leading-relaxed text-cyan-100/90']"
                                />
                            </div>

                            <!-- Callout -->
                            <div v-else-if="block.type === 'callout'" class="space-y-3">
                                <input v-model="block.title" type="text" placeholder="Callout title (optional)" :class="adminInputClass" />
                                <textarea v-model="block.text" rows="3" placeholder="Important note or tip..." :class="adminTextareaClass" />
                            </div>

                            <!-- Image -->
                            <div v-else-if="block.type === 'image'" class="space-y-4">
                                <div class="grid gap-3 md:grid-cols-2">
                                    <AdminField
                                        label="Image URL"
                                        :for-id="`post-block-image-${index}`"
                                        :error="errorFor(`sections.${index}.url`)"
                                    >
                                        <input
                                            :id="`post-block-image-${index}`"
                                            v-model="block.url"
                                            type="text"
                                            placeholder="/images/blog/article-diagram.jpg"
                                            :class="adminInputClass"
                                        />
                                    </AdminField>
                                    <AdminField
                                        label="Alt text"
                                        :for-id="`post-block-alt-${index}`"
                                        :error="errorFor(`sections.${index}.alt`)"
                                    >
                                        <input
                                            :id="`post-block-alt-${index}`"
                                            v-model="block.alt"
                                            type="text"
                                            placeholder="Describe what the image shows"
                                            :class="adminInputClass"
                                        />
                                    </AdminField>
                                </div>
                                <AdminField
                                    label="Caption (optional)"
                                    :for-id="`post-block-caption-${index}`"
                                    :error="errorFor(`sections.${index}.caption`)"
                                >
                                    <input
                                        :id="`post-block-caption-${index}`"
                                        v-model="block.caption"
                                        type="text"
                                        placeholder="Figure caption shown under the image"
                                        :class="adminInputClass"
                                    />
                                </AdminField>
                                <div class="grid grid-cols-2 gap-3 sm:max-w-[280px]">
                                    <AdminField label="Width (px)" :for-id="`post-block-width-${index}`">
                                        <input
                                            :id="`post-block-width-${index}`"
                                            v-model.number="block.width"
                                            type="number"
                                            min="1"
                                            max="6000"
                                            :class="adminInputClass"
                                        />
                                    </AdminField>
                                    <AdminField label="Height (px)" :for-id="`post-block-height-${index}`">
                                        <input
                                            :id="`post-block-height-${index}`"
                                            v-model.number="block.height"
                                            type="number"
                                            min="1"
                                            max="6000"
                                            :class="adminInputClass"
                                        />
                                    </AdminField>
                                </div>
                                <div
                                    v-if="block.url.trim() !== ''"
                                    class="flex items-start gap-3 rounded-xl border border-white/[0.07] bg-[#040a14]/70 p-3"
                                >
                                    <img
                                        :src="block.url"
                                        :alt="block.alt"
                                        class="max-h-32 w-auto rounded-lg border border-white/10 object-contain"
                                    />
                                    <p class="mb-0 text-[11px] leading-relaxed text-white/35">
                                        Images without a URL are dropped on save. Upload files from the
                                        media manager or reference files in <code class="text-white/55">/images/blog/</code>.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-else class="rounded-2xl border border-dashed border-white/10 bg-white/[0.015] px-5 py-10 text-center">
                        <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-2xl border border-white/[0.08] bg-white/[0.03] text-lg text-violet-300/50">
                            <i class="bi bi-vector-pen" aria-hidden="true" />
                        </span>
                        <p class="mb-0 mt-3 text-[12.5px] font-semibold text-white/50">The article is empty</p>
                        <p class="mb-0 mt-1 text-[11.5px] text-white/30">Use the block toolbar above to add paragraphs, headings, lists, quotes, code, callouts or images.</p>
                    </div>
                </section>

                <!-- Seeded rating baseline -->
                <section class="space-y-4 border-t border-white/[0.06] pt-6">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg border border-amber-400/25 bg-amber-400/10 font-nav text-[10px] font-bold text-amber-200">04</span>
                        <div>
                            <h4 class="m-0 font-nav text-[11px] font-bold uppercase tracking-[0.2em] text-white/60">Seeded Rating Baseline</h4>
                            <p class="mb-0 mt-1 text-[11px] text-white/30">Starting star counts merged with live visitor ratings.</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
                        <AdminField
                            v-for="(star, index) in [5, 4, 3, 2, 1]"
                            :key="star"
                            :label="`${star} star`"
                            :for-id="`post-rating-${star}`"
                            :error="errorFor(`rating_distribution.${index}`)"
                        >
                            <input
                                :id="`post-rating-${star}`"
                                v-model.number="postForm.rating_distribution[index]"
                                type="number"
                                min="0"
                                class="h-11 w-full rounded-xl border border-white/[0.09] bg-white/[0.04] px-3.5 text-sm text-white outline-none transition-all duration-300 hover:border-white/20 focus:border-amber-400/60 focus:bg-white/[0.06] focus:ring-4 focus:ring-amber-400/10"
                            />
                        </AdminField>
                    </div>
                </section>
            </form>

            <template #footer>
                <div class="flex items-center justify-between gap-3">
                    <p class="mb-0 hidden items-center gap-2 text-[11px] text-white/30 sm:flex">
                        <i class="bi bi-shield-check text-violet-300/70" aria-hidden="true" />
                        Comments & ratings are stored in MySQL and moderate from the Comments page.
                    </p>
                    <div class="flex items-center gap-2.5">
                        <button type="button" :class="[adminGhostButtonClass, 'h-10']" @click="postDrawerOpen = false">Cancel</button>
                        <button type="submit" form="blog-post-form" :class="[adminPrimaryButtonClass, 'h-10']" :disabled="postForm.processing">
                            <span v-if="postForm.processing" class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" aria-hidden="true" />
                            <i v-else class="bi bi-check2-circle" aria-hidden="true" />
                            {{ postForm.processing ? 'Saving...' : editingPostId ? 'Update Article' : 'Publish Article' }}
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
