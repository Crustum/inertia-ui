import { computed, reactive } from 'vue';
import { usePage } from '@inertiajs/vue3';

/**
 * Field state from the shared validation props.
 *
 * Errors and required flags travel with the page (read off the entities by
 * the view layer, like `FormHelper` reads its context) — each field picks
 * its own slice here instead of the controller flattening anything.
 *
 * @param name Field name
 * @param bag Named error bag for multi-entity pages (default bag otherwise)
 */
export function useField(name: string, bag?: string) {
    const page = usePage();

    const messages = computed((): Array<string> => {
        const errors = (page.props.errors ?? {}) as Record<string, unknown>;
        const scope: unknown = bag === undefined ? errors : errors[bag];

        if (scope === null || typeof scope !== 'object') {
            return [];
        }

        const value = (scope as Record<string, unknown>)[name];

        if (typeof value === 'string') {
            return [value];
        }

        if (Array.isArray(value)) {
            return value.filter((item): item is string => typeof item === 'string');
        }

        return [];
    });

    const required = computed((): boolean => {
        const requiredProp = page.props.required;

        if (Array.isArray(requiredProp)) {
            return requiredProp.includes(name);
        }

        if (requiredProp !== null && typeof requiredProp === 'object' && bag !== undefined) {
            const names = (requiredProp as Record<string, unknown>)[bag];

            return Array.isArray(names) && names.includes(name);
        }

        return false;
    });

    return reactive({
        id: name,
        error: computed(() => messages.value.join(' ') || undefined),
        required,
    });
}
