import * as React from 'react';
import { cn } from '@/lib/utils';

/**
 * Pagination list.
 *
 * Accessible list wrapper for the computed page items.
 */
function PaginationList({
    className,
    ...props
}: React.ComponentProps<'div'>) {
    return (
        <div
            data-slot="pagination-list"
            className={cn('flex flex-row items-center gap-1', className)}
            {...props}
        />
    );
}

export default PaginationList;
