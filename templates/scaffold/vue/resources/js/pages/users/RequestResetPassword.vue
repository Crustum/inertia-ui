<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import FormTokenInputs from '@/components/FormTokenInputs.vue';
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { useField } from '@/composables/useField';
import { login } from '@/routes';
import { request } from '@/routes/password';

const reference = useField('reference');

defineOptions({
    layout: {
        title: 'Forgot password',
        description: 'Enter your email or username to receive a password reset link',
    },
});
</script>

<template>
    <Head title="Forgot password" />

    <Form v-bind="request.form.post()" v-slot="{ processing }">
        <FormTokenInputs />

        <div class="grid gap-2">
            <Label :for="reference.id">Email or username</Label>
            <Input
                :id="reference.id"
                type="text"
                name="reference"
                :required="reference.required"
                autocomplete="off"
                v-focus
                placeholder="email@example.com"
            />
            <InputError :message="reference.error" />
        </div>

        <div class="my-6 flex items-center justify-start">
            <Button
                class="w-full"
                :disabled="processing"
                data-test="email-password-reset-link-button"
            >
                <Spinner v-if="processing" />
                Email password reset link
            </Button>
        </div>
    </Form>

    <div class="space-x-1 text-center text-sm text-muted-foreground">
        <span>Or, return to</span>
        <TextLink :href="login()">log in</TextLink>
    </div>
</template>
