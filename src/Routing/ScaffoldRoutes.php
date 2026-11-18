<?php
declare(strict_types=1);

namespace Crustum\InertiaUI\Routing;

use Cake\Routing\RouteBuilder;

/**
 * Scaffold route map for host applications.
 *
 * Call once from the host `config/routes.php`, as the first statement of
 * the returned closure, so starter URLs win over same-path defaults:
 *
 * ```php
 * return function (\Cake\Routing\RouteBuilder $routes): void {
 *     \Crustum\InertiaUI\Routing\ScaffoldRoutes::register($routes);
 *     // ... existing routes
 * };
 * ```
 *
 * Starter routes serve the scaffold pages; auth routes point at the host
 * `UsersController` (CakeDC Users actions, no action code copied). Named
 * routes feed Viator (`bin/cake viator routes`) so `@/routes` imports and
 * `.form()` variants resolve. Delete the call once real pages take over.
 * Nothing here is loaded automatically — the host opts in explicitly.
 */
final class ScaffoldRoutes
{
    /**
     * Connect scaffold starter + auth routes onto the builder.
     *
     * @param \Cake\Routing\RouteBuilder $routes Route builder
     * @return void
     */
    public static function register(RouteBuilder $routes): void
    {
        $routes->connect('/', ['controller' => 'Welcome', 'action' => 'index'], ['_name' => 'welcome']);
        $routes->connect('/dashboard', ['controller' => 'Dashboard', 'action' => 'index'], ['_name' => 'dashboard']);
        $routes->connect(
            '/settings',
            ['controller' => 'Settings', 'action' => 'index'],
            ['_name' => 'settings'],
        );
        $routes->connect(
            '/profile',
            ['controller' => 'Users', 'action' => 'profile'],
            ['_name' => 'profile'],
        );
        $routes->connect(
            '/login',
            ['controller' => 'Users', 'action' => 'login', '_method' => ['GET', 'POST']],
            ['_name' => 'login'],
        );
        $routes->connect(
            '/logout',
            ['controller' => 'Users', 'action' => 'logout', '_method' => 'POST'],
            ['_name' => 'logout'],
        );
        $routes->connect(
            '/register',
            ['controller' => 'Users', 'action' => 'register', '_method' => ['GET', 'POST']],
            ['_name' => 'register'],
        );
        $routes->connect(
            '/password/request',
            ['controller' => 'Users', 'action' => 'requestResetPassword', '_method' => ['GET', 'POST']],
            ['_name' => 'password.request'],
        );
        $routes->connect(
            '/password/reset/{token}',
            ['controller' => 'Users', 'action' => 'resetPassword', '_method' => ['GET', 'POST']],
            ['_name' => 'password.reset', 'pass' => ['token']],
        );
        $routes->connect(
            '/password/change',
            ['controller' => 'Users', 'action' => 'changePassword', '_method' => ['GET', 'POST']],
            ['_name' => 'password.change'],
        );
        $routes->connect(
            '/verify-email',
            ['controller' => 'Users', 'action' => 'resendTokenValidation', '_method' => ['GET', 'POST']],
            ['_name' => 'verify.email'],
        );
        $routes->connect(
            '/verify-email/{token}',
            ['controller' => 'Users', 'action' => 'validateEmail'],
            ['_name' => 'verify.token', 'pass' => ['token']],
        );

        /*
         * Plugin-style URLs (`/users/*`). CakeDC generates these for emailed
         * links (validation, password reset) and external callers bookmark
         * them, so they must keep working with the plugin routes disabled.
         * They resolve to the same host actions as above; the pretty names
         * stay canonical because these come last and carry no `_name`.
         */
        $routes->connect(
            '/users/login',
            ['controller' => 'Users', 'action' => 'login', '_method' => ['GET', 'POST']],
        );
        $routes->connect(
            '/users/logout',
            ['controller' => 'Users', 'action' => 'logout', '_method' => 'POST'],
        );
        $routes->connect(
            '/users/register',
            ['controller' => 'Users', 'action' => 'register', '_method' => ['GET', 'POST']],
        );
        $routes->connect(
            '/users/request-reset-password',
            ['controller' => 'Users', 'action' => 'requestResetPassword', '_method' => ['GET', 'POST']],
        );
        $routes->connect(
            '/users/reset-password/{token}',
            ['controller' => 'Users', 'action' => 'resetPassword', '_method' => ['GET', 'POST']],
            ['pass' => ['token']],
        );
        $routes->connect(
            '/users/change-password',
            ['controller' => 'Users', 'action' => 'changePassword', '_method' => ['GET', 'POST']],
        );
        $routes->connect(
            '/users/resend-token-validation',
            ['controller' => 'Users', 'action' => 'resendTokenValidation', '_method' => ['GET', 'POST']],
        );
        $routes->connect(
            '/users/validate-email/{token}',
            ['controller' => 'Users', 'action' => 'validateEmail'],
            ['pass' => ['token']],
        );
    }
}
