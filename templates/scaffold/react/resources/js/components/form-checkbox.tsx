import * as React from 'react';
import { Checkbox } from '@/components/ui/checkbox';

/**
 * Form-owned checkbox.
 *
 * Wraps the verbatim `ui/checkbox` and always submits a value (like
 * `FormHelper::checkbox`): an unchecked box submits nothing natively, which
 * breaks FormProtection field matching and hides "required" failures. The
 * hidden fallback goes first so the checked value wins on submit.
 */
export default function FormCheckbox({
    uncheckedValue = '',
    ...props
}: React.ComponentProps<typeof Checkbox> & {
    uncheckedValue?: string;
}) {
    return (
        <>
            {props.name ? (
                <input
                    type="hidden"
                    name={props.name}
                    value={uncheckedValue}
                />
            ) : null}
            <Checkbox {...props} />
        </>
    );
}
