<?php
declare(strict_types=1);

namespace Crustum\InertiaUI\Test\TestCase\Navigation;

use Cake\Controller\ComponentRegistry;
use Cake\Controller\Controller;
use Cake\Event\Event;
use Cake\Http\ServerRequest;
use Cake\TestSuite\TestCase;
use Crustum\InertiaCakephp\Inertia;
use Crustum\InertiaCakephp\Page\PageFactory;
use Crustum\InertiaUI\Controller\Component\NavigationComponent;
use Crustum\InertiaUI\Navigation\Menu;
use Crustum\InertiaUI\Navigation\MenuBuilderInterface;

/**
 * Navigation component sharing test.
 *
 * Lives under `Navigation/` on purpose: `InertiaBakeCommandsTest::tearDown()`
 * wipes the whole `tests/TestCase/Controller/` directory (baked controller
 * test output), so no hand-written test may live there.
 */
final class NavigationComponentTest extends TestCase
{
    /**
     * @inheritDoc
     */
    protected function setUp(): void
    {
        parent::setUp();

        Inertia::setInstance(new PageFactory());
    }

    /**
     * @inheritDoc
     */
    protected function tearDown(): void
    {
        Inertia::setInstance(null);

        parent::tearDown();
    }

    /**
     * Component shares one navigation tree per configured menu.
     *
     * No authorization service is configured in this test, so the component
     * falls back to allowing all items.
     *
     * @return void
     */
    public function testSharesNavigationTrees(): void
    {
        $controller = new Controller(new ServerRequest(['url' => '/']));
        $registry = new ComponentRegistry($controller);
        $frontMenu = new class implements MenuBuilderInterface {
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
                        ->icon('newspaper');
            }
        };
        $component = new NavigationComponent($registry, [
            'menus' => ['front' => $frontMenu],
            'cacheConfig' => 'navigation_missing_config',
        ]);
        $component->beforeRender(new Event('Controller.beforeRender', $controller));

        $shared = Inertia::getInstance()->getShared('navigation');

        $this->assertIsCallable($shared);
        /** @var array<string, array<int, array<string, mixed>>> $trees */
        $trees = $shared();
        $this->assertArrayHasKey('front', $trees);
        $this->assertCount(2, $trees['front']);
        $this->assertSame('/dashboard', $trees['front'][0]['href']);
    }
}
