import { Form, Head } from '@inertiajs/react';
import FormTokenInputs from '@/components/form-token-inputs';
import FormCheckbox from '@/components/form-checkbox';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { useField } from '@/hooks/use-field';
import { login, register } from '@/routes';

export default function Register({
    passwordRules = 'Choose a password and confirm it below.',
}: {
    passwordRules?: string;
}) {
    const username = useField('username');
    const email = useField('email');
    const password = useField('password');
    const passwordConfirm = useField('password_confirm');
    const tos = useField('tos');

    return (
        <>
            <Head title="Register" />

            <Form
                {...register.form.post()}
                resetOnSuccess={['password', 'password_confirm']}
                className="flex flex-col gap-6"
            >
                {({ processing }) => (
                    <>
                        <FormTokenInputs />

                        <div className="grid gap-6">
                            <div className="grid gap-2">
                                <Label htmlFor={username.id}>Username</Label>
                                <Input
                                    id={username.id}
                                    type="text"
                                    required={username.required}
                                    autoFocus
                                    tabIndex={1}
                                    autoComplete="username"
                                    name="username"
                                    placeholder="Username"
                                />
                                <InputError message={username.error} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor={email.id}>
                                    Email address
                                </Label>
                                <Input
                                    id={email.id}
                                    type="email"
                                    required={email.required}
                                    tabIndex={2}
                                    autoComplete="email"
                                    name="email"
                                    placeholder="email@example.com"
                                />
                                <InputError message={email.error} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor={password.id}>Password</Label>
                                <PasswordInput
                                    id={password.id}
                                    required={password.required}
                                    tabIndex={3}
                                    autoComplete="new-password"
                                    name="password"
                                    placeholder="Password"
                                    passwordrules={passwordRules}
                                />
                                <InputError message={password.error} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor={passwordConfirm.id}>
                                    Confirm password
                                </Label>
                                <PasswordInput
                                    id={passwordConfirm.id}
                                    required={passwordConfirm.required}
                                    tabIndex={4}
                                    autoComplete="new-password"
                                    name="password_confirm"
                                    placeholder="Confirm password"
                                    passwordrules={passwordRules}
                                />
                                <InputError message={passwordConfirm.error} />
                            </div>

                            <div className="grid gap-2">
                                <Label
                                    htmlFor={tos.id}
                                    className="flex items-center space-x-3"
                                >
                                    <FormCheckbox
                                        id={tos.id}
                                        name="tos"
                                        value="1"
                                        tabIndex={5}
                                    />
                                    <span>I accept the terms of service</span>
                                </Label>
                                <InputError message={tos.error} />
                            </div>

                            <Button
                                type="submit"
                                className="mt-2 w-full"
                                tabIndex={6}
                                disabled={processing}
                                data-test="register-user-button"
                            >
                                {processing && <Spinner />}
                                Create account
                            </Button>
                        </div>

                        <div className="text-center text-sm text-muted-foreground">
                            Already have an account?{' '}
                            <TextLink
                                href={login()}
                                className="underline underline-offset-4"
                                tabIndex={7}
                            >
                                Log in
                            </TextLink>
                        </div>
                    </>
                )}
            </Form>
        </>
    );
}

Register.layout = {
    title: 'Create an account',
    description: 'Enter your details below to create your account',
};
