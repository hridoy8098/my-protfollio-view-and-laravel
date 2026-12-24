<script setup lang="ts">
import { computed, ref } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import AdminHero from '@/components/admin/AdminHero.vue';
import AdminDrawer from '@/components/admin/AdminDrawer.vue';
import ConfirmDialog from '@/components/admin/ConfirmDialog.vue';
import AdminField from '@/components/admin/AdminField.vue';
import IconField from '@/components/admin/IconField.vue';
import ListEditor from '@/components/admin/ListEditor.vue';
import ToggleSwitch from '@/components/admin/ToggleSwitch.vue';
import type { Service } from '@/types/site';
import {
    adminGhostButtonClass,
    adminInputClass,
    adminMiniButtonClass,
    adminPrimaryButtonClass,
    adminTextareaClass,
} from '@/lib/admin';

const props = defineProps<{
    services: Service[];
}>();

const liveServices = computed(() => props.services.filter((service) => service.is_published).length);
const totalPoints = computed(() => props.services.reduce((sum, service) => sum + service.points.length, 0));

const drawerOpen = ref(false);
const editingService = ref<Service | null>(null);

const form = useForm({
    icon: 'bi-briefcase',
    title: '',
    description: '',
    points: [] as string[],
    position: 0,
    is_published: true,
});

function openCreate(): void {
    editingService.value = null;
    form.defaults({
        icon: 'bi-briefcase',
        title: '',
        description: '',
        points: [],
        position: (props.services[props.services.length - 1]?.position ?? 0) + 1,
        is_published: true,
    });
    form.reset();
    form.clearErrors();
    drawerOpen.value = true;
}

function openEdit(service: Service): void {
    editingService.value = service;
    form.defaults({
        icon: service.icon,
        title: service.title,
        description: service.description,
        points: [...service.points],
        position: service.position,
        is_published: service.is_published,
    });
    form.reset();
    form.clearErrors();
    drawerOpen.value = true;
}

