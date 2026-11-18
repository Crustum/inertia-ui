export type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

export type PaginationMeta = {
    links: PaginationLink[];
    from: number;
    to: number;
    total: number;
    currentPage: number;
    lastPage: number;
    perPage: number;
    current: number;
};
