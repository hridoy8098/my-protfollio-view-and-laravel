<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import PageHeader from '@/components/ui/PageHeader.vue';
import PageTicker from '@/components/ui/PageTicker.vue';
import AboutSection from '@/components/sections/About.vue';
import { getProfile, getSettings } from '@/lib/content';

defineOptions({ layout: AppLayout });

const settings = getSettings();
const profile = getProfile();
const siteTitle = settings.meta.site_title.split(' - ')[0] ?? 'Portfolio';
const subtitle = settings.section_subtitles.about;

const meta = [profile.degree, profile.city, `${profile.availability} for freelance`];
const tickerItems = [
    profile.role,
    ...profile.typed_items,
    ...profile.facts.map((fact) => `${fact.label}: ${fact.value}`),
];
</script>

<template>
    <Head>
        <title>About - {{ siteTitle }}</title>
        <meta head-key="description" name="description" :content="subtitle" />
    </Head>

    <PageHeader
        title="About Me"
        current="About Me"
        eyebrow="Who I am"
        icon="bi-person-badge"
        code="01"
        :meta="meta"
    />

    <PageTicker :items="tickerItems" icon="bi-person-badge" />

    <AboutSection :profile="profile" :subtitle="subtitle" page-mode />
</template>
