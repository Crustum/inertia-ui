<script setup lang="ts">
/**
 * Pagination previous trigger.
 *
 * Moves to the previous page when the root state allows it.
 */
import type { HTMLAttributes } from "vue"
import { ChevronLeft } from "@lucide/vue"
import { PaginationPrev } from "reka-ui"
import { cn } from "@/lib/utils"
import { buttonVariants } from "@/components/ui/button"

const props = defineProps<{
  class?: HTMLAttributes["class"]
}>()
</script>

<template>
  <PaginationPrev
    data-slot="pagination-prev"
    :class="cn(buttonVariants({ variant: 'outline', size: 'icon-sm' }), props.class)"
  >
    <slot>
      <ChevronLeft class="size-4" />
      <span class="sr-only">Previous</span>
    </slot>
  </PaginationPrev>
</template>
