import { usePage } from '@inertiajs/react';

export type FieldState = {
    id: string;
    error: string | undefined;
    required: boolean;
};

/**
 * Field state from the shared validation props.
 *
 * Errors and required flags travel with the page (read off the entities by
 * the view layer, like `FormHelper` reads its context) — each field picks
 * its own slice here instead of the controller flattening anything.
 */
export function useField(name: string, bag?: string): FieldState {
    const { errors = {}, required } = usePage().props as {
        errors?: Record<string, unknown>;
        required?: Array<string> | Record<string, Array<string>>;
    };

    const scope: unknown = bag === undefined ? errors : errors[bag];

    let messages: Array<string> = [];
    if (scope !== null && typeof scope === 'object') {
        const value = (scope as Record<string, unknown>)[name];

        if (typeof value === 'string') {
            messages = [value];
        } else if (Array.isArray(value)) {
            messages = value.filter(
                (item): item is string => typeof item === 'string',
            );
        }
    }

    let isRequired = false;
    if (Array.isArray(required)) {
        isRequired = required.includes(name);
    } else if (required !== null && typeof required === 'object' && bag !== undefined) {
        const names = (required as Record<string, unknown>)[bag];

        isRequired = Array.isArray(names) && names.includes(name);
    }

    return {
        id: name,
        error: messages.join(' ') || undefined,
        required: isRequired,
    };
}
