import { useSyncExternalStore } from 'react';
import type { BreadcrumbItem } from '@/types';

/**
 * Breadcrumbs shared between the page and the layout header.
 *
 * Baked pages own their trail as an editable const and publish it here on
 * render; the header renders whatever is published, so the trail is defined
 * once and always sits on top. Entries match the `Breadcrumbs` props.
 */
let trail: BreadcrumbItem[] = [];
const listeners = new Set<() => void>();

function subscribe(listener: () => void): () => void {
    listeners.add(listener);

    return () => {
        listeners.delete(listener);
    };
}

/**
 * Publish the page trail for the layout header.
 */
export function setBreadcrumbs(items: BreadcrumbItem[]): void {
    trail = items;
    listeners.forEach((listener) => listener());
}

/**
 * Clear the published trail.
 *
 * The trail lives in module state, which persists across requests inside
 * the long-running SSR server. The SSR entry calls this per request so a
 * previous request's trail can never leak into another response.
 */
export function resetBreadcrumbs(): void {
    trail = [];
}

/**
 * Read the published trail.
 */
export function useBreadcrumbs(): BreadcrumbItem[] {
    return useSyncExternalStore(subscribe, () => trail, () => []);
}
