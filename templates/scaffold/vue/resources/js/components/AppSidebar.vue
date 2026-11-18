<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { BookOpen, FolderGit2 } from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { withIcons } from '@/lib/navIcons';
import { dashboard, welcome } from '@/routes';
import type { NavItem } from '@/types';

const fallbackNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
    },
];

const mainNavItems = computed<NavItem[]>(() => {
    const shared = usePage().props.navigation as { front?: NavItem[] } | undefined;

    return withIcons(shared?.front ?? fallbackNavItems);
});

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
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="welcome()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
