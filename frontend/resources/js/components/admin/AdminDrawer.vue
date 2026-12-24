<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        open: boolean;
        title: string;
        eyebrow?: string;
        icon?: string;
        size?: 'md' | 'lg' | 'xl';
    }>(),
    {
        eyebrow: 'Editor',
        icon: 'bi-pencil-square',
        size: 'lg',
    },
);

const emit = defineEmits<{
    close: [];
}>();

const sizeClass = computed(() => {
    if (props.size === 'md') return 'max-w-xl';
    if (props.size === 'xl') return 'max-w-4xl';
    return 'max-w-2xl';
});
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
                class="admin-shell fixed inset-0 z-[140] flex justify-end bg-[#02060d]/75 backdrop-blur-sm"
                role="dialog"
                aria-modal="true"
                :aria-label="title"
                @click.self="emit('close')"
                @keydown.esc.window="emit('close')"
            >
                <div
                    class="relative flex h-full w-full flex-col border-l border-white/[0.08] bg-[#060d19]/95 shadow-[-30px_0_80px_-30px_rgba(34,211,238,0.35)] backdrop-blur-2xl"
                    :class="sizeClass"
                >
                    <span
                        class="pointer-events-none absolute inset-x-0 top-0 h-px bg-linear-to-r from-cyan-400 via-violet-400/60 to-transparent"
                        aria-hidden="true"
                    />
                    <span
                        class="pointer-events-none absolute -right-20 -top-24 h-56 w-56 rounded-full bg-cyan-400/10 blur-[80px]"
                        aria-hidden="true"
                    />

                    <header
                        class="relative flex items-center justify-between gap-4 border-b border-white/[0.07] px-5 py-4 sm:px-7"
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <span
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-cyan-400/25 bg-cyan-400/10 text-[16px] text-cyan-300 shadow-[0_0_24px_-8px_rgba(34,211,238,0.8)]"
                                aria-hidden="true"
                            >
                                <i class="bi" :class="icon" />
                            </span>
                            <div class="min-w-0">
                                <p class="mb-0 font-nav text-[10px] font-bold uppercase tracking-[0.2em] text-cyan-300/70">
                                    {{ eyebrow }}
                                </p>
                                <h2 class="m-0 truncate font-heading text-lg font-bold text-white">
                                    {{ title }}
                                </h2>
                            </div>
                        </div>
                        <button
                            type="button"
                            class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-white/[0.08] bg-white/[0.03] text-white/50 transition hover:border-white/20 hover:bg-white/[0.08] hover:text-white"
                            aria-label="Close editor"
                            @click="emit('close')"
                        >
                            <i class="bi bi-x-lg" aria-hidden="true" />
                        </button>
                    </header>

                    <div class="relative min-h-0 flex-1 overflow-y-auto px-5 py-6 sm:px-7">
                        <slot />
                    </div>

                    <footer
                        v-if="$slots.footer"
                        class="relative shrink-0 border-t border-white/[0.07] bg-white/[0.02] px-5 py-4 sm:px-7"
                    >
                        <slot name="footer" />
                    </footer>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
