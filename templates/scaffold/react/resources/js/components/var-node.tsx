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

export default function VarNode({
    node,
    label = null,
    visibility = null,
    quoteKeys = false,
}: {
    node: VarNode;
    label?: string | number | null;
    visibility?: string | null;
    quoteKeys?: boolean;
}) {
    if (node.type === 'array' || node.type === 'object') {
        return (
            <details
                className="var-node"
                open={label === 0 || label === '0' ? true : undefined}
            >
                <summary className="var-summary">
                    {visibility ? (
                        <span className="var-visibility">{visibility}</span>
                    ) : null}
                    {label !== null ? (
                        <span className="var-key">
                            {labelText(label, quoteKeys)}
                            <span className="var-punct"> =&gt;</span>
                        </span>
                    ) : null}
                    {node.type === 'array' ? (
                        <span className="var-punct">
                            array({node.count}) [
                        </span>
                    ) : (
                        <span>
                            object(
                            <span className="var-class">{node.class}</span>)
                            <span className="var-punct">id:{node.id}</span>{' '}
                            {'{'}
                        </span>
                    )}
                </summary>
                <div className="var-children">
                    {node.children.map((child, index) => (
                        <VarNode
                            key={index}
                            node={child.node}
                            label={child.key}
                            visibility={child.visibility}
                            quoteKeys={node.type === 'array'}
                        />
                    ))}
                </div>
                <div className="var-punct">
                    {node.type === 'array' ? ']' : '}'}
                </div>
            </details>
        );
    }

    return (
        <div className="var-scalar">
            {visibility ? (
                <span className="var-visibility">{visibility}</span>
            ) : null}
            {label !== null ? (
                <span className="var-key">
                    {labelText(label, quoteKeys)}
                    <span className="var-punct"> =&gt;</span>
                </span>
            ) : null}
            <span className={typeClass(node)}>{scalarText(node)}</span>
        </div>
    );
}
