<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import { useTyped } from '@/composables/useTyped';
import { getPortfolioItems, getServices, getSkillCategories } from '@/lib/content';
import type { HeroSettings, Profile } from '@/types/site';

const props = defineProps<{
    profile: Profile;
    heroSettings: HeroSettings;
}>();

const typedRef = useTyped(props.profile.typed_items);

const nameParts = computed(() => props.profile.name.trim().split(/\s+/));
const firstName = computed(() => nameParts.value[0] ?? '');
const lastName = computed(() => nameParts.value.slice(1).join(' '));
const avatarSrc = computed(() => props.profile.avatar_url || props.profile.photo_url);

const stats = [
    { value: getPortfolioItems().length, label: 'Projects' },
    { value: getServices().length, label: 'Services' },
    { value: getSkillCategories().length, label: 'Skill Areas' },
];

/* ---- Interactive 3D avatar (pointer-driven tilt + parallax) ---- */
const stageRef = ref<HTMLElement | null>(null);
const reduceMotion = ref(false);
const smooth = reactive({ x: 0, y: 0 });

const target = { x: 0, y: 0 };
const current = { x: 0, y: 0 };
let rafId = 0;
let lastTime = 0;
let motionQuery: MediaQueryList | null = null;

function stopLoop() {
    if (rafId) {
        cancelAnimationFrame(rafId);
        rafId = 0;
    }
}

function tick(time: number) {
    rafId = 0;
    const dt = lastTime ? Math.min(0.05, (time - lastTime) / 1000) : 1 / 60;
    lastTime = time;

    const k = 1 - Math.exp(-dt * 8.5);
    current.x += (target.x - current.x) * k;
    current.y += (target.y - current.y) * k;

    if (Math.abs(target.x - current.x) < 0.001 && Math.abs(target.y - current.y) < 0.001) {
        current.x = target.x;
        current.y = target.y;
        smooth.x = current.x;
        smooth.y = current.y;
        return;
    }

    smooth.x = current.x;
    smooth.y = current.y;
    rafId = requestAnimationFrame(tick);
}

function startLoop() {
    if (rafId) return;
    lastTime = 0;
    rafId = requestAnimationFrame(tick);
}

function resetTilt() {
    target.x = 0;
    target.y = 0;
    current.x = 0;
    current.y = 0;
    smooth.x = 0;
    smooth.y = 0;
    stopLoop();
}

function onPointerMove(event: PointerEvent) {
    if (reduceMotion.value) return;
    const rect = stageRef.value?.getBoundingClientRect();
    if (!rect || !rect.width || !rect.height) return;

    const nx = ((event.clientX - rect.left) / rect.width) * 2 - 1;
    const ny = ((event.clientY - rect.top) / rect.height) * 2 - 1;
    target.x = Math.max(-1, Math.min(1, nx));
    target.y = Math.max(-1, Math.min(1, ny));
    startLoop();
}

function onPointerLeave() {
    target.x = 0;
    target.y = 0;
    startLoop();
}

function onMotionChange() {
    reduceMotion.value = !!motionQuery?.matches;
    if (reduceMotion.value) resetTilt();
}

onMounted(() => {
    motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    reduceMotion.value = motionQuery.matches;
    motionQuery.addEventListener('change', onMotionChange);
});

onBeforeUnmount(() => {
    motionQuery?.removeEventListener('change', onMotionChange);
    stopLoop();
});

const round = (value: number) => Math.round(value * 100) / 100;

const tiltStyle = computed(() => {
    if (reduceMotion.value) return undefined;
    const { x, y } = smooth;
    return {
        transform: `rotateY(${round(x * 10)}deg) rotateX(${round(y * 7)}deg) translate3d(${round(x * 5)}px, ${round(y * 3)}px, 0)`,
    };
});

