<?php
declare(strict_types=1);

namespace Crustum\InertiaUI\Test\TestCase\Navigation;

use Cake\Cache\Cache;
use Cake\TestSuite\TestCase;
use Crustum\InertiaUI\Navigation\Menu;
use Crustum\InertiaUI\Navigation\MenuBuilderInterface;
use Crustum\InertiaUI\Navigation\Navigation;
use Throwable;

/**
 * Navigation filtering and whole-tree caching test.
 */
final class NavigationTest extends TestCase
{
    /**
     * @inheritDoc
     */
    protected function setUp(): void
    {
        parent::setUp();

        Cache::setConfig('navigation_test', [
            'className' => 'File',
            'path' => CACHE . 'navigation' . DS,
            'prefix' => 'nav_test_' . uniqid() . '_',
            'duration' => '+1 hour',
        ]);
    }

    /**
     * @inheritDoc
     */
    protected function tearDown(): void
    {
        try {
            Cache::drop('navigation_test');
        } catch (Throwable) {
        }

        parent::tearDown();
    }

    /**
     * Denied items vanish, groups survive through allowed children.
     *
     * @return void
     */
    public function testFiltersThroughAuthorizer(): void
    {
        $navigation = new Navigation('navigation_missing_config');
        $tree = $navigation->build($this->builder(), fn(string $href): bool => $href !== '/articles', 'front', 'user');

        $this->assertCount(2, $tree);
        $this->assertSame('/dashboard', $tree[0]['href']);
        $this->assertSame('Settings', $tree[1]['title']);
        $this->assertCount(1, $tree[1]['children']);
        $this->assertSame('/settings/general', $tree[1]['children'][0]['href']);
    }

    /**
     * Second build for the same menu and role performs no authorizer calls.
     *
     * @return void
     */
    public function testCachesWholeTreePerMenuAndRole(): void
    {
        $navigation = new Navigation('navigation_test');
        $calls = 0;
        $authorizer = function (string $href) use (&$calls): bool {
            $calls++;

            return true;
        };

        $first = $navigation->build($this->builder(), $authorizer, 'front', 'user');
        $firstCalls = $calls;
        $this->assertGreaterThan(0, $firstCalls);

        $second = $navigation->build($this->builder(), $authorizer, 'front', 'user');

        $this->assertSame($first, $second);
        $this->assertSame($firstCalls, $calls);

        $navigation->build($this->builder(), $authorizer, 'front', 'admin');

        $this->assertGreaterThan($firstCalls, $calls);
    }

    /**
     * Test menu builder.
     *
     * @return \Crustum\InertiaUI\Navigation\MenuBuilderInterface
     */
    private function builder(): MenuBuilderInterface
    {
        return new class implements MenuBuilderInterface {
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
    }
}
