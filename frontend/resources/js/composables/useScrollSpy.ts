import { onBeforeUnmount, onMounted, ref } from 'vue';

export function useScrollSpy(sectionIds: string[]) {
    const activeId = ref<string>(sectionIds[0] ?? '');

    const onScroll = () => {
        const position = window.scrollY + 200;
        let current = sectionIds[0] ?? '';
        for (const id of sectionIds) {
            const el = document.getElementById(id);
            if (!el) continue;
            if (position >= el.offsetTop) {
                current = id;
            }
        }
        activeId.value = current;
    };

    onMounted(() => {
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    });

    onBeforeUnmount(() => window.removeEventListener('scroll', onScroll));

    return activeId;
}
