import * as React from 'react';
import { cn } from '@/lib/utils';

/**
 * Table head cell.
 *
 * Column label aligned with the muted theme tone.
 */
function TableHead({ className, ...props }: React.ComponentProps<'th'>) {
    return (
        <th
            data-slot="table-head"
            className={cn(
                'text-muted-foreground h-10 px-2 text-left align-middle font-medium whitespace-nowrap [&:has([role=checkbox])]:pr-0 [&>[role=checkbox]]:translate-y-[2px]',
                className,
            )}
            {...props}
        />
    );
}

export default TableHead;
