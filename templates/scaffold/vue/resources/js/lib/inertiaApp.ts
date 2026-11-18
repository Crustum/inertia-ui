import type { App, Component } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';

export const appName: string = import.meta.env.VITE_APP_NAME || 'CakePHP';

// Pages rendered bare, without any layout. Edit this list freely, e.g.
// remove `Welcome` once the landing page is gone.
export const BARE_PAGES = ['Welcome', 'Error', 'Error404', 'Error500'];

// Guest auth pages render inside AuthLayout (default `simple` variant;
// a page opts into another variant via its layout props, e.g.
// `defineOptions({ layout: { title, description, variant: 'card' } })`).
// `Users/ChangePassword` is listed here as a guest default, but its own
// layout function takes precedence: logged-in users get the sidebar shell,
// guests keep the self-contained card.
export const AUTH_PAGES = [
    'Users/Login',
    'Users/Register',
    'Users/RequestResetPassword',
    'Users/ResendTokenValidation',
    'Users/ChangePassword',
];

/**
 * Browser tab title for a page. Shared by the client (`app.ts`) and SSR
 * (`ssr.ts`) entries so both render the same `<title>`.
 *
 * @param title Page title from `<Head>`
 * @returns Full document title
 */
export function resolvePageTitle(title: string): string {
    return title ? `${title} - ${appName}` : appName;
}

/**
 * Persistent layout for a page name. Returning `null` renders the page
 * without the application shell. Shared by both entries: keep layout
 * decisions here so server and client renders can never disagree.
 *
 * @param name Inertia page component name
 * @returns Layout component, or null for bare pages
 */
export function resolvePageLayout(name: string | undefined): Component | null {
    if (!name) {
        return null;
    }

    if (BARE_PAGES.includes(name)) {
        return null;
    }

    if (AUTH_PAGES.includes(name)) {
        return AuthLayout;
    }

    return AppLayout;
}

/**
 * Register app-wide Vue extensions. Runs in both entries; keep it free of
 * browser globals (`window`, `document`) so SSR can use it.
 *
 * @param app Vue application instance
 * @returns void
 */
export function setupInertiaApp(app: App): void {
    app.directive('focus', {
        mounted: (el: HTMLElement, shouldFocus) => {
            if (shouldFocus.value !== false) {
                el.focus();
            }
        },
    });
}
