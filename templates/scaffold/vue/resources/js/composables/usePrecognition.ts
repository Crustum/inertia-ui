import { reactive } from 'vue';
import { usePage } from '@inertiajs/vue3';

/**
 * Precognitive validation for baked forms.
 *
 * Posts the form data with the `Precognition` flag so the validating
 * factory checks the request object without invoking the action: 204 means
 * valid, 422 carries `{message, errors}`. Pages call `validateField` on
 * blur (or change for selects) and show the merged message next to the
 * server-rendered one; typing clears the precognitive message.
 *
 * @param getUrl Resolves the form target URL
 * @returns Field-keyed error bag plus validate and clear helpers
 */
export function usePrecognition(getUrl: () => string) {
    const page = usePage();
    const errors = reactive<Record<string, string | undefined>>({});

    async function validateField(field: string, event: FocusEvent): Promise<void> {
        const form = (event.target as HTMLElement | null)?.closest('form');
        if (form === null || form === undefined) {
            return;
        }

        const data = Object.fromEntries(new FormData(form).entries());
        const csrf = String((page.props.csrfToken ?? '') as string);
        const response = await fetch(getUrl(), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'Precognition': 'true',
                'Precognition-Validate-Only': field,
                'X-CSRF-Token': csrf,
            },
            body: JSON.stringify(data),
        });

        if (response.status === 204) {
            errors[field] = undefined;

            return;
        }

        const body = (await response.json()) as { errors?: Record<string, Array<string>> };
        errors[field] = body.errors?.[field]?.[0];
    }

    function clearPrecog(field: string): void {
        errors[field] = undefined;
    }

    return { precogErrors: errors, validateField, clearPrecog };
}
