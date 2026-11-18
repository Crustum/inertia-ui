<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

const props = withDefaults(
    defineProps<{
        status?: number;
        message?: string;
        url?: string;
    }>(),
    {
        status: 500,
        message: 'An Internal Error Has Occurred.',
        url: '/',
    },
);
</script>

<template>
    <Head :title="`${props.status} — Error`" />

    <div
        class="flex min-h-screen flex-col items-center justify-center bg-background p-6"
    >
        <div class="w-full max-w-md space-y-4 text-center">
            <h1 class="text-6xl font-semibold tracking-tight">{{ props.status }}</h1>
            <p class="text-sm text-muted-foreground">{{ props.message }}</p>
            <p v-if="props.url" class="text-xs text-muted-foreground">{{ props.url }}</p>
            <div>
                <Link href="/" class="text-sm underline underline-offset-4">Back to home</Link>
            </div>
        </div>
    </div>
</template>
