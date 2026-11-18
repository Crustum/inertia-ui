<script setup lang="ts">
/**
 * Pagination root.
 *
 * Controlled page state container: total items plus page size drive the
 * item list, page changes emit through update:page for Inertia visits.
 */
import type { HTMLAttributes } from "vue"
import { PaginationRoot } from "reka-ui"
import { cn } from "@/lib/utils"

const props = defineProps<{
  class?: HTMLAttributes["class"]
  total?: number
  itemsPerPage?: number
  page?: number
  defaultPage?: number
  siblingCount?: number
  showEdges?: boolean
  disabled?: boolean
}>()

const emits = defineEmits<{
  "update:page": [value: number]
}>()

function onUpdatePage(value: number): void {
  emits("update:page", value)
}
</script>

<template>
  <PaginationRoot
    data-slot="pagination"
    :total="props.total ?? 0"
    :items-per-page="props.itemsPerPage ?? 1"
    :page="props.page"
    :default-page="props.defaultPage ?? 1"
    :sibling-count="props.siblingCount ?? 1"
    :show-edges="props.showEdges ?? false"
    :disabled="props.disabled"
    :class="cn('mx-auto flex w-full justify-center', props.class)"
    @update:page="onUpdatePage"
  >
    <slot />
  </PaginationRoot>
</template>
