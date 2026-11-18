import { useState } from 'react';
import { Form, Head } from '@inertiajs/react';
import { ChevronsUpDown } from 'lucide-react';
import FormCheckbox from '@/components/form-checkbox';
import { setBreadcrumbs } from '@/hooks/use-breadcrumbs';
import FormTokenInputs from '@/components/form-token-inputs';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import {
    DropdownMenu,
    DropdownMenuCheckboxItem,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { useField } from '@/hooks/use-field';
import { usePrecognition } from '@/hooks/use-precognition';
import type { BreadcrumbItem } from '@/types';
import UiArticles from '@/actions/UiArticles';
type Props = {
    uiArticle: Record<string, any>;
    uiAuthors: Record<string, string>;
    uiTags: Record<string, string>;
};

export default function Edit({ uiArticle, uiAuthors, uiTags }: Props) {
    const breadcrumbs: BreadcrumbItem[] = [{ title: 'Ui Articles', href: UiArticles.index.url() }, { title: String(uiArticle.title ?? 'Edit'), href: UiArticles.edit.url({ id: uiArticle.id }) }];

    setBreadcrumbs(breadcrumbs);
    const { precogErrors, validateField, clearPrecog } = usePrecognition(() => UiArticles.edit.url({ id: uiArticle.id }));
    const title = useField('title');
    const body = useField('body');
    const status = useField('status');
    const ui_tagsIds = useField('ui_tags._ids');
    const [ui_tagsIdsValue, setui_tagsIdsValue] = useState<Array<string>>(
        ((uiArticle.ui_tags ?? []) as Array<Record<string, any>>).map((related) => String(related.id)),
    );
    const authorId = useField('author_id');
    const [authorIdValue, setauthorIdValue] = useState<string | undefined>(
        uiArticle.author_id != null ? String(uiArticle.author_id) : undefined,
    );

    return (
        <>
            <Head title="Edit Ui Article" />

            <div className="space-y-6 pt-4">
                <Card>
                    <CardContent>
                        <Form {...(UiArticles.edit.form.post({ id: uiArticle.id }))} className="flex flex-col gap-6">
                            {({ processing }) => (
                                <>
                                    <FormTokenInputs />

                                    <div className="grid gap-6">
                                        <div className="grid gap-2">
                                            <Label htmlFor={ authorId.id }>Author</Label>
                                            <Select value={ authorIdValue } onValueChange={(value) => { setauthorIdValue(value); clearPrecog('author_id'); }}>
                                                <SelectTrigger id={ authorId.id } className="w-full" onBlur={(event) => validateField('author_id', event)}>
                                                    <SelectValue placeholder="Select author" />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    {Object.entries(uiAuthors).map(([value, label]) => (
                                                        <SelectItem key={value} value={String(value)}>{label as string}</SelectItem>
                                                    ))}
                                                </SelectContent>
                                            </Select>
                                            <input type="hidden" name="author_id" value={ authorIdValue ?? '' } />
                                            <InputError message={ authorId.error ?? precogErrors['author_id'] } />
                                        </div>
                                        <div className="grid gap-2">
                                            <Label htmlFor={ title.id }>Title</Label>
                                            <Input id={ title.id } type="text" name="title" required={ title.required } defaultValue={ uiArticle.title ?? '' } maxLength={ 200 } onBlur={(event) => validateField('title', event)} onInput={() => clearPrecog('title')} />
                                            <InputError message={ title.error ?? precogErrors['title'] } />
                                        </div>
                                        <div className="grid gap-2">
                                            <Label htmlFor={ body.id }>Body</Label>
                                            <textarea id={ body.id } name="body" required={ body.required } onBlur={(event) => validateField('body', event)} onInput={() => clearPrecog('body')} defaultValue={ uiArticle.body ?? '' } />
                                            <InputError message={ body.error ?? precogErrors['body'] } />
                                        </div>
                                        <div className="grid gap-2">
                                            <Label htmlFor={ status.id }>Status</Label>
                                            <Input id={ status.id } type="text" name="status" required={ status.required } defaultValue={ uiArticle.status ?? '' } maxLength={ 20 } onBlur={(event) => validateField('status', event)} onInput={() => clearPrecog('status')} />
                                            <InputError message={ status.error ?? precogErrors['status'] } />
                                        </div>
                                        <div className="grid gap-2">
                                            <span id={ ui_tagsIds.id } className="text-sm font-medium">UiTags</span>
                                            <DropdownMenu>
                                                <DropdownMenuTrigger asChild>
                                                    <Button variant="outline" type="button" className="w-full justify-between font-normal" aria-labelledby={ ui_tagsIds.id }>
                                                        <span className="truncate">
                                                            { ui_tagsIdsValue.length > 0
                                                                ? ui_tagsIdsValue
                                                                    .map((value) => String(uiTags[value] ?? value))
                                                                    .join(', ')
                                                                : 'Select uitags' }
                                                        </span>
                                                        <ChevronsUpDown className="size-4 shrink-0 opacity-50" />
                                                    </Button>
                                                </DropdownMenuTrigger>
                                                <DropdownMenuContent className="min-w-56" align="start">
                                                    {Object.entries(uiTags).map(([value, label]) => (
                                                        <DropdownMenuCheckboxItem
                                                            key={value}
                                                            checked={ ui_tagsIdsValue.includes(String(value)) }
                                                            onCheckedChange={(checked) => {
                                                                const next = checked === true
                                                                    ? [...ui_tagsIdsValue, String(value)]
                                                                    : ui_tagsIdsValue.filter((current) => current !== String(value));
                                                                setui_tagsIdsValue(next); clearPrecog('ui_tags._ids');                                                            }}
                                                        >
                                                            {label as string}
                                                        </DropdownMenuCheckboxItem>
                                                    ))}
                                                </DropdownMenuContent>
                                            </DropdownMenu>
                                            { ui_tagsIdsValue.map((value) => (
                                                <input key={value} type="hidden" name="ui_tags[_ids][]" value={value} />
                                            )) }
                                            <InputError message={ ui_tagsIds.error ?? precogErrors['ui_tags._ids'] } />
                                        </div>
                                        <Button type="submit" disabled={processing}>Submit</Button>
                                    </div>
                                </>
                            )}
                        </Form>
                    </CardContent>
                </Card>
            </div>
        </>
    );
}
