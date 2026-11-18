import { ChevronRight } from 'lucide-react';
import * as React from 'react';
import { cn } from '@/lib/utils';
import { buttonVariants } from '@/components/ui/button';

/**
 * Pagination next trigger.
 *
 * Moves to the next page when the root state allows it.
 */
function PaginationNext({
    className,
    children,
    ...props
}: React.ComponentProps<'button'>) {
    return (
        <button
            type="button"
            data-slot="pagination-next"
            className={cn(
                buttonVariants({ variant: 'outline', size: 'icon' }),
                className,
            )}
            {...props}
        >
            {children ?? (
                <>
                    <ChevronRight className="size-4" />
                    <span className="sr-only">Next</span>
                </>
            )}
        </button>
    );
}

export default PaginationNext;
