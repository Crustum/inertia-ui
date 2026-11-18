<?php
declare(strict_types=1);

namespace Crustum\InertiaUI\Controller\Component;

use Cake\Controller\Component;
use Cake\Core\Configure;
use Cake\Event\EventInterface;
use Cake\Http\ServerRequest;
use Cake\Utility\Hash;
use CakeDC\Auth\Traits\IsAuthorizedTrait;
use Crustum\InertiaCakephp\Inertia;
use Crustum\InertiaUI\Navigation\MenuBuilderInterface;
use Crustum\InertiaUI\Navigation\Navigation;
use Throwable;

/**
 * Shares the filtered navigation tree as the `navigation` prop.
 *
 * Opt-in from the host `AppController::initialize()`:
 * `$this->loadComponent('Crustum/InertiaUI.Navigation', ['menus' => ['front' => AppMenu::class]])`.
 * Builders stay auth-free; filtering runs through this component own
 * `IsAuthorizedTrait::isAuthorized()`, one cached tree per menu + role.
 * Logged-out visitors share one role-less entry (the `bypassAuth` subset).
 */
final class NavigationComponent extends Component
{
    use IsAuthorizedTrait;

    /**
     * @var array<string, mixed> Default configuration
     */
    protected array $_defaultConfig = [
        'menus' => [],
        'cacheConfig' => 'default',
        'roleField' => 'role',
    ];

    /**
     * Current request for the authorization trait.
     *
     * @return \Cake\Http\ServerRequest Current request
     */
    public function getRequest(): ServerRequest
    {
        return $this->getController()->getRequest();
    }

    /**
     * Share the navigation tree before rendering.
     *
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event Before render event
     * @return void
     */
    public function beforeRender(EventInterface $event): void
    {
        $menus = (array)$this->getConfig('menus');
        if ($menus === []) {
            return;
        }

        $role = $this->role($this->getRequest()->getAttribute('identity'));
        $navigation = new Navigation((string)$this->getConfig('cacheConfig'));

        Inertia::getInstance()->share('navigation', function () use ($menus, $navigation, $role): array {
            $trees = [];
            foreach ($menus as $name => $class) {
                $trees[$name] = $navigation->build($this->builder($class), $this->authorizer(), (string)$name, $role);
            }

            return $trees;
        });
    }

    /**
     * Resolve a menu builder class.
     *
     * @param object|class-string<\Crustum\InertiaUI\Navigation\MenuBuilderInterface> $class Builder class or instance
     * @return \Crustum\InertiaUI\Navigation\MenuBuilderInterface Builder
     */
    private function builder(object|string $class): MenuBuilderInterface
    {
        if ($class instanceof MenuBuilderInterface) {
            return $class;
        }

        /** @var class-string<\Crustum\InertiaUI\Navigation\MenuBuilderInterface> $class */
        return new $class();
    }

    /**
     * Authorizer through the stock engine.
     *
     * @return callable `fn(string $href): bool`
     */
    private function authorizer(): callable
    {
        return function (string $href): bool {
            try {
                return $this->isAuthorized($href);
            } catch (Throwable) {
                return (bool)Configure::read('InertiaUI.navigation.allowWithoutAuthorizer', true);
            }
        };
    }

    /**
     * Authenticated role for the cache key.
     *
     * Returns `null` for logged-out visitors: they share one role-less entry
     * (the `bypassAuth` subset), there is no guest role in the auth engine.
     *
     * @param mixed $identity Request identity
     * @return string|null Role name, `null` for logged-out visitors
     */
    private function role(mixed $identity): ?string
    {
        if (!is_object($identity) || !method_exists($identity, 'getOriginalData')) {
            return null;
        }

        $data = $identity->getOriginalData();
        if (!is_array($data)) {
            return null;
        }

        $role = Hash::get($data, (string)$this->getConfig('roleField'));

        return is_string($role) && $role !== '' ? $role : null;
    }
}
