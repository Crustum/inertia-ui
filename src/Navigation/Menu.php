<?php
declare(strict_types=1);

namespace Crustum\InertiaUI\Navigation;

/**
 * Fluent menu definition.
 *
 * `link()` appends an entry and selects it for the next `icon()` call.
 * `group()` appends a parent entry built by the nested closure.
 */
final class Menu
{
    /**
     * @var array<int, \Crustum\InertiaUI\Navigation\Node> Built entries
     */
    private array $items = [];

    /**
     * @var \Crustum\InertiaUI\Navigation\Node|null Currently selected entry for `icon()`
     */
    private ?Node $current = null;

    /**
     * Append a link entry and select it.
     *
     * @param string $title Visible label
     * @param array<string, mixed>|string $url Cake url array or href string
     * @return $this
     */
    public function link(string $title, array|string $url): self
    {
        $node = new Node($title, $url);
        $this->items[] = $node;
        $this->current = $node;

        return $this;
    }

    /**
     * Set the icon of the last appended entry.
     *
     * @param string $name Icon name key resolved client-side to lucide
     * @return $this
     */
    public function icon(string $name): self
    {
        if ($this->current instanceof Node) {
            $this->current->icon = $name;
        }

        return $this;
    }

    /**
     * Append a parent entry with nested children.
     *
     * @param string $title Visible label
     * @param string $icon Icon name key resolved client-side to lucide
     * @param callable $configure Nested definition receiving a fresh `Menu`
     * @return $this
     */
    public function group(string $title, string $icon, callable $configure): self
    {
        $nested = new self();
        $configure($nested);
        $node = new Node($title, '', $icon, $nested->items);
        $this->items[] = $node;
        $this->current = $node;

        return $this;
    }

    /**
     * Built entries.
     *
     * @return array<int, \Crustum\InertiaUI\Navigation\Node> Entries
     */
    public function items(): array
    {
        return $this->items;
    }
}
