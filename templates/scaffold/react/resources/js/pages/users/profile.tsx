import { Head, Link } from '@inertiajs/react';
import {
    AtSign,
    KeyRound,
    Mail,
    Settings,
    User as UserIcon,
} from 'lucide-react';
import Heading from '@/components/heading';
import {
    Avatar,
    AvatarFallback,
    AvatarImage,
} from '@/components/ui/avatar';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardFooter,
    CardHeader,
} from '@/components/ui/card';
import { Separator } from '@/components/ui/separator';
import { settings } from '@/routes';
import { change } from '@/routes/password';

type SocialAccount = {
    avatar?: string;
    provider?: string;
    username?: string;
    link?: string;
};

type ProfileUser = {
    first_name?: string;
    last_name?: string;
    username?: string;
    email?: string;
    avatar?: string | null;
    social_accounts?: SocialAccount[];
};

export default function Profile({
    user,
    avatarPlaceholder = null,
    isCurrentUser = false,
}: {
    user: ProfileUser;
    avatarPlaceholder?: string | null;
    isCurrentUser?: boolean;
}) {
    const fullName =
        [user.first_name, user.last_name].filter(Boolean).join(' ') ||
        user.username ||
        '';

    const avatarSrc = user.avatar || avatarPlaceholder || '';

    return (
        <>
            <Head title="Profile" />

            <div className="mx-auto w-full max-w-2xl space-y-6 p-4 md:p-6">
                <Heading
                    title="Profile"
                    description="Your account details from the users table."
                />

                <Card>
                    <CardHeader>
                        <div className="flex items-center gap-4">
                            <Avatar className="size-16 overflow-hidden rounded-full">
                                {avatarSrc ? (
                                    <AvatarImage
                                        src={avatarSrc}
                                        alt={fullName}
                                    />
                                ) : null}
                                <AvatarFallback className="text-lg">
                                    <UserIcon className="size-6" />
                                </AvatarFallback>
                            </Avatar>
                            <div className="min-w-0">
                                <h3 className="truncate text-lg font-semibold">
                                    {fullName}
                                </h3>
                                <p className="flex items-center gap-1.5 text-sm text-muted-foreground">
                                    <AtSign className="size-3.5 shrink-0" />
                                    <span className="truncate">
                                        {user.username}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </CardHeader>

                    <CardContent className="space-y-4">
                        <Separator />
                        <dl className="space-y-3 text-sm">
                            <div className="flex items-center gap-3">
                                <AtSign className="size-4 shrink-0 text-muted-foreground" />
                                <dt className="w-20 shrink-0 text-muted-foreground">
                                    Username
                                </dt>
                                <dd className="min-w-0 flex-1 truncate font-medium">
                                    {user.username}
                                </dd>
                            </div>
                            <div className="flex items-center gap-3">
                                <Mail className="size-4 shrink-0 text-muted-foreground" />
                                <dt className="w-20 shrink-0 text-muted-foreground">
                                    Email
                                </dt>
                                <dd className="min-w-0 flex-1 truncate font-medium">
                                    {user.email}
                                </dd>
                            </div>
                        </dl>

                        {!!user.social_accounts?.length && (
                            <>
                                <Separator />
                                <div>
                                    <h4 className="mb-3 text-sm font-medium">
                                        Social accounts
                                    </h4>
                                    <ul className="space-y-2">
                                        {user.social_accounts.map(
                                            (account, index) => (
                                                <li
                                                    key={index}
                                                    className="flex items-center gap-3 rounded-lg border px-3 py-2 text-sm"
                                                >
                                                    <Avatar className="size-8 overflow-hidden rounded-full">
                                                        {account.avatar ? (
                                                            <AvatarImage
                                                                src={
                                                                    account.avatar
                                                                }
                                                                alt={
                                                                    account.provider
                                                                }
                                                            />
                                                        ) : null}
                                                        <AvatarFallback>
                                                            <UserIcon className="size-4" />
                                                        </AvatarFallback>
                                                    </Avatar>
                                                    <span className="font-medium">
                                                        {account.provider}
                                                    </span>
                                                    <span className="min-w-0 flex-1 truncate text-muted-foreground">
                                                        {account.username}
                                                    </span>
                                                </li>
                                            ),
                                        )}
                                    </ul>
                                </div>
                            </>
                        )}
                    </CardContent>

                    {isCurrentUser ? (
                        <CardFooter className="gap-2">
                            <Button asChild size="sm">
                                <Link href={change()}>
                                    <KeyRound />
                                    Change password
                                </Link>
                            </Button>
                            <Button asChild variant="outline" size="sm">
                                <Link href={settings()}>
                                    <Settings />
                                    Settings
                                </Link>
                            </Button>
                        </CardFooter>
                    ) : null}
                </Card>
            </div>
        </>
    );
}
