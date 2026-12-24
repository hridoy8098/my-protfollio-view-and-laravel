<script setup lang="ts">
import { computed, ref } from 'vue';
import { adminGhostButtonClass, adminInputClass, adminMiniButtonClass, uploadAdminMedia } from '@/lib/admin';

const props = withDefaults(
    defineProps<{
        modelValue: string;
        folder: 'avatars' | 'hero' | 'projects' | 'blog' | 'settings' | 'documents';
        placeholder?: string;
        accept?: string;
        preview?: 'wide' | 'square' | 'banner';
    }>(),
    {
        placeholder: '/storage/... or https://...',
        accept: 'image/jpeg,image/png,image/webp,image/gif',
        preview: 'wide',
    },
);

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

const uploading = ref(false);
const error = ref('');
const fileInput = ref<HTMLInputElement | null>(null);
const isImage = computed(() => props.accept.includes('image'));

function pickFile() {
    fileInput.value?.click();
}

async function onFileChange(event: Event) {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];
    input.value = '';
    if (!file) return;

    error.value = '';
    uploading.value = true;

    try {
        const uploaded = await uploadAdminMedia(file, props.folder);
        emit('update:modelValue', uploaded.url);
    } catch (err) {
        error.value = err instanceof Error ? err.message : 'Upload failed.';
    } finally {
        uploading.value = false;
    }
}

function onInput(event: Event) {
    emit('update:modelValue', (event.target as HTMLInputElement).value);
}

function clear() {
    emit('update:modelValue', '');
}
</script>

<template>
    <div>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <div
                class="relative flex shrink-0 items-center justify-center overflow-hidden rounded-xl border border-white/10 bg-white/[0.03]"
                :class="
                    preview === 'square'
                        ? 'h-20 w-20'
                        : preview === 'banner'
                          ? 'h-20 w-full sm:w-40'
                          : 'h-16 w-28'
                "
            >
                <img
                    v-if="modelValue && isImage"
                    :src="modelValue"
                    alt=""
                    class="h-full w-full object-cover"
                />
                <i v-else-if="modelValue" class="bi bi-file-earmark-text text-xl text-cyan-300" aria-hidden="true" />
                <i v-else class="bi bi-image text-xl text-white/20" aria-hidden="true" />
            </div>

            <div class="min-w-0 flex-1 space-y-2">
                <input
                    :value="modelValue"
                    type="text"
                    :placeholder="placeholder"
                    :class="[adminInputClass, 'text-[12.5px]']"
                    @input="onInput"
                />
                <div class="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        class="inline-flex h-9 cursor-pointer items-center gap-2 rounded-lg border border-cyan-400/30 bg-cyan-400/10 px-3 text-[11px] font-bold uppercase tracking-[0.1em] text-cyan-200 transition hover:bg-cyan-400/20 disabled:opacity-50"
                        :disabled="uploading"
                        @click="pickFile"
                    >
                        <i v-if="uploading" class="bi bi-arrow-repeat animate-spin" aria-hidden="true" />
                        <i v-else class="bi bi-upload" aria-hidden="true" />
                        {{ uploading ? 'Uploading...' : 'Upload file' }}
                    </button>
                    <button
                        v-if="modelValue"
                        type="button"
                        :class="[adminMiniButtonClass, 'h-9 w-auto px-3 text-[11px]']"
                        @click="clear"
                    >
                        <i class="bi bi-x-circle" aria-hidden="true" />
                        Clear
                    </button>
                    <span class="text-[10.5px] text-white/25">or paste a URL / path</span>
                </div>
                <input
                    ref="fileInput"
                    type="file"
                    class="sr-only"
                    :accept="accept"
                    @change="onFileChange"
                />
            </div>
        </div>
        <p v-if="error" class="mb-0 mt-2 text-[11.5px] font-medium text-rose-300" role="alert">
            <i class="bi bi-exclamation-circle mr-1" aria-hidden="true" />{{ error }}
        </p>
    </div>
</template>
