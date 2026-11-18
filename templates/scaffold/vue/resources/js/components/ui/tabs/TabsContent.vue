<script setup lang="ts">
/**
 * Tabs content.
 *
 * Panel shown while its trigger value is active.
 */
import type { HTMLAttributes } from "vue"
import { TabsContent } from "reka-ui"
import { cn } from "@/lib/utils"

const props = defineProps<{
  value: string
  class?: HTMLAttributes["class"]
}>()
</script>

<template>
  <TabsContent
    data-slot="tabs-content"
    :value="props.value"
    :class="cn('flex-1 outline-none', props.class)"
  >
    <slot />
  </TabsContent>
</template>
