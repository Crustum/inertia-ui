import { Link, usePage } from '@inertiajs/react';
import { BookOpen, FolderGit2 } from 'lucide-react';
import AppLogo from '@/components/app-logo';
import { NavFooter } from '@/components/nav-footer';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { withIcons } from '@/lib/nav-icons';
import { dashboard, welcome } from '@/routes';
import type { NavItem } from '@/types';

const fallbackNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
    },
];

const footerNavItems: NavItem[] = [
    {
        title: 'Repository',
        href: 'https://github.com/Crustum/InertiaUI',
        icon: FolderGit2,
    },
    {
        title: 'Documentation',
        href: 'https://book.cakephp.org/5/en/index.html',
        icon: BookOpen,
    },
];

export function AppSidebar() {
    const page = usePage();
    const shared = (
        page.props as unknown as {
            navigation?: { front?: NavItem[] };
        }
    ).navigation;
    const mainNavItems = withIcons(shared?.front ?? fallbackNavItems);

    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href={welcome()} prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={mainNavItems} />
            </SidebarContent>

            <SidebarFooter>
                <NavFooter items={footerNavItems} className="mt-auto" />
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
