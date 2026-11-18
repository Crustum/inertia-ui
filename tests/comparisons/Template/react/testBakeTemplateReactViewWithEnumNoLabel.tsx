import { Head, Link } from '@inertiajs/react';
import { Eye, Pencil } from 'lucide-react';
import DeleteButton from '@/components/table/delete-button';
import { setBreadcrumbs } from '@/hooks/use-breadcrumbs';
import TableContainer from '@/components/table/table-container';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader } from '@/components/ui/card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { formatDateTime, formatNumber } from '@/hooks/use-date-time';
import type { BreadcrumbItem } from '@/types';
import UiArticles from '@/actions/UiArticles';
import UiAuthors from '@/actions/UiAuthors';
import UiTags from '@/actions/UiTags';

type Props = {
    uiArticle: Record<string, any>;
};

export default function View({ uiArticle }: Props) {
    const crumbs: BreadcrumbItem[] = [
        { title: 'Ui Articles', href: UiArticles.index.url() },
        { title: String(uiArticle.title ?? ''), href: UiArticles.view.url(uiArticle.id) },
    ];

    setBreadcrumbs(crumbs);

    return (
        <>
            <Head title="Ui Article" />

            <div className="space-y-6 pt-4">
                <Card>
                    <CardHeader className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <div className="flex flex-wrap gap-2">
                            <Button asChild>
                                <Link href={ UiArticles.edit.url(uiArticle.id) }>Edit Ui Article</Link>
                            </Button>
                            <Button asChild variant="outline">
                                <Link href={ UiArticles.add.url() }>New Ui Article</Link>
                            </Button>
                            <DeleteButton href={ UiArticles.delete.delete(uiArticle.id).url } />
                        </div>
                    </CardHeader>
                    <CardContent className="space-y-6">
                        <dl className="grid gap-4 sm:grid-cols-[180px_1fr] sm:gap-x-6">
                            <div className="grid gap-1 sm:contents">
                                <dt className="text-sm font-medium text-muted-foreground">Ui Author</dt>
                                <dd className="text-sm">{ uiArticle.ui_author ? <Link href={ UiAuthors.view.url(uiArticle.ui_author.id) }>{ uiArticle.ui_author.name }</Link> : null }</dd>
                            </div>
                            <div className="grid gap-1 sm:contents">
                                <dt className="text-sm font-medium text-muted-foreground">Title</dt>
                                <dd className="text-sm">{ uiArticle.title }</dd>
                            </div>
                            <div className="grid gap-1 sm:contents">
                                <dt className="text-sm font-medium text-muted-foreground">Id</dt>
                                <dd className="text-sm">{formatNumber(uiArticle.id)}</dd>
                            </div>
                            <div className="grid gap-1 sm:contents">
                                <dt className="text-sm font-medium text-muted-foreground">Status</dt>
                                <dd className="text-sm">{ uiArticle.status }</dd>
                            </div>
                        </dl>
                        <div className="space-y-4">
                            <div className="space-y-2">
                                <h3 className="text-sm font-medium text-muted-foreground">Body</h3>
                                <div className="rounded-lg border border-border bg-muted/30 p-4 text-sm whitespace-pre-wrap">{ uiArticle.body }</div>
                            </div>
                        </div>
                        <Tabs defaultValue="UiTags">
                            <TabsList>
                                <TabsTrigger value="UiTags">Ui Tags</TabsTrigger>
                            </TabsList>
                            <TabsContent value="UiTags">
                                { uiArticle.ui_tags && uiArticle.ui_tags.length ? (
                                <TableContainer>
                                    <Table>
                                        <TableHeader>
                                            <TableRow>
                                                <TableHead>Id</TableHead>
                                                <TableHead>Label</TableHead>
                                                <TableHead>Created</TableHead>
                                                <TableHead className="text-right">Actions</TableHead>
                                            </TableRow>
                                        </TableHeader>
                                        <TableBody>
                                            { uiArticle.ui_tags.map((related: Record<string, any>) => (
                                            <TableRow key={related.id}>
                                                <TableCell className="whitespace-nowrap">{formatNumber(related.id)}</TableCell>
                                                <TableCell className="max-w-64 truncate">{related.label}</TableCell>
                                                <TableCell className="whitespace-nowrap">{formatDateTime(related.created)}</TableCell>
                                                <TableCell className="text-right">
                                                    <div className="flex flex-wrap justify-end gap-2">
                                                        <Button asChild size="icon" variant="outline">
                                                            <Link href={ UiTags.view.url(related.id) } aria-label="View"><Eye className="size-4" /><span className="sr-only">View</span></Link>
                                                        </Button>
                                                        <Button asChild size="icon" variant="outline">
                                                            <Link href={ UiTags.edit.url(related.id) } aria-label="Edit"><Pencil className="size-4" /><span className="sr-only">Edit</span></Link>
                                                        </Button>
                                                        <DeleteButton href={ UiTags.delete.delete(related.id).url } />
                                                    </div>
                                                </TableCell>
                                            </TableRow>
                                            )) }
                                        </TableBody>
                                    </Table>
                                </TableContainer>
                                ) : (
                                <p className="text-muted-foreground text-sm">No related ui tags yet.</p>
                                ) }
                            </TabsContent>
                        </Tabs>
                    </CardContent>
                </Card>
            </div>
        </>
    );
}
