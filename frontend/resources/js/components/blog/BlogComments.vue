<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import type { BlogPost } from '@/types/site';
import StarPicker from '@/components/blog/StarPicker.vue';
import {
    COMMENT_NAME_MAX,
    COMMENT_TEXT_MAX,
    useBlogEngagement,
    type CommentErrors,
} from '@/composables/useBlogEngagement';
import { avatarToneFor, formatBlogDate, initialsOf } from '@/lib/blog';

const props = defineProps<{ post: BlogPost }>();

const { commentsFor, addComment, removeComment, validateComment, setUserRating, userRatingFor } =
    useBlogEngagement();

const comments = computed(() => commentsFor(props.post));
const userRating = computed(() => userRatingFor(props.post.slug));

const name = ref('');
const text = ref('');
const errors = ref<CommentErrors>({});
const status = ref('');
const statusTone = ref<'success' | 'error' | ''>('');
const submitting = ref(false);

function clearFeedback(field?: keyof CommentErrors) {
    if (field && errors.value[field]) {
        errors.value = { ...errors.value, [field]: undefined };
    }
    if (status.value) {
        status.value = '';
        statusTone.value = '';
    }
}

function onNameInput() {
    clearFeedback('name');
}

function onTextInput() {
    clearFeedback('text');
}

function rateFromForm(value: number) {
    setUserRating(props.post.slug, value);
}

async function submit() {
    if (submitting.value) return;

    const nextErrors = validateComment(name.value, text.value);
    errors.value = nextErrors;

    if (nextErrors.name || nextErrors.text) {
        status.value = 'Please fix the highlighted fields before posting.';
        statusTone.value = 'error';
        return;
    }

    submitting.value = true;
    status.value = '';
    statusTone.value = '';

    const created = await addComment(props.post.slug, name.value, text.value);
    submitting.value = false;

    if (!created) {
        status.value = 'Your comment could not be posted. Please try again.';
        statusTone.value = 'error';
        return;
    }

    name.value = '';
    text.value = '';
    errors.value = {};
    status.value = 'Comment posted — thanks for joining the discussion!';
    statusTone.value = 'success';
}

async function remove(id: string, author: string) {
    const removed = await removeComment(props.post.slug, id);
    if (removed) {
        status.value = `Your comment (${author}) was removed.`;
        statusTone.value = 'success';
    } else {
        status.value = 'That comment could not be removed.';
        statusTone.value = 'error';
    }
}

// Reset the form when navigating between articles without leaving the page component.
watch(
    () => props.post.slug,
    () => {
        name.value = '';
        text.value = '';
        errors.value = {};
        status.value = '';
        statusTone.value = '';
    },
);
</script>

