<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import hljs from 'highlight.js/lib/common';
import { computed } from 'vue';
import VarNode, { VarNode as VarNodeType } from '@/components/VarNode.vue';

type TraceFrame = {
    file?: string | null;
    line?: number | null;
    shortFile?: string | null;
    editorUrl?: string | null;
    function?: string | null;
    class?: string | null;
    type?: string | null;
    args?: VarNodeType[];
    excerpt?: string | null;
    excerptStart?: number | null;
};

const props = withDefaults(
    defineProps<{
        status?: number;
        message?: string;
        template?: string | null;
        file?: string | null;
        line?: number | null;
        shortFile?: string | null;
        editorUrl?: string | null;
        excerpt?: string | null;
        excerptStart?: number | null;
        exception?: string | null;
        attributes?: Record<string, unknown> | null;
        trace?: TraceFrame[] | null;
        url?: string;
    }>(),
    {
        status: 500,
        message: 'An Internal Error Has Occurred.',
        template: null,
        file: null,
        line: null,
        shortFile: null,
        editorUrl: null,
        excerpt: null,
        excerptStart: null,
        exception: null,
        attributes: null,
        trace: null,
        url: '/',
    },
);

const title = computed(() => `${props.status} — Error`);
const hasDebug = computed(
    () =>
        (props.trace !== null && props.trace.length > 0) ||
        props.file !== null ||
        props.excerpt !== null,
);

function toNode(value: unknown): VarNodeType {
    if (value === null) {
        return { type: 'null', value: null };
    }

    if (typeof value === 'boolean') {
        return { type: 'bool', value };
    }

    if (typeof value === 'number') {
        return Number.isInteger(value)
            ? { type: 'int', value }
            : { type: 'float', value };
    }

    if (typeof value === 'string') {
        return { type: 'string', value };
    }

    if (Array.isArray(value)) {
        return {
            type: 'array',
            count: value.length,
            children: value.map((item, index) => ({
                key: index,
                visibility: null,
                node: toNode(item),
            })),
        };
    }

    if (typeof value === 'object') {
        const record = value as Record<string, unknown>;
        if (
            typeof record['type'] === 'string' &&
            (record['value'] !== undefined ||
                record['children'] !== undefined ||
                record['count'] !== undefined ||
                record['class'] !== undefined)
        ) {
            return value as VarNodeType;
        }

        const entries = Object.entries(record);
        return {
            type: 'array',
            count: entries.length,
            children: entries.map(([key, item]) => ({
                key,
                visibility: null,
                node: toNode(item),
            })),
        };
    }

    return { type: 'string', value: String(value) };
}

function excerptLines(
    excerpt: string | null | undefined,
    start: number | null | undefined,
    target: number | null | undefined,
): Array<{ number: number; html: string; active: boolean }> {
    if (!excerpt) {
        return [];
    }

    const highlighted = hljs.highlight(excerpt, { language: 'php' }).value;
    const base = typeof start === 'number' && start > 0 ? start : 1;

    return highlighted.split('\n').map((html, index) => {
        const number = base + index;
        return { number, html, active: target === number };
    });
}

const topLines = computed(() =>
    excerptLines(props.excerpt, props.excerptStart, props.line),
);
</script>

