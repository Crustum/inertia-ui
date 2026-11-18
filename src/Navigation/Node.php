<?php
declare(strict_types=1);

namespace Crustum\InertiaUI\Navigation;

/**
 * Single menu entry.
 *
 * URL stays in Cake form (`string` href or `array` url for `Router::url()`).
 * The `href` string is resolved once by the `Navigation` service, never here.
 */
final class Node
{
    /**
     * @param string $title Visible label
     * @param array<string, mixed>|string $url Cake url array or href string
     * @param string $icon Icon name key resolved client-side to lucide
     * @param array<int, \Crustum\InertiaUI\Navigation\Node> $children Nested entries
     */
    public function __construct(
        public string $title = '',
        public array|string $url = '',
        public string $icon = '',
        public array $children = [],
    ) {
    }
}
