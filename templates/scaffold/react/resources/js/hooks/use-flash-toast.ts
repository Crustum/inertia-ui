import { router } from '@inertiajs/react';
import { useEffect } from 'react';
import { toast } from 'sonner';

type ToastItem = {
    type?: string;
    message?: string;
};

type ToastFn = (message: string) => void;

function showToast(item: ToastItem): void {
    if (typeof item.message !== 'string' || item.message === '') {
        return;
    }

    const fn: unknown =
        item.type !== undefined
            ? (toast as unknown as Record<string, unknown>)[item.type]
            : undefined;

    if (typeof fn === 'function') {
        (fn as ToastFn).call(toast, item.message);
    } else {
        toast.message(item.message);
    }
}

export function useFlashToast(): void {
    useEffect(() => {
        return router.on('flash', (event) => {
            const flash = (event as CustomEvent).detail?.flash;
            const items =
                Array.isArray(flash?.toasts) && flash.toasts.length > 0
                    ? (flash.toasts as ToastItem[])
                    : flash?.toast !== undefined
                      ? [flash.toast as ToastItem]
                      : [];

            for (const item of items) {
                showToast(item);
            }
        });
    }, []);
}
