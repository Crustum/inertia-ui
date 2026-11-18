<script setup lang="ts">
/**
 * Scroll area.
 *
 * Viewport with overlay scrollbars: content scrolls natively while the
 * bars float above it. Baked tables use the horizontal orientation.
 */
import type { HTMLAttributes } from "vue"
import { ScrollAreaCorner, ScrollAreaRoot, ScrollAreaViewport } from "reka-ui"
import { cn } from "@/lib/utils"
import ScrollBar from "./ScrollBar.vue"

const props = defineProps<{
  class?: HTMLAttributes["class"]
  orientation?: "horizontal" | "vertical" | "both"
}>()

const orientation = props.orientation ?? "both"
</script>

<template>
  <ScrollAreaRoot
    data-slot="scroll-area"
    :class="cn('relative overflow-hidden', props.class)"
  >
    <ScrollAreaViewport
      data-slot="scroll-area-viewport"
      class="size-full rounded-[inherit]"
    >
      <slot />
    </ScrollAreaViewport>
    <ScrollBar v-if="orientation === 'horizontal' || orientation === 'both'" orientation="horizontal" />
    <ScrollBar v-if="orientation === 'vertical' || orientation === 'both'" orientation="vertical" />
    <ScrollAreaCorner />
  </ScrollAreaRoot>
</template>
