import * as React from 'react';
import { cn } from '@/lib/utils';
import { buttonVariants } from '@/components/ui/button';

/**
 * Pagination list item.
 *
 * Page button with selected styling driven by the root page state.
 */
function PaginationListItem({
    value,
    selected = false,
    className,
    children,
    ...props
}: Omit<React.ComponentProps<'button'>, 'value'> & {
    value: number;
    selected?: boolean;
}) {
    return (
        <button
            type="button"
            data-slot="pagination-list-item"
            data-selected={selected ? true : undefined}
            aria-current={selected ? 'page' : undefined}
            className={cn(
                buttonVariants({ variant: 'outline', size: 'icon' }),
                'data-[selected]:bg-primary data-[selected]:text-primary-foreground data-[selected]:border-primary',
                className,
            )}
            {...props}
        >
            {children ?? value}
        </button>
    );
}

export default PaginationListItem;
