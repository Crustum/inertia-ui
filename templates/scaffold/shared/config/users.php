<?php
declare(strict_types=1);

/**
 * Application-level CakeDC Users overrides (partial).
 *
 * Loaded through `Users.config` (see `config/bootstrap.php`) right after the
 * plugin defaults, so only the keys below win — everything else stays on the
 * vendor defaults. In particular this repoints every hardcoded plugin login
 * URL at the host named route, which is what allows the plugin routes to
 * stay disabled (`'CakeDC/Users' => ['routes' => false]` in
 * `config/plugins.php`).
 */
return [
    'Users' => [
        // Host controller (extends the plugin one). Must live here, not in
        // `config/bootstrap.php`: the plugin bootstrap loads its own
        // defaults afterwards and would overwrite a plain write.
        'controller' => 'Users',
    ],
    'Auth' => [
        'Authenticators' => [
            'Form' => [
                'loginUrl' => ['_name' => 'login'],
            ],
            'Cookie' => [
                'loginUrl' => ['_name' => 'login'],
            ],
        ],
        'AuthorizationMiddleware' => [
            'unauthorizedHandler' => [
                'className' => 'CakeDC/Users.DefaultRedirect',
                'url' => ['_name' => 'login'],
            ],
        ],
    ],
];
