<script setup lang="ts">
/**
 * Delete button with a confirmation dialog.
 *
 * Replaces the native confirm call in baked tables: the destructive
 * request fires only after explicit confirmation, same router call.
 */
import { router } from '@inertiajs/vue3';
import { Trash2 } from '@lucide/vue';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';

const props = defineProps<{
    href: string;
}>();

const open = ref(false);

/**
 * Close the dialog and fire the delete request.
 *
 * @returns void
 */
function destroy(): void {
    open.value = false;
    router.delete(props.href);
}
</script>

<template>
    <Dialog v-model:open="open">
        <DialogTrigger as-child>
            <Button type="button" size="icon-sm" variant="destructive" aria-label="Delete"><Trash2 class="size-4" /><span class="sr-only">Delete</span></Button>
        </DialogTrigger>
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Delete this record?</DialogTitle>
                <DialogDescription>This action cannot be undone.</DialogDescription>
            </DialogHeader>
            <DialogFooter>
                <DialogClose as-child>
                    <Button type="button" variant="outline">Cancel</Button>
                </DialogClose>
                <Button type="button" variant="destructive" @click="destroy">Delete</Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
