<?php
declare(strict_types=1);

namespace Crustum\InertiaUI\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Crustum\InertiaCakephp\Error\InertiaExceptionRenderer;
use Crustum\InertiaUI\Routing\ScaffoldRoutes;
use FilesystemIterator;
use Override;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * Scaffold a minimal Inertia frontend runtime for one platform.
 *
 * Copies the curated skeleton (platform frontend from
 * `templates/scaffold/{vue,react,svelte}/` plus the platform-agnostic PHP
 * runtime from `templates/scaffold/shared/`)
 * into the host application: entry, layout, helpers, types, one demo page,
 * reserved `routes/` dir, `package.json`, `vite.config.ts`, `tsconfig.json`.
 * Never overwrites without `--force`.
 */
class InertiaScaffoldCommand extends Command
{
    /**
     * Platforms with a shipped skeleton.
     *
     * @var array<int, string>
     */
    protected const array PLATFORMS = ['vue', 'react'];

    /**
     * @inheritDoc
     */
    #[Override]
    public static function defaultName(): string
    {
        return 'inertia scaffold';
    }

    /**
     * @inheritDoc
     */
    #[Override]
    public static function getDescription(): string
    {
        return 'Scaffold a minimal Inertia frontend runtime (entry, layout, helpers, demo page)';
    }

