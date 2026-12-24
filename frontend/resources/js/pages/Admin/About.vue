<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import AdminPanel from '@/components/admin/AdminPanel.vue';
import AdminField from '@/components/admin/AdminField.vue';
import ListEditor from '@/components/admin/ListEditor.vue';
import FactsEditor from '@/components/admin/FactsEditor.vue';
import type { Profile } from '@/types/site';
import { adminInputClass, adminPrimaryButtonClass, adminTextareaClass } from '@/lib/admin';

const props = defineProps<{
    profile: Profile;
}>();

const form = useForm({
    about_headline: props.profile.about_headline,
    about_intro: props.profile.about_intro,
    about_body: [...props.profile.about_body],
    facts: props.profile.facts.map((fact) => ({ ...fact })),
});

function submit(): void {
    form.put('/admin/about', {
        preserveScroll: true,
    });
}
</script>

<template>
    <AdminLayout title="About Story">
        <form class="mx-auto max-w-[1320px] space-y-6" @submit.prevent="submit">
            <section
                class="relative overflow-hidden rounded-3xl border border-white/[0.08] bg-linear-to-br from-[#0a1020] via-[#070f1c] to-[#0e0b1e] p-6 shadow-[0_30px_90px_-40px_rgba(0,0,0,0.9)] sm:p-8"
            >
                <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full bg-violet-500/20 blur-[90px]" aria-hidden="true" />
                <span class="pointer-events-none absolute inset-x-0 top-0 h-px bg-linear-to-r from-violet-400 via-fuchsia-400/50 to-transparent" aria-hidden="true" />
                <div class="relative flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                    <div class="min-w-0 max-w-3xl">
                        <p class="mb-2 font-nav text-[10px] font-bold uppercase tracking-[0.22em] text-violet-300/70">
                            About section preview
                        </p>
                        <h2 class="m-0 font-heading text-2xl font-bold leading-tight text-white sm:text-[30px]">
                            {{ form.about_headline || 'Your about headline' }}
                        </h2>
                        <p class="mb-0 mt-3 text-[13.5px] leading-relaxed text-white/50">
                            {{ form.about_intro || 'The intro paragraph appears beside the portrait in the About section.' }}
                        </p>
                    </div>
                    <button type="submit" :class="[adminPrimaryButtonClass, 'shrink-0']" :disabled="form.processing">
                        <span v-if="form.processing" class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" aria-hidden="true" />
                        <i v-else class="bi bi-check2-circle" aria-hidden="true" />
                        {{ form.processing ? 'Saving...' : 'Save About Story' }}
                    </button>
                </div>
            </section>

            <div class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
                <AdminPanel title="About Narrative" subtitle="Headline, intro and story paragraphs" icon="bi-file-person-fill" accent="violet">
                    <div class="space-y-5">
                        <AdminField label="Headline" for-id="about-headline" :error="form.errors.about_headline" required>
                            <input id="about-headline" v-model="form.about_headline" type="text" :class="adminInputClass" />
                        </AdminField>

                        <AdminField label="Intro paragraph" for-id="about-intro" :error="form.errors.about_intro" hint="Lead paragraph">
                            <textarea id="about-intro" v-model="form.about_intro" rows="4" :class="adminTextareaClass" />
                        </AdminField>

                        <div>
                            <div class="mb-1.5 flex items-baseline justify-between gap-3">
                                <p class="mb-0 font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45">
                                    Story paragraphs
                                </p>
                                <span class="text-[10.5px] text-white/25">Each block renders as a paragraph</span>
                            </div>
                            <ListEditor
                                v-model="form.about_body"
                                multiline
                                placeholder="Write a paragraph of your story..."
                                add-label="Add paragraph"
                                empty-text="No story paragraphs yet."
                            />
                            <p v-if="form.errors.about_body" class="mb-0 mt-1.5 text-[11.5px] font-medium text-rose-300">{{ form.errors.about_body }}</p>
                        </div>
                    </div>
                </AdminPanel>

                <div class="space-y-6">
                    <AdminPanel title="Quick Facts" subtitle="Small label/value cards shown in the About layout" icon="bi-postcard-fill" accent="cyan">
                        <FactsEditor v-model="form.facts" />
                        <p v-if="form.errors.facts" class="mb-0 mt-2 text-[11.5px] font-medium text-rose-300">{{ form.errors.facts }}</p>
                    </AdminPanel>

                    <AdminPanel title="Live story preview" subtitle="How the extra paragraphs read" icon="bi-eye" accent="emerald">
                        <div v-if="form.about_body.filter((p) => p.trim()).length" class="space-y-3">
                            <p
                                v-for="(paragraph, index) in form.about_body.filter((p) => p.trim())"
                                :key="index"
                                class="mb-0 text-[12.5px] leading-relaxed text-white/50"
                            >
                                {{ paragraph }}
                            </p>
                        </div>
                        <p v-else class="mb-0 rounded-xl border border-dashed border-white/10 bg-white/[0.02] px-4 py-6 text-center text-[12px] text-white/30">
                            Story paragraphs will preview here.
                        </p>
                    </AdminPanel>
                </div>
            </div>
        </form>
    </AdminLayout>
</template>
