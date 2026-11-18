<script setup lang="ts">
import { computed } from 'vue';
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import ClientOnly from '@/components/ClientOnly.vue';
import { useBreadcrumbs } from '@/composables/useBreadcrumbs';
import { SidebarTrigger } from '@/components/ui/sidebar';
import type { BreadcrumbItem } from '@/types';

const props = withDefaults(
    defineProps<{
        breadcrumbs?: BreadcrumbItem[];
    }>(),
    {
        breadcrumbs: () => [],
    },
);

const sharedCrumbs = useBreadcrumbs();

const items = computed(() =>
    props.breadcrumbs.length > 0 ? props.breadcrumbs : sharedCrumbs.value,
);
</script>

<template>
    <header
        class="flex h-16 shrink-0 items-center gap-2 border-b border-sidebar-border/70 px-6 transition-[width,height] ease-linear group-has-data-[collapsible=icon]/sidebar-wrapper:h-12 md:px-4"
    >
        <div class="flex items-center gap-2">
            <SidebarTrigger class="-ml-1" />
            <ClientOnly>
                <template v-if="items.length > 0">
                    <Breadcrumbs :breadcrumbs="items" />
                </template>
            </ClientOnly>
        </div>
    </header>
</template>
