import { MoreHorizontal } from 'lucide-react';
import * as React from 'react';
import { cn } from '@/lib/utils';

/**
 * Pagination ellipsis.
 *
 * Visual placeholder for skipped page ranges.
 */
function PaginationEllipsis({
    className,
    children,
    index,
    ...props
}: React.ComponentProps<'span'> & {
    index?: number;
}) {
    void index;
    return (
        <span
            data-slot="pagination-ellipsis"
            aria-hidden="true"
            className={cn('flex size-8 items-center justify-center', className)}
            {...props}
        >
            {children ?? (
                <>
                    <MoreHorizontal className="size-4" />
                    <span className="sr-only">More pages</span>
                </>
            )}
        </span>
    );
}

export default PaginationEllipsis;
