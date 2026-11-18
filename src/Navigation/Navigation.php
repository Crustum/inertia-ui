<?php
declare(strict_types=1);

namespace Crustum\InertiaUI\Navigation;

use Cake\Cache\Cache;
use Cake\Core\Configure;
use Cake\Routing\Router;
use Closure;
use ReflectionFunction;

/**
 * Renderless navigation builder with stock-engine filtering.
 *
 * Each menu definition is resolved to `href`s, filtered per item through
 * the caller-supplied authorizer (normally `IsAuthorizedTrait::isAuthorized()`),
 * and cached as one whole tree per `menu + role`. Groups without an own URL
 * survive when at least one child survives.
 */
final class Navigation
{
    /**
     * @param string $cacheConfig Cake Cache config name
     * @param callable|null $urlResolver Optional `fn(array|string $url): string` href resolver
     */
    public function __construct(
        private string $cacheConfig = 'default',
        private mixed $urlResolver = null,
    ) {
    }

    /**
     * Build the filtered menu tree.
     *
     * Logged-out visitors pass `null` and share one role-less entry (the
     * `bypassAuth` subset from the stock engine). Authenticated callers pass
     * their role and get one entry per role.
     *
     * @param \Crustum\InertiaUI\Navigation\MenuBuilderInterface $builder Menu definition
     * @param callable $isAuthorized Authorizer `fn(string $href): bool`
     * @param string $menu Menu name for the cache key (`front`, `admin`)
     * @param string|null $role Authenticated role, `null` for logged-out visitors
     * @return array<int, array{title: string, href: string, icon: string, children: array<int, mixed>}> Filtered tree
     */
    public function build(
        MenuBuilderInterface $builder,
        callable $isAuthorized,
        string $menu = 'front',
        ?string $role = null,
    ): array {
        $raw = $builder->build(new Menu())->items();
        $definitionHash = md5(serialize($this->signature($raw)) . '|' . serialize($this->fingerprint(Configure::read('CakeDC/Auth.permissions'))));
        $subject = $role === null ? $definitionHash : $role . '|' . $definitionHash;
        $key = 'navigation_' . preg_replace('/[^a-z0-9_]/i', '_', $menu) . '_' . md5($subject);

        if ($this->cacheUsable()) {
            /** @var array<int, array{title: string, href: string, icon: string, children: array<int, mixed>}> $cached */
            $cached = Cache::remember($key, fn(): array => $this->filter($raw, $isAuthorized), $this->cacheConfig);

            return $cached;
        }

        return $this->filter($raw, $isAuthorized);
    }

    /**
     * Check whether the configured Cake Cache backend is usable.
     *
     * @return bool
     */
    private function cacheUsable(): bool
    {
        return in_array($this->cacheConfig, Cache::configured(), true);
    }

    /**
     * Filter raw nodes through the authorizer.
     *
     * @param array<int, \Crustum\InertiaUI\Navigation\Node> $nodes Raw nodes
     * @param callable $isAuthorized Authorizer `fn(string $href): bool`
     * @return array<int, array{title: string, href: string, icon: string, children: array<int, mixed>}> Filtered tree
     */
    private function filter(array $nodes, callable $isAuthorized): array
    {
        $out = [];
        foreach ($nodes as $node) {
            $children = $this->filter($node->children, $isAuthorized);
            $href = $this->href($node->url);
            if ($href === '') {
                if ($children !== []) {
                    $out[] = ['title' => $node->title, 'href' => '', 'icon' => $node->icon, 'children' => $children];
                }

                continue;
            }

            if ($isAuthorized($href) || $children !== []) {
                $out[] = ['title' => $node->title, 'href' => $href, 'icon' => $node->icon, 'children' => $children];
            }
        }

        return $out;
    }

    /**
     * Resolve a node URL to an href string.
     *
     * @param array<string, mixed>|string $url Cake url array or href string
     * @return string Href
     */
    private function href(array|string $url): string
    {
        if (is_string($url)) {
            return $url;
        }

        if ($this->urlResolver !== null) {
            return (string)($this->urlResolver)($url);
        }

        return Router::url($url);
    }

    /**
     * Stable signature of the raw definition for the cache key.
     *
     * @param array<int, \Crustum\InertiaUI\Navigation\Node> $nodes Raw nodes
     * @return array<int, array<string, mixed>> Signature
     */
    private function signature(array $nodes): array
    {
        $out = [];
        foreach ($nodes as $node) {
            $out[] = [
                'title' => $node->title,
                'url' => $node->url,
                'icon' => $node->icon,
                'children' => $this->signature($node->children),
            ];
        }

        return $out;
    }

    /**
     * Make a config value serializable for the cache key.
     *
     * Permission rules may carry `allowed` closures, which `serialize()`
     * rejects. Closures collapse to their source location plus the defining
     * file mtime, so rule edits — including callback bodies — still produce
     * a new key. Other objects collapse to their class name.
     *
     * @param mixed $value Config value
     * @return mixed Serializable fingerprint
     */
    private function fingerprint(mixed $value): mixed
    {
        if ($value instanceof Closure) {
            $reflection = new ReflectionFunction($value);
            $file = $reflection->getFileName();
            $mtime = is_string($file) && is_file($file) ? (int)filemtime($file) : 0;

            return '[closure@' . $file . ':' . $reflection->getStartLine() . '-' . $reflection->getEndLine() . '@' . $mtime . ']';
        }

        if (is_array($value)) {
            $out = [];
            foreach ($value as $key => $item) {
                $out[$key] = $this->fingerprint($item);
            }

            return $out;
        }

        if (is_object($value)) {
            return '[object:' . $value::class . ']';
        }

        return $value;
    }
}
