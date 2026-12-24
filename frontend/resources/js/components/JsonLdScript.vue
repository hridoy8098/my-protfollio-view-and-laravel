<script>
import { h } from 'vue';

/**
 * Renders a JSON-LD <script> element without going through Vue template
 * compilation, so Vite's "side effect tag" warning is avoided.
 *
 * The Inertia head manager collects the returned VNode and manages it
 * using the `data-inertia` key, exactly like a template-declared <script>.
 */
export default {
    props: {
        schema: { type: Object, required: true },
    },
    render() {
        return h('script', {
            type: 'application/ld+json',
            'data-inertia': this.schema.key,
        }, this.schema.json);
    },
};
</script>
