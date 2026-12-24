<script setup lang="ts">
import { computed, nextTick, onBeforeUnmount, onMounted, watch } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import SiteNav from '@/components/layout/SiteNav.vue';
import Footer from '@/components/layout/Footer.vue';
import ScrollTop from '@/components/layout/ScrollTop.vue';
import ScrollProgress from '@/components/layout/ScrollProgress.vue';
import Preloader from '@/components/layout/Preloader.vue';
import ThemeStyles from '@/components/layout/ThemeStyles.vue';
import { getSettings, getSiteData, getTheme } from '@/lib/content';

const settings = computed(() => getSettings());
const theme = computed(() => getTheme());
const siteData = computed(() => getSiteData());
const meta = computed(() => settings.value.meta);
const keywords = computed(() => meta.value.keywords.join(', '));

const page = usePage();
let hashRaf = 0;

/** Jump straight to a section anchor without smooth-scrolling. */
function jumpToHash(hash: string) {
    const id = decodeURIComponent(hash.replace(/^#/, ''));
    if (!id) return;
    const target = document.getElementById(id);
    if (!target) return;

    const root = document.documentElement;
    const previous = root.style.scrollBehavior;
    root.style.scrollBehavior = 'auto';
    target.scrollIntoView({ block: 'start' });
    window.setTimeout(() => {
        root.style.scrollBehavior = previous;
    }, 80);
}

function scheduleHashJump(hash: string) {
    nextTick(() => {
        cancelAnimationFrame(hashRaf);
        hashRaf = requestAnimationFrame(() => {
            hashRaf = requestAnimationFrame(() => jumpToHash(hash));
        });
    });
}

function onWindowLoad() {
    if (window.location.hash) jumpToHash(window.location.hash);
}

onMounted(() => {
    if (!window.location.hash) return;
    scheduleHashJump(window.location.hash);
    if (document.readyState !== 'complete') {
        window.addEventListener('load', onWindowLoad, { once: true });
    }
});

onBeforeUnmount(() => {
    window.removeEventListener('load', onWindowLoad);
    cancelAnimationFrame(hashRaf);
});

// Handles Inertia navigations that carry a fragment (e.g. Link to "/#portfolio").
watch(
    () => page.url,
    (url) => {
        const index = url.indexOf('#');
        if (index !== -1) scheduleHashJump(url.slice(index));
    },
);
</script>

<template>
    <Head :title="meta.site_title">
        <meta head-key="description" name="description" :content="meta.description" />
        <meta head-key="keywords" name="keywords" :content="keywords" />
        <meta head-key="og:title" property="og:title" :content="meta.og_title" />
        <meta head-key="og:description" property="og:description" :content="meta.og_description" />
        <meta head-key="og:type" property="og:type" content="website" />
        <meta head-key="og:locale" property="og:locale" content="en_US" />
        <meta v-if="meta.og_image" head-key="og:image" property="og:image" :content="meta.og_image" />
        <link head-key="favicon" rel="icon" :href="meta.favicon_url || '/icon.png'" />
        <link v-if="meta.apple_icon_url" head-key="apple-icon" rel="apple-touch-icon" :href="meta.apple_icon_url" />
        <meta head-key="robots" name="robots" content="index, follow" />
    </Head>

    <ThemeStyles :theme="theme" />

    <SiteNav :profile="siteData.profile" :nav="siteData.nav" :socials="siteData.socials" />
    <ScrollProgress />

    <main class="desk:ml-[var(--sidebar-width)]">
        <slot />
    </main>

    <Footer :profile="siteData.profile" :footer="settings.footer" />
    <ScrollTop />
    <Preloader />
</template>
