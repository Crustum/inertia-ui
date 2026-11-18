import { Form, Head, usePage } from '@inertiajs/react';
import type { ReactNode } from 'react';
import FormTokenInputs from '@/components/form-token-inputs';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { useField } from '@/hooks/use-field';
import AppLayout from '@/layouts/app-layout';
import { change } from '@/routes/password';
import type { Auth } from '@/types';

export default function ChangePassword({
    passwordRules = 'Choose a password and confirm it below.',
    validatePassword = true,
}: {
    passwordRules?: string;
    validatePassword?: boolean;
}) {
    const { auth } = usePage().props as { auth: Auth };
    const isAuthed = !!auth?.user;

    const currentPassword = useField('current_password');
    const password = useField('password');
    const passwordConfirm = useField('password_confirm');

    return (
        <>
            <Head title="Change password" />

            <div
                className={
                    isAuthed
                        ? 'flex flex-col items-center px-4 py-10'
                        : 'flex min-h-screen flex-col items-center justify-center bg-background p-6'
                }
            >
                <div className="w-full max-w-sm space-y-6">
                    <div className="space-y-2 text-center">
                        <h1 className="text-xl font-semibold tracking-tight">
                            Change password
                        </h1>
                        <p className="text-sm text-muted-foreground">
                            Please enter your new password below
                        </p>
                    </div>

                    <Form
                        {...change.form.post()}
                        resetOnSuccess={['password', 'password_confirm']}
                        className="flex flex-col gap-6"
                    >
                        {({ processing }) => (
                            <>
                                <FormTokenInputs />

                                {!validatePassword ? (
                                    <input
                                        type="hidden"
                                        name="current_password"
                                        value=""
                                    />
                                ) : null}

                                <div className="grid gap-6">
                                    {validatePassword ? (
                                        <div className="grid gap-2">
                                            <Label
                                                htmlFor={currentPassword.id}
                                            >
                                                Current password
                                            </Label>
                                            <PasswordInput
                                                id={currentPassword.id}
                                                name="current_password"
                                                required={
                                                    currentPassword.required
                                                }
                                                autoFocus
                                                tabIndex={1}
                                                autoComplete="current-password"
                                                placeholder="Current password"
                                            />
                                            <InputError
                                                message={currentPassword.error}
                                            />
                                        </div>
                                    ) : null}

                                    <div className="grid gap-2">
                                        <Label htmlFor={password.id}>
                                            New password
                                        </Label>
                                        <PasswordInput
                                            id={password.id}
                                            name="password"
                                            required={password.required}
                                            tabIndex={2}
                                            autoComplete="new-password"
                                            placeholder="New password"
                                            passwordrules={passwordRules}
                                        />
                                        <InputError
                                            message={password.error}
                                        />
                                    </div>

                                    <div className="grid gap-2">
                                        <Label htmlFor={passwordConfirm.id}>
                                            Confirm password
                                        </Label>
                                        <PasswordInput
                                            id={passwordConfirm.id}
                                            name="password_confirm"
                                            required={
                                                passwordConfirm.required
                                            }
                                            tabIndex={3}
                                            autoComplete="new-password"
                                            placeholder="Confirm password"
                                            passwordrules={passwordRules}
                                        />
                                        <InputError
                                            message={passwordConfirm.error}
                                        />
                                    </div>

                                    <Button
                                        type="submit"
                                        className="mt-2 w-full"
                                        tabIndex={4}
                                        disabled={processing}
                                        data-test="change-password-button"
                                    >
                                        {processing && <Spinner />}
                                        Change password
                                    </Button>
                                </div>
                            </>
                        )}
                    </Form>
                </div>
            </div>
        </>
    );
}

function ChangePasswordLayout({ page }: { page: ReactNode }) {
    const { auth } = usePage().props as { auth: Auth };

    // Guests arriving from an email link see the bare page, logged-in
    // users navigating from the menu get the sidebar shell.
    if (auth?.user) {
        return <AppLayout>{page}</AppLayout>;
    }

    return <>{page}</>;
}

ChangePassword.layout = (page: ReactNode) => (
    <ChangePasswordLayout page={page} />
);
