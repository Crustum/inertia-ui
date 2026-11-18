<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import FormTokenInputs from '@/components/FormTokenInputs.vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { useField } from '@/composables/useField';
import { login } from '@/routes';
import { request } from '@/routes/password';
import { register } from '@/routes';

const username = useField('username');
const password = useField('password');

defineOptions({
    layout: {
        title: 'Log in to your account',
        description: 'Enter your username and password below to log in',
    },
});
</script>

<template>
    <Head title="Log in" />

    <Form
        v-bind="login.form.post()"
        :reset-on-success="['password']"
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
                    name="username"
                    :required="username.required"
                    v-focus
                    :tabindex="1"
                    autocomplete="username"
                    placeholder="username"
                />
                <InputError :message="username.error" />
            </div>

            <div class="grid gap-2">
                <div class="flex items-center justify-between">
                    <Label :for="password.id">Password</Label>
                    <TextLink
                        :href="request()"
                        class="text-sm"
                        :tabindex="4"
                    >
                        Forgot your password?
                    </TextLink>
                </div>
                <PasswordInput
                    :id="password.id"
                    name="password"
                    :required="password.required"
                    :tabindex="2"
                    autocomplete="current-password"
                    placeholder="Password"
                />
                <InputError :message="password.error" />
            </div>

            <Button
                type="submit"
                class="mt-2 w-full"
                :tabindex="3"
                :disabled="processing"
                data-test="login-button"
            >
                <Spinner v-if="processing" />
                Log in
            </Button>
        </div>

        <div class="text-center text-sm text-muted-foreground">
            Don't have an account?
            <TextLink :href="register()" :tabindex="5">
                Sign up
            </TextLink>
        </div>
    </Form>
</template>
