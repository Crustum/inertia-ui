import { Head, Link } from '@inertiajs/react';

export default function Error500({
    status = 500,
    message = 'An Internal Error Has Occurred.',
    url = '/',
}: {
    status?: number;
    message?: string;
    url?: string;
}) {
    return (
        <>
            <Head title={`${status} — Error`} />

            <div className="flex min-h-screen flex-col items-center justify-center bg-background p-6">
                <div className="w-full max-w-md space-y-4 text-center">
                    <h1 className="text-6xl font-semibold tracking-tight">
                        {status}
                    </h1>
                    <p className="text-sm text-muted-foreground">{message}</p>
                    {url ? (
                        <p className="text-xs text-muted-foreground">{url}</p>
                    ) : null}
                    <div>
                        <Link
                            href="/"
                            className="text-sm underline underline-offset-4"
                        >
                            Back to home
                        </Link>
                    </div>
                </div>
            </div>
        </>
    );
}