    /**
     * @inheritDoc
     */
    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription(static::getDescription())
            ->addOption('platform', [
                'short' => 'p',
                'help' => 'Frontend platform (vue; react and svelte follow in U6)',
                'default' => 'vue',
            ])
            ->addOption('force', [
                'short' => 'f',
                'boolean' => true,
                'help' => 'Overwrite existing files',
            ])
            ->addOption('path', [
                'help' => 'Base application path (defaults to ROOT)',
            ]);
    }

    /**
     * @inheritDoc
     */
    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        $platform = (string)$this->args->getOption('platform');
        if (!in_array($platform, self::PLATFORMS, true)) {
            $io->error(sprintf(
                'Platform "%s" is not scaffolded yet (available: %s).',
                $platform,
                implode(', ', self::PLATFORMS),
            ));

            return static::CODE_ERROR;
        }

        $path = $this->args->getOption('path');
        $base = is_string($path) && $path !== ''
            ? rtrim(str_replace('\\', '/', $path), '/')
            : rtrim(str_replace('\\', '/', (string)ROOT), '/');

        $force = (bool)$this->args->getOption('force');
        $written = 0;
        $skipped = 0;
        foreach ($this->manifest($platform) as $relative) {
            if (str_ends_with($relative, '/')) {
                [$w, $s] = $this->copyTree($platform, $relative, $base, $force, $io);
                if ($w === null) {
                    return static::CODE_ERROR;
                }

                $written += $w;
                $skipped += $s;
                continue;
            }

            $destination = $base . '/' . $relative;
            if (is_file($destination) && !$force) {
                $skipped++;
                continue;
            }

            $source = $this->templatePath($platform, $relative);
            if (!is_file($source)) {
                $io->error(sprintf('Missing scaffold template: %s', $relative));

                return static::CODE_ERROR;
            }

            $dir = dirname($destination);
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            file_put_contents($destination, (string)file_get_contents($source));
            $written++;
        }

        $io->out(sprintf('[InertiaUI] Scaffolded %s platform in %s', $platform, $base));
        $io->out(sprintf('  written: %d, skipped (use --force to overwrite): %d', $written, $skipped));
        $io->out('Next steps:');
        $io->out('  1. npm install');
        $io->out('  2. Load plugins in config/plugins.php in this order: CakeDC/Users (bootstrap: true, routes: false), then Crustum/InertiaCakephp and Crustum/InertiaUI after it — Inertia middleware must wrap the queue after AuthenticationMiddleware.');
        $io->out('  3. Register scaffold routes first thing in config/routes.php:');
        $io->out('       \\' . ScaffoldRoutes::class . '::register($routes);');
        $io->out('  4. Point CakeDC URLs at the host controller in config/bootstrap.php (before plugin bootstraps):');
        $io->out("       Configure::write('Users.controller', 'Users');");
        $io->out("       Configure::write('Users.config', ['users']);");
        $io->out('  5. bin/cake viator routes --with-form');
        $io->out('  6. bin/cake migrations migrate -p CakeDC/Users');
        $io->out('  7. Error.exceptionRenderer => ' . InertiaExceptionRenderer::class . '::class in config/app.php');
        $io->out('  8. Wire the menu in src/Controller/AppController.php::initialize():');
        $io->out("       \$this->loadComponent('Crustum/InertiaUI.Navigation', ['menus' => ['front' => \\App\\Navigation\\AppMenu::class]]);");
        $io->out('  9. Boot the app and open /, /dashboard, /settings, /login');

        return static::CODE_SUCCESS;
    }

    /**
     * Platform-agnostic skeleton files (PHP controllers, navigation, view,
     * CakePHP templates, plugin config), relative to the app base. Sourced
     * from `templates/scaffold/shared/` and emitted for every platform.
     *
     * @var array<int, string>
     */
    public const array SHARED_FILES = [
        'config/permissions.php',
        'config/users.php',
        'templates/Inertia/app.php',
        'templates/layout/inertia.php',
        'src/Controller/WelcomeController.php',
        'src/Controller/DashboardController.php',
        'src/Controller/SettingsController.php',
        'src/Controller/UsersController.php',
        'src/Navigation/AppMenu.php',
        'src/View/AppView.php',
    ];

    /**
     * Skeleton files for a platform, relative to the app base.
     *
     * @param string $platform Platform
     * @return array<int, string>
     */
    protected function manifest(string $platform): array
    {
        return array_merge(static::SHARED_FILES, $this->platformManifest($platform));
    }

    /**
     * Platform-owned skeleton files (frontend runtime only), relative to the
     * app base. Sourced from `templates/scaffold/{platform}/`.
     *
     * @param string $platform Platform
     * @return array<int, string>
     */
    protected function platformManifest(string $platform): array
    {
        if ($platform === 'react') {
            return [
                'package.json',
                'vite.config.ts',
                'tsconfig.json',
                'resources/css/app.css',
                'resources/js/app.tsx',
                'resources/js/ssr.tsx',
                'resources/js/layouts/app-layout.tsx',
                'resources/js/layouts/auth-layout.tsx',
                'resources/js/layouts/auth/auth-simple-layout.tsx',
                'resources/js/layouts/auth/auth-card-layout.tsx',
                'resources/js/layouts/auth/auth-split-layout.tsx',
                'resources/js/lib/utils.ts',
                'resources/js/lib/inertia-app.ts',
                'resources/js/lib/nav-icons.ts',
                'resources/js/hooks/use-appearance.tsx',
                'resources/js/hooks/use-initials.tsx',
                'resources/js/hooks/use-current-url.ts',
                'resources/js/hooks/use-date-time.ts',
                'resources/js/hooks/use-field.ts',
                'resources/js/hooks/use-precognition.ts',
                'resources/js/hooks/use-breadcrumbs.ts',
                'resources/js/hooks/use-flash-toast.ts',
                'resources/js/hooks/use-clipboard.ts',
                'resources/js/hooks/use-mobile.tsx',
                'resources/js/hooks/use-mobile-navigation.ts',
                'resources/js/types/index.ts',
                'resources/js/types/auth.ts',
                'resources/js/types/form.ts',
                'resources/js/types/ui.ts',
                'resources/js/types/navigation.ts',
                'resources/js/types/pagination.ts',
                'resources/js/types/global.d.ts',
                'resources/js/types/vite-env.d.ts',
                'resources/js/pages/welcome.tsx',
                'resources/js/pages/dashboard.tsx',
                'resources/js/pages/error.tsx',
                'resources/js/pages/error404.tsx',
                'resources/js/pages/error500.tsx',
                'resources/js/pages/settings/profile.tsx',
                'resources/js/pages/users/login.tsx',
                'resources/js/pages/users/register.tsx',
                'resources/js/pages/users/request-reset-password.tsx',
                'resources/js/pages/users/resend-token-validation.tsx',
                'resources/js/pages/users/change-password.tsx',
                'resources/js/pages/users/profile.tsx',
                'resources/js/components/app-logo.tsx',
                'resources/js/components/app-logo-icon.tsx',
                'resources/js/components/app-shell.tsx',
                'resources/js/components/app-content.tsx',
                'resources/js/components/app-sidebar.tsx',
                'resources/js/components/app-sidebar-header.tsx',
                'resources/js/components/client-only.tsx',
                'resources/js/components/app-header.tsx',
                'resources/js/components/heading.tsx',
                'resources/js/components/input-error.tsx',
                'resources/js/components/text-link.tsx',
                'resources/js/components/password-input.tsx',
                'resources/js/components/breadcrumbs.tsx',
                'resources/js/components/nav-main.tsx',
                'resources/js/components/nav-footer.tsx',
                'resources/js/components/nav-user.tsx',
                'resources/js/components/user-menu-content.tsx',
                'resources/js/components/form-token-inputs.tsx',
                'resources/js/components/form-checkbox.tsx',
                'resources/js/components/user-info.tsx',
                'resources/js/components/alert-error.tsx',
                'resources/js/components/appearance-tabs.tsx',
                'resources/js/components/table/sort-link.tsx',
                'resources/js/components/table/table-container.tsx',
                'resources/js/components/table/delete-button.tsx',
                'resources/js/components/table/pagination.tsx',
                'resources/js/components/var-node.tsx',
                'resources/js/components/ui/',
                'resources/js/layouts/app/app-sidebar-layout.tsx',
                'resources/js/layouts/app/app-header-layout.tsx',
                'resources/js/routes/index.ts',
            ];
        }

        if ($platform !== 'vue') {
            return [];
        }

        return [
            'package.json',
            'vite.config.ts',
            'tsconfig.json',
            'resources/css/app.css',
            'resources/js/app.ts',
            'resources/js/ssr.ts',
            'resources/js/layouts/AppLayout.vue',
            'resources/js/layouts/AuthLayout.vue',
            'resources/js/layouts/auth/AuthSimpleLayout.vue',
            'resources/js/layouts/auth/AuthCardLayout.vue',
            'resources/js/layouts/auth/AuthSplitLayout.vue',
            'resources/js/lib/utils.ts',
            'resources/js/lib/flashToast.ts',
            'resources/js/lib/inertiaApp.ts',
            'resources/js/lib/navIcons.ts',
            'resources/js/composables/useAppearance.ts',
            'resources/js/composables/useInitials.ts',
            'resources/js/composables/useCurrentUrl.ts',
            'resources/js/composables/useDateTime.ts',
            'resources/js/composables/useField.ts',
            'resources/js/composables/usePrecognition.ts',
            'resources/js/types/index.ts',
            'resources/js/types/auth.ts',
            'resources/js/types/form.ts',
            'resources/js/types/ui.ts',
            'resources/js/types/navigation.ts',
            'resources/js/types/pagination.ts',
            'resources/js/types/global.d.ts',
            'resources/js/types/vue-shims.d.ts',
            'resources/js/pages/Welcome.vue',
            'resources/js/pages/Dashboard.vue',
            'resources/js/pages/Error.vue',
            'resources/js/pages/Error404.vue',
            'resources/js/pages/Error500.vue',
            'resources/js/pages/settings/Profile.vue',
            'resources/js/pages/users/Login.vue',
            'resources/js/pages/users/Register.vue',
            'resources/js/pages/users/RequestResetPassword.vue',
            'resources/js/pages/users/ResendTokenValidation.vue',
            'resources/js/pages/users/ChangePassword.vue',
            'resources/js/pages/users/Profile.vue',
            'resources/js/components/AppLogo.vue',
            'resources/js/components/AppLogoIcon.vue',
            'resources/js/components/AppShell.vue',
            'resources/js/components/AppContent.vue',
            'resources/js/components/AppSidebar.vue',
            'resources/js/components/AppSidebarHeader.vue',
            'resources/js/components/ClientOnly.vue',
            'resources/js/components/AppHeader.vue',
            'resources/js/components/Heading.vue',
            'resources/js/components/InputError.vue',
            'resources/js/components/TextLink.vue',
            'resources/js/components/PlaceholderPattern.vue',
            'resources/js/components/Breadcrumbs.vue',
            'resources/js/components/NavMain.vue',
            'resources/js/components/NavFooter.vue',
            'resources/js/components/NavUser.vue',
            'resources/js/components/UserMenuContent.vue',
            'resources/js/components/FormTokenInputs.vue',
            'resources/js/components/FormCheckbox.vue',
            'resources/js/components/UserInfo.vue',
            'resources/js/components/PasswordInput.vue',
            'resources/js/components/AlertError.vue',
            'resources/js/components/AppearanceTabs.vue',
            'resources/js/components/table/SortLink.vue',
            'resources/js/components/table/TableContainer.vue',
            'resources/js/components/table/DeleteButton.vue',
            'resources/js/components/table/Pagination.vue',
            'resources/js/components/VarNode.vue',
            'resources/js/components/ui/',
            'resources/js/layouts/app/AppSidebarLayout.vue',
            'resources/js/layouts/app/AppHeaderLayout.vue',
            'resources/js/routes/index.ts',
        ];
    }

    /**
     * Copy a template directory recursively (manifest entries with trailing `/`).
     *
     * @param string $platform Platform
     * @param string $relative Relative directory path with trailing slash
     * @param string $base Application base path
     * @param bool $force Overwrite existing files
     * @param \Cake\Console\ConsoleIo $io IO
     * @return array{0: int|null, 1: int} Written and skipped counts; null written on error
     */
    protected function copyTree(
        string $platform,
        string $relative,
        string $base,
        bool $force,
        ConsoleIo $io,
    ): array {
        $sourceDir = rtrim($this->templatePath($platform, $relative), DIRECTORY_SEPARATOR);
        if (!is_dir($sourceDir)) {
            $io->error(sprintf('Missing scaffold template dir: %s', $relative));

            return [null, 0];
        }

        $written = 0;
        $skipped = 0;
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($sourceDir, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::LEAVES_ONLY,
        );
        /** @var \SplFileInfo $file */
        foreach ($iterator as $file) {
            $sub = substr($file->getPathname(), strlen($sourceDir) + 1);
            $sub = str_replace(DIRECTORY_SEPARATOR, '/', $sub);
            $destination = $base . '/' . $relative . $sub;
            if (is_file($destination) && !$force) {
                $skipped++;
                continue;
            }

            $dir = dirname($destination);
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            file_put_contents($destination, (string)file_get_contents($file->getPathname()));
            $written++;
        }

        return [$written, $skipped];
    }

    /**
     * Absolute template path for a skeleton file. Platform templates win;
     * anything not overridden there falls back to `templates/scaffold/shared/`.
     *
     * @param string $platform Platform
     * @param string $relative Relative file path
     * @return string
     */
    protected function templatePath(string $platform, string $relative): string
    {
        $base = dirname(__DIR__, 2) . DS . 'templates' . DS . 'scaffold';
        $platformPath = $base . DS . $platform . DS . str_replace('/', DS, $relative);
        if (is_file($platformPath) || is_dir($platformPath)) {
            return $platformPath;
        }

        return $base . DS . 'shared' . DS . str_replace('/', DS, $relative);
    }
}
