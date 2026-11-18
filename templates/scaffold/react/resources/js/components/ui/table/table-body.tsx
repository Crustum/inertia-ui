import * as React from 'react';
import { cn } from '@/lib/utils';

/**
 * Table body.
 *
 * Holds data rows and removes the trailing divider on the last row.
 */
function TableBody({ className, ...props }: React.ComponentProps<'tbody'>) {
    return (
        <tbody
            data-slot="table-body"
            className={cn('[&_tr:last-child]:border-0', className)}
            {...props}
        />
    );
}

export default TableBody;
