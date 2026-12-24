<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import PageHeader from '@/components/ui/PageHeader.vue';
import PageTicker from '@/components/ui/PageTicker.vue';
import SkillsSection from '@/components/sections/Skills.vue';
import { getSettings, getSkillCategories } from '@/lib/content';

defineOptions({ layout: AppLayout });

const settings = getSettings();
const categories = getSkillCategories();
const siteTitle = settings.meta.site_title.split(' - ')[0] ?? 'Portfolio';
const subtitle = settings.section_subtitles.skills;
const totalSkills = categories.reduce((sum, category) => sum + category.skills.length, 0);

const meta = [`${categories.length} skill areas`, `${totalSkills} technologies`, 'Always learning'];
const tickerItems = [
    ...categories.map((category) => `${category.label} · ${category.skills.length} skills`),
    ...categories.flatMap((category) => category.skills.map((skill) => skill.name)),
];
</script>

<template>
    <Head>
        <title>Skills - {{ siteTitle }}</title>
        <meta head-key="description" name="description" :content="subtitle" />
    </Head>

    <PageHeader title="Skills" current="Skills" eyebrow="What I work with" icon="bi-layers" code="02" :meta="meta" />

    <PageTicker :items="tickerItems" icon="bi-cpu" />

    <SkillsSection :categories="categories" :subtitle="subtitle" page-mode />
</template>
