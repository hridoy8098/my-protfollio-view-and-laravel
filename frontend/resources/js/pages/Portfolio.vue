<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import PageHeader from '@/components/ui/PageHeader.vue';
import PageTicker from '@/components/ui/PageTicker.vue';
import PortfolioSection from '@/components/sections/Portfolio.vue';
import { getPortfolioCategories, getPortfolioItems, getSettings } from '@/lib/content';

defineOptions({ layout: AppLayout });

const settings = getSettings();
const siteTitle = settings.meta.site_title.split(' - ')[0] ?? 'Featured Projects';

const items = getPortfolioItems();
const categories = getPortfolioCategories();
const subtitle = settings.section_subtitles.portfolio;
const featured = items.filter((item) => item.is_featured).length;

const meta = [`${items.length} projects`, `${categories.length} categories`, `${featured} featured`];
const tickerItems = [...items.map((item) => item.title), ...categories.map((category) => category.label)];
</script>

<template>
    <Head>
        <title>Featured Projects - {{ siteTitle }}</title>
        <meta head-key="description" name="description" :content="subtitle" />
    </Head>

    <PageHeader
        title="Featured Projects"
        current="Featured Projects"
        eyebrow="Selected work"
        icon="bi-collection-play"
        code="04"
        :meta="meta"
    />

    <PageTicker :items="tickerItems" icon="bi-images" />

    <PortfolioSection :items="items" :categories="categories" :subtitle="subtitle" page-mode />
</template>
