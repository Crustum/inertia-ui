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
import UiArticles from '@/actions/UiArticles';
import UiAuthors from '@/actions/UiAuthors';

type Props = {
    items: Array<Record<string, any>>;
    pagination: PaginationMeta;
    sort: string | null;
    direction: 'asc' | 'desc';
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Ui Articles', href: UiArticles.index.url() },
];

function sortHref(field: string, sort: string | null, direction: 'asc' | 'desc'): string {
    if (sort !== field) {
        return UiArticles.index.url({ query: { sort: field, direction: 'asc' } });
    }

    if (direction === 'asc') {
        return UiArticles.index.url({ query: { sort: field, direction: 'desc' } });
    }

    return UiArticles.index.url();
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
            <Head title="Ui Articles" />

            <div className="space-y-6 pt-4">
                <Card>
                    <CardHeader className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <Button asChild>
                            <Link href={ UiArticles.add.url() }>New Ui Article</Link>
                        </Button>
                    </CardHeader>
                    <CardContent className="space-y-6">
                        <TableContainer>
                            <Table>
                                <TableHeader>
                                    <TableRow>
                                        <TableHead><SortLink field="id" label="Id" direction={sortDirection('id', sort, direction)} href={sortHref('id', sort, direction)} /></TableHead>
                                        <TableHead><SortLink field="author_id" label="Author" direction={sortDirection('author_id', sort, direction)} href={sortHref('author_id', sort, direction)} /></TableHead>
                                        <TableHead><SortLink field="title" label="Title" direction={sortDirection('title', sort, direction)} href={sortHref('title', sort, direction)} /></TableHead>
                                        <TableHead><SortLink field="status" label="Status" direction={sortDirection('status', sort, direction)} href={sortHref('status', sort, direction)} /></TableHead>
                                        <TableHead className="text-right">Actions</TableHead>
                                    </TableRow>
                                </TableHeader>
                                <TableBody>
                                    {items.map((item) => (
                                        <TableRow key={item.id}>
                                            <TableCell className="whitespace-nowrap">{formatNumber(item.id)}</TableCell>
                                            <TableCell>{item.ui_author ? <Link href={ UiAuthors.view.url(item.ui_author.id) }>{item.ui_author.name}</Link> : null}</TableCell>
                                            <TableCell className="max-w-64 truncate" title={String(item.title ?? '')}>{item.title}</TableCell>
                                            <TableCell className="max-w-64 truncate" title={String(item.status ?? '')}>{item.status}</TableCell>
                                            <TableCell className="text-right">
                                                <div className="flex flex-wrap justify-end gap-2">
                                                    <Button asChild size="icon" variant="outline">
                                                        <Link href={ UiArticles.view.url(item.id) } aria-label="View"><Eye className="size-4" /><span className="sr-only">View</span></Link>
                                                    </Button>
                                                    <Button asChild size="icon" variant="outline">
                                                        <Link href={ UiArticles.edit.url(item.id) } aria-label="Edit"><Pencil className="size-4" /><span className="sr-only">Edit</span></Link>
                                                    </Button>
                                                    <DeleteButton href={ UiArticles.delete.delete(item.id).url } />
                                                </div>
                                            </TableCell>
                                        </TableRow>
                                    ))}
                                    {items.length === 0 && (
                                        <TableRow>
                                            <TableCell colSpan={ 5 } className="text-muted-foreground text-center">No records found.</TableCell>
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
