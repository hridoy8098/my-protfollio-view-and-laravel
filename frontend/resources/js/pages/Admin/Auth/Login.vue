<script setup lang="ts">
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import type { AdminPageProps } from '@/types/admin';

const props = defineProps<{
    appName: string;
}>();

const page = usePage<AdminPageProps>();
const showPassword = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const flashError = computed(() => page.props.flashMessages?.error ?? null);

function submit(): void {
    form.post('/admin/login', {
        preserveScroll: true,
        onSuccess: () => form.reset('password'),
    });
}
</script>

<template>
    <Head title="Sign In" />

    <div class="admin-shell relative min-h-screen overflow-hidden bg-[#040911] font-sans text-slate-200">
        <!-- Ambient command deck backdrop -->
        <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
            <div
                class="absolute inset-0 bg-[radial-gradient(60%_50%_at_80%_0%,rgba(34,211,238,0.16),transparent_65%),radial-gradient(50%_45%_at_10%_100%,rgba(124,58,237,0.16),transparent_70%)]"
            />
            <div
                class="absolute inset-0 opacity-[0.04] [background-image:linear-gradient(rgba(255,255,255,0.5)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.5)_1px,transparent_1px)] [background-size:56px_56px]"
            />
        </div>

        <div class="relative mx-auto grid min-h-screen w-full max-w-[1440px] lg:grid-cols-[1.05fr_0.95fr]">
            <!-- Brand / visual side -->
            <section class="relative hidden flex-col justify-between overflow-hidden px-10 py-10 lg:flex xl:px-14">
                <div
                    class="pointer-events-none absolute -left-24 top-1/3 h-80 w-80 rounded-full bg-cyan-400/15 blur-[110px]"
                    aria-hidden="true"
                />
                <div
                    class="pointer-events-none absolute -right-20 bottom-0 h-80 w-80 rounded-full bg-violet-600/20 blur-[110px]"
                    aria-hidden="true"
                />

                <div class="relative flex items-center gap-3">
                    <span
                        class="flex h-11 w-11 items-center justify-center rounded-2xl bg-linear-to-br from-cyan-400 to-blue-600 text-[19px] text-white shadow-[0_0_30px_-4px_rgba(34,211,238,0.8)]"
                    >
                        <i class="bi bi-command" aria-hidden="true" />
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate font-heading text-[16px] font-bold tracking-wide text-white">
                            {{ props.appName }} <span class="text-cyan-300">OS</span>
                        </span>
                        <span class="block font-nav text-[9.5px] font-bold uppercase tracking-[0.24em] text-white/35">
                            Command Deck · Admin Console
                        </span>
                    </span>
                </div>

                <div class="relative flex flex-1 items-center justify-center py-8">
                    <div class="relative">
                        <div
                            class="absolute inset-x-8 bottom-0 top-10 rounded-full bg-cyan-400/20 blur-[70px]"
                            aria-hidden="true"
                        />
                        <img
                            src="/hridoy-avatar.webp"
                            alt="Hridoy Hussain"
                            class="relative max-h-[52vh] w-auto max-w-full object-contain drop-shadow-[0_30px_60px_rgba(0,0,0,0.6)]"
                        />
                    </div>
                </div>

                <div class="relative max-w-md">
                    <p class="mb-2 flex items-center gap-2 font-nav text-[10px] font-bold uppercase tracking-[0.22em] text-cyan-300/70">
                        <span class="h-1 w-1 rounded-full bg-current shadow-[0_0_8px_currentColor]" aria-hidden="true" />
                        Portfolio control center
                    </p>
                    <h1 class="m-0 font-heading text-[30px] font-bold leading-tight tracking-tight text-white">
                        Manage every pixel from one futuristic deck.
                    </h1>
                    <p class="mb-0 mt-3 text-[13px] leading-relaxed text-white/40">
                        Projects, journal articles, services, resume timeline, inbox and theme — all wired to MySQL
                        and live on the public portfolio.
                    </p>
                </div>
            </section>

            <!-- Login form side -->
            <section class="relative flex items-center justify-center px-5 py-10 sm:px-10">
                <div
                    class="pointer-events-none absolute right-0 top-0 hidden h-72 w-72 rounded-full bg-cyan-400/10 blur-[100px] lg:block"
                    aria-hidden="true"
                />

                <div class="relative w-full max-w-[440px]">
                    <!-- Mobile brand -->
                    <div class="mb-6 flex items-center gap-3 lg:hidden">
                        <span
                            class="flex h-11 w-11 items-center justify-center rounded-2xl bg-linear-to-br from-cyan-400 to-blue-600 text-[19px] text-white shadow-[0_0_28px_-4px_rgba(34,211,238,0.8)]"
                        >
                            <i class="bi bi-command" aria-hidden="true" />
                        </span>
                        <span class="min-w-0">
                            <span class="block truncate font-heading text-[15px] font-bold text-white">
                                {{ props.appName }}
                            </span>
                            <span class="block font-nav text-[9.5px] font-bold uppercase tracking-[0.22em] text-white/35">
                                Command Deck · Admin
                            </span>
                        </span>
                    </div>

                    <div
                        class="relative overflow-hidden rounded-3xl border border-white/[0.1] bg-[#071120]/80 p-6 shadow-[0_40px_120px_-30px_rgba(0,0,0,0.95),0_0_90px_-45px_rgba(34,211,238,0.65)] backdrop-blur-2xl sm:p-8"
                    >
                        <span
                            class="pointer-events-none absolute inset-x-0 top-0 h-px bg-linear-to-r from-cyan-400 via-violet-400/60 to-transparent"
                            aria-hidden="true"
                        />
                        <span
                            class="pointer-events-none absolute -right-20 -top-24 h-52 w-52 rounded-full bg-cyan-400/10 blur-[70px]"
                            aria-hidden="true"
                        />

                        <div class="relative">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="mb-1.5 flex items-center gap-2 font-nav text-[10px] font-bold uppercase tracking-[0.22em] text-cyan-300/70">
                                        <span
                                            class="h-1 w-1 rounded-full bg-current shadow-[0_0_8px_currentColor]"
                                            aria-hidden="true"
                                        />
                                        Secure Access
                                    </p>
                                    <h2 class="m-0 font-heading text-[24px] font-bold leading-tight text-white">
                                        Sign in to the deck
                                    </h2>
                                    <p class="mb-0 mt-1.5 text-[12px] leading-relaxed text-white/40">
                                        Use your administrator credentials to unlock the workspace.
                                    </p>
                                </div>
                                <span
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-cyan-400/25 bg-cyan-400/10 text-[18px] text-cyan-300 shadow-[0_0_26px_-8px_rgba(34,211,238,0.85)]"
                                    aria-hidden="true"
                                >
                                    <i class="bi bi-shield-lock" />
                                </span>
                            </div>

                            <div
                                v-if="flashError"
                                class="mt-5 flex items-start gap-3 rounded-2xl border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-[12.5px] leading-relaxed text-rose-100"
                                role="alert"
                            >
                                <i class="bi bi-exclamation-triangle-fill mt-0.5 shrink-0 text-rose-300" aria-hidden="true" />
                                <span>{{ flashError }}</span>
                            </div>

                            <form class="mt-6 space-y-5" @submit.prevent="submit">
                                <div>
                                    <label
                                        for="email"
                                        class="mb-1.5 block font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45"
                                    >
                                        Email address <span class="text-cyan-300">*</span>
                                    </label>
                                    <div class="relative">
                                        <i
                                            class="bi bi-envelope pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[14px] text-white/30"
                                            aria-hidden="true"
                                        />
                                        <input
                                            id="email"
                                            v-model="form.email"
                                            type="email"
                                            name="email"
                                            autocomplete="username"
                                            required
                                            autofocus
                                            placeholder="admin@example.com"
                                            class="h-12 w-full rounded-xl border bg-white/[0.04] pl-11 pr-4 text-sm text-white placeholder-white/25 outline-none transition-all duration-300 hover:border-white/20 focus:border-cyan-400/60 focus:bg-white/[0.06] focus:ring-4 focus:ring-cyan-400/10"
                                            :class="
                                                form.errors.email
                                                    ? 'border-rose-400/55'
                                                    : 'border-white/[0.09]'
                                            "
                                        />
                                    </div>
                                    <p v-if="form.errors.email" class="mb-0 mt-1.5 text-[11.5px] font-medium text-rose-300">
                                        <i class="bi bi-exclamation-circle mr-1" aria-hidden="true" />{{ form.errors.email }}
                                    </p>
                                </div>

                                <div>
                                    <label
                                        for="password"
                                        class="mb-1.5 block font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45"
                                    >
                                        Password <span class="text-cyan-300">*</span>
                                    </label>
                                    <div class="relative">
                                        <i
                                            class="bi bi-lock pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[14px] text-white/30"
                                            aria-hidden="true"
                                        />
                                        <input
                                            id="password"
                                            v-model="form.password"
                                            :type="showPassword ? 'text' : 'password'"
                                            name="password"
                                            autocomplete="current-password"
                                            required
                                            placeholder="Enter your password"
                                            class="h-12 w-full rounded-xl border bg-white/[0.04] pl-11 pr-12 text-sm text-white placeholder-white/25 outline-none transition-all duration-300 hover:border-white/20 focus:border-cyan-400/60 focus:bg-white/[0.06] focus:ring-4 focus:ring-cyan-400/10"
                                            :class="
                                                form.errors.password
                                                    ? 'border-rose-400/55'
                                                    : 'border-white/[0.09]'
                                            "
                                        />
                                        <button
                                            type="button"
                                            class="absolute right-2.5 top-1/2 flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center rounded-lg text-white/35 transition hover:bg-white/[0.06] hover:text-cyan-200"
                                            :aria-label="showPassword ? 'Hide password' : 'Show password'"
                                            @click="showPassword = !showPassword"
                                        >
                                            <i class="bi" :class="showPassword ? 'bi-eye-slash' : 'bi-eye'" aria-hidden="true" />
                                        </button>
                                    </div>
                                    <p v-if="form.errors.password" class="mb-0 mt-1.5 text-[11.5px] font-medium text-rose-300">
                                        <i class="bi bi-exclamation-circle mr-1" aria-hidden="true" />{{ form.errors.password }}
                                    </p>
                                </div>

                                <div class="flex items-center justify-between gap-4">
                                    <label class="flex cursor-pointer items-center gap-2.5 text-[12.5px] font-medium text-white/55">
                                        <input
                                            v-model="form.remember"
                                            type="checkbox"
                                            name="remember"
                                            class="h-4 w-4 cursor-pointer rounded border-white/20 bg-white/[0.05] accent-cyan-400"
                                        />
                                        Keep me signed in
                                    </label>
                                    <span
                                        class="inline-flex items-center gap-1.5 font-nav text-[9.5px] font-bold uppercase tracking-[0.14em] text-emerald-300/70"
                                    >
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.9)]" aria-hidden="true" />
                                        Encrypted
                                    </span>
                                </div>

                                <button
                                    type="submit"
                                    class="inline-flex h-12 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-linear-to-r from-cyan-400 to-blue-600 text-sm font-bold text-white shadow-[0_16px_40px_-14px_rgba(34,211,238,0.9)] transition-all duration-300 hover:-translate-y-0.5 hover:brightness-110 disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:translate-y-0"
                                    :disabled="form.processing"
                                >
                                    <span
                                        v-if="form.processing"
                                        class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white"
                                        aria-hidden="true"
                                    />
                                    <i v-else class="bi bi-box-arrow-in-right" aria-hidden="true" />
                                    {{ form.processing ? 'Signing in...' : 'Sign In' }}
                                </button>
                            </form>

                            <p class="mb-0 mt-6 flex items-center justify-center gap-2 text-center text-[10.5px] text-white/25">
                                <i class="bi bi-shield-check text-cyan-300/60" aria-hidden="true" />
                                Protected administrator area · authorized access only
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</template>
