import { useEffect, useState } from 'react';
import type { ReactNode } from 'react';

// Render children only on the client. The server (and the first
// client render during hydration) emits the `placeholder` instead,
// so markup that depends on client-only timing never causes
// hydration mismatches.
export default function ClientOnly({
    children,
    placeholder = null,
}: {
    children: ReactNode;
    placeholder?: ReactNode;
}) {
    const [mounted, setMounted] = useState(false);

    useEffect(() => {
        setMounted(true);
    }, []);

    if (mounted) {
        return <>{children}</>;
    }

    return <>{placeholder}</>;
}
