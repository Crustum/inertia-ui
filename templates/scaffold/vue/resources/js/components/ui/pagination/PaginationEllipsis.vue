<script setup lang="ts">
/**
 * Pagination ellipsis.
 *
 * Visual placeholder for skipped page ranges.
 */
import type { HTMLAttributes } from "vue"
import { MoreHorizontal } from "@lucide/vue"
import { PaginationEllipsis } from "reka-ui"
import { cn } from "@/lib/utils"

const props = defineProps<{
  index?: number
  class?: HTMLAttributes["class"]
}>()
</script>

<template>
  <PaginationEllipsis
    data-slot="pagination-ellipsis"
    :index="props.index ?? 0"
    :class="cn('flex size-8 items-center justify-center', props.class)"
  >
    <slot>
      <MoreHorizontal class="size-4" />
      <span class="sr-only">More pages</span>
    </slot>
  </PaginationEllipsis>
</template>
