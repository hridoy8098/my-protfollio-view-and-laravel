import { ref } from 'vue';

export type SpotlightSpot = { x: number; y: number };

/**
 * Cursor-following spotlight for glass cards.
 * Usage: add `@pointermove="onMove($event, 'key')"`, `@pointerleave="onLeave('key')"` on the card,
 * and render an absolutely positioned overlay with `:style="spotStyle('key')"`.
 */
export function useSpotlight() {
    const spots = ref<Record<string, SpotlightSpot>>({});

    function onMove(event: PointerEvent, key: string) {
        const el = event.currentTarget as HTMLElement | null;
        if (!el) return;
        const rect = el.getBoundingClientRect();
        spots.value = {
            ...spots.value,
            [key]: { x: event.clientX - rect.left, y: event.clientY - rect.top },
        };
    }

    function onLeave(key: string) {
        if (!(key in spots.value)) return;
        const next = { ...spots.value };
        delete next[key];
        spots.value = next;
    }

    function spotStyle(key: string) {
        const pos = spots.value[key];
        if (!pos) return undefined;
        return {
            background: `radial-gradient(340px circle at ${pos.x}px ${pos.y}px, rgba(255,255,255,0.085), transparent 65%)`,
        };
    }

    return { onMove, onLeave, spotStyle };
}
