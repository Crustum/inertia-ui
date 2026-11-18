import { usePage } from '@inertiajs/react';
import { useState } from 'react';

/**
 * Precognitive validation for baked forms.
 *
 * Posts the form data with the `Precognition` flag so the validating
 * factory checks the request object without invoking the action: 204 means
 * valid, 422 carries `{message, errors}`. Pages call `validateField` on
 * blur (or change for selects) and show the merged message next to the
 * server-rendered one; typing clears the precognitive message.
 */
export function usePrecognition(getUrl: () => string) {
    const { csrfToken } = usePage().props as { csrfToken?: string };
    const [errors, setErrors] = useState<Record<string, string | undefined>>({});

    async function validateField(field: string, event: React.FocusEvent | React.ChangeEvent): Promise<void> {
        const form = (event.target as HTMLElement | null)?.closest('form');
        if (form === null || form === undefined) {
            return;
        }

        const data = Object.fromEntries(new FormData(form).entries());
        const response = await fetch(getUrl(), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                Precognition: 'true',
                'Precognition-Validate-Only': field,
                'X-CSRF-Token': String(csrfToken ?? ''),
            },
            body: JSON.stringify(data),
        });

        if (response.status === 204) {
            setErrors((prev) => ({ ...prev, [field]: undefined }));

            return;
        }

        const body = (await response.json()) as { errors?: Record<string, Array<string>> };
        setErrors((prev) => ({ ...prev, [field]: body.errors?.[field]?.[0] }));
    }

    function clearPrecog(field: string): void {
        setErrors((prev) => ({ ...prev, [field]: undefined }));
    }

    return { precogErrors: errors, validateField, clearPrecog };
}
