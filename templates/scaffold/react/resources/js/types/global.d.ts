import type { Auth } from '@/types/auth';
import type { FormToken } from '@/types/form';
import type { NavItem } from '@/types/navigation';

declare module 'react' {
    interface InputHTMLAttributes<T> {
        passwordrules?: string;
    }
}

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            name: string;
            auth: Auth;
            csrfToken: string;
            errors?: Record<string, unknown>;
            required?: Array<string> | Record<string, Array<string>>;
            formToken?: FormToken;
            sidebarOpen: boolean;
            navigation?: Record<string, NavItem[]>;
            [key: string]: unknown;
        };
    }
}
