import { onBeforeUnmount, onMounted, ref } from 'vue';

export function useInView<T extends HTMLElement>(threshold = 0.15) {
    const target = ref<T | null>(null);
    const inView = ref(false);
    let observer: IntersectionObserver | null = null;

    onMounted(() => {
        if (!target.value) return;
        observer = new IntersectionObserver(
            ([entry]) => {
                if (entry.isIntersecting) {
                    inView.value = true;
                    observer?.disconnect();
                }
            },
            { threshold }
        );
        observer.observe(target.value);
    });

    onBeforeUnmount(() => observer?.disconnect());

    return { target, inView };
}
