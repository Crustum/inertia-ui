<script setup lang="ts">
import { computed } from 'vue';
import AuthCardLayout from '@/layouts/auth/AuthCardLayout.vue';
import AuthSimpleLayout from '@/layouts/auth/AuthSimpleLayout.vue';
import AuthSplitLayout from '@/layouts/auth/AuthSplitLayout.vue';

export type AuthLayoutVariant = 'simple' | 'card' | 'split';

const { title = '', description = '', variant = 'simple' } = defineProps<{
    title?: string;
    description?: string;
    variant?: AuthLayoutVariant;
}>();

const layout = computed(() =>
    variant === 'card'
        ? AuthCardLayout
        : variant === 'split'
          ? AuthSplitLayout
          : AuthSimpleLayout,
);
</script>

<template>
    <component :is="layout" :title="title" :description="description">
        <slot />
    </component>
</template>
