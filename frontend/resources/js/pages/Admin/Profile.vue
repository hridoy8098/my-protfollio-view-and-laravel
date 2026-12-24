<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import AdminHero from '@/components/admin/AdminHero.vue';
import AdminPanel from '@/components/admin/AdminPanel.vue';
import AdminField from '@/components/admin/AdminField.vue';
import type { AdminUser } from '@/types/admin';
import {
    adminGhostButtonClass,
    adminInputClass,
    adminPrimaryButtonClass,
    formatAdminDate,
} from '@/lib/admin';

const props = defineProps<{
    profile: AdminUser;
}>();

const avatarPreview = ref(props.profile.avatar_url);

const form = useForm({
    name: props.profile.name,
    email: props.profile.email,
    job_title: props.profile.job_title ?? '',
    phone: props.profile.phone ?? '',
    avatar: null as File | null,
    current_password: '',
    password: '',
    password_confirmation: '',
});

const initials = computed(() => {
    const name = props.profile.name?.trim() || 'Admin';
    return name
        .split(/\s+/)
        .slice(0, 2)
        .map((part) => part.charAt(0).toUpperCase())
        .join('');
});

function selectAvatar(event: Event): void {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;

    form.avatar = file;

    if (file) {
        avatarPreview.value = URL.createObjectURL(file);
    }
}

function submit(): void {
    form.post('/admin/profile', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            form.defaults({
                name: form.name,
                email: form.email,
                job_title: form.job_title,
                phone: form.phone,
                avatar: null,
                current_password: '',
                password: '',
                password_confirmation: '',
            });

            form.reset();
            avatarPreview.value = props.profile.avatar_url;
        },
    });
}

