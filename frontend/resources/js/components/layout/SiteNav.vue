<script setup lang="ts">
import { ref } from 'vue';
import Sidebar from '@/components/layout/Sidebar.vue';
import MobileHeader from '@/components/layout/MobileHeader.vue';
import type { NavItem, Profile, SocialLink } from '@/types/site';

defineProps<{
    profile: Profile;
    nav: NavItem[];
    socials: SocialLink[];
}>();

const open = ref(false);
</script>

<template>
    <Sidebar
        :open="open"
        :profile="profile"
        :nav="nav"
        :socials="socials"
        @close="open = false"
    />
    <MobileHeader :open="open" @toggle="open = !open" />
</template>
