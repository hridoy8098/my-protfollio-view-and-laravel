<script setup lang="ts">
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Autoplay, Pagination } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/pagination';

defineProps<{
    images: string[];
}>();
</script>

<template>
    <div
        class="relative w-full min-w-0 overflow-hidden rounded-2xl border border-white/10 bg-[#060f1c] shadow-[0_28px_70px_-28px_rgba(0,0,0,0.9)]"
    >
        <Swiper
            :modules="[Autoplay, Pagination]"
            loop
            :speed="600"
            :autoplay="{ delay: 5000, disableOnInteraction: false }"
            :slides-per-view="1"
            :pagination="{ clickable: true }"
            class="gallery-swiper overflow-hidden"
        >
            <SwiperSlide v-for="src in images" :key="src">
                <div class="relative">
                    <img
                        :src="src"
                        alt="Portfolio project screenshot"
                        width="1200"
                        height="800"
                        class="aspect-[3/2] w-full object-cover"
                    />
                    <div
                        class="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-linear-to-t from-[#040b14]/85 via-[#040b14]/25 to-transparent"
                        aria-hidden="true"
                    />
                </div>
            </SwiperSlide>
        </Swiper>

        <!-- Corner light sweep -->
        <span
            class="pointer-events-none absolute left-4 top-4 z-10 inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-[#07111e]/70 px-3 py-1 font-nav text-[10.5px] font-semibold uppercase tracking-[0.14em] text-white/80 backdrop-blur-md"
        >
            <i class="bi bi-images text-[11px] text-accent" />
            Preview
        </span>
    </div>
</template>

<style scoped>
.gallery-swiper :deep(.swiper-pagination) {
    bottom: 10px;
}

.gallery-swiper :deep(.swiper-pagination-bullet) {
    width: 7px;
    height: 7px;
    background: #ffffff;
    opacity: 0.45;
    transition:
        width 0.3s ease,
        background-color 0.3s ease,
        opacity 0.3s ease;
}

.gallery-swiper :deep(.swiper-pagination-bullet-active) {
    width: 24px;
    border-radius: 999px;
    background: var(--color-accent);
    opacity: 1;
    box-shadow: 0 0 14px rgba(20, 157, 221, 0.9);
}
</style>
