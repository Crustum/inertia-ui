<script setup lang="ts">
/**
 * Pagination next trigger.
 *
 * Moves to the next page when the root state allows it.
 */
import type { HTMLAttributes } from "vue"
import { ChevronRight } from "@lucide/vue"
import { PaginationNext } from "reka-ui"
import { cn } from "@/lib/utils"
import { buttonVariants } from "@/components/ui/button"

const props = defineProps<{
  class?: HTMLAttributes["class"]
}>()
</script>

<template>
  <PaginationNext
    data-slot="pagination-next"
    :class="cn(buttonVariants({ variant: 'outline', size: 'icon-sm' }), props.class)"
  >
    <slot>
      <ChevronRight class="size-4" />
      <span class="sr-only">Next</span>
    </slot>
  </PaginationNext>
</template>
