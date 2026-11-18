import { usePage } from '@inertiajs/react';
import type { FormToken } from '@/types/form';

export default function FormTokenInputs() {
    const { formToken } = usePage().props as {
        formToken?: FormToken;
    };

    if (!formToken) {
        return null;
    }

    return (
        <>
            <input
                type="hidden"
                name="_Token[fields]"
                value={formToken.fields}
            />
            <input
                type="hidden"
                name="_Token[unlocked]"
                value={formToken.unlocked}
            />
            {formToken.debug ? (
                <input
                    type="hidden"
                    name="_Token[debug]"
                    value={formToken.debug}
                />
            ) : null}
        </>
    );
}
