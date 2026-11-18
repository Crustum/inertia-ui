import * as React from 'react';
import { cn } from '@/lib/utils';

/**
 * Pagination root.
 *
 * Presentational page state container: the baked table pager owns the
 * page state and drives navigation through Inertia visits.
 */
function Pagination({ className, ...props }: React.ComponentProps<'div'>) {
    return (
        <div
            data-slot="pagination"
            className={cn('mx-auto flex w-full justify-center', className)}
            {...props}
        />
    );
}

export default Pagination;
