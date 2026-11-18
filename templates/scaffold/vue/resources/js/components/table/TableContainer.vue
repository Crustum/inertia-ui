<script setup lang="ts">
/**
 * Table container.
 *
 * Shared table layout: card-bordered frame with a horizontal scroll area
 * viewport so wide baked tables scroll inside the card instead of pushing
 * the page past the viewport edge.
 */
import type { HTMLAttributes } from "vue"
import { cn } from "@/lib/utils"
import { ScrollArea } from "@/components/ui/scroll-area"

const props = defineProps<{
  class?: HTMLAttributes["class"]
}>()
</script>

<template>
  <ScrollArea
    orientation="horizontal"
    :class="cn('rounded-lg border border-border bg-card', props.class)"
  >
    <slot />
  </ScrollArea>
</template>