<template>
    <Head :title="title" />

    <div
        class="flex min-h-screen flex-col items-center justify-center bg-background p-6"
    >
        <div class="w-full max-w-3xl space-y-6">
            <div class="space-y-1 text-left">
                <p class="text-xs uppercase tracking-wide text-muted-foreground">
                    {{ props.template ?? 'error' }} · {{ props.status }}
                </p>
                <h1
                    v-if="props.exception"
                    class="break-all font-mono text-xl font-semibold"
                >
                    {{ props.exception }}
                </h1>
                <p class="text-sm" v-html="props.message" />
                <p
                    v-if="props.file"
                    class="text-xs text-muted-foreground"
                    :title="props.file ?? ''"
                >
                    {{ props.shortFile ?? props.file }}<span v-if="props.line"
                        >:{{ props.line }}</span
                    >
                    <a v-if="props.editorUrl" :href="props.editorUrl">(edit)</a>
                </p>
                <p v-if="props.url" class="text-xs text-muted-foreground">
                    {{ props.url }}
                </p>
            </div>

            <details v-if="hasDebug" class="rounded border p-4 text-left" open>
                <summary class="cursor-pointer text-sm font-medium">Debug</summary>
                <p v-if="props.file" class="mt-2 text-xs" :title="props.file ?? ''">
                    {{ props.shortFile ?? props.file }}<span v-if="props.line">:{{ props.line }}</span>
                    <a v-if="props.editorUrl" :href="props.editorUrl">(edit)</a>
                </p>
                <div
                    v-if="topLines.length > 0"
                    class="hljs mt-2 overflow-auto rounded text-xs"
                >
                    <div
                        v-for="excerptLine in topLines"
                        :key="excerptLine.number"
                        class="flex"
                        :class="{ 'bg-yellow-200 dark:bg-yellow-900': excerptLine.active }"
                    >
                        <span class="w-10 shrink-0 select-none pr-2 text-right opacity-60">{{
                            excerptLine.number
                        }}</span>
                        <code class="flex-1 whitespace-pre" v-html="excerptLine.html" />
                    </div>
                </div>
                <div v-if="props.attributes" class="mt-4">
                    <p class="text-xs font-medium">Attributes</p>
                    <VarNode :node="toNode(props.attributes)" />
                </div>
                <div v-if="props.trace" class="mt-4 space-y-2">
                    <details
                        v-for="(frame, index) in props.trace"
                        :key="index"
                        :open="index === 0"
                    >
                        <summary class="cursor-pointer text-xs">
                            <span :title="frame.file ?? ''"
                                >{{ frame.shortFile ?? frame.file }}<span v-if="frame.line"
                                    >:{{ frame.line }}</span
                                ></span
                            >
                            <span v-if="frame.class">
                                in {{ frame.class }}{{ frame.type }}{{ frame.function }}</span
                            >
                            <span v-else-if="frame.function"> in {{ frame.function }}</span>
                            <a v-if="frame.editorUrl" :href="frame.editorUrl" @click.stop>
                                (edit)</a
                            >
                        </summary>
                        <div
                            v-if="frame.excerpt"
                            class="hljs mt-1 overflow-auto rounded text-xs"
                        >
                            <div
                                v-for="excerptLine in excerptLines(
                                    frame.excerpt,
                                    frame.excerptStart,
                                    frame.line,
                                )"
                                :key="excerptLine.number"
                                class="flex"
                                :class="{
                                    'bg-yellow-200 dark:bg-yellow-900': excerptLine.active,
                                }"
                            >
                                <span
                                    class="w-10 shrink-0 select-none pr-2 text-right opacity-60"
                                    >{{ excerptLine.number }}</span
                                >
                                <code
                                    class="flex-1 whitespace-pre"
                                    v-html="excerptLine.html"
                                />
                            </div>
                        </div>
                        <details v-if="frame.args && frame.args.length > 0" class="mt-1">
                            <summary class="cursor-pointer text-xs">
                                Arguments ({{ frame.args.length }})
                            </summary>
                            <div class="mt-1 space-y-1">
                                <VarNode
                                    v-for="(arg, argIndex) in frame.args"
                                    :key="argIndex"
                                    :node="arg"
                                    :label="argIndex"
                                />
                            </div>
                        </details>
                    </details>
                </div>
            </details>

            <div class="text-center">
                <Link href="/" class="text-sm underline underline-offset-4">Back to home</Link>
            </div>
        </div>
    </div>
</template>

<style>
@import 'highlight.js/styles/github.css';

@media (prefers-color-scheme: dark) {
    .hljs {
        background: #0d1117;
    }
}
</style>
