import { Head } from '@inertiajs/react';
import AppearanceTabs from '@/components/appearance-tabs';
import Heading from '@/components/heading';

export default function Profile() {
    return (
        <>
            <Head title="Settings" />

            <div className="max-w-2xl space-y-8 p-4">
                <Heading
                    title="Settings"
                    description="Site appearance and display preferences."
                />

                <section>
                    <h3 className="mb-2 text-sm font-medium">Appearance</h3>
                    <AppearanceTabs />
                </section>
            </div>
        </>
    );
}
