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
import UiArticles from '@/actions/UiArticles';
import UiAuthors from '@/actions/UiAuthors';
import UiTags from '@/actions/UiTags';

const props = defineProps<{
    uiArticle: Record<string, any>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Ui Articles', href: UiArticles.index.url() },
    { title: String(props.uiArticle.title ?? ''), href: UiArticles.view.url(props.uiArticle.id) },
];

setBreadcrumbs(breadcrumbs);
</script>

<template>
    <Head title="Ui Article" />

    <div class="space-y-6 pt-4">
        <Card>
            <CardHeader class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                <div class="flex flex-wrap gap-2">
                    <Button as-child>
                        <Link :href="UiArticles.edit.url(uiArticle.id)">Edit Ui Article</Link>
                    </Button>
                    <Button as-child variant="outline">
                        <Link :href="UiArticles.add.url()">New Ui Article</Link>
                    </Button>
                    <DeleteButton :href="UiArticles.delete.delete(uiArticle.id).url" />
                </div>
            </CardHeader>
            <CardContent class="space-y-6">
                <dl class="grid gap-4 sm:grid-cols-[180px_1fr] sm:gap-x-6">
                    <div class="grid gap-1 sm:contents">
                        <dt class="text-sm font-medium text-muted-foreground">Ui Author</dt>
                        <dd class="text-sm"><Link v-if="uiArticle.ui_author" :href="UiAuthors.view.url(uiArticle.ui_author.id)">{{ uiArticle.ui_author.name }}</Link></dd>
                    </div>
                    <div class="grid gap-1 sm:contents">
                        <dt class="text-sm font-medium text-muted-foreground">Title</dt>
                        <dd class="text-sm">{{ uiArticle.title }}</dd>
                    </div>
                    <div class="grid gap-1 sm:contents">
                        <dt class="text-sm font-medium text-muted-foreground">Id</dt>
                        <dd class="text-sm">{{ formatNumber(uiArticle.id) }}</dd>
                    </div>
                    <div class="grid gap-1 sm:contents">
                        <dt class="text-sm font-medium text-muted-foreground">Status</dt>
                        <dd class="text-sm">{{ uiArticle.status }}</dd>
                    </div>
                </dl>
                <div class="space-y-4">
                    <div class="space-y-2">
                        <h3 class="text-sm font-medium text-muted-foreground">Body</h3>
                        <div class="rounded-lg border border-border bg-muted/30 p-4 text-sm whitespace-pre-wrap">{{ uiArticle.body }}</div>
                    </div>
                </div>
                <Tabs default-value="UiTags">
                    <TabsList>
                        <TabsTrigger value="UiTags">Ui Tags</TabsTrigger>
                    </TabsList>
                    <TabsContent value="UiTags">
                        <TableContainer v-if="uiArticle.ui_tags && uiArticle.ui_tags.length">
                            <Table>
                                <TableHeader>
                                    <TableRow>
                                        <TableHead>Id</TableHead>
                                        <TableHead>Label</TableHead>
                                        <TableHead>Created</TableHead>
                                        <TableHead class="text-right">Actions</TableHead>
                                    </TableRow>
                                </TableHeader>
                                <TableBody>
                                    <TableRow v-for="related in uiArticle.ui_tags" :key="related.id">
                                        <TableCell class="whitespace-nowrap">{{ formatNumber(related.id) }}</TableCell>
                                        <TableCell class="max-w-64 truncate">{{ related.label }}</TableCell>
                                        <TableCell class="whitespace-nowrap">{{ formatDateTime(related.created) }}</TableCell>
                                        <TableCell class="text-right">
                                            <div class="flex flex-wrap justify-end gap-2">
                                                <Button as-child size="icon-sm" variant="outline">
                                                    <Link :href="UiTags.view.url(related.id)" aria-label="View"><Eye class="size-4" /><span class="sr-only">View</span></Link>
                                                </Button>
                                                <Button as-child size="icon-sm" variant="outline">
                                                    <Link :href="UiTags.edit.url(related.id)" aria-label="Edit"><Pencil class="size-4" /><span class="sr-only">Edit</span></Link>
                                                </Button>
                                                <DeleteButton :href="UiTags.delete.delete(related.id).url" />
                                            </div>
                                        </TableCell>
                                    </TableRow>
                                </TableBody>
                            </Table>
                        </TableContainer>
                        <p v-else class="text-muted-foreground text-sm">No related ui tags yet.</p>
                    </TabsContent>
                </Tabs>
            </CardContent>
        </Card>
    </div>
</template>
