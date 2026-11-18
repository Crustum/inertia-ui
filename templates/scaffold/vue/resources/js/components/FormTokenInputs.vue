<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>
    <template v-if="page.props.formToken">
        <input
            type="hidden"
            name="_Token[fields]"
            :value="page.props.formToken.fields"
        />
        <input
            type="hidden"
            name="_Token[unlocked]"
            :value="page.props.formToken.unlocked"
        />
        <input
            v-if="page.props.formToken.debug"
            type="hidden"
            name="_Token[debug]"
            :value="page.props.formToken.debug"
        />
    </template>
</template>
