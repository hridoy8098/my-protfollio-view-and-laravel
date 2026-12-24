<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import PageHeader from '@/components/ui/PageHeader.vue';
import PageTicker from '@/components/ui/PageTicker.vue';
import ContactSection from '@/components/sections/Contact.vue';
import { getProfile, getSettings, getSocialLinks } from '@/lib/content';

defineOptions({ layout: AppLayout });

const settings = getSettings();
const profile = getProfile();
const socials = getSocialLinks();
const subtitle = settings.section_subtitles.contact;
const siteTitle = settings.meta.site_title.split(' - ')[0] ?? 'Portfolio';

const meta = [`${profile.availability} for freelance`, profile.city, profile.email];
const tickerItems = [
    `${profile.availability} for freelance`,
    profile.city,
    profile.email,
    ...socials.map((social) => social.label),
];
</script>

<template>
    <Head>
        <title>Contact - {{ siteTitle }}</title>
        <meta head-key="description" name="description" :content="subtitle" />
    </Head>

    <PageHeader title="Contact" current="Contact" eyebrow="Let's talk" icon="bi-chat-dots" code="07" :meta="meta" />

    <PageTicker :items="tickerItems" icon="bi-broadcast" />

    <ContactSection
        :profile="profile"
        :socials="socials"
        :subtitle="subtitle"
        :contact-labels="settings.contact"
        page-mode
    />
</template>
