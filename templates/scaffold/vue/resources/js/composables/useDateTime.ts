/**
 * Display formatting for baked table values.
 *
 * Cake renders dates and numbers through helpers (`Time`, `Number`);
 * baked JSON props arrive as ISO strings and raw numbers instead, so pages
 * format them here with the runtime locale. Unknown or empty values pass
 * through as empty text rather than `Invalid Date`.
 *
 * @param value Raw prop value
 * @returns Formatted date and time, or empty text
 */
export function formatDateTime(value: unknown): string {
    if (typeof value !== 'string' || value === '') {
        return '';
    }

    const time = Date.parse(value);
    if (Number.isNaN(time)) {
        return value;
    }

    if (/^\d{4}-\d{2}-\d{2}$/.test(value)) {
        return new Date(`${value}T00:00:00`).toLocaleDateString();
    }

    return new Date(time).toLocaleString();
}

/**
 * Display formatting for baked numeric values.
 *
 * Mirrors `Number::format()` grouping for identifiers, counters, and
 * amounts. Empty values stay empty instead of rendering zero.
 *
 * @param value Raw prop value
 * @returns Grouped number, or empty text
 */
export function formatNumber(value: unknown): string {
    if (value === null || value === undefined || value === '') {
        return '';
    }

    if (typeof value === 'number') {
        return new Intl.NumberFormat().format(value);
    }

    const parsed = Number(value);
    if (Number.isNaN(parsed)) {
        return String(value);
    }

    return new Intl.NumberFormat().format(parsed);
}
