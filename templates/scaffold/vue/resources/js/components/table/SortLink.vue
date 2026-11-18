<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

defineProps<{
    field: string;
    label: string;
    direction: 'asc' | 'desc' | null;
    href: string;
}>();
</script>

<template>
    <Link
        :href="href"
        :replace="true"
        :preserve-state="true"
        :preserve-scroll="true"
        :aria-sort="direction === null ? undefined : direction === 'asc' ? 'ascending' : 'descending'"
    >
        {{ label }}
        <span v-if="direction !== null" aria-hidden="true">{{ direction === 'asc' ? ' ↑' : ' ↓' }}</span>
    </Link>
</template>
