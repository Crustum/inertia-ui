import {
    LayoutGrid,
    MessageSquare,
    Newspaper,
    Settings,
    SlidersHorizontal,
    Tag,
    Users,
} from 'lucide-react';
import type { NavItem } from '@/types/navigation';

const icons: Record<string, unknown> = {
    'layout-grid': LayoutGrid,
    newspaper: Newspaper,
    tag: Tag,
    'message-square': MessageSquare,
    settings: Settings,
    'sliders-horizontal': SlidersHorizontal,
    users: Users,
};

function resolveIcon(name: unknown): unknown {
    return typeof name === 'string' && name in icons ? icons[name] : LayoutGrid;
}

export function withIcons(items: NavItem[]): NavItem[] {
    return items.map((item) => ({
        ...item,
        icon: resolveIcon(item.icon),
        children: item.children ? withIcons(item.children) : undefined,
    }));
}
