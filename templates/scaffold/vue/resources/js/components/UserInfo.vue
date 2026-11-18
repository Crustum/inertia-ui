<script setup lang="ts">
import { User as UserIcon } from '@lucide/vue';
import { computed } from 'vue';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import type { User } from '@/types';

type Props = {
    user: User;
    showEmail?: boolean;
};

const props = withDefaults(defineProps<Props>(), {
    showEmail: false,
});

const fields = computed(() => props.user as Record<string, unknown>);

const pick = (...keys: string[]): string => {
    for (const key of keys) {
        const value = fields.value[key];
        if (typeof value === 'string' && value.trim() !== '') {
            return value;
        }
    }

    return '';
};

// CakeDC users carry `username` / `first_name` / `last_name` instead of the
// starter-kit's `name`, so resolve the display name across both shapes.
const displayName = computed(
    () =>
        pick('name') ||
        [pick('first_name'), pick('last_name')]
            .filter(Boolean)
            .join(' ') ||
        pick('username') ||
        pick('email'),
);

// Compute whether we should show the avatar image
const showAvatar = computed(
    () => props.user.avatar && props.user.avatar !== '',
);
</script>

<template>
    <Avatar class="h-8 w-8 overflow-hidden rounded-lg">
        <AvatarImage v-if="showAvatar" :src="user.avatar!" :alt="displayName" />
        <AvatarFallback class="rounded-lg text-black dark:text-white">
            <UserIcon class="size-4" />
        </AvatarFallback>
    </Avatar>

    <div class="grid flex-1 text-left text-sm leading-tight">
        <span class="truncate font-medium">{{ displayName }}</span>
        <span v-if="showEmail" class="truncate text-xs text-muted-foreground">{{
            user.email
        }}</span>
    </div>
</template>
