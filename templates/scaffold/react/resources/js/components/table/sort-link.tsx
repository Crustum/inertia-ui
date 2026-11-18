import { Link } from '@inertiajs/react';
import { ArrowDown, ArrowUp } from 'lucide-react';

export default function SortLink({
    label,
    direction,
    href,
}: {
    field: string;
    label: string;
    direction: 'asc' | 'desc' | null;
    href: string;
}) {
    return (
        <Link
            href={href}
            replace={true}
            preserveState={true}
            preserveScroll={true}
            aria-sort={
                direction === null
                    ? undefined
                    : direction === 'asc'
                      ? 'ascending'
                      : 'descending'
            }
        >
            {label}
            {direction !== null ? (
                <span aria-hidden="true">
                    {direction === 'asc' ? (
                        <ArrowUp className="size-4" />
                    ) : (
                        <ArrowDown className="size-4" />
                    )}
                </span>
            ) : null}
        </Link>
    );
}
