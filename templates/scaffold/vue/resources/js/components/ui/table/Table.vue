<script setup lang="ts">
/**
 * Table root.
 *
 * Presentational wrapper over the native table element aligned with the
 * theme tokens. No behavior, no selection state: baked pages own data.
 */
import type { HTMLAttributes } from "vue"
import { cn } from "@/lib/utils"

const props = defineProps<{
  class?: HTMLAttributes["class"]
}>()
</script>

<template>
  <table
    data-slot="table"
    :class="cn('w-full caption-bottom text-sm', props.class)"
  >
    <slot />
  </table>
</template>
