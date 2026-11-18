<script setup lang="ts">
/**
 * Table pagination.
 *
 * Shared pager for baked index pages driven by the CakePHP pagination
 * meta. Page state comes from the server, navigation reuses the server
 * URLs so sort and direction query survive page changes.
 */
import { router } from '@inertiajs/vue3';
import type { PaginationMeta } from '@/types/pagination';
import {
    Pagination,
    PaginationEllipsis,
    PaginationList,
    PaginationListItem,
    PaginationNext,
    PaginationPrev,
} from '@/components/ui/pagination';

const props = defineProps<{
    pagination: PaginationMeta;
}>();

/**
 * Strip markup and entities from a CakePHP page link label.
 *
 * @param label Raw link label
 * @returns Plain label text
 */
function plainLabel(label: string): string {
    return label
        .replace(/<[^>]*>/g, '')
        .replace(/&[^;]+;/g, '')
        .trim();
}

/**
 * Resolve the server URL for a page number.
 *
 * @param value Page number
 * @returns Server URL or null when the link list lacks the page
 */
function urlForPage(value: number): string | null {
    for (const link of props.pagination.links) {
        if (plainLabel(link.label) === String(value)) {
            return link.url;
        }
    }

    return null;
}

/**
 * Visit the requested page preserving scroll and history position.
 *
 * @param value Page number
 * @returns void
 */
function goToPage(value: number): void {
    const url = urlForPage(value);
    if (url === null) {
        return;
    }

    router.visit(url, {
        replace: true,
        preserveScroll: true,
        preserveState: true,
    });
}
</script>

<template>
    <nav v-if="pagination.lastPage > 1" aria-label="Pagination">
        <Pagination
            :page="pagination.currentPage"
            :total="pagination.total"
            :items-per-page="pagination.perPage"
            :sibling-count="1"
            show-edges
            @update:page="goToPage"
        >
            <PaginationList v-slot="{ items }">
                <PaginationPrev />
                <template v-for="(item, index) in items" :key="index">
                    <PaginationListItem
                        v-if="item.type === 'page'"
                        :value="item.value"
                    />
                    <PaginationEllipsis v-else :index="index" />
                </template>
                <PaginationNext />
            </PaginationList>
        </Pagination>
    </nav>
</template>
