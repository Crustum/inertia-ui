<?php
declare(strict_types=1);

namespace TestApp;

use Cake\Core\Plugin;
use Cake\Http\BaseApplication;
use Cake\Http\MiddlewareQueue;
use Cake\Routing\RouteBuilder;
use Override;

/**
 * Test application for Crustum/InertiaUI plugin tests.
 */
class Application extends BaseApplication
{
    /**
     * @inheritDoc
     */
    #[Override]
    public function bootstrap(): void
    {
        parent::bootstrap();

        if (!Plugin::isLoaded('Bake')) {
            $this->addPlugin('Bake');
        }

        if (!Plugin::isLoaded('Crustum/InertiaUI')) {
            $this->addPlugin('Crustum/InertiaUI', [
                'bootstrap' => true,
                'routes' => true,
            ]);
        }
    }

    /**
     * @inheritDoc
     */
    #[Override]
    public function routes(RouteBuilder $routes): void
    {
    }

    /**
     * @inheritDoc
     */
    #[Override]
    public function middleware(MiddlewareQueue $middlewareQueue): MiddlewareQueue
    {
        return $middlewareQueue;
    }
}
