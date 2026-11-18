import { readonly, ref } from 'vue';
import type { BreadcrumbItem } from '@/types';

/**
 * Breadcrumbs shared between the page and the layout header.
 *
 * Baked pages own their trail as an editable const and publish it here on
 * setup; the header renders whatever is published, so the trail is defined
 * once and always sits on top. Entries match the `Breadcrumbs` props.
 */
const trail = ref<BreadcrumbItem[]>([]);

/**
 * Publish the page trail for the layout header.
 *
 * @param items Breadcrumb entries, last one is the current page
 */
export function setBreadcrumbs(items: BreadcrumbItem[]): void {
    trail.value = items;
}

/**
 * Clear the published trail.
 *
 * The trail lives in module state, which persists across requests inside
 * the long-running SSR server. The SSR entry calls this per request so a
 * previous request's trail can never leak into another response.
 *
 * @returns void
 */
export function resetBreadcrumbs(): void {
    trail.value = [];
}

/**
 * Read the published trail.
 *
 * @returns Readonly published breadcrumb entries
 */
export function useBreadcrumbs() {
    return readonly(trail);
}
