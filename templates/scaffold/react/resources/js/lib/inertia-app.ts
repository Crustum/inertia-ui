import type { ComponentType } from 'react';
import AppLayout from '@/layouts/app-layout';
import AuthLayout from '@/layouts/auth-layout';

export const appName: string = import.meta.env.VITE_APP_NAME || 'CakePHP';

// Pages rendered bare, without any layout. Edit this list freely, e.g.
// remove `welcome` once the landing page is gone.
export const BARE_PAGES = ['welcome', 'Error', 'Error404', 'Error500'];

// Guest auth pages render inside AuthLayout (default `simple` variant;
// a page opts into another variant via its layout props, e.g.
// `Login.layout = { title, description, variant: 'card' }`).
// `users/change-password` is listed here as a guest default, but its own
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
 * Browser tab title for a page. Shared by the client (`app.tsx`) and SSR
 * (`ssr.tsx`) entries so both renders produce the same `<title>`.
 */
export function resolvePageTitle(title: string): string {
    return title ? `${title} - ${appName}` : appName;
}

/**
 * Persistent layout for a page. Returning `null` renders the page
 * without the application shell. Shared by both entries: keep layout
 * decisions here so server and client renders can never disagree.
 */
export function resolvePageLayout(name: string | undefined): ComponentType<any> | null {
    if (!name) {
        return null;
    }

    const lower = name.toLowerCase();

    if (BARE_PAGES.some((page) => page.toLowerCase() === lower)) {
        return null;
    }

    if (AUTH_PAGES.some((page) => page.toLowerCase() === lower)) {
        return AuthLayout;
    }

    return AppLayout;
}

/**
 * Find a page module by server-sent component name.
 *
 * Exact match first (`Users/Login` hits `pages/Users/Login.tsx` verbatim,
 * so capitalized trees resolve with zero ambiguity), then a normalized
 * fallback: lowercase with all non-alphanumerics stripped. That lets
 * kebab-case React pages (`users/login.tsx`) and dasherized baked output
 * (`pages/ui-articles/index.tsx`) serve the same Cake-convention names
 * (`Users/Login`, `UiArticles/Index`) the shared controllers send — one
 * backend, both frontend conventions.
 *
 * @param pages Eager glob map (`import.meta.glob(..., { eager: true })`)
 * @param name Server-sent component name
 * @returns Matched module exports
 */
export function resolvePageComponent(
    pages: Record<string, { default: ComponentType<unknown> }>,
    name: string,
): { default: ComponentType<unknown> } {
    const direct =
        pages[`./pages/${name}.tsx`] ?? pages[`./Pages/${name}.tsx`];

    if (direct !== undefined) {
        return direct;
    }

    const normalize = (value: string): string =>
        value.toLowerCase().replace(/[^a-z0-9]/g, '');
    const wanted = normalize(name);
    const key = Object.keys(pages).find((candidate) => {
        const stripped = candidate
            .replace(/^\.\/(pages|Pages)\//, '')
            .replace(/\.tsx$/, '');

        return normalize(stripped) === wanted;
    });

    if (key !== undefined) {
        return pages[key];
    }

    throw new Error(`Page not found: "${name}"`);
}
