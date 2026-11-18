import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { User as UserIcon } from 'lucide-react';
import type { User } from '@/types';

export function UserInfo({
    user,
    showEmail = false,
}: {
    user: User;
    showEmail?: boolean;
}) {
    const fields = user as unknown as Record<string, unknown>;

    const pick = (...keys: string[]): string => {
        for (const key of keys) {
            const value = fields[key];
            if (typeof value === 'string' && value.trim() !== '') {
                return value;
            }
        }

        return '';
    };

    const displayName =
        pick('name') ||
        [pick('first_name'), pick('last_name')]
            .filter(Boolean)
            .join(' ') ||
        pick('username') ||
        pick('email');

    const showAvatar = Boolean(user.avatar);

    return (
        <>
            <Avatar className="h-8 w-8 overflow-hidden rounded-full">
                {showAvatar && (
                    <AvatarImage src={user.avatar} alt={displayName} />
                )}
                <AvatarFallback className="rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                    <UserIcon className="size-4" />
                </AvatarFallback>
            </Avatar>
            <div className="grid flex-1 text-left text-sm leading-tight">
                <span className="truncate font-medium">{displayName}</span>
                {showEmail && (
                    <span className="truncate text-xs text-muted-foreground">
                        {user.email}
                    </span>
                )}
            </div>
        </>
    );
}
