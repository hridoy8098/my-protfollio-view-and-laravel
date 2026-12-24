import { reactive } from 'vue';
import type { BlogComment, BlogPost } from '@/types/site';
import { getBlogPostBySlug } from '@/lib/content';

/*
|--------------------------------------------------------------------------
| Blog Engagement Store (Laravel API backed)
|--------------------------------------------------------------------------
|
| Seeded content supplies baseline views, rating distributions and seeded
| comments through Inertia shared props. Visitor activity is persisted in
| MySQL through the Laravel engagement endpoints:
|
|   GET    /blog/{slug}/engagement       current counts, rating + comments
|   POST   /blog/{slug}/view             one view per visitor per post
|   POST   /blog/{slug}/rate             one 1-5 star rating per visitor (updatable)
|   POST   /blog/{slug}/comments         create a visitor comment
|   DELETE /blog/{slug}/comments/{id}    delete own comment
|
| The browser is identified by an anonymous token stored in localStorage and
| sent as the X-Visitor-Token header. Component code keeps the same composable
| API (addComment/removeComment are async now).
|
*/

export interface RatingSummary {
    /** Average score rounded to one decimal place. */
    average: number;
    count: number;
    userRating: number | null;
    /** Star counts ordered 5★ → 1★ including the visitor's rating. */
    distribution: number[];
}

export interface CommentErrors {
    name?: string;
    text?: string;
}

const TOKEN_KEY = 'hh_visitor_token_v1';
const VIEWED_KEY = 'hh_blog_viewed_v1';
const TOKEN_PATTERN = /^[a-z0-9][a-z0-9_-]{7,63}$/;

export const COMMENT_NAME_MAX = 40;
export const COMMENT_TEXT_MAX = 800;
export const COMMENT_TEXT_MIN = 4;

interface RatingPayload {
    average: number;
    count: number;
    distribution: number[];
}

interface EngagementResponse {
    views: number;
    rating: RatingPayload;
    userRating: number | null;
    comments: BlogComment[];
}

interface RatingResponse {
    rating: RatingPayload;
    userRating: number | null;
}

interface ApiResult<T> {
    ok: boolean;
    status: number;
    data: T | null;
    errors?: Record<string, string[]>;
}

interface RecordState {
    views: number | null;
    rating: RatingSummary | null;
    comments: BlogComment[] | null;
    hydrated: boolean;
    hydrating: boolean;
}

const state = reactive<{ records: Record<string, RecordState> }>({ records: {} });

/* --------------------------- Visitor identity --------------------------- */

let memoryToken = '';
let memoryViewed = new Set<string>();

function randomToken(): string {
    if (typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function') {
        return crypto.randomUUID().toLowerCase();
    }
    return `v-${Date.now().toString(36)}-${Math.random().toString(36).slice(2, 12)}`;
}

function visitorToken(): string {
    if (typeof window === 'undefined') return 'server-visitor';
    try {
        const existing = window.localStorage.getItem(TOKEN_KEY);
        if (existing && TOKEN_PATTERN.test(existing)) return existing;
        const generated = randomToken();
        window.localStorage.setItem(TOKEN_KEY, generated);
        return generated;
    } catch {
        if (!memoryToken) memoryToken = randomToken();
        return memoryToken;
    }
}

function readCookie(name: string): string {
    if (typeof document === 'undefined') return '';
    const match = document.cookie.match(new RegExp(`(?:^|;\\s*)${name}=([^;]+)`));
    return match?.[1] ? decodeURIComponent(match[1]) : '';
}

function csrfToken(): string {
    if (typeof document === 'undefined') return '';
    const meta = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]');
    return meta?.content || readCookie('XSRF-TOKEN');
}

function hasViewed(slug: string): boolean {
    if (typeof window === 'undefined') return true;
    try {
        const raw = window.localStorage.getItem(VIEWED_KEY);
        const list: unknown = raw ? JSON.parse(raw) : [];
        return Array.isArray(list) && list.includes(slug);
    } catch {
        return memoryViewed.has(slug);
    }
}

function markViewed(slug: string): void {
    memoryViewed.add(slug);
    if (typeof window === 'undefined') return;
    try {
        const raw = window.localStorage.getItem(VIEWED_KEY);
        const parsed: unknown = raw ? JSON.parse(raw) : [];
        const list = Array.isArray(parsed) ? parsed.filter((item): item is string => typeof item === 'string') : [];
        if (!list.includes(slug)) {
            list.push(slug);
            window.localStorage.setItem(VIEWED_KEY, JSON.stringify(list.slice(-100)));
        }
    } catch {
        // Storage unavailable: memoryViewed still prevents duplicate calls this session.
    }
}

