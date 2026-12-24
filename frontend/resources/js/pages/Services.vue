<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import PageHeader from '@/components/ui/PageHeader.vue';
import PageTicker from '@/components/ui/PageTicker.vue';
import ServicesSection from '@/components/sections/Services.vue';
import { getProfile, getServices, getSettings } from '@/lib/content';

defineOptions({ layout: AppLayout });

const settings = getSettings();
const profile = getProfile();
const services = getServices();
const subtitle = settings.section_subtitles.services;
const siteTitle = settings.meta.site_title.split(' - ')[0] ?? 'Portfolio';
const totalPoints = services.reduce((sum, service) => sum + service.points.length, 0);

const meta = [
    `${services.length} services`,
    `${totalPoints} deliverables`,
    `${profile.availability} for freelance`,
];
const tickerItems = [
    ...services.map((service) => service.title),
    ...services.flatMap((service) => service.points),
];
</script>

<template>
    <Head>
        <title>Services - {{ siteTitle }}</title>
        <meta head-key="description" name="description" :content="subtitle" />
    </Head>

    <PageHeader title="Services" current="Services" eyebrow="What I offer" icon="bi-stars" code="06" :meta="meta" />

    <PageTicker :items="tickerItems" icon="bi-lightning-charge" />

    <ServicesSection :services="services" :subtitle="subtitle" page-mode />
</template>
