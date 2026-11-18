<?php
declare(strict_types=1);

namespace Crustum\InertiaUI\Test\TestCase\Navigation;

use Cake\TestSuite\TestCase;
use Crustum\InertiaUI\Navigation\Menu;
use Crustum\InertiaUI\Navigation\MenuBuilderInterface;

/**
 * Fluent menu builder test.
 */
final class MenuTest extends TestCase
{
    /**
     * Links chain icons and groups nest children.
     *
     * @return void
     */
    public function testFluentLinksAndGroups(): void
    {
        $builder = new class implements MenuBuilderInterface {
            /**
             * Define the menu tree.
             *
             * @param \Crustum\InertiaUI\Navigation\Menu $menu Empty menu
             * @return \Crustum\InertiaUI\Navigation\Menu Populated menu
             */
            public function build(Menu $menu): Menu
            {
                return $menu
                    ->link('Dashboard', '/dashboard')
                        ->icon('layout-grid')
                    ->link('Articles', '/articles')
                        ->icon('newspaper')
                    ->group('Settings', 'settings', fn(Menu $group): Menu => $group
                        ->link('General', '/settings/general')
                            ->icon('sliders'));
            }
        };

        $items = $builder->build(new Menu())->items();

        $this->assertCount(3, $items);
        $this->assertSame('Dashboard', $items[0]->title);
        $this->assertSame('/dashboard', $items[0]->url);
        $this->assertSame('layout-grid', $items[0]->icon);
        $this->assertSame('Articles', $items[1]->title);
        $this->assertSame('newspaper', $items[1]->icon);
        $this->assertSame('Settings', $items[2]->title);
        $this->assertCount(1, $items[2]->children);
        $this->assertSame('General', $items[2]->children[0]->title);
    }
}
