<script setup lang="ts">
import { useTyped } from '@/composables/useTyped';
import type { HeroSettings, Profile } from '@/types/site';

const props = defineProps<{
    profile: Profile;
    heroSettings: HeroSettings;
}>();

const typedRef = useTyped(props.profile.typed_items);
</script>

<template>
    <section
        id="hero"
        class="relative flex min-h-screen items-center justify-center overflow-hidden py-20"
    >
        <div class="absolute inset-0">
            <img
                :src="profile.hero_bg_url"
                alt=""
                fetchpriority="high"
                class="h-full w-full object-cover"
            />
        </div>
        <div class="absolute inset-0 z-[1] bg-navy/55" />

        <div class="relative z-[2] mx-auto w-full max-w-[1200px] px-[15px]">
            <div class="max-w-[760px] text-center md:text-left">
                <p
                    class="mb-3 font-nav text-[14px] font-semibold uppercase tracking-[4px] text-accent desk:text-[16px]"
                >
                    {{ heroSettings.hello_prefix }}
                </p>

                <h1
                    class="break-words text-[30px] font-bold leading-tight text-white sm:text-[38px] md:text-[48px] desk:text-[64px]"
                >
                    {{ profile.name }}
                </h1>

                <p
                    class="mt-[10px] font-nav text-[18px] leading-snug text-white md:text-[20px] desk:text-[26px]"
                >
                    {{ heroSettings.typed_prefix }}
                    <span ref="typedRef" class="border-b-2 border-accent tracking-[1px]">
                        {{ profile.typed_items[0] }}
                    </span>
                </p>

                <p
                    class="mx-auto mt-5 max-w-[640px] text-[14px] leading-relaxed text-white/85 md:text-[15px] desk:text-[17px]"
                >
                    {{ profile.subtitle }}
                </p>

                <div class="mt-8 flex flex-wrap justify-center gap-3 md:justify-start">
                    <a
                        :href="heroSettings.primary_link"
                        class="inline-flex items-center gap-2 rounded-[50px] bg-accent px-5 py-3 font-nav text-sm font-semibold text-white no-underline transition-colors duration-300 hover:bg-accent-dark"
                    >
                        <i class="bi bi-grid-3x3-gap" />
                        {{ heroSettings.primary_label }}
                    </a>

                    <a
                        v-if="profile.cv_url"
                        :href="profile.cv_url"
                        download
                        class="inline-flex items-center gap-2 rounded-[50px] border border-white/40 px-5 py-3 font-nav text-sm font-semibold text-white no-underline transition-colors duration-300 hover:border-accent hover:bg-accent"
                    >
                        <i class="bi bi-download" />
                        {{ heroSettings.cv_label }}
                    </a>
                    <span
                        v-else
                        title="The CV download will be available soon."
                        aria-disabled="true"
                        class="inline-flex cursor-not-allowed items-center gap-2 rounded-[50px] border border-white/40 px-5 py-3 font-nav text-sm font-semibold text-white/60 no-underline opacity-60"
                    >
                        <i class="bi bi-download" />
                        {{ heroSettings.cv_label }}
                        <span class="text-[12px] uppercase tracking-wide">
                            {{ heroSettings.cv_soon_label }}
                        </span>
                    </span>

                    <a
                        :href="heroSettings.contact_link"
                        class="inline-flex items-center gap-2 rounded-[50px] border border-white/40 px-5 py-3 font-nav text-sm font-semibold text-white no-underline transition-colors duration-300 hover:border-accent hover:bg-accent"
                    >
                        <i class="bi bi-envelope" />
                        {{ heroSettings.contact_label }}
                    </a>
                </div>
            </div>
        </div>
    </section>
</template>