function formatDate(value: string | null): string {
    if (!value) {
        return 'Not available';
    }

    return new Intl.DateTimeFormat('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    }).format(new Date(value));
}

watch(
    () => props.profile.avatar_url,
    (value) => {
        if (!form.avatar) {
            avatarPreview.value = value;
        }
    },
);
</script>

<template>
    <AdminLayout title="My Profile">
        <form id="profile-form" class="mx-auto max-w-[1360px] space-y-6" @submit.prevent="submit">
            <AdminHero
                eyebrow="System · Administrator Identity"
                title="My Profile"
                subtitle="Manage the administrator account details, profile photo and password used to access the Command Deck."
                icon="bi-person-gear"
                accent="cyan"
            >
                <template #actions>
                    <button type="submit" :class="[adminPrimaryButtonClass, 'h-11']" :disabled="form.processing">
                        <span
                            v-if="form.processing"
                            class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white"
                            aria-hidden="true"
                        />
                        <i v-else class="bi bi-check2-circle" aria-hidden="true" />
                        {{ form.processing ? 'Saving changes...' : 'Save Profile Changes' }}
                    </button>
                </template>

                <template #stats>
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/[0.06] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-emerald-200/85"
                    >
                        <i class="bi bi-shield-check" aria-hidden="true" /> Administrator
                    </span>
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50"
                    >
                        <i class="bi bi-envelope text-cyan-300" aria-hidden="true" /> {{ props.profile.email }}
                    </span>
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50"
                    >
                        <i class="bi bi-calendar-check text-violet-300" aria-hidden="true" /> Member since
                        {{ formatDate(props.profile.created_at) }}
                    </span>
                </template>
            </AdminHero>

            <div class="grid gap-6 xl:grid-cols-[1.08fr_0.92fr]">
                <div class="space-y-6">
                    <!-- Personal information -->
                    <AdminPanel
                        title="Personal Information"
                        subtitle="Update your administrator details"
                        icon="bi-person-vcard"
                        accent="cyan"
                    >
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <AdminField label="Full name" for-id="name" :error="form.errors.name" required>
                                    <input
                                        id="name"
                                        v-model="form.name"
                                        type="text"
                                        name="name"
                                        autocomplete="name"
                                        required
                                        placeholder="Your full name"
                                        :class="adminInputClass"
                                    />
                                </AdminField>
                            </div>

                            <AdminField label="Email address" for-id="email" :error="form.errors.email" required>
                                <input
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    name="email"
                                    autocomplete="email"
                                    required
                                    placeholder="admin@example.com"
                                    :class="adminInputClass"
                                />
                            </AdminField>

                            <AdminField label="Phone number" for-id="phone" :error="form.errors.phone">
                                <input
                                    id="phone"
                                    v-model="form.phone"
                                    type="tel"
                                    name="phone"
                                    autocomplete="tel"
                                    placeholder="+880..."
                                    :class="adminInputClass"
                                />
                            </AdminField>

                            <div class="sm:col-span-2">
                                <AdminField label="Job title" for-id="job_title" :error="form.errors.job_title">
                                    <input
                                        id="job_title"
                                        v-model="form.job_title"
                                        type="text"
                                        name="job_title"
                                        placeholder="Full-Stack Developer & AI/ML Engineer"
                                        :class="adminInputClass"
                                    />
                                </AdminField>
                            </div>
                        </div>
                    </AdminPanel>

                    <!-- Profile photo -->
                    <AdminPanel
                        title="Profile Photo"
                        subtitle="JPG, PNG or WebP · maximum 2 MB"
                        icon="bi-image"
                        accent="violet"
                    >
                        <div class="flex flex-col items-start gap-5 sm:flex-row sm:items-center">
                            <div
                                class="relative flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-white/[0.1] bg-linear-to-br from-cyan-400 to-blue-600 text-2xl font-bold text-white shadow-[0_0_36px_-8px_rgba(34,211,238,0.65)]"
                            >
                                <img
                                    v-if="avatarPreview"
                                    :src="avatarPreview"
                                    :alt="props.profile.name"
                                    class="h-full w-full object-cover"
                                />
                                <span v-else>{{ initials }}</span>
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <label
                                        for="avatar"
                                        :class="[adminGhostButtonClass, 'h-10 cursor-pointer px-4 text-[10.5px]']"
                                    >
                                        <i class="bi bi-upload" aria-hidden="true" /> Choose new photo
                                    </label>
                                    <input
                                        id="avatar"
                                        type="file"
                                        name="avatar"
                                        accept="image/jpeg,image/png,image/webp"
                                        class="sr-only"
                                        @change="selectAvatar"
                                    />
                                    <span class="truncate text-[11.5px] text-white/35">
                                        {{ form.avatar?.name || 'No new file selected' }}
                                    </span>
                                </div>
                                <p class="mb-0 mt-2.5 text-[11px] leading-relaxed text-white/35">
                                    The photo appears in the top bar, profile dropdown and administrator menu.
                                </p>
                                <p
                                    v-if="form.errors.avatar"
                                    class="mb-0 mt-1.5 text-[11.5px] font-medium text-rose-300"
                                    role="alert"
                                >
                                    <i class="bi bi-exclamation-circle mr-1" aria-hidden="true" />{{ form.errors.avatar }}
                                </p>
                            </div>
                        </div>
                    </AdminPanel>

                    <!-- Password -->
                    <AdminPanel
                        title="Change Password"
                        subtitle="Leave these fields empty to keep your current password"
                        icon="bi-key"
                        accent="amber"
                    >
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <AdminField
                                    label="Current password"
                                    for-id="current_password"
                                    :error="form.errors.current_password"
                                    hint="Required only when changing password"
                                >
                                    <input
                                        id="current_password"
                                        v-model="form.current_password"
                                        type="password"
                                        name="current_password"
                                        autocomplete="current-password"
                                        placeholder="Enter current password"
                                        :class="adminInputClass"
                                    />
                                </AdminField>
                            </div>

                            <AdminField label="New password" for-id="password" :error="form.errors.password" hint="Min 12 characters">
                                <input
                                    id="password"
                                    v-model="form.password"
                                    type="password"
                                    name="password"
                                    autocomplete="new-password"
                                    minlength="12"
                                    placeholder="New secure password"
                                    :class="adminInputClass"
                                />
                            </AdminField>

                            <AdminField
                                label="Confirm new password"
                                for-id="password_confirmation"
                                :error="form.errors.password_confirmation"
                            >
                                <input
                                    id="password_confirmation"
                                    v-model="form.password_confirmation"
                                    type="password"
                                    name="password_confirmation"
                                    autocomplete="new-password"
                                    minlength="12"
                                    placeholder="Repeat new password"
                                    :class="adminInputClass"
                                />
                            </AdminField>
                        </div>
                    </AdminPanel>
                </div>

                <!-- Sidebar -->
                <aside class="space-y-6">
                    <AdminPanel
                        title="Account Details"
                        subtitle="Read-only session and membership metadata"
                        icon="bi-clock-history"
                        accent="violet"
                    >
                        <div class="space-y-4">
                            <div class="flex items-start gap-3 rounded-xl border border-white/[0.06] bg-white/[0.02] p-3.5">
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-cyan-400/20 bg-cyan-400/10 text-[14px] text-cyan-300"
                                    aria-hidden="true"
                                >
                                    <i class="bi bi-envelope" />
                                </span>
                                <div class="min-w-0">
                                    <p class="mb-0 font-nav text-[9.5px] font-bold uppercase tracking-[0.16em] text-white/30">
                                        Email
                                    </p>
                                    <p class="mb-0 mt-1 truncate text-[12.5px] font-semibold text-white/75">
                                        {{ props.profile.email }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3 rounded-xl border border-white/[0.06] bg-white/[0.02] p-3.5">
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-emerald-400/20 bg-emerald-400/10 text-[14px] text-emerald-300"
                                    aria-hidden="true"
                                >
                                    <i class="bi bi-calendar-check" />
                                </span>
                                <div class="min-w-0">
                                    <p class="mb-0 font-nav text-[9.5px] font-bold uppercase tracking-[0.16em] text-white/30">
                                        Member since
                                    </p>
                                    <p class="mb-0 mt-1 text-[12.5px] font-semibold text-white/75">
                                        {{ formatDate(props.profile.created_at) }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3 rounded-xl border border-white/[0.06] bg-white/[0.02] p-3.5">
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-amber-400/20 bg-amber-400/10 text-[14px] text-amber-300"
                                    aria-hidden="true"
                                >
                                    <i class="bi bi-clock-history" />
                                </span>
                                <div class="min-w-0">
                                    <p class="mb-0 font-nav text-[9.5px] font-bold uppercase tracking-[0.16em] text-white/30">
                                        Last login
                                    </p>
                                    <p class="mb-0 mt-1 text-[12.5px] font-semibold text-white/75">
                                        {{ formatDate(props.profile.last_login_at) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </AdminPanel>

                    <section
                        class="relative overflow-hidden rounded-2xl border border-emerald-400/20 bg-emerald-400/[0.05] p-5 shadow-[0_24px_70px_-40px_rgba(16,185,129,0.7)]"
                    >
                        <span
                            class="pointer-events-none absolute inset-x-0 top-0 h-px bg-linear-to-r from-emerald-400/80 via-emerald-400/30 to-transparent"
                            aria-hidden="true"
                        />
                        <div class="flex items-start gap-3.5">
                            <span
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-emerald-400/30 bg-emerald-400/10 text-[16px] text-emerald-300 shadow-[0_0_24px_-8px_rgba(52,211,153,0.8)]"
                                aria-hidden="true"
                            >
                                <i class="bi bi-shield-check" />
                            </span>
                            <div>
                                <h3 class="mb-0 font-heading text-[14px] font-bold text-white">
                                    Protected administrator
                                </h3>
                                <p class="mb-0 mt-1.5 text-[11.5px] leading-relaxed text-white/45">
                                    Your administrator role is verified server-side by middleware on every admin request.
                                </p>
                            </div>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-white/[0.07] bg-white/[0.022] p-5">
                        <div class="flex items-start gap-3">
                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-cyan-400/20 bg-cyan-400/10 text-[14px] text-cyan-300"
                                aria-hidden="true"
                            >
                                <i class="bi bi-info-circle" />
                            </span>
                            <div>
                                <p class="mb-1 text-[12.5px] font-bold text-white/80">Saving profile changes</p>
                                <p class="mb-0 text-[11.5px] leading-relaxed text-white/40">
                                    Personal details and the photo are updated together. Passwords are only changed when
                                    all three password fields are filled.
                                </p>
                            </div>
                        </div>
                    </section>

                    <button
                        type="submit"
                        :class="[adminPrimaryButtonClass, 'h-12 w-full text-[11px]']"
                        :disabled="form.processing"
                    >
                        <span
                            v-if="form.processing"
                            class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white"
                            aria-hidden="true"
                        />
                        <i v-else class="bi bi-check2-circle" aria-hidden="true" />
                        {{ form.processing ? 'Saving changes...' : 'Save profile changes' }}
                    </button>

                    <p class="mb-0 text-center text-[10.5px] text-white/25">
                        Last updated {{ formatAdminDate(props.profile.last_login_at, true) }}
                    </p>
                </aside>
            </div>
        </form>
    </AdminLayout>
</template>
