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
import UiMeetings from '@/actions/UiMeetings';
import UiAuthors from '@/actions/UiAuthors';

type Props = {
    uiMeeting: Record<string, any>;
};

export default function View({ uiMeeting }: Props) {
    const crumbs: BreadcrumbItem[] = [
        { title: 'Ui Meetings', href: UiMeetings.index.url() },
        { title: String(uiMeeting.title ?? ''), href: UiMeetings.view.url(uiMeeting.id) },
    ];

    setBreadcrumbs(crumbs);

    return (
        <>
            <Head title="Ui Meeting" />

            <div className="space-y-6 pt-4">
                <Card>
                    <CardHeader className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <div className="flex flex-wrap gap-2">
                            <Button asChild>
                                <Link href={ UiMeetings.edit.url(uiMeeting.id) }>Edit Ui Meeting</Link>
                            </Button>
                            <Button asChild variant="outline">
                                <Link href={ UiMeetings.add.url() }>New Ui Meeting</Link>
                            </Button>
                            <DeleteButton href={ UiMeetings.delete.delete(uiMeeting.id).url } />
                        </div>
                    </CardHeader>
                    <CardContent className="space-y-6">
                        <dl className="grid gap-4 sm:grid-cols-[180px_1fr] sm:gap-x-6">
                            <div className="grid gap-1 sm:contents">
                                <dt className="text-sm font-medium text-muted-foreground">Title</dt>
                                <dd className="text-sm">{ uiMeeting.title }</dd>
                            </div>
                            <div className="grid gap-1 sm:contents">
                                <dt className="text-sm font-medium text-muted-foreground">Ui Author</dt>
                                <dd className="text-sm">{ uiMeeting.ui_author ? <Link href={ UiAuthors.view.url(uiMeeting.ui_author.id) }>{ uiMeeting.ui_author.name }</Link> : null }</dd>
                            </div>
                            <div className="grid gap-1 sm:contents">
                                <dt className="text-sm font-medium text-muted-foreground">Id</dt>
                                <dd className="text-sm">{formatNumber(uiMeeting.id)}</dd>
                            </div>
                            <div className="grid gap-1 sm:contents">
                                <dt className="text-sm font-medium text-muted-foreground">Seats</dt>
                                <dd className="text-sm">{formatNumber(uiMeeting.seats)}</dd>
                            </div>
                            <div className="grid gap-1 sm:contents">
                                <dt className="text-sm font-medium text-muted-foreground">Price</dt>
                                <dd className="text-sm">{formatNumber(uiMeeting.price)}</dd>
                            </div>
                            <div className="grid gap-1 sm:contents">
                                <dt className="text-sm font-medium text-muted-foreground">Status</dt>
                                <dd className="text-sm">{ uiMeeting.status }</dd>
                            </div>
                            <div className="grid gap-1 sm:contents">
                                <dt className="text-sm font-medium text-muted-foreground">Day</dt>
                                <dd className="text-sm whitespace-nowrap">{formatDateTime(uiMeeting.day)}</dd>
                            </div>
                            <div className="grid gap-1 sm:contents">
                                <dt className="text-sm font-medium text-muted-foreground">Starts At</dt>
                                <dd className="text-sm whitespace-nowrap">{formatDateTime(uiMeeting.starts_at)}</dd>
                            </div>
                            <div className="grid gap-1 sm:contents">
                                <dt className="text-sm font-medium text-muted-foreground">Finished At</dt>
                                <dd className="text-sm whitespace-nowrap">{formatDateTime(uiMeeting.finished_at)}</dd>
                            </div>
                            <div className="grid gap-1 sm:contents">
                                <dt className="text-sm font-medium text-muted-foreground">Alarm</dt>
                                <dd className="text-sm whitespace-nowrap">{formatDateTime(uiMeeting.alarm)}</dd>
                            </div>
                            <div className="grid gap-1 sm:contents">
                                <dt className="text-sm font-medium text-muted-foreground">Online</dt>
                                <dd className="text-sm"><Badge variant={ uiMeeting.online ? 'default' : 'secondary' }>{ uiMeeting.online ? 'Yes' : 'No' }</Badge></dd>
                            </div>
                        </dl>
                        <div className="space-y-4">
                            <div className="space-y-2">
                                <h3 className="text-sm font-medium text-muted-foreground">Notes</h3>
                                <div className="rounded-lg border border-border bg-muted/30 p-4 text-sm whitespace-pre-wrap">{ uiMeeting.notes }</div>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </>
    );
}
