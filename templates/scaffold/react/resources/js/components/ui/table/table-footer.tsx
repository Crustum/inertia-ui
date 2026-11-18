import * as React from 'react';
import { cn } from '@/lib/utils';

/**
 * Table footer.
 *
 * Summary row pinned to the bottom of the table.
 */
function TableFooter({ className, ...props }: React.ComponentProps<'tfoot'>) {
    return (
        <tfoot
            data-slot="table-footer"
            className={cn(
                'bg-muted/50 border-t font-medium [&>tr]:last:border-b-0',
                className,
            )}
            {...props}
        />
    );
}

export default TableFooter;
