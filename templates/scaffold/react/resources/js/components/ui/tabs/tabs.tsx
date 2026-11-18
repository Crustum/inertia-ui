import * as TabsPrimitive from '@radix-ui/react-tabs';
import * as React from 'react';
import { cn } from '@/lib/utils';

/**
 * Tabs root.
 *
 * Uncontrolled tab state container: the default tab is fixed at bake
 * time, switching needs no server round-trip.
 */
function Tabs({
    className,
    orientation = 'horizontal',
    activationMode = 'automatic',
    ...props
}: React.ComponentProps<typeof TabsPrimitive.Root>) {
    return (
        <TabsPrimitive.Root
            data-slot="tabs"
            orientation={orientation}
            activationMode={activationMode}
            className={cn('flex flex-col gap-4', className)}
            {...props}
        />
    );
}

export default Tabs;
