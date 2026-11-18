import * as React from 'react';
import { cn } from '@/lib/utils';

/**
 * Table header.
 *
 * Groups header rows and draws the bottom divider for the head section.
 */
function TableHeader({ className, ...props }: React.ComponentProps<'thead'>) {
    return (
        <thead
            data-slot="table-header"
            className={cn('[&_tr]:border-b', className)}
            {...props}
        />
    );
}

export default TableHeader;
