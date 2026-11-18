<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppearanceTabs from '@/components/AppearanceTabs.vue';
import Heading from '@/components/Heading.vue';
</script>

<template>
    <Head title="Settings" />

    <div class="max-w-2xl space-y-8 p-4">
        <Heading
            title="Settings"
            description="Site appearance and display preferences."
        />

        <section>
            <h3 class="mb-2 text-sm font-medium">Appearance</h3>
            <AppearanceTabs />
        </section>
    </div>
</template>
