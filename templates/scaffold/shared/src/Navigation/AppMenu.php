<?php
declare(strict_types=1);

namespace App\Navigation;

use Crustum\InertiaUI\Navigation\Menu;
use Crustum\InertiaUI\Navigation\MenuBuilderInterface;

/**
 * Application sidebar menu.
 *
 * Single menu for the scaffold. Per-application file: copy and extend freely.
 * No auth conditions here: visibility is decided by the stock authorization
 * engine in `NavigationComponent` and cached per menu + role.
 */
final class AppMenu implements MenuBuilderInterface
{
    /**
     * Define the sidebar tree.
     *
     * @param \Crustum\InertiaUI\Navigation\Menu $menu Empty menu
     * @return \Crustum\InertiaUI\Navigation\Menu Populated menu
     */
    public function build(Menu $menu): Menu
    {
        return $menu
            ->link('Dashboard', ['controller' => 'Dashboard', 'action' => 'index'])
                ->icon('layout-grid');
    }
}
