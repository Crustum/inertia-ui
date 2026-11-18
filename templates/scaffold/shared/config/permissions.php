<?php
declare(strict_types=1);

use Cake\Http\ServerRequest;
use Cake\Utility\Hash;
use CakeDC\Users\Model\Table\UsersTable;

/**
 * RBAC permissions for the scaffolded Inertia + CakeDC Users setup.
 *
 * Host-owned copy of the CakeDC Users defaults: every vendor rule is kept
 * verbatim (2FA, social, admin-CRUD actions stay covered), extended with
 * rules for the host `App\Controller\UsersController` (connected by
 * `Crustum\InertiaUI\Routing\ScaffoldRoutes::register()`). Scaffold routes
 * carry no `plugin` param, so the vendor `plugin => CakeDC/Users` rules never
 * match them — the `plugin => false` rules below cover the host controller.
 * Without them every logged-out auth page is denied and the authorization
 * handler redirects to `/login?redirect=...` in an infinite loop.
 *
 * Loaded automatically on first RBAC check (`autoload_config => permissions`),
 * no bootstrap wiring needed. Edit freely. Rules are evaluated top-down,
 * first match wins.
 */
return [
    'CakeDC/Auth.permissions' => [
        //all bypass
        [
            'prefix' => false,
            'plugin' => 'CakeDC/Users',
            'controller' => 'Users',
            'action' => [
                // LoginTrait
                'socialLogin',
                'login',
                'logout',
                'socialEmail',
                'verify',
                // RegisterTrait
                'register',
                'validateEmail',
                // PasswordManagementTrait used in RegisterTrait
                'changePassword',
                'resetPassword',
                'requestResetPassword',
                // UserValidationTrait used in PasswordManagementTrait
                'resendTokenValidation',
                'linkSocial',
                //Webauthn2fa actions
                'webauthn2fa',
                'webauthn2faRegister',
                'webauthn2faRegisterOptions',
                'webauthn2faAuthenticate',
                'webauthn2faAuthenticateOptions',
                'requestLoginLink',
                'sendLoginLink',
                'singleTokenLogin',
            ],
            'bypassAuth' => true,
        ],
        // Public Inertia auth pages on the host controller (no plugin param,
        // so the rule above never matches — `plugin => false` targets them).
        [
            'prefix' => false,
            'plugin' => false,
            'controller' => 'Users',
            'action' => [
                'login',
                'logout',
                'register',
                'validateEmail',
                'changePassword',
                'resetPassword',
                'requestResetPassword',
                'resendTokenValidation',
            ],
            'bypassAuth' => true,
        ],
        [
            'prefix' => false,
            'plugin' => 'CakeDC/Users',
            'controller' => 'SocialAccounts',
            'action' => [
                'validateAccount',
                'resendValidation',
            ],
            'bypassAuth' => true,
        ],
        //admin role allowed to all the things
        [
            'role' => UsersTable::ROLE_ADMIN,
            'prefix' => '*',
            'extension' => '*',
            'plugin' => '*',
            'controller' => '*',
            'action' => '*',
        ],
        //specific actions allowed for the all roles in Users plugin
        [
            'role' => '*',
            'plugin' => 'CakeDC/Users',
            'controller' => 'Users',
            'action' => ['profile', 'logout', 'linkSocial', 'callbackLinkSocial'],
        ],
        // Logged-in users on the host controller (password change while
        // authenticated, profile pages of the users track phase 2).
        [
            'role' => '*',
            'prefix' => false,
            'plugin' => false,
            'controller' => 'Users',
            'action' => ['changePassword', 'profile', 'edit'],
        ],
        [
            'role' => '*',
            'plugin' => 'CakeDC/Users',
            'controller' => 'Users',
            'action' => 'resetOneTimePasswordAuthenticator',
            'allowed' => function (array $user, $role, ServerRequest $request) {
                $userId = Hash::get($request->getAttribute('params'), 'pass.0');
                if (!empty($userId) && !empty($user)) {
                    return $userId === $user['id'];
                }

                return false;
            },
        ],
        //all roles allowed to Pages/display
        [
            'role' => '*',
            'controller' => 'Pages',
            'action' => 'display',
        ],
        [
            'role' => '*',
            'plugin' => 'DebugKit',
            'controller' => '*',
            'action' => '*',
            'bypassAuth' => true,
        ],
    ],
];
