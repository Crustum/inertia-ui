<script setup lang="ts">
/**
 * Pagination list.
 *
 * Accessible list wrapper forwarding the computed page items to the slot.
 */
import type { HTMLAttributes } from "vue"
import { PaginationList } from "reka-ui"
import { cn } from "@/lib/utils"

const props = defineProps<{
  class?: HTMLAttributes["class"]
}>()
</script>

<template>
  <PaginationList
    v-slot="slotProps"
    data-slot="pagination-list"
    :class="cn('flex flex-row items-center gap-1', props.class)"
  >
    <slot v-bind="slotProps" />
  </PaginationList>
</template>
