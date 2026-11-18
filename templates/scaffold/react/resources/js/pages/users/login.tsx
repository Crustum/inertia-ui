import { Form, Head } from '@inertiajs/react';
import FormTokenInputs from '@/components/form-token-inputs';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { useField } from '@/hooks/use-field';
import { login } from '@/routes';
import { request } from '@/routes/password';
import { register } from '@/routes';

export default function Login() {
    const username = useField('username');
    const password = useField('password');

    return (
        <>
            <Head title="Log in" />

            <Form
                {...login.form.post()}
                resetOnSuccess={['password']}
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
                                    name="username"
                                    required={username.required}
                                    autoFocus
                                    tabIndex={1}
                                    autoComplete="username"
                                    placeholder="username"
                                />
                                <InputError message={username.error} />
                            </div>

                            <div className="grid gap-2">
                                <div className="flex items-center justify-between">
                                    <Label htmlFor={password.id}>
                                        Password
                                    </Label>
                                    <TextLink
                                        href={request()}
                                        className="text-sm"
                                        tabIndex={4}
                                    >
                                        Forgot your password?
                                    </TextLink>
                                </div>
                                <PasswordInput
                                    id={password.id}
                                    name="password"
                                    required={password.required}
                                    tabIndex={2}
                                    autoComplete="current-password"
                                    placeholder="Password"
                                />
                                <InputError message={password.error} />
                            </div>

                            <Button
                                type="submit"
                                className="mt-2 w-full"
                                tabIndex={3}
                                disabled={processing}
                                data-test="login-button"
                            >
                                {processing && <Spinner />}
                                Log in
                            </Button>
                        </div>

                        <div className="text-center text-sm text-muted-foreground">
                            Don&apos;t have an account?{' '}
                            <TextLink href={register()} tabIndex={5}>
                                Sign up
                            </TextLink>
                        </div>
                    </>
                )}
            </Form>
        </>
    );
}

Login.layout = {
    title: 'Log in to your account',
    description: 'Enter your username and password below to log in',
};