async function apiFetch<T>(method: string, url: string, body?: unknown): Promise<ApiResult<T>> {
    try {
        const headers: Record<string, string> = {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-Visitor-Token': visitorToken(),
        };
        const csrf = csrfToken();
        if (csrf) headers['X-CSRF-TOKEN'] = csrf;
        if (body !== undefined) headers['Content-Type'] = 'application/json';

        const response = await fetch(url, {
            method,
            headers,
            credentials: 'same-origin',
            body: body !== undefined ? JSON.stringify(body) : undefined,
        });

        let data: unknown = null;
        try {
            data = await response.json();
        } catch {
            data = null;
        }

        const errors =
            data && typeof data === 'object' && 'errors' in data
                ? ((data as { errors?: Record<string, string[]> }).errors ?? undefined)
                : undefined;

        return {
            ok: response.ok,
            status: response.status,
            data: response.ok ? (data as T) : null,
            errors,
        };
    } catch {
        return { ok: false, status: 0, data: null };
    }
}

/* --------------------------- Summary helpers ---------------------------- */

function validRating(value: unknown): number | null {
    const n = typeof value === 'number' ? value : Number(value);
    if (!Number.isInteger(n) || n < 1 || n > 5) return null;
    return n;
}

function summarize(distribution: number[], userRating: number | null): RatingSummary {
    const dist = distribution.slice(0, 5).map((count) => Math.max(0, Math.trunc(count)));
    while (dist.length < 5) dist.push(0);

    const count = dist.reduce((sum, n) => sum + n, 0);
    const total = dist.reduce((sum, n, index) => sum + n * (5 - index), 0);

    return {
        average: count > 0 ? Math.round((total / count) * 10) / 10 : 0,
        count,
        userRating,
        distribution: dist,
    };
}

function baseSummary(post: BlogPost): RatingSummary {
    return summarize(post.rating_distribution, null);
}

function ensureRecord(slug: string): RecordState {
    if (!state.records[slug]) {
        state.records[slug] = {
            views: null,
            rating: null,
            comments: null,
            hydrated: false,
            hydrating: false,
        };
    }
    return state.records[slug]!;
}

function postFor(slug: string): BlogPost | null {
    try {
        return getBlogPostBySlug(slug);
    } catch {
        return null;
    }
}

/* ------------------------------ Hydration ------------------------------- */

async function hydrate(slug: string): Promise<void> {
    const record = ensureRecord(slug);
    if (record.hydrated || record.hydrating) return;
    record.hydrating = true;

    const result = await apiFetch<EngagementResponse>('GET', `/blog/${encodeURIComponent(slug)}/engagement`);
    record.hydrating = false;

    if (!result.ok || !result.data) return;

    record.views = result.data.views;
    record.rating = { ...result.data.rating, userRating: result.data.userRating };
    record.comments = result.data.comments;
    record.hydrated = true;
}

/* -------------------------------- Views --------------------------------- */

export function effectiveViews(post: BlogPost): number {
    return state.records[post.slug]?.views ?? post.views;
}

/**
 * Loads live engagement for the article and records one view per browser.
 * Returns true when this browser's view was newly counted.
 */
export function recordView(slug: string): boolean {
    void hydrate(slug);

    if (hasViewed(slug)) return false;
    markViewed(slug);

    const record = ensureRecord(slug);

    void (async () => {
        const result = await apiFetch<{ views: number }>('POST', `/blog/${encodeURIComponent(slug)}/view`);
        if (result.ok && result.data) {
            record.views = result.data.views;
        }
    })();

    return true;
}

/* -------------------------------- Ratings ------------------------------- */

export function userRatingFor(slug: string): number | null {
    return state.records[slug]?.rating?.userRating ?? null;
}

