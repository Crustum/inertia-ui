<?php
declare(strict_types=1);

namespace Crustum\InertiaUI\Navigation;

/**
 * Menu definition contract.
 *
 * Host menus implement this interface. Definitions carry no auth conditions:
 * visibility is decided outside by the stock authorization engine.
 */
interface MenuBuilderInterface
{
    /**
     * Define the menu tree.
     *
     * @param \Crustum\InertiaUI\Navigation\Menu $menu Empty menu
     * @return \Crustum\InertiaUI\Navigation\Menu Populated menu
     */
    public function build(Menu $menu): Menu;
}
