<script setup lang="ts">
import { ref } from 'vue';
import { Form, Head } from '@inertiajs/vue3';
import FormCheckbox from '@/components/FormCheckbox.vue';
import { setBreadcrumbs } from '@/composables/useBreadcrumbs';
import FormTokenInputs from '@/components/FormTokenInputs.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { useField } from '@/composables/useField';
import type { BreadcrumbItem } from '@/types';
import UiMeetings from '@/actions/UiMeetings';
const props = defineProps<{
    uiMeeting: Record<string, any>;
    uiAuthors: Record<string, string>;
}>();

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
const authorIdValue = ref<string | undefined>(
    props.uiMeeting.author_id != null ? String(props.uiMeeting.author_id) : undefined,
);
</script>

<template>
    <Head title="New Ui Meeting" />

    <div class="space-y-6 pt-4">
        <Card>
            <CardContent>
                <Form v-bind="UiMeetings.add.form.post()" v-slot="{ processing }" class="flex flex-col gap-6">
                    <FormTokenInputs />

                    <div class="grid gap-6">
                <div class="grid gap-2">
                    <Label :for="title.id">Title</Label>
                    <Input :id="title.id" type="text" name="title" :required="title.required" :default-value="uiMeeting.title ?? ''" maxlength="200" />
                    <InputError :message="title.error" />
                </div>
                <div class="grid gap-2">
                    <Label :for="seats.id">Seats</Label>
                    <Input :id="seats.id" type="number" name="seats" :required="seats.required" :default-value="uiMeeting.seats ?? ''" />
                    <InputError :message="seats.error" />
                </div>
                <div class="grid gap-2">
                    <Label :for="price.id">Price</Label>
                    <Input :id="price.id" type="number" name="price" :required="price.required" :default-value="uiMeeting.price ?? ''" />
                    <InputError :message="price.error" />
                </div>
                <div class="grid gap-2">
                    <Label :for="day.id">Day</Label>
                    <Input :id="day.id" type="date" name="day" :required="day.required" :default-value="(uiMeeting.day ?? '').slice(0, 16)" />
                    <InputError :message="day.error" />
                </div>
                <div class="grid gap-2">
                    <Label :for="startsAt.id">Starts At</Label>
                    <Input :id="startsAt.id" type="datetime-local" name="starts_at" :required="startsAt.required" :default-value="(uiMeeting.starts_at ?? '').slice(0, 16)" />
                    <InputError :message="startsAt.error" />
                </div>
                <div class="grid gap-2">
                    <Label :for="finishedAt.id">Finished At</Label>
                    <Input :id="finishedAt.id" type="datetime-local" name="finished_at" :required="finishedAt.required" :default-value="(uiMeeting.finished_at ?? '').slice(0, 16)" />
                    <InputError :message="finishedAt.error" />
                </div>
                <div class="grid gap-2">
                    <Label :for="status.id">Status</Label>
                    <Input :id="status.id" type="text" name="status" :required="status.required" :default-value="uiMeeting.status ?? ''" />
                    <InputError :message="status.error" />
                </div>
                <div class="grid gap-2">
                    <Label :for="alarm.id">Alarm</Label>
                    <Input :id="alarm.id" type="time" name="alarm" :required="alarm.required" :default-value="uiMeeting.alarm ?? ''" />
                    <InputError :message="alarm.error" />
                </div>
                <div class="grid gap-2">
                    <Label :for="online.id" class="flex items-center space-x-3">
                        <FormCheckbox :id="online.id" name="online" value="1" :default-checked="Boolean(uiMeeting.online)" :unchecked-value="'0'" />
                        <span>Online</span>
                    </Label>
                    <InputError :message="online.error" />
                </div>
                <div class="grid gap-2">
                    <Label :for="notes.id">Notes</Label>
                    <textarea :id="notes.id" name="notes" :required="notes.required">{{ uiMeeting.notes ?? '' }}</textarea>
                    <InputError :message="notes.error" />
                </div>
                <div class="grid gap-2">
                    <Label :for="authorId.id">Author</Label>
                    <Select v-model="authorIdValue">
                        <SelectTrigger :id="authorId.id" class="w-full">
                            <SelectValue placeholder="Select author" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem v-for="(label, value) in uiAuthors" :key="value" :value="String(value)">{{ label }}</SelectItem>
                        </SelectContent>
                    </Select>
                    <input type="hidden" name="author_id" :value="authorIdValue ?? ''" />
                    <InputError :message="authorId.error" />
                </div>
                        <Button type="submit" :disabled="processing">Submit</Button>
                    </div>
                </Form>
            </CardContent>
        </Card>
    </div>
</template>
