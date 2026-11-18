<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Eye, Pencil } from '@lucide/vue';
import DeleteButton from '@/components/table/DeleteButton.vue';
import { setBreadcrumbs } from '@/composables/useBreadcrumbs';
import TableContainer from '@/components/table/TableContainer.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader } from '@/components/ui/card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { formatDateTime, formatNumber } from '@/composables/useDateTime';
import type { BreadcrumbItem } from '@/types';
import UiMeetings from '@/actions/UiMeetings';
import UiAuthors from '@/actions/UiAuthors';

const props = defineProps<{
    uiMeeting: Record<string, any>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Ui Meetings', href: UiMeetings.index.url() },
    { title: String(props.uiMeeting.title ?? ''), href: UiMeetings.view.url(props.uiMeeting.id) },
];

setBreadcrumbs(breadcrumbs);
</script>

<template>
    <Head title="Ui Meeting" />

    <div class="space-y-6 pt-4">
        <Card>
            <CardHeader class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                <div class="flex flex-wrap gap-2">
                    <Button as-child>
                        <Link :href="UiMeetings.edit.url(uiMeeting.id)">Edit Ui Meeting</Link>
                    </Button>
                    <Button as-child variant="outline">
                        <Link :href="UiMeetings.add.url()">New Ui Meeting</Link>
                    </Button>
                    <DeleteButton :href="UiMeetings.delete.delete(uiMeeting.id).url" />
                </div>
            </CardHeader>
            <CardContent class="space-y-6">
                <dl class="grid gap-4 sm:grid-cols-[180px_1fr] sm:gap-x-6">
                    <div class="grid gap-1 sm:contents">
                        <dt class="text-sm font-medium text-muted-foreground">Title</dt>
                        <dd class="text-sm">{{ uiMeeting.title }}</dd>
                    </div>
                    <div class="grid gap-1 sm:contents">
                        <dt class="text-sm font-medium text-muted-foreground">Ui Author</dt>
                        <dd class="text-sm"><Link v-if="uiMeeting.ui_author" :href="UiAuthors.view.url(uiMeeting.ui_author.id)">{{ uiMeeting.ui_author.name }}</Link></dd>
                    </div>
                    <div class="grid gap-1 sm:contents">
                        <dt class="text-sm font-medium text-muted-foreground">Id</dt>
                        <dd class="text-sm">{{ formatNumber(uiMeeting.id) }}</dd>
                    </div>
                    <div class="grid gap-1 sm:contents">
                        <dt class="text-sm font-medium text-muted-foreground">Seats</dt>
                        <dd class="text-sm">{{ formatNumber(uiMeeting.seats) }}</dd>
                    </div>
                    <div class="grid gap-1 sm:contents">
                        <dt class="text-sm font-medium text-muted-foreground">Price</dt>
                        <dd class="text-sm">{{ formatNumber(uiMeeting.price) }}</dd>
                    </div>
                    <div class="grid gap-1 sm:contents">
                        <dt class="text-sm font-medium text-muted-foreground">Status</dt>
                        <dd class="text-sm">{{ uiMeeting.status }}</dd>
                    </div>
                    <div class="grid gap-1 sm:contents">
                        <dt class="text-sm font-medium text-muted-foreground">Day</dt>
                        <dd class="text-sm whitespace-nowrap">{{ formatDateTime(uiMeeting.day) }}</dd>
                    </div>
                    <div class="grid gap-1 sm:contents">
                        <dt class="text-sm font-medium text-muted-foreground">Starts At</dt>
                        <dd class="text-sm whitespace-nowrap">{{ formatDateTime(uiMeeting.starts_at) }}</dd>
                    </div>
                    <div class="grid gap-1 sm:contents">
                        <dt class="text-sm font-medium text-muted-foreground">Finished At</dt>
                        <dd class="text-sm whitespace-nowrap">{{ formatDateTime(uiMeeting.finished_at) }}</dd>
                    </div>
                    <div class="grid gap-1 sm:contents">
                        <dt class="text-sm font-medium text-muted-foreground">Alarm</dt>
                        <dd class="text-sm whitespace-nowrap">{{ formatDateTime(uiMeeting.alarm) }}</dd>
                    </div>
                    <div class="grid gap-1 sm:contents">
                        <dt class="text-sm font-medium text-muted-foreground">Online</dt>
                        <dd class="text-sm"><Badge :variant="uiMeeting.online ? 'default' : 'secondary'">{{ uiMeeting.online ? 'Yes' : 'No' }}</Badge></dd>
                    </div>
                </dl>
                <div class="space-y-4">
                    <div class="space-y-2">
                        <h3 class="text-sm font-medium text-muted-foreground">Notes</h3>
                        <div class="rounded-lg border border-border bg-muted/30 p-4 text-sm whitespace-pre-wrap">{{ uiMeeting.notes }}</div>
                    </div>
                </div>
            </CardContent>
        </Card>
    </div>
</template>
