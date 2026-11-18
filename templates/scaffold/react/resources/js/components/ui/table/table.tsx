import * as React from 'react';
import { cn } from '@/lib/utils';

/**
 * Table root.
 *
 * Presentational wrapper over the native table element aligned with the
 * theme tokens. No behavior, no selection state: baked pages own data.
 */
function Table({ className, ...props }: React.ComponentProps<'table'>) {
    return (
        <table
            data-slot="table"
            className={cn('w-full caption-bottom text-sm', className)}
            {...props}
        />
    );
}

export default Table;
