import { createInertiaApp } from '@inertiajs/vue3';
import createServer from '@inertiajs/vue3/server';
import { renderToString } from '@vue/server-renderer';
import { createSSRApp, h } from 'vue';
import type { DefineComponent } from 'vue';
import { resetBreadcrumbs } from '@/composables/useBreadcrumbs';
import {
    resolvePageLayout,
    resolvePageTitle,
    setupInertiaApp,
} from '@/lib/inertiaApp';

/**
 * Normalized page lookup (same convention as the react `resolvePageComponent`
 * fallback): lowercase with all non-alphanumerics stripped. Lets lowercase
 * page trees (`users/Login.vue`) serve the Cake-convention names
 * (`Users/Login`) the shared controllers send.
 *
 * @param pages Eager glob map (`import.meta.glob(..., { eager: true })`)
 * @param name Server-sent component name
 * @returns Matched component, or undefined
 */
function resolveNormalizedPage(
    pages: Record<string, { default: DefineComponent }>,
    name: string,
): { default: DefineComponent } | undefined {
    const normalize = (value: string): string =>
        value.toLowerCase().replace(/[^a-z0-9]/g, '');
    const wanted = normalize(name);
    const key = Object.keys(pages).find((candidate) => {
        const stripped = candidate
            .replace(/^\.\/(pages|Pages)\//, '')
            .replace(/\.vue$/, '');

        return normalize(stripped) === wanted;
    });

    return key === undefined ? undefined : pages[key];
}

// Optional overrides for parallel instances (tests, staging on one host).
// Production default stays 13714 to match `InertiaCakephp.ssr.url`.
const port = Number(process.env.INERTIA_SSR_PORT ?? 13714);
const host = process.env.INERTIA_SSR_HOST ?? '0.0.0.0';

// Inertia SSR entry. Mirrors `app.ts` through `@/lib/inertiaApp` (same
// title, layout, directives) but stays free of browser globals: no
// `document`, no toaster mount, no theme or flash initialization — those
// are client-only and run in `app.ts` after hydration.
createServer(
    (page) => {
        // Module state (breadcrumb trail) survives across requests in this
        // long-running process: reset per request so trails never leak.
        resetBreadcrumbs();

        return createInertiaApp({
            page,
            render: renderToString,
            title: (title) => resolvePageTitle(title),
            layout: (name) => resolvePageLayout(name),
            resolve: (name) => {
                const pages = import.meta.glob<{ default: DefineComponent }>(
                    ['./pages/**/*.vue', './Pages/**/*.vue'],
                    { eager: true },
                );
                const match =
                    pages[`./pages/${name}.vue`] ??
                    pages[`./Pages/${name}.vue`] ??
                    resolveNormalizedPage(pages, name);

                if (!match) {
                    throw new Error(`Inertia SSR page not found: "${name}"`);
                }

                return match.default;
            },
            setup({ App, props, plugin }) {
                const app = createSSRApp({ render: () => h(App, props) });

                setupInertiaApp(app);
                app.use(plugin);

                return app;
            },
        });
    },
    { port, host },
);