/** Sets (or updates) the visitor's single star rating for a post. */
export function setUserRating(slug: string, rating: number): boolean {
    const value = validRating(rating);
    if (value === null) return false;

    const post = postFor(slug);
    const record = ensureRecord(slug);

    const previous: RatingSummary | null = record.rating
        ? { ...record.rating, distribution: [...record.rating.distribution] }
        : null;

    const base = previous ?? (post ? baseSummary(post) : summarize([0, 0, 0, 0, 0], null));
    const distribution = [...base.distribution];

    // Remove the visitor's previous vote from the optimistic distribution.
    if (base.userRating !== null) {
        const oldIndex = 5 - base.userRating;
        if (oldIndex >= 0 && oldIndex <= 4) {
            distribution[oldIndex] = Math.max(0, (distribution[oldIndex] ?? 0) - 1);
        }
    }
    const newIndex = 5 - value;
    distribution[newIndex] = (distribution[newIndex] ?? 0) + 1;
    record.rating = summarize(distribution, value);

    void (async () => {
        const result = await apiFetch<RatingResponse>('POST', `/blog/${encodeURIComponent(slug)}/rate`, {
            rating: value,
        });

        if (result.ok && result.data) {
            record.rating = { ...result.data.rating, userRating: result.data.userRating };
        } else {
            record.rating = previous;
        }
    })();

    return true;
}

export function ratingSummary(post: BlogPost): RatingSummary {
    return state.records[post.slug]?.rating ?? baseSummary(post);
}

/* ------------------------------- Comments ------------------------------- */

/** Visitor + seeded comments (server-ordered: own comments, newest first, then seeds). */
export function commentsFor(post: BlogPost): BlogComment[] {
    return state.records[post.slug]?.comments ?? post.comments ?? [];
}

/**
 * Lightweight comment total for cards and rankings. List payloads omit the
 * full comments array, so fall back to comments_count until hydrated.
 */
export function commentCountFor(post: BlogPost): number {
    return (
        state.records[post.slug]?.comments?.length ??
        post.comments_count ??
        post.comments?.length ??
        0
    );
}

export function validateComment(name: string, text: string): CommentErrors {
    const errors: CommentErrors = {};
    const cleanName = name.trim();
    const cleanText = text.trim();

    if (!cleanName) {
        errors.name = 'Please enter your name.';
    } else if (cleanName.length < 2) {
        errors.name = 'Name must be at least 2 characters.';
    } else if (cleanName.length > COMMENT_NAME_MAX) {
        errors.name = `Name must be ${COMMENT_NAME_MAX} characters or fewer.`;
    }

    if (!cleanText) {
        errors.text = 'Please write a comment.';
    } else if (cleanText.length < COMMENT_TEXT_MIN) {
        errors.text = `Comment must be at least ${COMMENT_TEXT_MIN} characters.`;
    } else if (cleanText.length > COMMENT_TEXT_MAX) {
        errors.text = `Comment must be ${COMMENT_TEXT_MAX} characters or fewer.`;
    }

    return errors;
}

/**
 * Posts a visitor comment to Laravel. The comment snapshots the visitor's
 * current rating (if any) so the listing shows what they gave when posting.
 */
export async function addComment(slug: string, name: string, text: string): Promise<BlogComment | null> {
    const cleanName = name.trim();
    const cleanText = text.trim();
    if (Object.keys(validateComment(cleanName, cleanText)).length > 0) return null;

    const record = ensureRecord(slug);
    const result = await apiFetch<{ comment: BlogComment }>(
        'POST',
        `/blog/${encodeURIComponent(slug)}/comments`,
        { name: cleanName, text: cleanText },
    );

    if (!result.ok || !result.data?.comment) return null;

    const comment: BlogComment = { ...result.data.comment, is_mine: true };
    const base = record.comments ?? postFor(slug)?.comments ?? [];
    record.comments = [comment, ...base];
    return comment;
}

/** Removes one of the visitor's own comments. Seeded/foreign comments are protected server-side. */
export async function removeComment(slug: string, id: string): Promise<boolean> {
    const result = await apiFetch<{ removed: boolean }>(
        'DELETE',
        `/blog/${encodeURIComponent(slug)}/comments/${encodeURIComponent(id)}`,
    );

    if (!result.ok) return false;

    const record = ensureRecord(slug);
    const base = record.comments ?? postFor(slug)?.comments ?? [];
    record.comments = base.filter((comment) => comment.id !== id);
    return true;
}

const api = {
    effectiveViews,
    recordView,
    userRatingFor,
    setUserRating,
    ratingSummary,
    commentsFor,
    commentCountFor,
    validateComment,
    addComment,
    removeComment,
};

/** Shared singleton composable for reading and mutating blog engagement. */
export function useBlogEngagement() {
    return api;
}
