import * as ScrollAreaPrimitive from '@radix-ui/react-scroll-area';
import * as React from 'react';
import { cn } from '@/lib/utils';
import ScrollBar from './scroll-bar';

/**
 * Scroll area.
 *
 * Viewport with overlay scrollbars: content scrolls natively while the
 * bars float above it. Baked tables use the horizontal orientation.
 */
function ScrollArea({
    className,
    orientation = 'both',
    children,
    ...props
}: React.ComponentProps<typeof ScrollAreaPrimitive.Root> & {
    orientation?: 'horizontal' | 'vertical' | 'both';
}) {
    return (
        <ScrollAreaPrimitive.Root
            data-slot="scroll-area"
            className={cn('relative overflow-hidden', className)}
            {...props}
        >
            <ScrollAreaPrimitive.Viewport
                data-slot="scroll-area-viewport"
                className="size-full rounded-[inherit]"
            >
                {children}
            </ScrollAreaPrimitive.Viewport>
            {(orientation === 'horizontal' || orientation === 'both') && (
                <ScrollBar orientation="horizontal" />
            )}
            {(orientation === 'vertical' || orientation === 'both') && (
                <ScrollBar orientation="vertical" />
            )}
            <ScrollAreaPrimitive.Corner />
        </ScrollAreaPrimitive.Root>
    );
}

export default ScrollArea;
