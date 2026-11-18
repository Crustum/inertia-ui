<?php
declare(strict_types=1);

namespace Crustum\InertiaUI\Controller;

use Cake\Event\EventInterface;
use Cake\Http\ServerRequest;
use Cake\ORM\Query\SelectQuery;
use Crustum\InertiaCakephp\Controller\ControllerTrait as InertiaRenderingTrait;
use Crustum\InertiaCakephp\Support\EntityForm;

/**
 * Shared behavior for baked Inertia controllers.
 *
 * Keeps baked actions at core-bake size: the layout, the validation-failure
 * status, and the paginated table payload live here once instead of being
 * repeated in every controller. Baked controllers only declare their
 * queries, their DTO type-hints, and their components.
 *
 * Counting, page clamping, and sorting stay on stock datasource defaults:
 * the table payload is mapped from the stock paginator result, never
 * recomputed here. Tamper protection is paired through the core protection
 * component loaded by the baked `initialize()`: bypasses derive from the
 * request object and the table, the page token ships per visit, JSON posts
 * stay covered by the CSRF header, DTO validation, mass-assignment guards,
 * and RBAC. Convention pages render as JSON over Inertia visits through the
 * core rendering trait composed below.
 *
 * @mixin \Cake\Controller\Controller
 */
trait InertiaControllerTrait
{
    use InertiaRenderingTrait;

    /**
     * Wire the Inertia layout and the validation-failure status.
     *
     * @param \Cake\Event\EventInterface $event Before render event
     * @return void
     */
    public function beforeRender(EventInterface $event): void
    {
        parent::beforeRender($event);

        $this->viewBuilder()->setLayout('inertia');

        if (!$this->request->is(['post', 'put', 'patch', 'delete'])) {
            return;
        }

        $state = EntityForm::collect($this->viewBuilder()->getVars());
        if (($state['errors'] ?? []) !== []) {
            $this->setResponse($this->getResponse()->withStatus(422));
        }
    }

    /**
     * Paginate a query into an Inertia table payload.
     *
     * Thin proxy over the stock paginator: settings pass through untouched
     * with stock defaults, the result maps to page props — items, prebuilt
     * `links[]`, counters, and the echoed sort state. Pages follow
     * `link.url` without client URL math.
     *
     * @param \Cake\ORM\Query\SelectQuery $query Table query
     * @param array<string, mixed> $settings Paginator settings
     * @return array{items: iterable, pagination: array<string, mixed>, sort: string|null, direction: string} Table payload
     */
    protected function paginateInertia(SelectQuery $query, array $settings = []): array
    {
        $request = $this->getRequest();
        $paginated = $this->paginate($query, $settings);
        $paging = $paginated->pagingParams();
        $sort = isset($paging['sort']) && is_string($paging['sort']) ? $paging['sort'] : null;
        $direction = ($paging['direction'] ?? null) === 'desc' ? 'desc' : 'asc';
        $page = $paginated->currentPage();
        $pageCount = $paginated->pageCount() ?? 1;
        $total = $paginated->totalCount() ?? 0;

        $links = $this->pageLinks($request, $page, $pageCount);
        $from = $total === 0 ? 0 : ($page - 1) * $paginated->perPage() + 1;

        return [
            'items' => $paginated->items(),
            'pagination' => [
                'links' => $links,
                'from' => $from,
                'to' => min($total, $page * $paginated->perPage()),
                'total' => $total,
                'currentPage' => $page,
                'lastPage' => $pageCount,
                'perPage' => $paginated->perPage(),
                'current' => $paging['count'] ?? 0,
            ],
            'sort' => $sort,
            'direction' => $direction,
        ];
    }

    /**
     * Build the pager links for the current path and query.
     *
     * @param \Cake\Http\ServerRequest $request Current request
     * @param int $page Current page
     * @param int $pageCount Page count
     * @return array<int, array{url: string|null, label: string, active: bool}> Links
     */
    private function pageLinks(ServerRequest $request, int $page, int $pageCount): array
    {
        $basePath = $request->getPath();
        $baseQuery = $request->getQueryParams();
        unset($baseQuery['page']);

        $window = range(max(1, $page - 4), min($pageCount, $page + 4));
        $links = [
            ['url' => $page > 1 ? $this->pageUrl($basePath, $baseQuery, 1) : null, 'label' => '<< first', 'active' => false],
            ['url' => $page > 1 ? $this->pageUrl($basePath, $baseQuery, $page - 1) : null, 'label' => '< previous', 'active' => false],
        ];
        foreach ($window as $number) {
            $links[] = ['url' => $this->pageUrl($basePath, $baseQuery, $number), 'label' => (string)$number, 'active' => $number === $page];
        }

        $links[] = ['url' => $page < $pageCount ? $this->pageUrl($basePath, $baseQuery, $page + 1) : null, 'label' => 'next >', 'active' => false];
        $links[] = ['url' => $page < $pageCount ? $this->pageUrl($basePath, $baseQuery, $pageCount) : null, 'label' => 'last >>', 'active' => false];

        return $links;
    }

    /**
     * Build one pager URL, preserving the current query.
     *
     * @param string $basePath Current path
     * @param array<string, mixed> $baseQuery Current query without the page
     * @param int $page Target page
     * @return string Page URL
     */
    private function pageUrl(string $basePath, array $baseQuery, int $page): string
    {
        return $basePath . '?' . http_build_query($baseQuery + ['page' => $page]);
    }
}
