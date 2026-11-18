import { ChevronLeft } from 'lucide-react';
import * as React from 'react';
import { cn } from '@/lib/utils';
import { buttonVariants } from '@/components/ui/button';

/**
 * Pagination previous trigger.
 *
 * Moves to the previous page when the root state allows it.
 */
function PaginationPrev({
    className,
    children,
    ...props
}: React.ComponentProps<'button'>) {
    return (
        <button
            type="button"
            data-slot="pagination-prev"
            className={cn(
                buttonVariants({ variant: 'outline', size: 'icon' }),
                className,
            )}
            {...props}
        >
            {children ?? (
                <>
                    <ChevronLeft className="size-4" />
                    <span className="sr-only">Previous</span>
                </>
            )}
        </button>
    );
}

export default PaginationPrev;
