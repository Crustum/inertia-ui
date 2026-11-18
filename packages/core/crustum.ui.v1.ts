/**
 * crustum.ui.v1 contract shared with the PHP backend (`Form::toArray()`).
 *
 * First file of `packages/core`: TypeScript view of the schema the backend
 * serializes. Renderers (vue now, react/svelte later) implement against it.
 */

export type CrustumUiContract = 'crustum.ui.v1';

export interface ConditionJson {
    field: string;
    operator:
        | '='
        | '!='
        | '>'
        | '>='
        | '<'
        | '<='
        | 'in'
        | 'not_in'
        | 'contains'
        | 'empty'
        | 'not_empty'
        | 'truthy'
        | 'falsy';
    value: unknown;
    negate: boolean;
}

export interface SchemaComponentJson {
    component: string;
    name: string;
    label: string | null;
    visible: ConditionJson[] | null;
    children: SchemaComponentJson[];
}

export interface FieldJson extends SchemaComponentJson {
    default: unknown;
    placeholder: string | null;
    helperText: string | null;
    hint: string | null;
    hintIcon: string | null;
    hiddenLabel: boolean;
    required: boolean | null;
    disabled: boolean;
    computed: boolean;
    dehydrated: boolean;
    rules: string[];
}

export interface ValidationJson {
    mode: 'centralized' | 'merge';
    operation: string;
    live: { transport: 'precognition'; mode: 'change' | 'blur'; debounce: number | null } | null;
}

export interface FormJson {
    contract: CrustumUiContract;
    type: 'form';
    name: string;
    action: string | null;
    method: 'post' | 'put' | 'patch' | 'delete';
    columns: number | Record<string, number> | null;
    submitLabel: string;
    validation: ValidationJson | null;
    data: Record<string, unknown>;
    hasFiles: boolean;
    schema: SchemaComponentJson[];
}
