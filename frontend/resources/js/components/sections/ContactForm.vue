<script setup lang="ts">
import { computed, reactive, ref } from 'vue';
import { cn } from '@/lib/cn';
import type { ContactSettings } from '@/types/site';

type Status = 'idle' | 'loading' | 'sent' | 'error';
type FieldName = 'name' | 'email' | 'subject' | 'message';
type Values = Record<FieldName, string>;

const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

const initialValues: Values = { name: '', email: '', subject: '', message: '' };

const props = defineProps<{
    labels: ContactSettings;
    contactEmail: string;
}>();

const values = reactive<Values>({ ...initialValues });
const errors = reactive<Partial<Record<FieldName, string>>>({});
const status = ref<Status>('idle');

const fieldLabels = computed<Record<FieldName, string>>(() => ({
    name: props.labels.name_label,
    email: props.labels.email_label,
    subject: props.labels.subject_label,
    message: props.labels.message_label,
}));

const placeholders = computed<Record<FieldName, string>>(() => ({
    name: props.labels.name_placeholder,
    email: props.labels.email_placeholder,
    subject: props.labels.subject_placeholder,
    message: props.labels.message_placeholder,
}));

function validate(valuesToCheck: Values): Partial<Record<FieldName, string>> {
    const next: Partial<Record<FieldName, string>> = {};
    const t = props.labels.fieldErrorRequired ?? {};

    if (!valuesToCheck.name.trim()) {
        next.name = t.name_required ?? 'Please enter your name.';
    } else if (valuesToCheck.name.trim().length < 2) {
        next.name = t.name_min ?? 'Name must be at least 2 characters.';
    }

    if (!valuesToCheck.email.trim()) {
        next.email = t.email_required ?? 'Please enter your email.';
    } else if (!EMAIL_PATTERN.test(valuesToCheck.email.trim())) {
        next.email = t.email_invalid ?? 'Please enter a valid email address.';
    }

    if (!valuesToCheck.subject.trim()) {
        next.subject = t.subject_required ?? 'Please add a subject.';
    } else if (valuesToCheck.subject.trim().length < 3) {
        next.subject = t.subject_min ?? 'Subject must be at least 3 characters.';
    }

    if (!valuesToCheck.message.trim()) {
        next.message = t.message_required ?? 'Please write a message.';
    } else if (valuesToCheck.message.trim().length < 10) {
        next.message = t.message_min ?? 'Message must be at least 10 characters.';
    }

    return next;
}

function clearError(field: FieldName) {
    if (errors[field]) {
        delete errors[field];
    }
}

async function handleSubmit() {
    const nextErrors = validate(values);

    (Object.keys(errors) as FieldName[]).forEach((key) => delete errors[key]);

    if (Object.keys(nextErrors).length > 0) {
        Object.assign(errors, nextErrors);
        status.value = 'idle';
        return;
    }

    status.value = 'loading';

    try {
        const meta = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]');
        const headers: Record<string, string> = {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        };
        if (meta?.content) {
            headers['X-CSRF-TOKEN'] = meta.content;
        }

        const response = await fetch('/contact', {
            method: 'POST',
            headers,
            credentials: 'same-origin',
            body: JSON.stringify({
                name: values.name.trim(),
                email: values.email.trim(),
                subject: values.subject.trim(),
                message: values.message.trim(),
            }),
        });

        const data = (await response.json().catch(() => null)) as { errors?: Record<string, string[]> } | null;

        if (response.status === 422 && data?.errors) {
            const mapped: Partial<Record<FieldName, string>> = {};
            (['name', 'email', 'subject', 'message'] as FieldName[]).forEach((field) => {
                const first = data.errors?.[field]?.[0];
                if (first) mapped[field] = first;
            });
            Object.assign(errors, mapped);
            status.value = Object.keys(mapped).length > 0 ? 'idle' : 'error';
            return;
        }

        if (!response.ok) {
            status.value = 'error';
            return;
        }

        status.value = 'sent';
        Object.assign(values, initialValues);
    } catch {
        status.value = 'error';
    }
}

function inputClass(field: FieldName, extra = ''): string {
    return cn(
        'w-full rounded-2xl border bg-[#07111e]/60 pl-11 pr-4 py-3.5 text-[13.5px] text-white/90 placeholder-white/25 shadow-[inset_0_1px_0_rgba(255,255,255,0.04)] transition-all duration-300 focus:bg-[#07111e]/85 focus:outline-none',
        errors[field]
            ? 'border-danger/70 focus:border-danger focus:shadow-[0_0_0_4px_rgba(223,21,41,0.14)]'
            : 'border-white/[0.09] hover:border-white/20 focus:border-accent focus:shadow-[0_0_0_4px_rgba(20,157,221,0.14),0_0_28px_-10px_rgba(20,157,221,0.8)]',
        extra,
    );
}

function iconClass(field: FieldName): string {
    return cn(
        'pointer-events-none absolute left-4 flex h-[18px] w-[18px] items-center justify-center text-[14px] transition-colors duration-300',
        errors[field] ? 'text-danger' : 'text-white/30 group-focus-within:text-accent',
    );
}

