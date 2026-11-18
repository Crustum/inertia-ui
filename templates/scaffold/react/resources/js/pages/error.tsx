import { Head, Link } from '@inertiajs/react';
import hljs from 'highlight.js/lib/common';
import 'highlight.js/styles/github.css';
import VarNode, { type VarNode as VarNodeType } from '@/components/var-node';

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

export default function Error({
    status = 500,
    message = 'An Internal Error Has Occurred.',
    template = null,
    file = null,
    line = null,
    shortFile = null,
    editorUrl = null,
    excerpt = null,
    excerptStart = null,
    exception = null,
    attributes = null,
    trace = null,
    url = '/',
}: {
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
}) {
    const title = `${status} — Error`;
    const hasDebug =
        (trace !== null && trace.length > 0) ||
        file !== null ||
        excerpt !== null;

    const topLines = excerptLines(excerpt, excerptStart, line);

    return (
        <>
            <Head title={title} />

            <style>{`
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
    .hljs {
        background: #0d1117;
    }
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
            `}</style>

            <div className="flex min-h-screen flex-col items-center justify-center bg-background p-6">
                <div className="w-full max-w-3xl space-y-6">
                    <div className="space-y-1 text-left">
                        <p className="text-xs uppercase tracking-wide text-muted-foreground">
                            {template ?? 'error'} · {status}
                        </p>
                        {exception ? (
                            <h1 className="break-all font-mono text-xl font-semibold">
                                {exception}
                            </h1>
                        ) : null}
                        <p
                            className="text-sm"
                            dangerouslySetInnerHTML={{ __html: message }}
                        />
                        {file ? (
                            <p
                                className="text-xs text-muted-foreground"
                                title={file ?? ''}
                            >
                                {shortFile ?? file}
                                {line ? <span>:{line}</span> : null}{' '}
                                {editorUrl ? (
                                    <a href={editorUrl}>(edit)</a>
                                ) : null}
                            </p>
                        ) : null}
                        {url ? (
                            <p className="text-xs text-muted-foreground">
                                {url}
                            </p>
                        ) : null}
                    </div>

                    {hasDebug ? (
                        <details
                            className="rounded border p-4 text-left"
                            open
                        >
                            <summary className="cursor-pointer text-sm font-medium">
                                Debug
                            </summary>
                            {file ? (
                                <p
                                    className="mt-2 text-xs"
                                    title={file ?? ''}
                                >
                                    {shortFile ?? file}
                                    {line ? <span>:{line}</span> : null}{' '}
                                    {editorUrl ? (
                                        <a href={editorUrl}>(edit)</a>
                                    ) : null}
                                </p>
                            ) : null}
                            {topLines.length > 0 ? (
                                <div className="hljs mt-2 overflow-auto rounded text-xs">
                                    {topLines.map((excerptLine) => (
                                        <div
                                            key={excerptLine.number}
                                            className={`flex${excerptLine.active ? ' bg-yellow-200 dark:bg-yellow-900' : ''}`}
                                        >
                                            <span className="w-10 shrink-0 select-none pr-2 text-right opacity-60">
                                                {excerptLine.number}
                                            </span>
                                            <code
                                                className="flex-1 whitespace-pre"
                                                dangerouslySetInnerHTML={{
                                                    __html: excerptLine.html,
                                                }}
                                            />
                                        </div>
                                    ))}
                                </div>
                            ) : null}
                            {attributes ? (
                                <div className="mt-4">
                                    <p className="text-xs font-medium">
                                        Attributes
                                    </p>
                                    <VarNode node={toNode(attributes)} />
                                </div>
                            ) : null}
                            {trace ? (
                                <div className="mt-4 space-y-2">
                                    {trace.map((frame, index) => (
                                        <details
                                            key={index}
                                            open={
                                                index === 0 ? true : undefined
                                            }
                                        >
                                            <summary className="cursor-pointer text-xs">
                                                <span
                                                    title={frame.file ?? ''}
                                                >
                                                    {frame.shortFile ??
                                                        frame.file}
                                                    {frame.line ? (
                                                        <span>
                                                            :{frame.line}
                                                        </span>
                                                    ) : null}
                                                </span>
                                                {frame.class ? (
                                                    <span>
                                                        {' '}
                                                        in {frame.class}
                                                        {frame.type}
                                                        {frame.function}
                                                    </span>
                                                ) : frame.function ? (
                                                    <span>
                                                        {' '}
                                                        in {frame.function}
                                                    </span>
                                                ) : null}{' '}
                                                {frame.editorUrl ? (
                                                    <a
                                                        href={frame.editorUrl}
                                                        onClick={(event) =>
                                                            event.stopPropagation()
                                                        }
                                                    >
                                                        (edit)
                                                    </a>
                                                ) : null}
                                            </summary>
                                            {frame.excerpt ? (
                                                <div className="hljs mt-1 overflow-auto rounded text-xs">
                                                    {excerptLines(
                                                        frame.excerpt,
                                                        frame.excerptStart,
                                                        frame.line,
                                                    ).map((excerptLine) => (
                                                        <div
                                                            key={
                                                                excerptLine.number
                                                            }
                                                            className={`flex${excerptLine.active ? ' bg-yellow-200 dark:bg-yellow-900' : ''}`}
                                                        >
                                                            <span className="w-10 shrink-0 select-none pr-2 text-right opacity-60">
                                                                {
                                                                    excerptLine.number
                                                                }
                                                            </span>
                                                            <code
                                                                className="flex-1 whitespace-pre"
                                                                dangerouslySetInnerHTML={{
                                                                    __html: excerptLine.html,
                                                                }}
                                                            />
                                                        </div>
                                                    ))}
                                                </div>
                                            ) : null}
                                            {frame.args &&
                                            frame.args.length > 0 ? (
                                                <details className="mt-1">
                                                    <summary className="cursor-pointer text-xs">
                                                        Arguments (
                                                        {frame.args.length})
                                                    </summary>
                                                    <div className="mt-1 space-y-1">
                                                        {frame.args.map(
                                                            (
                                                                arg,
                                                                argIndex,
                                                            ) => (
                                                                <VarNode
                                                                    key={
                                                                        argIndex
                                                                    }
                                                                    node={arg}
                                                                    label={
                                                                        argIndex
                                                                    }
                                                                />
                                                            ),
                                                        )}
                                                    </div>
                                                </details>
                                            ) : null}
                                        </details>
                                    ))}
                                </div>
                            ) : null}
                        </details>
                    ) : null}

                    <div className="text-center">
                        <Link
                            href="/"
                            className="text-sm underline underline-offset-4"
                        >
                            Back to home
                        </Link>
                    </div>
                </div>
            </div>
        </>
    );
}
