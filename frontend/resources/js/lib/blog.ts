/*
|--------------------------------------------------------------------------
| Blog UI Helpers
|--------------------------------------------------------------------------
|
| Shared formatting helpers and literal Tailwind class maps for the journal.
| Literal strings keep Tailwind's scanner happy — no interpolated classes.
|
*/

const AVATAR_TONES = [
    'border-accent/25 bg-accent/15 text-sky-200',
    'border-violet-400/25 bg-violet-400/15 text-violet-200',
    'border-emerald-400/25 bg-emerald-400/15 text-emerald-200',
    'border-amber-400/25 bg-amber-400/15 text-amber-200',
    'border-rose-400/25 bg-rose-400/15 text-rose-200',
] as const;

function hashText(value: string): number {
    let hash = 0;
    for (let i = 0; i < value.length; i += 1) {
        hash = (hash * 31 + value.charCodeAt(i)) >>> 0;
    }
    return hash;
}

/** Initials shown in avatar circles (max two letters). */
export function initialsOf(name: string): string {
    const parts = name.trim().split(/\s+/).filter(Boolean);
    if (!parts.length) return '?';
    const first = parts[0]?.[0] ?? '';
    const last = parts.length > 1 ? (parts[parts.length - 1]?.[0] ?? '') : '';
    return `${first}${last}`.toUpperCase();
}

/** Deterministic avatar tone so the same reviewer keeps the same colour. */
export function avatarToneFor(name: string): string {
    return AVATAR_TONES[hashText(name) % AVATAR_TONES.length]!;
}

/** Human friendly date; seeded YYYY-MM-DD dates are rendered in UTC to avoid day shifts. */
export function formatBlogDate(value: string): string {
    const iso = value.length <= 10 ? `${value}T00:00:00Z` : value;
    const date = new Date(iso);
    if (Number.isNaN(date.getTime())) return value;
    return date.toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        timeZone: 'UTC',
    });
}

export function formatCount(value: number): string {
    return new Intl.NumberFormat('en-US').format(value);
}

export interface BlogCategoryTone {
    icon: string;
    text: string;
    soft: string;
    bar: string;
    glow: string;
    ring: string;
    dots: string;
}

