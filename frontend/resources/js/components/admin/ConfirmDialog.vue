<script setup lang="ts">
import { adminDangerButtonClass, adminGhostButtonClass } from '@/lib/admin';

withDefaults(
    defineProps<{
        open: boolean;
        title: string;
        message: string;
        confirmLabel?: string;
        processing?: boolean;
    }>(),
    {
        confirmLabel: 'Delete',
        processing: false,
    },
);

const emit = defineEmits<{
    confirm: [];
    cancel: [];
}>();
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="open"
                class="admin-shell fixed inset-0 z-[180] flex items-center justify-center overflow-y-auto bg-[#02060d]/80 p-4 backdrop-blur-sm"
                role="alertdialog"
                aria-modal="true"
                :aria-label="title"
                @click.self="emit('cancel')"
                @keydown.esc.window="emit('cancel')"
            >
                <Transition
                    appear
                    enter-active-class="transition duration-200 ease-out"
                    enter-from-class="translate-y-2 scale-[0.97] opacity-0"
                    enter-to-class="translate-y-0 scale-100 opacity-100"
                >
                    <div
                        class="relative w-full max-w-md overflow-hidden rounded-3xl border border-white/[0.1] bg-[#071120] shadow-[0_40px_120px_-30px_rgba(0,0,0,0.95),0_0_80px_-40px_rgba(244,63,94,0.55)]"
                    >
                        <span class="pointer-events-none absolute inset-x-0 top-0 h-px bg-linear-to-r from-rose-400 via-rose-400/40 to-transparent" aria-hidden="true" />
                        <span class="pointer-events-none absolute -right-20 -top-20 h-52 w-52 rounded-full bg-rose-500/15 blur-[70px]" aria-hidden="true" />

                        <div class="relative p-6">
                            <span
                                class="flex h-12 w-12 items-center justify-center rounded-2xl border border-rose-400/30 bg-rose-400/10 text-[20px] text-rose-300 shadow-[0_0_30px_-8px_rgba(251,113,133,0.8)]"
                                aria-hidden="true"
                            >
                                <i class="bi bi-exclamation-triangle" />
                            </span>
                            <h3 class="mb-0 mt-4 font-heading text-lg font-bold text-white">{{ title }}</h3>
                            <p class="mb-0 mt-2 text-[13px] leading-relaxed text-white/50">{{ message }}</p>
                        </div>

                        <div class="relative flex items-center justify-end gap-2.5 border-t border-white/[0.07] bg-white/[0.02] px-6 py-4">
                            <button type="button" :class="[adminGhostButtonClass, 'h-10']" :disabled="processing" @click="emit('cancel')">
                                Cancel
                            </button>
                            <button
                                type="button"
                                :class="[adminDangerButtonClass, 'h-10 bg-rose-500/20 text-rose-100']"
                                :disabled="processing"
                                @click="emit('confirm')"
                            >
                                <span v-if="processing" class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" aria-hidden="true" />
                                <i v-else class="bi bi-trash3" aria-hidden="true" />
                                {{ processing ? 'Working...' : confirmLabel }}
                            </button>
                        </div>
                    </div>
                </Transition>
            </div>
        </Transition>
    </Teleport>
</template>
