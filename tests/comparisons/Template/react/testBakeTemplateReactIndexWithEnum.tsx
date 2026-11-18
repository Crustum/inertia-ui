import { Head, Link } from '@inertiajs/react';
import { Eye, Pencil } from 'lucide-react';
import DeleteButton from '@/components/table/delete-button';
import Pagination from '@/components/table/pagination';
import SortLink from '@/components/table/sort-link';
import TableContainer from '@/components/table/table-container';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader } from '@/components/ui/card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { formatDateTime, formatNumber } from '@/hooks/use-date-time';
import { setBreadcrumbs } from '@/hooks/use-breadcrumbs';
import type { BreadcrumbItem } from '@/types';
import type { PaginationMeta } from '@/types/pagination';
import UiMeetings from '@/actions/UiMeetings';
import UiAuthors from '@/actions/UiAuthors';

type Props = {
    items: Array<Record<string, any>>;
    pagination: PaginationMeta;
    sort: string | null;
    direction: 'asc' | 'desc';
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Ui Meetings', href: UiMeetings.index.url() },
];

function sortHref(field: string, sort: string | null, direction: 'asc' | 'desc'): string {
    if (sort !== field) {
        return UiMeetings.index.url({ query: { sort: field, direction: 'asc' } });
    }

    if (direction === 'asc') {
        return UiMeetings.index.url({ query: { sort: field, direction: 'desc' } });
    }

    return UiMeetings.index.url();
}

function sortDirection(field: string, sort: string | null, direction: 'asc' | 'desc'): 'asc' | 'desc' | null {
    if (sort !== field) {
        return null;
    }

    return direction;
}

export default function Index({ items, pagination, sort, direction }: Props) {
    setBreadcrumbs(breadcrumbs);

    return (
        <>
            <Head title="Ui Meetings" />

            <div className="space-y-6 pt-4">
                <Card>
                    <CardHeader className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <Button asChild>
                            <Link href={ UiMeetings.add.url() }>New Ui Meeting</Link>
                        </Button>
                    </CardHeader>
                    <CardContent className="space-y-6">
                        <TableContainer>
                            <Table>
                                <TableHeader>
                                    <TableRow>
                                        <TableHead><SortLink field="id" label="Id" direction={sortDirection('id', sort, direction)} href={sortHref('id', sort, direction)} /></TableHead>
                                        <TableHead><SortLink field="title" label="Title" direction={sortDirection('title', sort, direction)} href={sortHref('title', sort, direction)} /></TableHead>
                                        <TableHead><SortLink field="seats" label="Seats" direction={sortDirection('seats', sort, direction)} href={sortHref('seats', sort, direction)} /></TableHead>
                                        <TableHead><SortLink field="price" label="Price" direction={sortDirection('price', sort, direction)} href={sortHref('price', sort, direction)} /></TableHead>
                                        <TableHead><SortLink field="day" label="Day" direction={sortDirection('day', sort, direction)} href={sortHref('day', sort, direction)} /></TableHead>
                                        <TableHead><SortLink field="starts_at" label="Starts At" direction={sortDirection('starts_at', sort, direction)} href={sortHref('starts_at', sort, direction)} /></TableHead>
                                        <TableHead><SortLink field="finished_at" label="Finished At" direction={sortDirection('finished_at', sort, direction)} href={sortHref('finished_at', sort, direction)} /></TableHead>
                                        <TableHead><SortLink field="status" label="Status" direction={sortDirection('status', sort, direction)} href={sortHref('status', sort, direction)} /></TableHead>
                                        <TableHead><SortLink field="alarm" label="Alarm" direction={sortDirection('alarm', sort, direction)} href={sortHref('alarm', sort, direction)} /></TableHead>
                                        <TableHead><SortLink field="online" label="Online" direction={sortDirection('online', sort, direction)} href={sortHref('online', sort, direction)} /></TableHead>
                                        <TableHead><SortLink field="author_id" label="Author" direction={sortDirection('author_id', sort, direction)} href={sortHref('author_id', sort, direction)} /></TableHead>
                                        <TableHead className="text-right">Actions</TableHead>
                                    </TableRow>
                                </TableHeader>
                                <TableBody>
                                    {items.map((item) => (
                                        <TableRow key={item.id}>
                                            <TableCell className="whitespace-nowrap">{formatNumber(item.id)}</TableCell>
                                            <TableCell className="max-w-64 truncate" title={String(item.title ?? '')}>{item.title}</TableCell>
                                            <TableCell className="whitespace-nowrap">{formatNumber(item.seats)}</TableCell>
                                            <TableCell className="whitespace-nowrap">{formatNumber(item.price)}</TableCell>
                                            <TableCell className="whitespace-nowrap">{formatDateTime(item.day)}</TableCell>
                                            <TableCell className="whitespace-nowrap">{formatDateTime(item.starts_at)}</TableCell>
                                            <TableCell className="whitespace-nowrap">{formatDateTime(item.finished_at)}</TableCell>
                                            <TableCell className="max-w-64 truncate" title={String(item.status ?? '')}>{item.status}</TableCell>
                                            <TableCell className="whitespace-nowrap">{formatDateTime(item.alarm)}</TableCell>
                                            <TableCell><Badge variant={item.online ? 'default' : 'secondary'}>{item.online ? 'Yes' : 'No'}</Badge></TableCell>
                                            <TableCell>{item.ui_author ? <Link href={ UiAuthors.view.url(item.ui_author.id) }>{item.ui_author.name}</Link> : null}</TableCell>
                                            <TableCell className="text-right">
                                                <div className="flex flex-wrap justify-end gap-2">
                                                    <Button asChild size="icon" variant="outline">
                                                        <Link href={ UiMeetings.view.url(item.id) } aria-label="View"><Eye className="size-4" /><span className="sr-only">View</span></Link>
                                                    </Button>
                                                    <Button asChild size="icon" variant="outline">
                                                        <Link href={ UiMeetings.edit.url(item.id) } aria-label="Edit"><Pencil className="size-4" /><span className="sr-only">Edit</span></Link>
                                                    </Button>
                                                    <DeleteButton href={ UiMeetings.delete.delete(item.id).url } />
                                                </div>
                                            </TableCell>
                                        </TableRow>
                                    ))}
                                    {items.length === 0 && (
                                        <TableRow>
                                            <TableCell colSpan={ 12 } className="text-muted-foreground text-center">No records found.</TableCell>
                                        </TableRow>
                                    )}
                                </TableBody>
                            </Table>
                        </TableContainer>

                        <Pagination pagination={pagination} />
                    </CardContent>
                </Card>
            </div>
        </>
    );
}
