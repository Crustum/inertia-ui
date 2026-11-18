<script setup lang="ts">
export type VarChild = {
    key: string | number;
    visibility: string | null;
    node: VarNode;
};

export type VarNode =
    | { type: 'null'; value: null }
    | { type: 'bool'; value: boolean }
    | { type: 'int'; value: number }
    | { type: 'float'; value: number }
    | { type: 'string'; value: string }
    | { type: 'resource' | 'depth'; value: string }
    | {
          type: 'array';
          count: number;
          children: VarChild[];
      }
    | {
          type: 'object';
          class: string;
          id: number;
          children: VarChild[];
      };

const props = withDefaults(
    defineProps<{
        node: VarNode;
        label?: string | number | null;
        visibility?: string | null;
        quoteKeys?: boolean;
    }>(),
    {
        label: null,
        visibility: null,
        quoteKeys: false,
    },
);

function labelText(label: string | number | null, quoteKeys: boolean): string {
    if (label === null) {
        return '';
    }

    if (typeof label === 'number' || !quoteKeys) {
        return String(label);
    }

    return `'${label}'`;
}

function scalarText(node: VarNode): string {
    switch (node.type) {
        case 'null':
            return 'null';
        case 'bool':
            return node.value ? 'true' : 'false';
        case 'int':
        case 'float':
            return String(node.value);
        case 'string':
            return `'${node.value}'`;
        case 'resource':
        case 'depth':
            return node.value;
        default:
            return 'unknown';
    }
}

function typeClass(node: VarNode): string {
    switch (node.type) {
        case 'string':
            return 'var-string';
        case 'int':
        case 'float':
            return 'var-number';
        case 'bool':
        case 'null':
            return 'var-const';
        case 'depth':
            return 'var-special';
        default:
            return 'var-plain';
    }
}
</script>

<template>
    <details
        v-if="node.type === 'array' || node.type === 'object'"
        class="var-node"
        :open="(props.label === 0 || props.label === '0') ? true : undefined"
    >
        <summary class="var-summary">
            <span v-if="props.visibility" class="var-visibility"
                >{{ props.visibility }}
            </span>
            <span v-if="props.label !== null" class="var-key"
                >{{ labelText(props.label, props.quoteKeys) }}
                <span class="var-punct"> =&gt;</span>
            </span>
            <span v-if="node.type === 'array'" class="var-punct"
                >array({{ node.count }}) [</span
            >
            <span v-else
                >object(<span class="var-class">{{ node.class }}</span>)
                <span class="var-punct">id:{{ node.id }}</span> {</span
            >
        </summary>
        <div class="var-children">
            <VarNode
                v-for="(child, index) in node.children"
                :key="index"
                :node="child.node"
                :label="child.key"
                :visibility="child.visibility"
                :quote-keys="node.type === 'array'"
            />
        </div>
        <div class="var-punct">{{ node.type === 'array' ? ']' : '}' }}</div>
    </details>
    <div v-else class="var-scalar">
        <span v-if="props.visibility" class="var-visibility"
            >{{ props.visibility }}
        </span>
        <span v-if="props.label !== null" class="var-key"
            >{{ labelText(props.label, props.quoteKeys) }}
            <span class="var-punct"> =&gt;</span>
        </span>
        <span :class="typeClass(node)">{{ scalarText(node) }}</span>
    </div>
</template>

<style scoped>
.var-node,
.var-scalar {
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: 0.75rem;
    line-height: 1.25rem;
}
.var-summary {
    cursor: pointer;
    word-break: break-all;
}
.var-summary > * + *,
.var-scalar > * + * {
    margin-left: 0.375rem;
}
.var-summary > *:first-child,
.var-scalar > *:first-child {
    margin-left: 0;
}
.var-children {
    border-left: 1px solid #d0d7de;
    padding-left: 0.75rem;
    margin-left: 0.25rem;
}
.var-scalar {
    word-break: break-all;
    white-space: pre-wrap;
}
.var-key {
    color: #24292f;
    font-weight: 600;
}
.var-punct {
    color: #6e7781;
}
.var-class {
    color: #24292f;
    font-weight: 700;
}
.var-visibility {
    color: #8250df;
}
.var-string {
    color: #0a3069;
}
.var-number {
    color: #0550ae;
}
.var-const {
    color: #cf222e;
}
.var-special {
    color: #6e7781;
    font-style: italic;
}
.var-plain {
    color: #24292f;
}
@media (prefers-color-scheme: dark) {
    .var-key,
    .var-class,
    .var-plain {
        color: #e6edf3;
    }
    .var-children {
        border-left-color: #30363d;
    }
    .var-string {
        color: #a5d6ff;
    }
    .var-number {
        color: #79c0ff;
    }
    .var-const {
        color: #ffa657;
    }
}
</style>
