import { createInertiaApp, router } from '@inertiajs/vue3';
import { createApp, h } from 'vue';
import { initializeTheme } from '@/composables/useAppearance';
import { initializeFlashToast } from '@/lib/flashToast';
import {
    resolvePageLayout,
    resolvePageTitle,
    setupInertiaApp,
} from '@/lib/inertiaApp';
import { Toaster } from '@/components/ui/sonner';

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

void createInertiaApp({
    title: (title) => resolvePageTitle(title),
    layout: (name) => resolvePageLayout(name),
    withApp: (app) => setupInertiaApp(app),
    progress: {
        color: '#4B5563',
    },
});

// This will set light / dark mode on page load...
initializeTheme();

// This will listen for flash toast data from the server...
initializeFlashToast();

// Single global toast outlet: one mount for every page and layout
// (layouts must NOT mount their own <Toaster/>, or toasts duplicate).
const outlet = document.createElement('div');
outlet.id = 'toaster-outlet';
document.body.appendChild(outlet);
createApp({ render: () => h(Toaster, { richColors: true }) }).mount(outlet);
