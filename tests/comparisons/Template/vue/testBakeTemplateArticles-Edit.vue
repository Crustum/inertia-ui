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
import UiArticles from '@/actions/UiArticles';
const props = defineProps<{
    uiArticle: Record<string, any>;
    uiAuthors: Record<string, string>;
    uiTags: Record<string, string>;
}>();

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Ui Articles', href: UiArticles.index.url() }, { title: String(props.uiArticle.title ?? 'Edit'), href: UiArticles.edit.url({ id: props.uiArticle.id }) }];

setBreadcrumbs(breadcrumbs);
const title = useField('title');
const body = useField('body');
const status = useField('status');
const ui_tagsIds = useField('ui_tags._ids');
const ui_tagsIdsValue = ref<Array<string>>(
    (props.uiArticle.ui_tags ?? []).map((related) => String(related.id)),
);
const authorId = useField('author_id');
const authorIdValue = ref<string | undefined>(
    props.uiArticle.author_id != null ? String(props.uiArticle.author_id) : undefined,
);
</script>

<template>
    <Head title="Edit Ui Article" />

    <div class="space-y-6 pt-4">
        <Card>
            <CardContent>
                <Form v-bind="UiArticles.edit.form.post({ id: uiArticle.id })" v-slot="{ processing }" class="flex flex-col gap-6">
                    <FormTokenInputs />

                    <div class="grid gap-6">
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
                <div class="grid gap-2">
                    <Label :for="title.id">Title</Label>
                    <Input :id="title.id" type="text" name="title" :required="title.required" :default-value="uiArticle.title ?? ''" maxlength="200" />
                    <InputError :message="title.error" />
                </div>
                <div class="grid gap-2">
                    <Label :for="body.id">Body</Label>
                    <textarea :id="body.id" name="body" :required="body.required">{{ uiArticle.body ?? '' }}</textarea>
                    <InputError :message="body.error" />
                </div>
                <div class="grid gap-2">
                    <Label :for="status.id">Status</Label>
                    <Input :id="status.id" type="text" name="status" :required="status.required" :default-value="uiArticle.status ?? ''" maxlength="20" />
                    <InputError :message="status.error" />
                </div>
                <div class="grid gap-2">
                    <Label :for="ui_tagsIds.id">UiTags</Label>
                    <Select v-model="ui_tagsIdsValue" multiple>
                        <SelectTrigger :id="ui_tagsIds.id" class="w-full">
                            <SelectValue placeholder="Select uitags" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem v-for="(label, value) in uiTags" :key="value" :value="String(value)">{{ label }}</SelectItem>
                        </SelectContent>
                    </Select>
                    <input v-for="value in ui_tagsIdsValue" :key="value" type="hidden" name="ui_tags[_ids][]" :value="value" />
                    <InputError :message="ui_tagsIds.error" />
                </div>
                        <Button type="submit" :disabled="processing">Submit</Button>
                    </div>
                </Form>
            </CardContent>
        </Card>
    </div>
</template>