const CATEGORY_TONES: Record<string, BlogCategoryTone> = {
    'ai-ml': {
        icon: 'border-violet-400/25 bg-violet-400/15 text-violet-300',
        text: 'text-violet-300',
        soft: 'bg-violet-400/12 text-violet-200',
        bar: 'from-violet-400 via-fuchsia-300 to-pink-300',
        glow: 'group-hover:shadow-[0_28px_70px_-22px_rgba(167,139,250,0.5)]',
        ring: 'hover:border-violet-400/30',
        dots: 'bg-violet-400',
    },
    'web-dev': {
        icon: 'border-accent/25 bg-accent/15 text-accent',
        text: 'text-accent',
        soft: 'bg-accent/12 text-sky-200',
        bar: 'from-accent via-sky-400 to-cyan-200',
        glow: 'group-hover:shadow-[0_28px_70px_-22px_rgba(20,157,221,0.5)]',
        ring: 'hover:border-accent/30',
        dots: 'bg-accent',
    },
    'laravel-backend': {
        icon: 'border-emerald-400/25 bg-emerald-400/15 text-emerald-300',
        text: 'text-emerald-300',
        soft: 'bg-emerald-400/12 text-emerald-200',
        bar: 'from-emerald-400 via-teal-300 to-sky-300',
        glow: 'group-hover:shadow-[0_28px_70px_-22px_rgba(16,185,129,0.45)]',
        ring: 'hover:border-emerald-400/30',
        dots: 'bg-emerald-400',
    },
    'mobile-cross-platform': {
        icon: 'border-orange-400/25 bg-orange-400/15 text-orange-300',
        text: 'text-orange-300',
        soft: 'bg-orange-400/12 text-orange-200',
        bar: 'from-orange-400 via-pink-400 to-rose-300',
        glow: 'group-hover:shadow-[0_28px_70px_-22px_rgba(251,146,60,0.45)]',
        ring: 'hover:border-orange-400/30',
        dots: 'bg-orange-400',
    },
    'devops-infrastructure': {
        icon: 'border-cyan-400/25 bg-cyan-400/15 text-cyan-300',
        text: 'text-cyan-300',
        soft: 'bg-cyan-400/12 text-cyan-200',
        bar: 'from-cyan-400 via-sky-400 to-indigo-400',
        glow: 'group-hover:shadow-[0_28px_70px_-22px_rgba(34,211,238,0.45)]',
        ring: 'hover:border-cyan-400/30',
        dots: 'bg-cyan-400',
    },
    cybersecurity: {
        icon: 'border-rose-400/25 bg-rose-400/15 text-rose-300',
        text: 'text-rose-300',
        soft: 'bg-rose-400/12 text-rose-200',
        bar: 'from-rose-400 via-orange-300 to-amber-300',
        glow: 'group-hover:shadow-[0_28px_70px_-22px_rgba(251,113,133,0.45)]',
        ring: 'hover:border-rose-400/30',
        dots: 'bg-rose-400',
    },
    'data-engineering': {
        icon: 'border-blue-400/25 bg-blue-400/15 text-blue-300',
        text: 'text-blue-300',
        soft: 'bg-blue-400/12 text-blue-200',
        bar: 'from-blue-400 via-sky-300 to-emerald-300',
        glow: 'group-hover:shadow-[0_28px_70px_-22px_rgba(96,165,250,0.45)]',
        ring: 'hover:border-blue-400/30',
        dots: 'bg-blue-400',
    },
    'blockchain-web3': {
        icon: 'border-amber-400/25 bg-amber-400/15 text-amber-300',
        text: 'text-amber-300',
        soft: 'bg-amber-400/12 text-amber-200',
        bar: 'from-amber-400 via-yellow-300 to-violet-400',
        glow: 'group-hover:shadow-[0_28px_70px_-22px_rgba(251,191,36,0.45)]',
        ring: 'hover:border-amber-400/30',
        dots: 'bg-amber-400',
    },
    'developer-tools-dx': {
        icon: 'border-teal-400/25 bg-teal-400/15 text-teal-300',
        text: 'text-teal-300',
        soft: 'bg-teal-400/12 text-teal-200',
        bar: 'from-teal-400 via-emerald-300 to-lime-300',
        glow: 'group-hover:shadow-[0_28px_70px_-22px_rgba(45,212,191,0.45)]',
        ring: 'hover:border-teal-400/30',
        dots: 'bg-teal-400',
    },
    'emerging-tech': {
        icon: 'border-fuchsia-400/25 bg-fuchsia-400/15 text-fuchsia-300',
        text: 'text-fuchsia-300',
        soft: 'bg-fuchsia-400/12 text-fuchsia-200',
        bar: 'from-fuchsia-400 via-pink-400 to-sky-400',
        glow: 'group-hover:shadow-[0_28px_70px_-22px_rgba(232,121,249,0.45)]',
        ring: 'hover:border-fuchsia-400/30',
        dots: 'bg-fuchsia-400',
    },
    career: {
        icon: 'border-amber-400/25 bg-amber-400/15 text-amber-300',
        text: 'text-amber-300',
        soft: 'bg-amber-400/12 text-amber-200',
        bar: 'from-amber-400 via-orange-300 to-rose-300',
        glow: 'group-hover:shadow-[0_28px_70px_-22px_rgba(251,191,36,0.45)]',
        ring: 'hover:border-amber-400/30',
        dots: 'bg-amber-400',
    },
};

export function categoryTone(value: string): BlogCategoryTone {
    return CATEGORY_TONES[value] ?? CATEGORY_TONES['web-dev']!;
}
