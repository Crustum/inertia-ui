import { createInertiaApp, router } from '@inertiajs/react';
import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import { initializeTheme } from '@/hooks/use-appearance';
import { useFlashToast } from '@/hooks/use-flash-toast';
import { Toaster } from '@/components/ui/sonner';
import { TooltipProvider } from '@/components/ui/tooltip';
import { appName, resolvePageComponent, resolvePageLayout, resolvePageTitle } from '@/lib/inertia-app';

// Send the framework CSRF token (shared as the `csrfToken` prop by the
// core middleware) on every mutating visit. CakePHP validates the
// `X-CSRF-Token` header against its cookie; the token is read fresh from
// the current page on each visit so rotation stays safe.
router.on('before', (event) => {
    const page = document.querySelector('script[data-page="app"]');
    const props = (
        page ? JSON.parse(page.textContent ?? '{}').props : {}
    ) as Record<string, unknown>;
    const token = props['csrfToken'];

    if (typeof token === 'string' && token !== '') {
        event.detail.visit.headers['X-CSRF-Token'] = token;
    }
});

function Shell({ children }: { children: React.ReactNode }) {
    // Single flash listener for the whole app: layouts must NOT subscribe
    // on their own, or toasts duplicate.
    useFlashToast();

    return (
        <TooltipProvider delayDuration={0}>
            {children}
            <Toaster richColors />
        </TooltipProvider>
    );
}

void createInertiaApp({
    title: (title) => resolvePageTitle(title),
    layout: (name) => resolvePageLayout(name),
    resolve: (name) => {
        const pages = import.meta.glob<{ default: React.ComponentType }>(
            ['./pages/**/*.tsx', './Pages/**/*.tsx'],
            { eager: true },
        );

        return resolvePageComponent(pages, name).default;
    },
    strictMode: true,
    withApp(app) {
        return (
            <StrictMode>
                <Shell>{app}</Shell>
            </StrictMode>
        );
    },
    progress: {
        color: '#4B5563',
    },
});

// This will set light / dark mode on page load...
initializeTheme();
