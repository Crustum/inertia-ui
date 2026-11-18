import AppLayoutTemplate from '@/layouts/app/app-sidebar-layout';
import type { BreadcrumbItem } from '@/types';

export default function AppLayout({
    breadcrumbs = [],
    title,
    children,
}: {
    breadcrumbs?: BreadcrumbItem[];
    title?: string;
    children: React.ReactNode;
}) {
    return (
        <AppLayoutTemplate breadcrumbs={breadcrumbs} title={title}>
            {children}
        </AppLayoutTemplate>
    );
}