function layerStyle(depthX: number, depthY: number) {
    if (reduceMotion.value) return undefined;
    return {
        transform: `translate3d(${round(smooth.x * depthX)}px, ${round(smooth.y * depthY)}px, 0)`,
    };
}

const STAT_ACCENTS = [
    { dot: 'text-accent', bar: 'from-accent/80 via-sky-400/40 to-transparent' },
    { dot: 'text-emerald-300', bar: 'from-emerald-400/80 via-teal-300/40 to-transparent' },
    { dot: 'text-violet-300', bar: 'from-violet-400/80 via-fuchsia-300/40 to-transparent' },
] as const;

function statAccent(index: number) {
    return STAT_ACCENTS[index % STAT_ACCENTS.length]!;
}
</script>

<template>
    <section
        id="hero"
        class="hero-modern-bg relative flex min-h-screen items-center overflow-hidden pb-24 pt-28 lg:pb-28 lg:pt-24"
    >
        <!-- Grid + stars + ambient glows -->
        <div class="hero-grid pointer-events-none absolute inset-0" aria-hidden="true" />
        <div class="hero-stars pointer-events-none absolute inset-0" aria-hidden="true" />
        <div
            class="hero-orb pointer-events-none absolute left-[14%] top-[16%] h-[320px] w-[320px] rounded-full bg-violet-500/10 blur-[120px]"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute -right-28 -top-28 h-[440px] w-[440px] rounded-full bg-accent/20 blur-[120px]"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute -bottom-36 -left-28 h-[400px] w-[400px] rounded-full bg-sky-500/10 blur-[120px]"
            aria-hidden="true"
        />

        <div class="relative z-10 mx-auto w-full max-w-[1200px] px-[15px] sm:px-6 lg:px-10">
            <div
                class="grid items-center gap-16 lg:grid-cols-[minmax(0,1.12fr)_minmax(0,0.88fr)] lg:gap-10 xl:gap-14"
            >
                <!-- Text column -->
                <div class="text-center lg:text-left">
                    <div class="hero-up flex items-center justify-center lg:justify-start">
                        <span
                            class="inline-flex items-center gap-2.5 rounded-full border border-accent/25 bg-accent/[0.08] px-4 py-1.5 backdrop-blur-md"
                        >
                            <span class="relative flex h-1.5 w-1.5" aria-hidden="true">
                                <span
                                    class="absolute inline-flex h-full w-full animate-ping rounded-full bg-accent opacity-70"
                                />
                                <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-accent" />
                            </span>
                            <span
                                class="font-nav text-[11px] font-semibold uppercase tracking-[0.24em] text-sky-200 sm:text-[11.5px]"
                            >
                                {{ heroSettings.hello_prefix }}
                            </span>
                        </span>
                    </div>

                    <h1
                        class="hero-up mt-5 font-heading text-[46px] font-extrabold leading-[1.02] tracking-[-0.02em] text-white sm:text-[60px] xl:text-[76px]"
                        style="animation-delay: 110ms"
                    >
                        <span class="block">{{ firstName }}</span>
                        <span v-if="lastName" class="hero-name inline-block pb-1">
                            {{ lastName }}
                        </span>
                    </h1>

                    <p
                        class="hero-up mt-5 font-nav text-[19px] font-medium leading-snug text-white/60 sm:text-[24px] xl:text-[28px]"
                        style="animation-delay: 220ms"
                    >
                        {{ heroSettings.typed_prefix }}
                        <span
                            ref="typedRef"
                            class="bg-linear-to-r from-accent via-sky-300 to-cyan-200 bg-clip-text font-semibold text-transparent"
                        >
                            {{ profile.typed_items[0] }}
                        </span>
                    </p>

                    <p
                        class="hero-up mx-auto mt-5 max-w-[560px] text-[14.5px] leading-relaxed text-white/65 sm:text-[15.5px] lg:mx-0"
                        style="animation-delay: 330ms"
                    >
                        {{ profile.subtitle }}
                    </p>

                    <!-- CTAs -->
                    <div
                        class="hero-up mt-8 flex flex-wrap items-center justify-center gap-3 lg:justify-start"
                        style="animation-delay: 440ms"
                    >
                        <a
                            :href="heroSettings.primary_link"
                            class="shine group inline-flex items-center gap-2.5 rounded-full bg-linear-to-r from-accent to-sky-400 px-6 py-3.5 font-nav text-sm font-semibold text-white no-underline shadow-[0_14px_34px_-10px_rgba(20,157,221,0.85)] transition-all duration-300 hover:-translate-y-0.5 hover:text-white hover:shadow-[0_18px_42px_-10px_rgba(20,157,221,1)]"
                        >
                            <i class="bi bi-grid-3x3-gap" />
                            {{ heroSettings.primary_label }}
                            <i
                                class="bi bi-arrow-right text-[12px] transition-transform duration-300 group-hover:translate-x-1"
                            />
                        </a>

                        <a
                            :href="heroSettings.contact_link"
                            class="group inline-flex items-center gap-2.5 rounded-full border border-white/15 bg-white/[0.06] px-6 py-3.5 font-nav text-sm font-semibold text-white no-underline shadow-[inset_0_1px_0_rgba(255,255,255,0.08)] backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-accent/45 hover:bg-accent/10 hover:text-white"
                        >
                            <i class="bi bi-envelope text-accent transition-transform duration-300 group-hover:-rotate-6" />
                            {{ heroSettings.contact_label }}
                        </a>

                        <a
                            v-if="profile.cv_url"
                            :href="profile.cv_url"
                            download
                            class="inline-flex items-center gap-2 rounded-full border border-dashed border-white/20 px-5 py-3 font-nav text-[13px] font-medium text-white/70 no-underline transition-all duration-300 hover:-translate-y-0.5 hover:border-accent hover:text-white"
                        >
                            <i class="bi bi-download" />
                            {{ heroSettings.cv_label }}
                        </a>
                        <span
                            v-else
                            title="The CV download will be available soon."
                            aria-disabled="true"
                            class="inline-flex cursor-not-allowed items-center gap-2 rounded-full border border-dashed border-white/15 px-5 py-3 font-nav text-[13px] font-medium text-white/40"
                        >
                            <i class="bi bi-download" />
                            {{ heroSettings.cv_label }}
                            <span
                                class="rounded-full bg-white/[0.07] px-2 py-0.5 text-[10px] uppercase tracking-wide text-white/50"
                            >
                                {{ heroSettings.cv_soon_label }}
                            </span>
                        </span>
                    </div>

                    <!-- Quick stats -->
                    <div
                        class="hero-up mx-auto mt-9 grid max-w-[480px] grid-cols-3 gap-3 lg:mx-0"
                        style="animation-delay: 560ms"
                    >
                        <div
                            v-for="(stat, index) in stats"
                            :key="stat.label"
                            class="group relative overflow-hidden rounded-2xl border border-white/[0.08] bg-white/[0.035] px-3 py-3.5 text-center backdrop-blur-md transition-all duration-300 hover:-translate-y-0.5 hover:border-accent/30 hover:bg-white/[0.06] sm:px-4 lg:text-left"
                        >
                            <span
                                class="absolute inset-x-0 top-0 h-[2px] bg-linear-to-r opacity-80"
                                :class="statAccent(index).bar"
                                aria-hidden="true"
                            />
                            <p
                                class="mb-0 font-heading text-[26px] font-extrabold leading-none text-white sm:text-[30px]"
                            >
                                {{ stat.value
                                }}<span :class="statAccent(index).dot">.</span>
                            </p>
                            <p
                                class="mb-0 mt-2 font-nav text-[10px] font-medium uppercase tracking-[0.16em] text-white/45 sm:text-[10.5px]"
                            >
                                {{ stat.label }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Full-body 3D avatar stage -->
                <div
                    ref="stageRef"
                    class="avatar-stage hero-up relative mx-auto flex h-[500px] w-full max-w-[340px] select-none items-end justify-center sm:h-[640px] sm:max-w-[400px] lg:h-[600px] xl:h-[680px]"
                    style="animation-delay: 260ms"
                    @pointermove="onPointerMove"
                    @pointerleave="onPointerLeave"
                    @pointercancel="onPointerLeave"
                >
                    <!-- Circular halo + orbit rings behind the avatar -->
                    <div
                        class="pointer-events-none absolute inset-0 -z-10 flex items-center justify-center"
                        :style="layerStyle(6, 4)"
                        aria-hidden="true"
                    >
                        <div
                            class="relative h-[300px] w-[300px] rounded-full sm:h-[400px] sm:w-[400px] lg:h-[380px] lg:w-[380px] xl:h-[440px] xl:w-[440px]"
                        >
                            <div
                                class="absolute -inset-10 rounded-full bg-[radial-gradient(circle_at_50%_45%,rgba(20,157,221,0.32)_0%,rgba(20,157,221,0.1)_42%,transparent_70%)] blur-2xl"
                            />
                            <div class="absolute inset-[6%] rounded-full border border-white/[0.06]" />
                            <div
                                class="avatar-orbit absolute inset-0 rounded-full border border-dashed border-accent/25"
                            />
                            <div class="avatar-arc absolute inset-[6%] rounded-full" />
                            <div class="absolute inset-[24%] rounded-full border border-white/[0.05]" />
                            <span
                                class="absolute left-[8%] top-[18%] h-1.5 w-1.5 rounded-full bg-accent shadow-[0_0_12px_rgba(20,157,221,0.9)]"
                            />
                            <span
                                class="absolute bottom-[14%] right-[10%] h-1 w-1 rounded-full bg-sky-300/70"
                            />
                        </div>
                    </div>

                    <!-- Glowing floor / platform -->
                    <div
                        class="pointer-events-none absolute bottom-2.5 left-1/2 -translate-x-1/2"
                        aria-hidden="true"
                    >
                        <div
                            class="absolute left-1/2 top-1/2 h-10 w-[320px] max-w-[82vw] -translate-x-1/2 -translate-y-1/2 rounded-[50%] bg-accent/35 blur-2xl"
                        />
                        <div
                            class="relative h-[28px] w-[260px] max-w-[68vw] rounded-[50%] border border-accent/45 bg-accent/10 shadow-[0_0_34px_rgba(20,157,221,0.45),inset_0_0_18px_rgba(20,157,221,0.28)]"
                        />
                    </div>

                    <!-- Full-body avatar (tilts in 3D with the pointer) -->
                    <div
                        class="avatar-tilt pointer-events-none relative z-10 mb-3 h-[96%]"
                        :style="tiltStyle"
                    >
                        <div class="avatar-bob h-full">
                            <img
                                :src="avatarSrc"
                                :alt="`${profile.name} — full-body avatar`"
                                width="327"
                                height="983"
                                draggable="false"
                                class="avatar-zoom block h-full w-auto origin-bottom drop-shadow-[0_28px_38px_rgba(0,0,0,0.6)] drop-shadow-[0_0_28px_rgba(20,157,221,0.18)]"
                            />
                        </div>
                    </div>

                    <!-- Availability badge -->
                    <div class="absolute -top-2 right-0 z-20" :style="layerStyle(8, 5)">
                        <div
                            class="inline-flex items-center gap-2 whitespace-nowrap rounded-full border border-white/15 bg-[#07111e]/75 px-3 py-1.5 font-nav text-[10.5px] font-medium text-white shadow-lg backdrop-blur-md"
                        >
                            <span class="relative flex h-2 w-2">
                                <span
                                    class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60"
                                />
                                <span
                                    class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"
                                />
                            </span>
                            {{ profile.availability }} for freelance
                        </div>
                    </div>

                    <!-- Floating tech chips -->
                    <div class="absolute left-0 top-[21%] z-20" :style="layerStyle(16, 10)">
                        <div
                            class="chip-float flex items-center gap-2.5 whitespace-nowrap rounded-2xl border border-white/10 bg-[#0a1524]/90 py-2 pl-2 pr-3.5 shadow-[0_18px_40px_-14px_rgba(0,0,0,0.8)] backdrop-blur-md"
                            style="animation-duration: 5.6s"
                        >
                            <span
                                class="flex h-8 w-8 items-center justify-center rounded-xl bg-accent/15 text-[15px] text-accent"
                            >
                                <i class="bi bi-boxes" />
                            </span>
                            <span class="font-nav text-[12.5px] font-semibold text-white/90"
                                >Laravel</span
                            >
                        </div>
                    </div>

                    <div class="absolute right-0 top-[45%] z-20" :style="layerStyle(20, 12)">
                        <div
                            class="chip-float flex items-center gap-2.5 whitespace-nowrap rounded-2xl border border-white/10 bg-[#0a1524]/90 py-2 pl-2 pr-3.5 shadow-[0_18px_40px_-14px_rgba(0,0,0,0.8)] backdrop-blur-md"
                            style="animation-duration: 6.4s; animation-delay: -2.1s"
                        >
                            <span
                                class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-400/15 text-[15px] text-emerald-300"
                            >
                                <i class="bi bi-code-square" />
                            </span>
                            <span class="font-nav text-[12.5px] font-semibold text-white/90"
                                >Vue.js</span
                            >
                        </div>
                    </div>

                    <div class="absolute bottom-[13%] left-[3%] z-20" :style="layerStyle(24, 14)">
                        <div
                            class="chip-float flex items-center gap-2.5 whitespace-nowrap rounded-2xl border border-white/10 bg-[#0a1524]/90 py-2 pl-2 pr-3.5 shadow-[0_18px_40px_-14px_rgba(0,0,0,0.8)] backdrop-blur-md"
                            style="animation-duration: 5.9s; animation-delay: -3.4s"
                        >
                            <span
                                class="flex h-8 w-8 items-center justify-center rounded-xl bg-sky-400/15 text-[15px] text-sky-300"
                            >
                                <i class="bi bi-cpu-fill" />
                            </span>
                            <span class="font-nav text-[12.5px] font-semibold text-white/90"
                                >AI / ML</span
                            >
                        </div>
                    </div>

                    <div class="absolute bottom-[27%] right-0 z-20 hidden sm:block" :style="layerStyle(14, 9)">
                        <div
                            class="chip-float flex items-center gap-2.5 whitespace-nowrap rounded-2xl border border-white/10 bg-[#0a1524]/90 py-2 pl-2 pr-3.5 shadow-[0_18px_40px_-14px_rgba(0,0,0,0.8)] backdrop-blur-md"
                            style="animation-duration: 6.8s; animation-delay: -1.3s"
                        >
                            <span
                                class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-400/15 text-[15px] text-amber-300"
                            >
                                <i class="bi bi-lightning-charge-fill" />
                            </span>
                            <span class="font-nav text-[12.5px] font-semibold text-white/90"
                                >FastAPI</span
                            >
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Scroll indicator -->
        <a
            href="#about"
            class="absolute bottom-6 left-1/2 hidden -translate-x-1/2 flex-col items-center gap-2 text-white/35 no-underline transition-colors duration-300 hover:text-accent lg:flex"
            aria-label="Scroll to about section"
        >
            <span class="font-nav text-[10px] font-medium uppercase tracking-[0.3em]">Scroll</span>
            <span
                class="flex h-9 w-[22px] items-start justify-center rounded-full border border-white/20 p-1"
            >
                <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-accent" />
            </span>
        </a>
    </section>
</template>