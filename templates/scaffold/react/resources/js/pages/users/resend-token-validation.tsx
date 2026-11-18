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
import { email } from '@/routes/verify';

export default function ResendTokenValidation() {
    const reference = useField('reference');

    return (
        <>
            <Head title="Email verification" />

            <Form {...email.form.post()}>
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
                                data-test="resend-validation-email-button"
                            >
                                {processing && <Spinner />}
                                Resend validation email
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

ResendTokenValidation.layout = {
    title: 'Verify your email',
    description:
        'Enter your email or username and we will send a new validation link',
};
