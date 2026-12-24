<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import Hero from '@/components/sections/HeroSplit.vue';
import About from '@/components/sections/About.vue';
import Skills from '@/components/sections/Skills.vue';
import Resume from '@/components/sections/Resume.vue';
import Portfolio from '@/components/sections/Portfolio.vue';
import BlogHighlights from '@/components/sections/BlogHighlights.vue';
import Services from '@/components/sections/Services.vue';
import Contact from '@/components/sections/Contact.vue';
import {
    getBlogPosts,
    getEducation,
    getExperience,
    getPortfolioCategories,
    getPortfolioItems,
    getProfile,
    getServices,
    getSettings,
    getSkillCategories,
    getSocialLinks,
} from '@/lib/content';

defineOptions({ layout: AppLayout });

const profile = getProfile();
const categories = getSkillCategories();
const portfolioItems = getPortfolioItems();
const portfolioCategories = getPortfolioCategories();
const blogPosts = getBlogPosts();
const services = getServices();
const education = getEducation();
const experience = getExperience();
const settings = getSettings();
const socials = getSocialLinks();
const subtitles = settings.section_subtitles;
</script>

<template>
    <Hero :profile="profile" :hero-settings="settings.hero" />
    <About :profile="profile" :subtitle="subtitles.about" />
    <Skills :categories="categories" :subtitle="subtitles.skills" />
    <Resume
        :profile="profile"
        :education="education"
        :experience="experience"
        :subtitle="subtitles.resume"
        :resume-labels="settings.resume_labels"
    />
    <Portfolio
        :items="portfolioItems"
        :categories="portfolioCategories"
        :subtitle="subtitles.portfolio"
    />
    <BlogHighlights :posts="blogPosts" :subtitle="subtitles.blog" />
    <Services :services="services" :subtitle="subtitles.services" />
    <Contact
        :profile="profile"
        :socials="socials"
        :subtitle="subtitles.contact"
        :contact-labels="settings.contact"
    />
</template>
