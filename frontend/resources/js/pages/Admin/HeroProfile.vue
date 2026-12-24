<script setup lang="ts">
import { computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import AdminPanel from '@/components/admin/AdminPanel.vue';
import AdminField from '@/components/admin/AdminField.vue';
import MediaField from '@/components/admin/MediaField.vue';
import ListEditor from '@/components/admin/ListEditor.vue';
import type { Profile } from '@/types/site';
import { adminInputClass, adminPrimaryButtonClass, adminTextareaClass } from '@/lib/admin';

const props = defineProps<{
    profile: Profile;
}>();

const form = useForm({
    name: props.profile.name,
    role: props.profile.role,
    typed_items: [...props.profile.typed_items],
    subtitle: props.profile.subtitle,
    cv_url: props.profile.cv_url,
    email: props.profile.email,
    phone: props.profile.phone,
    city: props.profile.city,
    degree: props.profile.degree,
    availability: props.profile.availability,
    github_handle: props.profile.github_handle,
    github_url: props.profile.github_url,
    linkedin_handle: props.profile.linkedin_handle,
    linkedin_url: props.profile.linkedin_url,
    photo_url: props.profile.photo_url,
    avatar_url: props.profile.avatar_url ?? '',
    hero_bg_url: props.profile.hero_bg_url,
});

const previewAvatar = computed(() => form.avatar_url || form.photo_url || '/hridoy-avatar.webp');

function submit(): void {
    form.put('/admin/hero-profile', {
        preserveScroll: true,
    });
}
</script>

<template>
    <AdminLayout title="Hero & Profile">
        <form class="mx-auto max-w-[1320px] space-y-6" @submit.prevent="submit">
            <!-- Preview banner -->
            <section
                class="relative overflow-hidden rounded-3xl border border-white/[0.08] bg-linear-to-br from-[#071326] via-[#060f1d] to-[#0b0a1c] p-6 shadow-[0_30px_90px_-40px_rgba(0,0,0,0.9)] sm:p-8"
            >
                <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full bg-cyan-400/20 blur-[90px]" aria-hidden="true" />
                <span class="pointer-events-none absolute inset-x-0 top-0 h-px bg-linear-to-r from-cyan-400 via-sky-400/50 to-transparent" aria-hidden="true" />

                <div class="relative flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                    <div class="flex min-w-0 items-center gap-5">
                        <div class="relative shrink-0">
                            <img
                                :src="previewAvatar"
                                :alt="form.name"
                                class="h-24 w-24 rounded-2xl border border-white/10 bg-white/5 object-cover shadow-[0_0_40px_-10px_rgba(34,211,238,0.65)] sm:h-28 sm:w-28"
                            />
                            <span
                                class="absolute -bottom-2 -right-2 flex h-8 w-8 items-center justify-center rounded-xl border border-cyan-400/30 bg-[#071326] text-cyan-300"
                            >
                                <i class="bi bi-stars text-[13px]" aria-hidden="true" />
                            </span>
                        </div>
                        <div class="min-w-0">
                            <p class="mb-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.22em] text-cyan-300/70">
                                Live hero identity
                            </p>
                            <h2 class="m-0 truncate font-heading text-2xl font-bold text-white sm:text-3xl">
                                {{ form.name || 'Your Name' }}
                            </h2>
                            <p class="mb-0 mt-1 truncate text-[13.5px] font-medium text-white/50">
                                {{ form.role || 'Your Role' }}
                            </p>
                            <div class="mt-2.5 flex flex-wrap gap-1.5">
                                <span
                                    v-for="(item, index) in form.typed_items.filter((value) => value.trim())"
                                    :key="index"
                                    class="rounded-full border border-violet-400/25 bg-violet-400/10 px-2.5 py-1 font-nav text-[10px] font-semibold uppercase tracking-[0.12em] text-violet-200"
                                >
                                    {{ item }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-2.5">
                        <p class="mb-0 mr-2 hidden max-w-[220px] text-[11.5px] leading-relaxed text-white/35 lg:block">
                            Changes go live on the public site immediately after saving.
                        </p>
                        <button type="submit" :class="[adminPrimaryButtonClass]" :disabled="form.processing">
                            <span v-if="form.processing" class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" aria-hidden="true" />
                            <i v-else class="bi bi-check2-circle" aria-hidden="true" />
                            {{ form.processing ? 'Saving...' : 'Save Hero & Profile' }}
                        </button>
                    </div>
                </div>
            </section>

            <div class="grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
                <div class="space-y-6">
                    <!-- Identity -->
                    <AdminPanel title="Hero Identity" subtitle="Name, role and animated typing phrases" icon="bi-person-badge-fill" accent="cyan">
                        <div class="grid gap-5 sm:grid-cols-2">
                            <AdminField label="Full name" for-id="hero-name" :error="form.errors.name" required>
                                <input id="hero-name" v-model="form.name" type="text" :class="adminInputClass" placeholder="Hridoy Hussain" />
                            </AdminField>
                            <AdminField label="Professional role" for-id="hero-role" :error="form.errors.role" required>
                                <input id="hero-role" v-model="form.role" type="text" :class="adminInputClass" placeholder="Full-Stack Developer & AI/ML Engineer" />
                            </AdminField>
                            <div class="sm:col-span-2">
                                <AdminField label="Hero subtitle" for-id="hero-subtitle" :error="form.errors.subtitle">
                                    <textarea
                                        id="hero-subtitle"
                                        v-model="form.subtitle"
                                        rows="3"
                                        :class="adminTextareaClass"
                                        placeholder="Short positioning statement shown under the hero headline"
                                    />
                                </AdminField>
                            </div>
                            <div class="sm:col-span-2">
                                <p class="mb-1.5 font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45">
                                    Typing phrases (typed.js loop)
                                </p>
                                <ListEditor
                                    v-model="form.typed_items"
                                    placeholder="e.g. Full-Stack Developer"
                                    add-label="Add phrase"
                                />
                                <p v-if="form.errors.typed_items" class="mb-0 mt-1.5 text-[11.5px] font-medium text-rose-300">{{ form.errors.typed_items }}</p>
                            </div>
                        </div>
                    </AdminPanel>

                    <!-- Contact + Social presence -->
                    <AdminPanel title="Contact & Social Presence" subtitle="Shown in the hero facts, sidebar and contact page" icon="bi-broadcast-pin" accent="violet">
                        <div class="grid gap-5 sm:grid-cols-2">
                            <AdminField label="Public email" for-id="hero-email" :error="form.errors.email">
                                <input id="hero-email" v-model="form.email" type="email" :class="adminInputClass" placeholder="hello@example.com" />
                            </AdminField>
                            <AdminField label="Phone" for-id="hero-phone" :error="form.errors.phone">
                                <input id="hero-phone" v-model="form.phone" type="tel" :class="adminInputClass" placeholder="+880..." />
                            </AdminField>
                            <AdminField label="City" for-id="hero-city" :error="form.errors.city">
                                <input id="hero-city" v-model="form.city" type="text" :class="adminInputClass" placeholder="Dhaka, Bangladesh" />
                            </AdminField>
                            <AdminField label="Degree" for-id="hero-degree" :error="form.errors.degree">
                                <input id="hero-degree" v-model="form.degree" type="text" :class="adminInputClass" placeholder="B.Sc. in CSE" />
                            </AdminField>
                            <AdminField label="Availability" for-id="hero-availability" :error="form.errors.availability">
                                <input id="hero-availability" v-model="form.availability" type="text" :class="adminInputClass" placeholder="Available for freelance" />
                            </AdminField>
                            <AdminField label="GitHub handle" for-id="hero-gh-handle" :error="form.errors.github_handle">
                                <input id="hero-gh-handle" v-model="form.github_handle" type="text" :class="adminInputClass" placeholder="github.com/username" />
                            </AdminField>
                            <AdminField label="GitHub URL" for-id="hero-gh-url" :error="form.errors.github_url">
                                <input id="hero-gh-url" v-model="form.github_url" type="url" :class="adminInputClass" placeholder="https://github.com/username" />
                            </AdminField>
                            <AdminField label="LinkedIn handle" for-id="hero-li-handle" :error="form.errors.linkedin_handle">
                                <input id="hero-li-handle" v-model="form.linkedin_handle" type="text" :class="adminInputClass" placeholder="linkedin.com/in/username" />
                            </AdminField>
                            <div class="sm:col-span-2">
                                <AdminField label="LinkedIn URL" for-id="hero-li-url" :error="form.errors.linkedin_url">
                                    <input id="hero-li-url" v-model="form.linkedin_url" type="url" :class="adminInputClass" placeholder="https://linkedin.com/in/username" />
                                </AdminField>
                            </div>
                        </div>
                    </AdminPanel>
                </div>

                <!-- Media -->
                <div class="space-y-6">
                    <AdminPanel title="Hero Media" subtitle="Upload or paste paths for visual assets" icon="bi-images" accent="emerald">
                        <div class="space-y-6">
                            <AdminField label="Hero background image" :error="form.errors.hero_bg_url" hint="Full-bleed backdrop">
                                <MediaField v-model="form.hero_bg_url" folder="hero" preview="banner" placeholder="/hero-bg.jpg" />
                            </AdminField>
                            <AdminField label="Hero cutout avatar" :error="form.errors.avatar_url" hint="Transparent PNG / WebP">
                                <MediaField v-model="form.avatar_url" folder="avatars" preview="square" placeholder="/hridoy-avatar.webp" />
                            </AdminField>
                            <AdminField label="Profile photo (about / cards)" :error="form.errors.photo_url" hint="Square portrait">
                                <MediaField v-model="form.photo_url" folder="avatars" preview="square" placeholder="/my-profile-img.jpg" />
                            </AdminField>
                            <AdminField label="Resume / CV file" :error="form.errors.cv_url" hint="PDF, DOC or DOCX">
                                <MediaField
                                    v-model="form.cv_url"
                                    folder="documents"
                                    accept=".pdf,.doc,.docx"
                                    preview="banner"
                                    placeholder="/storage/uploads/documents/resume.pdf"
                                />
                            </AdminField>
                        </div>
                    </AdminPanel>

                    <section class="rounded-2xl border border-white/[0.07] bg-white/[0.025] p-5">
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-cyan-400/20 bg-cyan-400/10 text-cyan-300">
                                <i class="bi bi-info-circle" aria-hidden="true" />
                            </span>
                            <div>
                                <p class="mb-1 text-[12.5px] font-bold text-white/80">Where this content appears</p>
                                <p class="mb-0 text-[11.5px] leading-relaxed text-white/40">
                                    The hero section on the home page, the sidebar profile card, footer signature and the
                                    contact page details all read from this profile record.
                                </p>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </form>
    </AdminLayout>
</template>
