import { Form, Head } from '@inertiajs/react';
import FormTokenInputs from '@/components/form-token-inputs';
import InputError from '@/components/input-error';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { useField } from '@/hooks/use-field';
import { login } from '@/routes';
import { request } from '@/routes/password';

export default function RequestResetPassword() {
    const reference = useField('reference');

    return (
        <>
            <Head title="Forgot password" />

            <Form {...request.form.post()}>
                {({ processing }) => (
                    <>
                        <FormTokenInputs />

                        <div className="grid gap-2">
                            <Label htmlFor={reference.id}>
                                Email or username
                            </Label>
                            <Input
                                id={reference.id}
                                type="text"
                                name="reference"
                                required={reference.required}
                                autoComplete="off"
                                autoFocus
                                placeholder="email@example.com"
                            />
                            <InputError message={reference.error} />
                        </div>

                        <div className="my-6 flex items-center justify-start">
                            <Button
                                className="w-full"
                                disabled={processing}
                                data-test="email-password-reset-link-button"
                            >
                                {processing && <Spinner />}
                                Email password reset link
                            </Button>
                        </div>
                    </>
                )}
            </Form>

            <div className="space-x-1 text-center text-sm text-muted-foreground">
                <span>Or, return to</span>
                <TextLink href={login()}>log in</TextLink>
            </div>
        </>
    );
}

RequestResetPassword.layout = {
    title: 'Forgot password',
    description:
        'Enter your email or username to receive a password reset link',
};
