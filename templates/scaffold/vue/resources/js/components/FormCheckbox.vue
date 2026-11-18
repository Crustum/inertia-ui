<script setup lang="ts">
import type { CheckboxRootEmits, CheckboxRootProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';
import { reactiveOmit } from '@vueuse/core';
import { useForwardPropsEmits } from 'reka-ui';
import { useAttrs } from 'vue';
import { Checkbox } from '@/components/ui/checkbox';

/**
 * Form-owned checkbox.
 *
 * Wraps the verbatim `ui/checkbox` and always submits a value (like
 * `FormHelper::checkbox`): an unchecked box submits nothing natively, which
 * breaks FormProtection field matching and hides "required" failures. The
 * hidden fallback goes first so the checked value wins on submit.
 *
 * Reka tracks state through `defaultValue` (compared against the true
 * value), so the familiar `defaultChecked` flag is mapped onto it here
 * instead of leaking through as a dead attribute.
 */
const props = withDefaults(
    defineProps<
        CheckboxRootProps & {
            class?: HTMLAttributes['class'];
            uncheckedValue?: string;
            defaultChecked?: boolean;
        }
    >(),
    { uncheckedValue: '' },
);

const emits = defineEmits<CheckboxRootEmits>();

const delegatedProps = reactiveOmit(props, 'class', 'uncheckedValue', 'defaultChecked');

const forwarded = useForwardPropsEmits(delegatedProps, emits);

const attrs = useAttrs();
</script>

<template>
    <input
        v-if="forwarded.name"
        type="hidden"
        :name="forwarded.name"
        :value="props.uncheckedValue"
    />
    <Checkbox
        v-bind="{ ...forwarded, ...attrs }"
        :class="props.class"
        :default-value="props.defaultChecked ?? false"
    />
</template>
