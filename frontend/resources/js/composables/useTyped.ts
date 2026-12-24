import { onBeforeUnmount, onMounted, ref } from 'vue';
import Typed from 'typed.js';

export function useTyped(strings: string[]) {
    const elRef = ref<HTMLElement | null>(null);
    let typed: Typed | null = null;

    onMounted(() => {
        if (!elRef.value) return;
        typed = new Typed(elRef.value, {
            strings,
            typeSpeed: 100,
            backSpeed: 50,
            backDelay: 2000,
            loop: true,
        });
    });

    onBeforeUnmount(() => {
        typed?.destroy();
    });

    return elRef;
}