<template>
    <section
        class="relative overflow-hidden rounded-[28px] border border-white/[0.08] bg-[#081422]/60 p-6 backdrop-blur-xl sm:p-8"
        aria-labelledby="comments-heading"
    >
        <span
            class="absolute left-7 top-0 h-[3px] w-16 rounded-full bg-linear-to-r from-violet-400 via-fuchsia-300 to-pink-300"
            aria-hidden="true"
        />
        <span
            class="holo-brackets pointer-events-none absolute inset-0 rounded-[28px] text-white/15"
            aria-hidden="true"
        />

        <!-- Header -->
        <div class="relative flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-violet-400/25 bg-violet-400/12 text-[19px] text-violet-300 shadow-[0_0_28px_-8px_rgba(167,139,250,0.6)]"
                    aria-hidden="true"
                >
                    <i class="bi bi-chat-square-text" />
                </span>
                <div>
                    <h3 id="comments-heading" class="mb-0 font-heading text-[20px] font-bold text-white">
                        Discussion
                    </h3>
                    <p class="mb-0 mt-0.5 font-nav text-[11.5px] text-white/45">
                        {{ comments.length }} {{ comments.length === 1 ? 'comment' : 'comments' }} · share your thoughts on this article
                    </p>
                </div>
            </div>
            <span
                class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.04] px-3 py-1.5 font-nav text-[10px] font-semibold uppercase tracking-[0.2em] text-white/50"
            >
                <span class="beacon-pulse h-1.5 w-1.5 rounded-full bg-violet-300" aria-hidden="true" />
                Community thread
            </span>
        </div>

        <!-- Comment form -->
        <form
            class="relative mt-6 rounded-2xl border border-white/[0.07] bg-white/[0.025] p-4 backdrop-blur-md sm:p-5"
            novalidate
            @submit.prevent="submit"
        >
            <div class="mb-4 flex items-center gap-2.5">
                <span
                    class="flex h-8 w-8 items-center justify-center rounded-xl border border-white/10 bg-violet-400/12 text-[13px] text-violet-300"
                    aria-hidden="true"
                >
                    <i class="bi bi-pencil-square" />
                </span>
                <h4 class="mb-0 font-nav text-[10.5px] font-bold uppercase tracking-[0.24em] text-white/50">
                    Leave a comment
                </h4>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="min-w-0">
                    <label
                        for="comment-name"
                        class="mb-1.5 block font-nav text-[11px] font-semibold uppercase tracking-[0.18em] text-white/45"
                    >
                        Name
                    </label>
                    <input
                        id="comment-name"
                        v-model="name"
                        type="text"
                        name="name"
                        autocomplete="name"
                        :maxlength="COMMENT_NAME_MAX"
                        placeholder="Your name"
                        class="w-full rounded-xl border bg-[#07111e]/70 px-3.5 py-2.5 font-nav text-[13px] text-white placeholder:text-white/25 outline-none transition-all duration-300 focus:border-accent/60 focus:ring-2 focus:ring-accent/20"
                        :class="errors.name ? 'border-rose-400/60' : 'border-white/10 hover:border-white/20'"
                        :aria-invalid="errors.name ? 'true' : undefined"
                        :aria-describedby="errors.name ? 'comment-name-error' : undefined"
                        aria-required="true"
                        @input="onNameInput"
                    />
                    <p
                        v-if="errors.name"
                        id="comment-name-error"
                        class="mb-0 mt-1.5 font-nav text-[11.5px] text-rose-300"
                        role="alert"
                    >
                        {{ errors.name }}
                    </p>
                </div>

                <div class="min-w-0">
                    <span
                        class="mb-1.5 block font-nav text-[11px] font-semibold uppercase tracking-[0.18em] text-white/45"
                    >
                        Your rating
                        <span class="font-medium normal-case tracking-normal text-white/30">(optional)</span>
                    </span>
                    <div class="flex items-center gap-2">
                        <StarPicker
                            :model-value="userRating"
                            size="md"
                            label="Rate this article from 1 to 5 stars"
                            @update:model-value="rateFromForm"
                        />
                        <span class="font-nav text-[11.5px] text-white/45" aria-live="polite">
                            {{ userRating ? `${userRating} / 5` : 'No rating yet' }}
                        </span>
                    </div>
                    <p class="mb-0 mt-1 font-nav text-[10.5px] leading-relaxed text-white/30">
                        Your rating is saved with your review.
                    </p>
                </div>
            </div>

            <div class="mt-4">
                <div class="mb-1.5 flex items-center justify-between gap-3">
                    <label
                        for="comment-text"
                        class="block font-nav text-[11px] font-semibold uppercase tracking-[0.18em] text-white/45"
                    >
                        Comment
                    </label>
                    <span class="font-nav text-[10.5px] tabular-nums text-white/30">
                        {{ text.length }} / {{ COMMENT_TEXT_MAX }}
                    </span>
                </div>
                <textarea
                    id="comment-text"
                    v-model="text"
                    name="comment"
                    rows="4"
                    :maxlength="COMMENT_TEXT_MAX"
                    placeholder="Share your thoughts, questions or experience..."
                    class="block min-h-[116px] w-full resize-y rounded-xl border bg-[#07111e]/70 px-3.5 py-3 text-[13.5px] leading-relaxed text-white placeholder:text-white/25 outline-none transition-all duration-300 focus:border-accent/60 focus:ring-2 focus:ring-accent/20"
                    :class="errors.text ? 'border-rose-400/60' : 'border-white/10 hover:border-white/20'"
                    :aria-invalid="errors.text ? 'true' : undefined"
                    :aria-describedby="errors.text ? 'comment-text-error' : undefined"
                    aria-required="true"
                    @input="onTextInput"
                />
                <p
                    v-if="errors.text"
                    id="comment-text-error"
                    class="mb-0 mt-1.5 font-nav text-[11.5px] text-rose-300"
                    role="alert"
                >
                    {{ errors.text }}
                </p>
            </div>

            <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p
                    v-if="status"
                    class="mb-0 font-nav text-[12px] leading-relaxed"
                    :class="statusTone === 'success' ? 'text-emerald-300' : 'text-rose-300'"
                    role="status"
                    aria-live="polite"
                >
                    {{ status }}
                </p>
                <span v-else class="font-nav text-[11.5px] text-white/35">
                    Be respectful and constructive — your comment appears after posting.
                </span>

                <button
                    type="submit"
                    :disabled="submitting"
                    class="shine group inline-flex shrink-0 cursor-pointer items-center justify-center gap-2 rounded-full bg-linear-to-r from-accent to-sky-400 px-5 py-2.5 font-nav text-[12.5px] font-semibold text-white shadow-[0_12px_28px_-12px_rgba(20,157,221,0.9)] transition-all duration-300 hover:-translate-y-0.5 hover:brightness-110 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent disabled:cursor-not-allowed disabled:opacity-60"
                >
                    <i v-if="submitting" class="bi bi-arrow-repeat animate-spin text-[12px]" aria-hidden="true" />
                    <i v-else class="bi bi-send text-[12px]" aria-hidden="true" />
                    {{ submitting ? 'Posting...' : 'Post comment' }}
                </button>
            </div>
        </form>

        <!-- Comment list -->
        <div class="relative mt-7">
            <div class="mb-4 flex items-center gap-2.5">
                <span class="h-px w-6 bg-linear-to-r from-violet-400 to-transparent" aria-hidden="true" />
                <h4 class="mb-0 font-nav text-[10.5px] font-bold uppercase tracking-[0.24em] text-white/40">
                    What readers are saying
                </h4>
            </div>

            <ul v-if="comments.length" class="m-0 flex list-none flex-col gap-3 p-0">
                <li v-for="comment in comments" :key="comment.id">
                    <article
                        class="group relative flex gap-3.5 rounded-2xl border p-4 backdrop-blur-md transition-all duration-300 sm:gap-4 sm:p-5"
                        :class="
                            !comment.is_mine
                                ? 'border-white/[0.06] bg-white/[0.025] hover:border-white/[0.12] hover:bg-white/[0.04]'
                                : 'border-accent/25 bg-accent/[0.06] shadow-[0_14px_36px_-22px_rgba(20,157,221,0.55)] hover:border-accent/40'
                        "
                    >
                        <span
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border font-nav text-[12px] font-bold"
                            :class="avatarToneFor(comment.name)"
                            aria-hidden="true"
                        >
                            {{ initialsOf(comment.name) }}
                        </span>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                <span class="font-nav text-[13px] font-semibold text-white">
                                    {{ comment.name }}
                                </span>
                                <span
                                    v-if="comment.is_mine"
                                    class="rounded-md border border-accent/30 bg-accent/15 px-1.5 py-0.5 font-nav text-[9px] font-bold uppercase tracking-[0.16em] text-sky-200"
                                >
                                    You
                                </span>
                                <span class="font-nav text-[11px] text-white/35">
                                    · {{ formatBlogDate(comment.date) }}
                                </span>
                                <span
                                    v-if="comment.rating"
                                    class="ml-auto inline-flex items-center gap-0.5 rounded-full border border-amber-400/20 bg-amber-400/[0.08] px-2 py-0.5"
                                    :aria-label="`Rated ${comment.rating} out of 5`"
                                >
                                    <i
                                        v-for="n in 5"
                                        :key="n"
                                        class="bi bi-star-fill text-[9px]"
                                        :class="n <= (comment.rating ?? 0) ? 'text-amber-300' : 'text-white/12'"
                                        aria-hidden="true"
                                    />
                                </span>
                            </div>

                            <p class="mb-0 mt-2 whitespace-pre-line break-words text-[13.5px] leading-relaxed text-white/65">
                                {{ comment.text }}
                            </p>

                            <button
                                v-if="comment.is_mine"
                                type="button"
                                class="mt-2.5 inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-white/10 bg-white/[0.03] px-2.5 py-1 font-nav text-[11px] font-medium text-white/45 transition-all duration-300 hover:border-rose-400/40 hover:bg-rose-400/10 hover:text-rose-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                                :aria-label="`Delete comment by ${comment.name}`"
                                @click="remove(comment.id, comment.name)"
                            >
                                <i class="bi bi-trash3 text-[11px]" aria-hidden="true" />
                                Delete
                            </button>
                        </div>
                    </article>
                </li>
            </ul>

            <p
                v-else
                class="mb-0 rounded-2xl border border-dashed border-white/10 bg-white/[0.02] px-5 py-8 text-center font-nav text-[12.5px] text-white/40"
            >
                No comments yet — be the first to share your thoughts.
            </p>
        </div>
    </section>
</template>
