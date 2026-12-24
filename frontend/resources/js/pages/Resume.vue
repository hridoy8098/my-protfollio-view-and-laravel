<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import PageHeader from '@/components/ui/PageHeader.vue';
import PageTicker from '@/components/ui/PageTicker.vue';
import ResumeSection from '@/components/sections/Resume.vue';
import { getEducation, getExperience, getProfile, getSettings } from '@/lib/content';

defineOptions({ layout: AppLayout });

const settings = getSettings();
const profile = getProfile();
const education = getEducation();
const experience = getExperience();
const subtitle = settings.section_subtitles.resume;
const siteTitle = settings.meta.site_title.split(' - ')[0] ?? 'Portfolio';

const meta = [
    profile.degree,
    `${experience.length} ${experience.length === 1 ? 'role' : 'roles'}`,
    `${education.length} ${education.length === 1 ? 'degree' : 'degrees'}`,
];
const tickerItems = [
    profile.role,
    ...experience.flatMap((item) => [item.role, item.organization, item.period]),
    ...education.flatMap((item) => [item.degree, item.institution]),
];
</script>

<template>
    <Head>
        <title>Resume - {{ siteTitle }}</title>
        <meta head-key="description" name="description" :content="subtitle" />
    </Head>

    <PageHeader title="Resume" current="Resume" eyebrow="My journey" icon="bi-signpost-split" code="03" :meta="meta" />

    <PageTicker :items="tickerItems" icon="bi-briefcase" />

    <ResumeSection
        :profile="profile"
        :education="education"
        :experience="experience"
        :subtitle="subtitle"
        :resume-labels="settings.resume_labels"
        page-mode
    />
</template>