function submit(): void {
    if (editingService.value) {
        form.put(`/admin/services/${editingService.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                drawerOpen.value = false;
            },
        });
        return;
    }

    form.post('/admin/services', {
        preserveScroll: true,
        onSuccess: () => {
            drawerOpen.value = false;
        },
    });
}

const togglingId = ref<number | null>(null);

function togglePublished(service: Service): void {
    togglingId.value = service.id;
    router.put(
        `/admin/services/${service.id}`,
        { is_published: !service.is_published },
        {
            preserveScroll: true,
            preserveState: true,
            onFinish: () => {
                togglingId.value = null;
            },
        },
    );
}

const deleteTarget = ref<Service | null>(null);
const deleting = ref(false);

const deleteMessage = computed(() =>
    deleteTarget.value
        ? `“${deleteTarget.value.title}” will be permanently removed from the services grid and the service-details sidebar.`
        : '',
);

function confirmDelete(): void {
    const target = deleteTarget.value;
    if (!target || deleting.value) return;

    deleting.value = true;
    router.delete(`/admin/services/${target.id}`, {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            deleteTarget.value = null;
        },
    });
}
</script>

<template>
    <AdminLayout title="Services">
        <div class="mx-auto max-w-[1480px] space-y-6">
            <AdminHero
                eyebrow="Portfolio · Offerings"
                title="Services & Capabilities"
                subtitle="The service cards shown on the home page, services page and service-details sidebar. Each card carries an icon, summary and key deliverables."
                icon="bi-briefcase-fill"
                accent="amber"
            >
                <template #actions>
                    <button type="button" :class="[adminPrimaryButtonClass, 'h-11']" @click="openCreate">
                        <i class="bi bi-plus-lg" aria-hidden="true" /> Add Service
                    </button>
                </template>
                <template #stats>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-briefcase text-amber-300" aria-hidden="true" /> {{ props.services.length }} services
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/[0.06] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-emerald-200/80">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 shadow-[0_0_10px_rgba(52,211,153,0.9)]" aria-hidden="true" /> {{ liveServices }} live
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/[0.08] bg-white/[0.03] px-3.5 py-1.5 font-nav text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">
                        <i class="bi bi-list-check text-cyan-300" aria-hidden="true" /> {{ totalPoints }} deliverables
                    </span>
                </template>
            </AdminHero>

            <section v-if="props.services.length" class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                <article
                    v-for="service in props.services"
                    :key="service.id"
                    class="group relative flex flex-col overflow-hidden rounded-3xl border border-white/[0.08] bg-white/[0.025] p-5 shadow-[0_26px_70px_-40px_rgba(0,0,0,0.95)] backdrop-blur-xl transition-all duration-300 hover:-translate-y-0.5 hover:border-amber-300/25 hover:bg-white/[0.04] sm:p-6"
                >
                    <span
                        class="pointer-events-none absolute inset-x-0 top-0 h-px transition-opacity duration-300"
                        :class="service.is_published ? 'bg-linear-to-r from-amber-400 via-orange-400/50 to-transparent' : 'bg-white/[0.06]'"
                        aria-hidden="true"
                    />
                    <div class="pointer-events-none absolute -right-16 -top-16 h-40 w-40 rounded-full bg-amber-400/[0.07] blur-[50px] opacity-0 transition-opacity duration-500 group-hover:opacity-100" aria-hidden="true" />

                    <div class="relative flex items-start justify-between gap-3">
                        <span
                            class="flex h-13 w-13 items-center justify-center rounded-2xl border text-[22px] transition-all duration-300"
                            :class="
                                service.is_published
                                    ? 'border-amber-300/25 bg-amber-400/10 text-amber-200 shadow-[0_0_28px_-8px_rgba(251,191,36,0.75)]'
                                    : 'border-white/[0.07] bg-white/[0.03] text-white/30'
                            "
                            aria-hidden="true"
                        >
                            <i class="bi" :class="service.icon" />
                        </span>
                        <div class="flex items-center gap-1.5">
                            <span class="rounded-lg border border-white/[0.07] bg-white/[0.03] px-2 py-1 font-nav text-[9px] font-bold uppercase tracking-[0.14em] text-white/35">
                                #{{ service.position }}
                            </span>
                            <button
                                type="button"
                                class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-lg border px-2.5 font-nav text-[9px] font-bold uppercase tracking-[0.12em] transition disabled:opacity-50"
                                :class="
                                    service.is_published
                                        ? 'border-emerald-400/25 bg-emerald-400/10 text-emerald-200 hover:bg-emerald-400/20'
                                        : 'border-white/[0.08] bg-white/[0.03] text-white/35 hover:border-white/20 hover:text-white/70'
                                "
                                :disabled="togglingId === service.id"
                                :aria-label="`Toggle ${service.title} visibility`"
                                @click="togglePublished(service)"
                            >
                                <span
                                    class="h-1.5 w-1.5 rounded-full"
                                    :class="service.is_published ? 'bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.9)]' : 'bg-white/30'"
                                    aria-hidden="true"
                                />
                                {{ service.is_published ? 'Live' : 'Hidden' }}
                            </button>
                        </div>
                    </div>

                    <h3 class="relative mb-0 mt-4 font-heading text-[18px] font-bold leading-snug text-white">{{ service.title }}</h3>
                    <p class="relative mb-0 mt-2 text-[12.5px] leading-relaxed text-white/45">{{ service.description }}</p>

                    <ul v-if="service.points.length" class="relative mb-5 mt-4 list-none space-y-2 p-0">
                        <li
                            v-for="(point, index) in service.points"
                            :key="index"
                            class="flex items-start gap-2 text-[12px] leading-relaxed text-white/55"
                        >
                            <i class="bi bi-check2-circle mt-0.5 shrink-0 text-[13px] text-amber-300/80" aria-hidden="true" />
                            <span>{{ point }}</span>
                        </li>
                    </ul>

                    <div class="relative mt-auto flex items-center justify-between gap-2 border-t border-white/[0.06] pt-4">
                        <span class="font-nav text-[9.5px] font-bold uppercase tracking-[0.14em] text-white/25">
                            {{ service.points.length }} deliverable{{ service.points.length === 1 ? '' : 's' }}
                        </span>
                        <div class="flex items-center gap-1.5">
                            <button type="button" :class="[adminGhostButtonClass, 'h-8 px-3 text-[9.5px]']" @click="openEdit(service)">
                                <i class="bi bi-pencil-square" aria-hidden="true" /> Edit
                            </button>
                            <button
                                type="button"
                                :class="[adminMiniButtonClass, 'h-8 w-8 hover:!border-rose-400/40 hover:!bg-rose-500/10 hover:!text-rose-200']"
                                aria-label="Delete service"
                                @click="deleteTarget = service"
                            >
                                <i class="bi bi-trash3" aria-hidden="true" />
                            </button>
                        </div>
                    </div>
                </article>
            </section>

            <section
                v-else
                class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-white/10 bg-white/[0.02] px-6 py-16 text-center"
            >
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl border border-amber-400/20 bg-amber-400/10 text-2xl text-amber-300 shadow-[0_0_30px_-8px_rgba(251,191,36,0.7)]">
                    <i class="bi bi-briefcase" aria-hidden="true" />
                </span>
                <h3 class="mb-0 mt-4 font-heading text-lg font-bold text-white">No services yet</h3>
                <p class="mb-0 mt-1.5 max-w-sm text-[12.5px] leading-relaxed text-white/40">
                    Add your first offering with an icon, description and deliverables list.
                </p>
                <button type="button" :class="[adminPrimaryButtonClass, 'mt-5']" @click="openCreate">
                    <i class="bi bi-plus-lg" aria-hidden="true" /> Add Service
                </button>
            </section>

            <!-- Service detail page note -->
            <section class="relative overflow-hidden rounded-2xl border border-white/[0.07] bg-white/[0.025] p-5 sm:p-6">
                <span class="pointer-events-none absolute inset-x-0 top-0 h-px bg-linear-to-r from-sky-400/70 via-cyan-400/30 to-transparent" aria-hidden="true" />
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-start gap-3.5">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-sky-400/25 bg-sky-400/10 text-[16px] text-sky-300">
                            <i class="bi bi-window-desktop" aria-hidden="true" />
                        </span>
                        <div>
                            <p class="mb-1 text-[13px] font-bold text-white/85">Service Details page copy</p>
                            <p class="mb-0 max-w-2xl text-[11.5px] leading-relaxed text-white/40">
                                The full “Service Details” page — hero heading, image, highlight card, paragraphs, checklist and sidebar heading — is managed from Appearance &amp; Settings.
                            </p>
                        </div>
                    </div>
                    <Link
                        href="/admin/settings"
                        class="inline-flex h-10 shrink-0 items-center justify-center gap-2 rounded-xl border border-sky-400/25 bg-sky-400/10 px-4 text-[11px] font-bold uppercase tracking-[0.12em] text-sky-200 no-underline transition-all duration-300 hover:border-sky-400/40 hover:bg-sky-400/20 hover:text-white"
                    >
                        <i class="bi bi-sliders2" aria-hidden="true" /> Open Settings
                    </Link>
                </div>
            </section>
        </div>

        <!-- Service drawer -->
        <AdminDrawer
            :open="drawerOpen"
            :title="editingService ? 'Edit Service' : 'Add Service'"
            eyebrow="Services"
            icon="bi-briefcase"
            @close="drawerOpen = false"
        >
            <form id="service-form" class="space-y-5" @submit.prevent="submit">
                <AdminField label="Icon (Bootstrap Icons class)" for-id="service-icon" :error="form.errors.icon">
                    <IconField id="service-icon" v-model="form.icon" placeholder="bi-code-square" />
                </AdminField>

                <AdminField label="Service title" for-id="service-title" :error="form.errors.title" required>
                    <input id="service-title" v-model="form.title" type="text" placeholder="e.g. Full-Stack Web Development" :class="adminInputClass" />
                </AdminField>

                <AdminField label="Description" for-id="service-description" :error="form.errors.description" required>
                    <textarea id="service-description" v-model="form.description" rows="4" placeholder="What this service includes and who it helps..." :class="adminTextareaClass" />
                </AdminField>

                <div>
                    <p class="mb-1.5 font-nav text-[10.5px] font-bold uppercase tracking-[0.16em] text-white/45">Deliverables / Points</p>
                    <ListEditor
                        v-model="form.points"
                        placeholder="e.g. REST API design & implementation"
                        add-label="Add point"
                        empty-text="No deliverables added yet."
                    />
                    <p v-if="form.errors.points" class="mb-0 mt-1.5 text-[11.5px] font-medium text-rose-300">{{ form.errors.points }}</p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <AdminField label="Position" for-id="service-position" :error="form.errors.position" hint="Lower = first">
                        <input id="service-position" v-model.number="form.position" type="number" min="0" max="9999" :class="adminInputClass" />
                    </AdminField>
                    <div class="flex items-end pb-1">
                        <div class="w-full rounded-xl border border-white/[0.07] bg-white/[0.025] px-4 py-3">
                            <ToggleSwitch v-model="form.is_published" label="Published" description="Visible on site" />
                        </div>
                    </div>
                </div>
            </form>

            <template #footer>
                <div class="flex items-center justify-end gap-2.5">
                    <button type="button" :class="[adminGhostButtonClass, 'h-10']" @click="drawerOpen = false">Cancel</button>
                    <button type="submit" form="service-form" :class="[adminPrimaryButtonClass, 'h-10']" :disabled="form.processing">
                        <span v-if="form.processing" class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" aria-hidden="true" />
                        <i v-else class="bi bi-check2-circle" aria-hidden="true" />
                        {{ form.processing ? 'Saving...' : editingService ? 'Update Service' : 'Create Service' }}
                    </button>
                </div>
            </template>
        </AdminDrawer>

        <ConfirmDialog
            :open="deleteTarget !== null"
            title="Delete service?"
            :message="deleteMessage"
            :processing="deleting"
            @confirm="confirmDelete"
            @cancel="deleteTarget = null"
        />
    </AdminLayout>
</template>
