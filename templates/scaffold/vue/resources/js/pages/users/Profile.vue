<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { AtSign, KeyRound, Mail, Settings, User as UserIcon } from '@lucide/vue';
import { computed } from 'vue';
import Heading from '@/components/Heading.vue';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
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

const props = withDefaults(
    defineProps<{
        user: ProfileUser;
        avatarPlaceholder?: string | null;
        isCurrentUser?: boolean;
    }>(),
    {
        avatarPlaceholder: null,
        isCurrentUser: false,
    },
);

const fullName = computed(
    () =>
        [props.user.first_name, props.user.last_name]
            .filter(Boolean)
            .join(' ') ||
        props.user.username ||
        '',
);

const avatarSrc = computed(
    () => props.user.avatar || props.avatarPlaceholder || '',
);
</script>

<template>
    <Head title="Profile" />

    <div class="mx-auto w-full max-w-2xl space-y-6 p-4 md:p-6">
        <Heading
            title="Profile"
            description="Your account details from the users table."
        />

        <Card>
            <CardHeader>
                <div class="flex items-center gap-4">
                    <Avatar class="size-16 overflow-hidden rounded-full">
                        <AvatarImage
                            v-if="avatarSrc"
                            :src="avatarSrc"
                            :alt="fullName"
                        />
                        <AvatarFallback class="text-lg">
                            <UserIcon class="size-6" />
                        </AvatarFallback>
                    </Avatar>
                    <div class="min-w-0">
                        <h3 class="truncate text-lg font-semibold">
                            {{ fullName }}
                        </h3>
                        <p
                            class="flex items-center gap-1.5 text-sm text-muted-foreground"
                        >
                            <AtSign class="size-3.5 shrink-0" />
                            <span class="truncate">{{ user.username }}</span>
                        </p>
                    </div>
                </div>
            </CardHeader>

            <CardContent class="space-y-4">
                <Separator />
                <dl class="space-y-3 text-sm">
                    <div class="flex items-center gap-3">
                        <AtSign
                            class="size-4 shrink-0 text-muted-foreground"
                        />
                        <dt class="w-20 shrink-0 text-muted-foreground">
                            Username
                        </dt>
                        <dd class="min-w-0 flex-1 truncate font-medium">
                            {{ user.username }}
                        </dd>
                    </div>
                    <div class="flex items-center gap-3">
                        <Mail class="size-4 shrink-0 text-muted-foreground" />
                        <dt class="w-20 shrink-0 text-muted-foreground">
                            Email
                        </dt>
                        <dd class="min-w-0 flex-1 truncate font-medium">
                            {{ user.email }}
                        </dd>
                    </div>
                </dl>

                <template v-if="user.social_accounts?.length">
                    <Separator />
                    <div>
                        <h4 class="mb-3 text-sm font-medium">
                            Social accounts
                        </h4>
                        <ul class="space-y-2">
                            <li
                                v-for="(account, index) in user.social_accounts"
                                :key="index"
                                class="flex items-center gap-3 rounded-lg border px-3 py-2 text-sm"
                            >
                                <Avatar
                                    class="size-8 overflow-hidden rounded-full"
                                >
                                    <AvatarImage
                                        v-if="account.avatar"
                                        :src="account.avatar"
                                        :alt="account.provider"
                                    />
                                    <AvatarFallback>
                                        <UserIcon class="size-4" />
                                    </AvatarFallback>
                                </Avatar>
                                <span class="font-medium">{{
                                    account.provider
                                }}</span>
                                <span
                                    class="min-w-0 flex-1 truncate text-muted-foreground"
                                >
                                    {{ account.username }}
                                </span>
                            </li>
                        </ul>
                    </div>
                </template>
            </CardContent>

            <CardFooter v-if="isCurrentUser" class="gap-2">
                <Button as-child size="sm">
                    <Link :href="change()">
                        <KeyRound />
                        Change password
                    </Link>
                </Button>
                <Button as-child variant="outline" size="sm">
                    <Link :href="settings()">
                        <Settings />
                        Settings
                    </Link>
                </Button>
            </CardFooter>
        </Card>
    </div>
</template>
