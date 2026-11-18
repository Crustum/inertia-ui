import type { ReactNode } from 'react';
import { cn } from '@/lib/utils';
import { ScrollArea } from '@/components/ui/scroll-area';

/**
 * Table container.
 *
 * Shared table layout: card-bordered frame with a horizontal scroll area
 * viewport so wide baked tables scroll inside the card instead of pushing
 * the page past the viewport edge.
 */
export default function TableContainer({
    className,
    children,
}: {
    className?: string;
    children: ReactNode;
}) {
    return (
        <ScrollArea
            orientation="horizontal"
            className={cn('rounded-lg border border-border bg-card', className)}
        >
            {children}
        </ScrollArea>
    );
}
