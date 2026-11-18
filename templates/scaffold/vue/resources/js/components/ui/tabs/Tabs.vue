<script setup lang="ts">
/**
 * Tabs root.
 *
 * Uncontrolled tab state container: the default tab is fixed at bake
 * time, switching needs no server round-trip.
 */
import type { HTMLAttributes } from "vue"
import { TabsRoot } from "reka-ui"
import { cn } from "@/lib/utils"

const props = defineProps<{
  class?: HTMLAttributes["class"]
  defaultValue?: string
  orientation?: "horizontal" | "vertical"
  activationMode?: "automatic" | "manual"
}>()
</script>

<template>
  <TabsRoot
    data-slot="tabs"
    :default-value="props.defaultValue"
    :orientation="props.orientation ?? 'horizontal'"
    :activation-mode="props.activationMode ?? 'automatic'"
    :class="cn('flex flex-col gap-4', props.class)"
  >
    <slot />
  </TabsRoot>
</template>
