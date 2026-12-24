import '../css/app.css';
import 'bootstrap-icons/font/bootstrap-icons.css';

import { createInertiaApp } from '@inertiajs/vue3';
import { createApp, h, type DefineComponent } from 'vue';

const pages = import.meta.glob('./pages/**/*.vue');

// Cross-page fragment links (e.g. /#portfolio) must land instantly instead of
// animating a long smooth scroll through off-screen, un-revealed sections.
if (window.location.hash) {
    document.documentElement.style.scrollBehavior = 'auto';
}

createInertiaApp({
    title: (title) => title,
    resolve: async (name) => {
        const loader = pages[`./pages/${name}.vue`];
        if (!loader) {
            throw new Error(`Inertia page not found: ${name}`);
        }
        const module = (await loader()) as { default: DefineComponent };
        return module.default;
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
    progress: {
        color: '#149ddd',
    },
});
