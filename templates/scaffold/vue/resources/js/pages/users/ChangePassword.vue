<script setup lang="ts">
import { Form, Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import FormTokenInputs from '@/components/FormTokenInputs.vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { useField } from '@/composables/useField';
import AppLayout from '@/layouts/AppLayout.vue';
import { change } from '@/routes/password';
import type { Auth } from '@/types';

defineOptions({
    // Guests arriving from an email link see the bare page, logged-in
    // users navigating from the menu get the sidebar shell.
    layout: (h, page) =>
        (usePage<{ auth: Auth }>().props.auth?.user
            ? h(AppLayout, () => page)
            : page),
});

withDefaults(
    defineProps<{
        passwordRules?: string;
        validatePassword?: boolean;
    }>(),
    {
        passwordRules: 'Choose a password and confirm it below.',
        validatePassword: true,
    },
);

const page = usePage<{ auth: Auth }>();
const isAuthed = computed(() => !!page.props.auth?.user);

const currentPassword = useField('current_password');
const password = useField('password');
const passwordConfirm = useField('password_confirm');
</script>

<template>
    <Head title="Change password" />

    <div
        :class="
            isAuthed
                ? 'flex flex-col items-center px-4 py-10'
                : 'flex min-h-screen flex-col items-center justify-center bg-background p-6'
        "
    >
        <div class="w-full max-w-sm space-y-6">
            <div class="space-y-2 text-center">
                <h1 class="text-xl font-semibold tracking-tight">
                    Change password
                </h1>
                <p class="text-sm text-muted-foreground">
                    Please enter your new password below
                </p>
            </div>

            <Form
                v-bind="change.form.post()"
                :reset-on-success="['password', 'password_confirm']"
                v-slot="{ processing }"
                class="flex flex-col gap-6"
            >
                <FormTokenInputs />

                <input
                    v-if="!validatePassword"
                    type="hidden"
                    name="current_password"
                    value=""
                />

                <div class="grid gap-6">
                    <div v-if="validatePassword" class="grid gap-2">
                        <Label :for="currentPassword.id">Current password</Label>
                        <PasswordInput
                            :id="currentPassword.id"
                            name="current_password"
                            :required="currentPassword.required"
                            v-focus
                            :tabindex="1"
                            autocomplete="current-password"
                            placeholder="Current password"
                        />
                        <InputError :message="currentPassword.error" />
                    </div>

                    <div class="grid gap-2">
                        <Label :for="password.id">New password</Label>
                        <PasswordInput
                            :id="password.id"
                            name="password"
                            :required="password.required"
                            :tabindex="2"
                            autocomplete="new-password"
                            placeholder="New password"
                            :passwordrules="passwordRules"
                        />
                        <InputError :message="password.error" />
                    </div>

                    <div class="grid gap-2">
                        <Label :for="passwordConfirm.id">Confirm password</Label>
                        <PasswordInput
                            :id="passwordConfirm.id"
                            name="password_confirm"
                            :required="passwordConfirm.required"
                            :tabindex="3"
                            autocomplete="new-password"
                            placeholder="Confirm password"
                            :passwordrules="passwordRules"
                        />
                        <InputError :message="passwordConfirm.error" />
                    </div>

                    <Button
                        type="submit"
                        class="mt-2 w-full"
                        :tabindex="4"
                        :disabled="processing"
                        data-test="change-password-button"
                    >
                        <Spinner v-if="processing" />
                        Change password
                    </Button>
                </div>
            </Form>
        </div>
    </div>
</template>
