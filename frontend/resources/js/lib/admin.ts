/*
|--------------------------------------------------------------------------
| Admin UI helpers (dark Glass + Glow "Command Deck")
|--------------------------------------------------------------------------
| Literal Tailwind class strings only, so the Tailwind v4 scanner picks up
| every utility used across the admin pages and shared admin components.
|
*/

export const adminInputClass =
    'h-11 w-full rounded-xl border border-white/[0.09] bg-white/[0.04] px-3.5 text-sm text-white placeholder-white/25 outline-none transition-all duration-300 hover:border-white/20 focus:border-cyan-400/60 focus:bg-white/[0.06] focus:ring-4 focus:ring-cyan-400/10 disabled:cursor-not-allowed disabled:opacity-50';

export const adminTextareaClass =
    'w-full rounded-xl border border-white/[0.09] bg-white/[0.04] px-3.5 py-3 text-sm leading-relaxed text-white placeholder-white/25 outline-none transition-all duration-300 hover:border-white/20 focus:border-cyan-400/60 focus:bg-white/[0.06] focus:ring-4 focus:ring-cyan-400/10 disabled:cursor-not-allowed disabled:opacity-50';

export const adminSelectClass =
    'h-11 w-full cursor-pointer rounded-xl border border-white/[0.09] bg-[#0a1424] px-3.5 text-sm text-white outline-none transition-all duration-300 hover:border-white/20 focus:border-cyan-400/60 focus:ring-4 focus:ring-cyan-400/10 disabled:cursor-not-allowed disabled:opacity-50';

export const adminPrimaryButtonClass =
    'inline-flex h-11 cursor-pointer items-center justify-center gap-2 rounded-xl bg-linear-to-r from-cyan-400 to-blue-600 px-5 text-xs font-bold uppercase tracking-[0.12em] text-white shadow-[0_14px_34px_-12px_rgba(34,211,238,0.85)] transition-all duration-300 hover:-translate-y-0.5 hover:brightness-110 disabled:cursor-not-allowed disabled:opacity-55 disabled:hover:translate-y-0';

export const adminGhostButtonClass =
    'inline-flex h-11 cursor-pointer items-center justify-center gap-2 rounded-xl border border-white/[0.1] bg-white/[0.04] px-4 text-xs font-bold uppercase tracking-[0.12em] text-white/65 transition-all duration-300 hover:border-white/20 hover:bg-white/[0.08] hover:text-white disabled:cursor-not-allowed disabled:opacity-50';

export const adminDangerButtonClass =
    'inline-flex h-11 cursor-pointer items-center justify-center gap-2 rounded-xl border border-rose-400/25 bg-rose-500/10 px-4 text-xs font-bold uppercase tracking-[0.12em] text-rose-200 transition-all duration-300 hover:border-rose-400/45 hover:bg-rose-500/20 hover:text-rose-100 disabled:cursor-not-allowed disabled:opacity-50';

export const adminMiniButtonClass =
    'inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg border border-white/[0.08] bg-white/[0.03] text-[13px] text-white/55 transition-all duration-300 hover:border-cyan-400/40 hover:bg-cyan-400/10 hover:text-cyan-200 disabled:cursor-not-allowed disabled:opacity-40';

export const adminChipClass =
    'inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.14em]';

function csrfToken(): string {
    if (typeof document === 'undefined') return '';
    const meta = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]');
    return meta?.content ?? '';
}

export interface UploadedMedia {
    url: string;
    name: string;
}

/** Uploads a file to Laravel's public disk through the admin media endpoint. */
export async function uploadAdminMedia(file: File, folder: string): Promise<UploadedMedia> {
    const form = new FormData();
    form.append('file', file);
    form.append('folder', folder);

    const headers: Record<string, string> = {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    };
    const token = csrfToken();
    if (token) headers['X-CSRF-TOKEN'] = token;

    let response: Response;
    try {
        response = await fetch('/admin/media', {
            method: 'POST',
            headers,
            credentials: 'same-origin',
            body: form,
        });
    } catch {
        throw new Error('Upload failed: network unavailable.');
    }

    const data = (await response.json().catch(() => null)) as
        | { url?: string; name?: string; message?: string; errors?: Record<string, string[]> }
        | null;

    if (!response.ok || !data?.url) {
        const firstError = data?.errors ? Object.values(data.errors).flat()[0] : undefined;
        throw new Error(firstError ?? data?.message ?? 'Upload failed.');
    }

    return { url: data.url, name: data.name ?? file.name };
}

/** Turns a file size into a short label. */
export function formatBytes(bytes: number): string {
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${Math.round(bytes / 1024)} KB`;
    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
}

/** Formats an ISO timestamp for the admin UI. */
export function formatAdminDate(value: string | null, withTime = false): string {
    if (!value) return '—';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return value;

    return new Intl.DateTimeFormat('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        ...(withTime ? { hour: '2-digit', minute: '2-digit' } : {}),
    }).format(date);
}
