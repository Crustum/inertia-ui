<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import FormTokenInputs from '@/components/FormTokenInputs.vue';
import FormCheckbox from '@/components/FormCheckbox.vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { useField } from '@/composables/useField';
import { login, register } from '@/routes';

withDefaults(
    defineProps<{
        passwordRules?: string;
    }>(),
    {
        passwordRules: 'Choose a password and confirm it below.',
    },
);

const username = useField('username');
const email = useField('email');
const password = useField('password');
const passwordConfirm = useField('password_confirm');
const tos = useField('tos');

defineOptions({
    layout: {
        title: 'Create an account',
        description: 'Enter your details below to create your account',
    },
});
</script>

<template>
    <Head title="Register" />

    <Form
        v-bind="register.form.post()"
        :reset-on-success="['password', 'password_confirm']"
        v-slot="{ processing }"
        class="flex flex-col gap-6"
    >
        <FormTokenInputs />

        <div class="grid gap-6">
            <div class="grid gap-2">
                <Label :for="username.id">Username</Label>
                <Input
                    :id="username.id"
                    type="text"
                    :required="username.required"
                    v-focus
                    :tabindex="1"
                    autocomplete="username"
                    name="username"
                    placeholder="Username"
                />
                <InputError :message="username.error" />
            </div>

            <div class="grid gap-2">
                <Label :for="email.id">Email address</Label>
                <Input
                    :id="email.id"
                    type="email"
                    :required="email.required"
                    :tabindex="2"
                    autocomplete="email"
                    name="email"
                    placeholder="email@example.com"
                />
                <InputError :message="email.error" />
            </div>

            <div class="grid gap-2">
                <Label :for="password.id">Password</Label>
                <PasswordInput
                    :id="password.id"
                    :required="password.required"
                    :tabindex="3"
                    autocomplete="new-password"
                    name="password"
                    placeholder="Password"
                    :passwordrules="passwordRules"
                />
                <InputError :message="password.error" />
            </div>

            <div class="grid gap-2">
                <Label :for="passwordConfirm.id">Confirm password</Label>
                <PasswordInput
                    :id="passwordConfirm.id"
                    :required="passwordConfirm.required"
                    :tabindex="4"
                    autocomplete="new-password"
                    name="password_confirm"
                    placeholder="Confirm password"
                    :passwordrules="passwordRules"
                />
                <InputError :message="passwordConfirm.error" />
            </div>

            <div class="grid gap-2">
                <Label :for="tos.id" class="flex items-center space-x-3">
                    <FormCheckbox :id="tos.id" name="tos" value="1" :tabindex="5" />
                    <span>I accept the terms of service</span>
                </Label>
                <InputError :message="tos.error" />
            </div>

            <Button
                type="submit"
                class="mt-2 w-full"
                tabindex="6"
                :disabled="processing"
                data-test="register-user-button"
            >
                <Spinner v-if="processing" />
                Create account
            </Button>
        </div>

        <div class="text-center text-sm text-muted-foreground">
            Already have an account?
            <TextLink
                :href="login()"
                class="underline underline-offset-4"
                :tabindex="7"
                >Log in</TextLink
            >
        </div>
    </Form>
</template>