function labelClass(field: FieldName): string {
    return cn(
        'mb-2 block font-nav text-[11px] font-medium uppercase tracking-[0.14em]',
        errors[field] ? 'text-danger' : 'text-white/50',
    );
}
</script>

<template>
    <form novalidate @submit.prevent="handleSubmit">
        <div
            v-if="status === 'error'"
            class="mb-5 flex items-start gap-3 rounded-2xl border border-danger/30 bg-danger/10 p-4 text-left"
        >
            <i class="bi bi-exclamation-triangle-fill mt-0.5 shrink-0 text-[16px] text-danger" />
            <span class="font-nav text-[13px] font-medium text-red-300">{{ labels.error_message }}</span>
        </div>
        <div
            v-if="status === 'sent'"
            class="mb-5 flex items-start gap-3 rounded-2xl border border-success/30 bg-success/10 p-4 text-left"
        >
            <i class="bi bi-check-circle-fill mt-0.5 shrink-0 text-[16px] text-emerald-400" />
            <span class="font-nav text-[13px] font-medium text-emerald-300">{{ labels.success_message }}</span>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block" :class="labelClass('name')" for="contact-name">
                    {{ fieldLabels.name }} <span class="text-danger">*</span>
                </label>
                <div class="group relative">
                    <i class="bi bi-person" :class="iconClass('name')" aria-hidden="true" />
                    <input
                        id="contact-name"
                        v-model="values.name"
                        type="text"
                        name="name"
                        autocomplete="name"
                        :placeholder="placeholders.name"
                        :class="inputClass('name')"
                        @input="clearError('name')"
                    />
                </div>
                <p v-if="errors.name" class="mt-1.5 text-[12px] text-danger">
                    {{ errors.name }}
                </p>
            </div>

            <div>
                <label class="block" :class="labelClass('email')" for="contact-email">
                    {{ fieldLabels.email }} <span class="text-danger">*</span>
                </label>
                <div class="group relative">
                    <i class="bi bi-envelope" :class="iconClass('email')" aria-hidden="true" />
                    <input
                        id="contact-email"
                        v-model="values.email"
                        type="email"
                        name="email"
                        autocomplete="email"
                        :placeholder="placeholders.email"
                        :class="inputClass('email')"
                        @input="clearError('email')"
                    />
                </div>
                <p v-if="errors.email" class="mt-1.5 text-[12px] text-danger">
                    {{ errors.email }}
                </p>
            </div>

            <div class="sm:col-span-2">
                <label class="block" :class="labelClass('subject')" for="contact-subject">
                    {{ fieldLabels.subject }} <span class="text-danger">*</span>
                </label>
                <div class="group relative">
                    <i class="bi bi-chat-left-text" :class="iconClass('subject')" aria-hidden="true" />
                    <input
                        id="contact-subject"
                        v-model="values.subject"
                        type="text"
                        name="subject"
                        :placeholder="placeholders.subject"
                        :class="inputClass('subject')"
                        @input="clearError('subject')"
                    />
                </div>
                <p v-if="errors.subject" class="mt-1.5 text-[12px] text-danger">
                    {{ errors.subject }}
                </p>
            </div>

            <div class="sm:col-span-2">
                <div class="flex items-center justify-between gap-2">
                    <label class="block" :class="labelClass('message')" for="contact-message">
                        {{ fieldLabels.message }} <span class="text-danger">*</span>
                    </label>
                    <span class="mb-2 font-nav text-[10.5px] tabular-nums text-white/25">
                        {{ values.message.length }} chars
                    </span>
                </div>
                <div class="group relative">
                    <i
                        class="bi bi-pencil-square"
                        :class="iconClass('message')"
                        style="top: 1rem"
                        aria-hidden="true"
                    />
                    <textarea
                        id="contact-message"
                        v-model="values.message"
                        name="message"
                        rows="6"
                        :placeholder="placeholders.message"
                        :class="inputClass('message', 'resize-y')"
                        @input="clearError('message')"
                    />
                </div>
                <p v-if="errors.message" class="mt-1.5 text-[12px] text-danger">
                    {{ errors.message }}
                </p>
            </div>

            <div class="flex flex-col items-start gap-4 sm:col-span-2 sm:flex-row sm:items-center sm:justify-between">
                <p class="mb-0 flex items-center gap-2 font-nav text-[12px] text-white/35">
                    <i class="bi bi-shield-lock text-accent/70" />
                    Delivered securely to my inbox
                </p>
                <button
                    type="submit"
                    :disabled="status === 'loading'"
                    class="shine group/btn inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-linear-to-r from-accent to-sky-400 px-6 py-3.5 font-nav text-[13.5px] font-semibold text-white no-underline shadow-[0_14px_34px_-12px_rgba(20,157,221,0.9)] transition-all duration-300 hover:-translate-y-0.5 hover:text-white hover:brightness-110 active:scale-95 disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto"
                >
                    <template v-if="status === 'loading'">
                        <i class="bi bi-arrow-repeat animate-spin" />
                        {{ labels.sending_label }}
                    </template>
                    <template v-else>
                        <i class="bi bi-send" />
                        {{ labels.submit_label }}
                        <i class="bi bi-arrow-right text-[12px] transition-transform duration-300 group-hover/btn:translate-x-1" />
                    </template>
                </button>
            </div>
        </div>
    </form>
</template>
