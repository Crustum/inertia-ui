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
import UiMeetings from '@/actions/UiMeetings';
import UiAuthors from '@/actions/UiAuthors';

const props = defineProps<{
    items: Array<Record<string, any>>;
    pagination: PaginationMeta;
    sort: string | null;
    direction: 'asc' | 'desc';
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Ui Meetings', href: UiMeetings.index.url() },
];

setBreadcrumbs(breadcrumbs);

const sortHref = (field: string): string => {
    if (props.sort !== field) {
        return UiMeetings.index.url({ query: { sort: field, direction: 'asc' } });
    }

    if (props.direction === 'asc') {
        return UiMeetings.index.url({ query: { sort: field, direction: 'desc' } });
    }

    return UiMeetings.index.url();
};

const sortDirection = (field: string): 'asc' | 'desc' | null => {
    if (props.sort !== field) {
        return null;
    }

    return props.direction;
};
</script>

<template>
    <Head title="Ui Meetings" />

    <div class="space-y-6 pt-4">
        <Card>
            <CardHeader class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                <Button as-child>
                    <Link :href="UiMeetings.add.url()">New Ui Meeting</Link>
                </Button>
            </CardHeader>
            <CardContent class="space-y-6">
                <TableContainer>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead><SortLink field="id" label="Id" :direction="sortDirection('id')" :href="sortHref('id')" /></TableHead>
                                <TableHead><SortLink field="title" label="Title" :direction="sortDirection('title')" :href="sortHref('title')" /></TableHead>
                                <TableHead><SortLink field="seats" label="Seats" :direction="sortDirection('seats')" :href="sortHref('seats')" /></TableHead>
                                <TableHead><SortLink field="price" label="Price" :direction="sortDirection('price')" :href="sortHref('price')" /></TableHead>
                                <TableHead><SortLink field="day" label="Day" :direction="sortDirection('day')" :href="sortHref('day')" /></TableHead>
                                <TableHead><SortLink field="starts_at" label="Starts At" :direction="sortDirection('starts_at')" :href="sortHref('starts_at')" /></TableHead>
                                <TableHead><SortLink field="finished_at" label="Finished At" :direction="sortDirection('finished_at')" :href="sortHref('finished_at')" /></TableHead>
                                <TableHead><SortLink field="status" label="Status" :direction="sortDirection('status')" :href="sortHref('status')" /></TableHead>
                                <TableHead><SortLink field="alarm" label="Alarm" :direction="sortDirection('alarm')" :href="sortHref('alarm')" /></TableHead>
                                <TableHead><SortLink field="online" label="Online" :direction="sortDirection('online')" :href="sortHref('online')" /></TableHead>
                                <TableHead><SortLink field="author_id" label="Author" :direction="sortDirection('author_id')" :href="sortHref('author_id')" /></TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="item in items" :key="item.id">
                                <TableCell class="whitespace-nowrap">{{ formatNumber(item.id) }}</TableCell>
                                <TableCell class="max-w-64 truncate" :title="String(item.title ?? '')">{{ item.title }}</TableCell>
                                <TableCell class="whitespace-nowrap">{{ formatNumber(item.seats) }}</TableCell>
                                <TableCell class="whitespace-nowrap">{{ formatNumber(item.price) }}</TableCell>
                                <TableCell class="whitespace-nowrap">{{ formatDateTime(item.day) }}</TableCell>
                                <TableCell class="whitespace-nowrap">{{ formatDateTime(item.starts_at) }}</TableCell>
                                <TableCell class="whitespace-nowrap">{{ formatDateTime(item.finished_at) }}</TableCell>
                                <TableCell class="max-w-64 truncate" :title="String(item.status ?? '')">{{ item.status }}</TableCell>
                                <TableCell class="whitespace-nowrap">{{ formatDateTime(item.alarm) }}</TableCell>
                                <TableCell><Badge :variant="item.online ? 'default' : 'secondary'">{{ item.online ? 'Yes' : 'No' }}</Badge></TableCell>
                                <TableCell><Link v-if="item.ui_author" :href="UiAuthors.view.url(item.ui_author.id)">{{ item.ui_author.name }}</Link></TableCell>
                                <TableCell class="text-right">
                                    <div class="flex flex-wrap justify-end gap-2">
                                    <Button as-child size="icon-sm" variant="outline">
                                        <Link :href="UiMeetings.view.url(item.id)" aria-label="View"><Eye class="size-4" /><span class="sr-only">View</span></Link>
                                    </Button>
                                    <Button as-child size="icon-sm" variant="outline">
                                        <Link :href="UiMeetings.edit.url(item.id)" aria-label="Edit"><Pencil class="size-4" /><span class="sr-only">Edit</span></Link>
                                    </Button>
                                    <DeleteButton :href="UiMeetings.delete.delete(item.id).url" />
                                    </div>
                                </TableCell>
                            </TableRow>
                            <TableRow v-if="items.length === 0">
                                <TableCell :colspan="12" class="text-muted-foreground text-center">No records found.</TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </TableContainer>

                <Pagination :pagination="pagination" />
            </CardContent>
        </Card>
    </div>
</template>
