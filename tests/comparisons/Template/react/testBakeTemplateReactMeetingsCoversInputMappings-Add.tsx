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
import type { BreadcrumbItem } from '@/types';
import UiMeetings from '@/actions/UiMeetings';
type Props = {
    uiMeeting: Record<string, any>;
    uiAuthors: Record<string, string>;
};

export default function Add({ uiMeeting, uiAuthors }: Props) {
    const breadcrumbs: BreadcrumbItem[] = [{ title: 'Ui Meetings', href: UiMeetings.index.url() }, { title: 'New Ui Meeting', href: UiMeetings.add.url() }];

    setBreadcrumbs(breadcrumbs);
    const title = useField('title');
    const seats = useField('seats');
    const price = useField('price');
    const day = useField('day');
    const startsAt = useField('starts_at');
    const finishedAt = useField('finished_at');
    const status = useField('status');
    const alarm = useField('alarm');
    const online = useField('online');
    const notes = useField('notes');
    const authorId = useField('author_id');
    const [authorIdValue, setauthorIdValue] = useState<string | undefined>(
        uiMeeting.author_id != null ? String(uiMeeting.author_id) : undefined,
    );

    return (
        <>
            <Head title="New Ui Meeting" />

            <div className="space-y-6 pt-4">
                <Card>
                    <CardContent>
                        <Form {...(UiMeetings.add.form.post())} className="flex flex-col gap-6">
                            {({ processing }) => (
                                <>
                                    <FormTokenInputs />

                                    <div className="grid gap-6">
                                        <div className="grid gap-2">
                                            <Label htmlFor={ title.id }>Title</Label>
                                            <Input id={ title.id } type="text" name="title" required={ title.required } defaultValue={ uiMeeting.title ?? '' } maxLength={ 200 } />
                                            <InputError message={ title.error } />
                                        </div>
                                        <div className="grid gap-2">
                                            <Label htmlFor={ seats.id }>Seats</Label>
                                            <Input id={ seats.id } type="number" name="seats" required={ seats.required } defaultValue={ uiMeeting.seats ?? '' } />
                                            <InputError message={ seats.error } />
                                        </div>
                                        <div className="grid gap-2">
                                            <Label htmlFor={ price.id }>Price</Label>
                                            <Input id={ price.id } type="number" name="price" required={ price.required } defaultValue={ uiMeeting.price ?? '' } />
                                            <InputError message={ price.error } />
                                        </div>
                                        <div className="grid gap-2">
                                            <Label htmlFor={ day.id }>Day</Label>
                                            <Input id={ day.id } type="date" name="day" required={ day.required } defaultValue={( uiMeeting.day ?? '' as string).slice(0, 16)} />
                                            <InputError message={ day.error } />
                                        </div>
                                        <div className="grid gap-2">
                                            <Label htmlFor={ startsAt.id }>Starts At</Label>
                                            <Input id={ startsAt.id } type="datetime-local" name="starts_at" required={ startsAt.required } defaultValue={( uiMeeting.starts_at ?? '' as string).slice(0, 16)} />
                                            <InputError message={ startsAt.error } />
                                        </div>
                                        <div className="grid gap-2">
                                            <Label htmlFor={ finishedAt.id }>Finished At</Label>
                                            <Input id={ finishedAt.id } type="datetime-local" name="finished_at" required={ finishedAt.required } defaultValue={( uiMeeting.finished_at ?? '' as string).slice(0, 16)} />
                                            <InputError message={ finishedAt.error } />
                                        </div>
                                        <div className="grid gap-2">
                                            <Label htmlFor={ status.id }>Status</Label>
                                            <Input id={ status.id } type="text" name="status" required={ status.required } defaultValue={ uiMeeting.status ?? '' } />
                                            <InputError message={ status.error } />
                                        </div>
                                        <div className="grid gap-2">
                                            <Label htmlFor={ alarm.id }>Alarm</Label>
                                            <Input id={ alarm.id } type="time" name="alarm" required={ alarm.required } defaultValue={ uiMeeting.alarm ?? '' } />
                                            <InputError message={ alarm.error } />
                                        </div>
                                        <div className="grid gap-2">
                                            <Label htmlFor={ online.id } className="flex items-center space-x-3">
                                                <FormCheckbox id={ online.id } name="online" value="1" defaultChecked={Boolean(uiMeeting.online)} uncheckedValue="0" />
                                                <span>Online</span>
                                            </Label>
                                            <InputError message={ online.error } />
                                        </div>
                                        <div className="grid gap-2">
                                            <Label htmlFor={ notes.id }>Notes</Label>
                                            <textarea id={ notes.id } name="notes" required={ notes.required } defaultValue={ uiMeeting.notes ?? '' } />
                                            <InputError message={ notes.error } />
                                        </div>
                                        <div className="grid gap-2">
                                            <Label htmlFor={ authorId.id }>Author</Label>
                                            <Select value={ authorIdValue } onValueChange={(value) => { setauthorIdValue(value); }}>
                                                <SelectTrigger id={ authorId.id } className="w-full">
                                                    <SelectValue placeholder="Select author" />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    {Object.entries(uiAuthors).map(([value, label]) => (
                                                        <SelectItem key={value} value={String(value)}>{label as string}</SelectItem>
                                                    ))}
                                                </SelectContent>
                                            </Select>
                                            <input type="hidden" name="author_id" value={ authorIdValue ?? '' } />
                                            <InputError message={ authorId.error } />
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
