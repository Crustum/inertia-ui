<script setup lang="ts">
import { onMounted, ref } from 'vue';

// Render slot content only on the client. The server (and the first
// client render during hydration) emits the `placeholder` slot instead,
// so markup that depends on client-only timing — e.g. the breadcrumb
// trail, which pages publish from `setup()` after the layout header has
// already rendered — never causes hydration mismatches.
const mounted = ref(false);

onMounted(() => {
    mounted.value = true;
});
</script>

<template>
    <slot v-if="mounted" />
    <slot v-else name="placeholder" />
</template>
