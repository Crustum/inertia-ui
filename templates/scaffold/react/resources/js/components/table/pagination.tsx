import { router } from '@inertiajs/react';
import type { PaginationMeta } from '@/types/pagination';
import {
    Pagination,
    PaginationEllipsis,
    PaginationList,
    PaginationListItem,
    PaginationNext,
    PaginationPrev,
} from '@/components/ui/pagination';

/**
 * Table pagination.
 *
 * Shared pager for baked index pages driven by the CakePHP pagination
 * meta. Page state comes from the server, navigation reuses the server
 * URLs so sort and direction query survive page changes.
 */
export default function TablePagination({
    pagination,
}: {
    pagination: PaginationMeta;
}) {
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
        for (const link of pagination.links) {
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

    if (pagination.lastPage <= 1) {
        return null;
    }

    return (
        <nav aria-label="Pagination">
            <Pagination>
                <PaginationList>
                    <PaginationPrev
                        disabled={pagination.currentPage <= 1}
                        onClick={() => goToPage(pagination.currentPage - 1)}
                    />
                    {buildItems(pagination.currentPage, pagination.lastPage).map(
                        (item) =>
                            item.type === 'page' ? (
                                <PaginationListItem
                                    key={item.value}
                                    value={item.value}
                                    selected={
                                        item.value === pagination.currentPage
                                    }
                                    onClick={() => goToPage(item.value)}
                                />
                            ) : (
                                <PaginationEllipsis key={item.key} />
                            ),
                    )}
                    <PaginationNext
                        disabled={pagination.currentPage >= pagination.lastPage}
                        onClick={() => goToPage(pagination.currentPage + 1)}
                    />
                </PaginationList>
            </Pagination>
        </nav>
    );
}

type PageItem = { type: 'page'; value: number } | { type: 'ellipsis'; key: number };

/**
 * Build the page/ellipsis item list (sibling count 1, edges shown).
 *
 * @param current Current page number
 * @param last Last page number
 * @returns Ordered page and ellipsis items
 */
function buildItems(current: number, last: number): PageItem[] {
    const pages = new Set<number>([1, last]);
    for (let page = current - 1; page <= current + 1; page++) {
        if (page >= 1 && page <= last) {
            pages.add(page);
        }
    }

    const sorted = [...pages].sort((a, b) => a - b);
    const items: PageItem[] = [];
    let previous = 0;
    for (const page of sorted) {
        if (previous !== 0 && page - previous > 1) {
            items.push({ type: 'ellipsis', key: previous });
        }
        items.push({ type: 'page', value: page });
        previous = page;
    }

    return items;
}
