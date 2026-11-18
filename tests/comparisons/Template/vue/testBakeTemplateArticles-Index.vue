<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Eye, Pencil } from '@lucide/vue';
import { setBreadcrumbs } from '@/composables/useBreadcrumbs';
import DeleteButton from '@/components/table/DeleteButton.vue';
import Pagination from '@/components/table/Pagination.vue';
import SortLink from '@/components/table/SortLink.vue';
import TableContainer from '@/components/table/TableContainer.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader } from '@/components/ui/card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { formatDateTime, formatNumber } from '@/composables/useDateTime';
import type { BreadcrumbItem } from '@/types';
import type { PaginationMeta } from '@/types/pagination';
import UiArticles from '@/actions/UiArticles';
import UiAuthors from '@/actions/UiAuthors';

const props = defineProps<{
    items: Array<Record<string, any>>;
    pagination: PaginationMeta;
    sort: string | null;
    direction: 'asc' | 'desc';
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Ui Articles', href: UiArticles.index.url() },
];

setBreadcrumbs(breadcrumbs);

const sortHref = (field: string): string => {
    if (props.sort !== field) {
        return UiArticles.index.url({ query: { sort: field, direction: 'asc' } });
    }

    if (props.direction === 'asc') {
        return UiArticles.index.url({ query: { sort: field, direction: 'desc' } });
    }

    return UiArticles.index.url();
};

const sortDirection = (field: string): 'asc' | 'desc' | null => {
    if (props.sort !== field) {
        return null;
    }

    return props.direction;
};
</script>

<template>
    <Head title="Ui Articles" />

    <div class="space-y-6 pt-4">
        <Card>
            <CardHeader class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                <Button as-child>
                    <Link :href="UiArticles.add.url()">New Ui Article</Link>
                </Button>
            </CardHeader>
            <CardContent class="space-y-6">
                <TableContainer>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead><SortLink field="id" label="Id" :direction="sortDirection('id')" :href="sortHref('id')" /></TableHead>
                                <TableHead><SortLink field="author_id" label="Author" :direction="sortDirection('author_id')" :href="sortHref('author_id')" /></TableHead>
                                <TableHead><SortLink field="title" label="Title" :direction="sortDirection('title')" :href="sortHref('title')" /></TableHead>
                                <TableHead><SortLink field="status" label="Status" :direction="sortDirection('status')" :href="sortHref('status')" /></TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="item in items" :key="item.id">
                                <TableCell class="whitespace-nowrap">{{ formatNumber(item.id) }}</TableCell>
                                <TableCell><Link v-if="item.ui_author" :href="UiAuthors.view.url(item.ui_author.id)">{{ item.ui_author.name }}</Link></TableCell>
                                <TableCell class="max-w-64 truncate" :title="String(item.title ?? '')">{{ item.title }}</TableCell>
                                <TableCell class="max-w-64 truncate" :title="String(item.status ?? '')">{{ item.status }}</TableCell>
                                <TableCell class="text-right">
                                    <div class="flex flex-wrap justify-end gap-2">
                                    <Button as-child size="icon-sm" variant="outline">
                                        <Link :href="UiArticles.view.url(item.id)" aria-label="View"><Eye class="size-4" /><span class="sr-only">View</span></Link>
                                    </Button>
                                    <Button as-child size="icon-sm" variant="outline">
                                        <Link :href="UiArticles.edit.url(item.id)" aria-label="Edit"><Pencil class="size-4" /><span class="sr-only">Edit</span></Link>
                                    </Button>
                                    <DeleteButton :href="UiArticles.delete.delete(item.id).url" />
                                    </div>
                                </TableCell>
                            </TableRow>
                            <TableRow v-if="items.length === 0">
                                <TableCell :colspan="5" class="text-muted-foreground text-center">No records found.</TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </TableContainer>

                <Pagination :pagination="pagination" />
            </CardContent>
        </Card>
    </div>
</template>
