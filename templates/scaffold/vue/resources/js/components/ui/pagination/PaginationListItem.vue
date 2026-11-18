<script setup lang="ts">
/**
 * Pagination list item.
 *
 * Page button with selected styling driven by the root page state.
 */
import type { HTMLAttributes } from "vue"
import { PaginationListItem } from "reka-ui"
import { cn } from "@/lib/utils"
import { buttonVariants } from "@/components/ui/button"

const props = defineProps<{
  value: number
  class?: HTMLAttributes["class"]
}>()
</script>

<template>
  <PaginationListItem
    data-slot="pagination-list-item"
    :value="props.value"
    :class="cn(buttonVariants({ variant: 'outline', size: 'icon-sm' }), 'data-[selected]:bg-primary data-[selected]:text-primary-foreground data-[selected]:border-primary', props.class)"
  >
    <slot>{{ props.value }}</slot>
  </PaginationListItem>
</template>
