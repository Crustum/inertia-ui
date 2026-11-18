import { createInertiaApp } from '@inertiajs/react';
import createServer from '@inertiajs/react/server';
import { renderToString } from 'react-dom/server';
import { resetBreadcrumbs } from '@/hooks/use-breadcrumbs';
import { resolvePageComponent, resolvePageLayout, resolvePageTitle } from '@/lib/inertia-app';

// Optional overrides for parallel instances (tests, staging on one host).
// Production default stays 13714 to match `InertiaCakephp.ssr.url`.
const port = Number(process.env.INERTIA_SSR_PORT ?? 13714);
const host = process.env.INERTIA_SSR_HOST ?? '0.0.0.0';

// Inertia SSR entry. Mirrors `app.tsx` through `@/lib/inertia-app` (same
// title and layout) but stays free of browser globals: no `document`, no
// toaster mount, no theme or flash initialization — those are client-only
// and run in `app.tsx` after hydration.
createServer(
    (page) =>
        // Module state (breadcrumb trail) survives across requests in this
        // long-running process: reset per request so trails never leak.
        (resetBreadcrumbs(),
        createInertiaApp({
            page,
            render: renderToString,
            title: (title) => resolvePageTitle(title),
            layout: (name) => resolvePageLayout(name),
            resolve: (name) => {
                const pages = import.meta.glob<{ default: React.ComponentType }>(
                    ['./pages/**/*.tsx', './Pages/**/*.tsx'],
                    { eager: true },
                );

                return resolvePageComponent(pages, name).default;
            },
            setup: ({ App, props }) => <App {...props} />,
        })),
    { port, host },
);
