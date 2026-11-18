import type { ReactNode } from 'react';
import type { BreadcrumbItem } from '@/types/navigation';

export type Appearance = 'light' | 'dark' | 'system';
export type ResolvedAppearance = 'light' | 'dark';

export type AppVariant = 'header' | 'sidebar';

export type AppLayoutProps = {
    children: ReactNode;
    breadcrumbs?: BreadcrumbItem[];
};

export type AuthLayoutVariant = 'simple' | 'card' | 'split';

export type AuthLayoutProps = {
    children?: ReactNode;
    title?: string;
    description?: string;
    variant?: AuthLayoutVariant;
};

export type FlashToast = {
    type: 'success' | 'info' | 'warning' | 'error';
    message: string;
};
