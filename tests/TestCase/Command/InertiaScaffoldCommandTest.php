<?php
declare(strict_types=1);

namespace Crustum\InertiaUI\Test\TestCase\Command;

use Cake\Console\TestSuite\ConsoleIntegrationTestTrait;
use Cake\Http\ServerRequest;
use Cake\Routing\Router;
use Cake\TestSuite\TestCase;
use Crustum\InertiaUI\Command\InertiaScaffoldCommand;
use Crustum\InertiaUI\Routing\ScaffoldRoutes;
use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use TestApp\Application;

/**
 * Inertia scaffold command test.
 */
class InertiaScaffoldCommandTest extends TestCase
{
    use ConsoleIntegrationTestTrait;

    /**
     * Output directory for the scaffolded skeleton.
     *
     * @var string
     */
    protected string $outDir = '';

    /**
     * @inheritDoc
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->configApplication(Application::class, [CONFIG]);
        $this->outDir = TMP . 'inertia-scaffold' . DS;
    }

    /**
     * @inheritDoc
     */
    protected function tearDown(): void
    {
        $this->removeDir($this->outDir);

        parent::tearDown();
    }

    /**
     * The command scaffolds the vue skeleton without touching existing files.
     *
     * @return void
     */
    public function testScaffoldWritesVueSkeleton(): void
    {
        $this->exec('inertia scaffold --path ' . escapeshellarg($this->outDir));

        $this->assertExitSuccess();

        foreach ($this->expectedFiles() as $relative) {
            $this->assertFileExists($this->outDir . $relative, $relative);
        }

        $entry = (string)file_get_contents($this->outDir . 'resources' . DS . 'js' . DS . 'app.ts');
        $this->assertStringContainsString('createInertiaApp', $entry);
        $this->assertStringContainsString('initializeTheme', $entry);
        $this->assertStringContainsString('initializeFlashToast', $entry);
        $this->assertStringContainsString('lib/inertiaApp', $entry);

        $shared = (string)file_get_contents($this->outDir . 'resources' . DS . 'js' . DS . 'lib' . DS . 'inertiaApp.ts');
        $this->assertStringContainsString('AuthLayout', $shared);
        $this->assertStringContainsString('BARE_PAGES', $shared);
        $this->assertStringContainsString("'Users/Login'", $shared);
        $this->assertStringContainsString("'Users/Register'", $shared);

        $ssrEntry = (string)file_get_contents($this->outDir . 'resources' . DS . 'js' . DS . 'ssr.ts');
        $this->assertStringContainsString('createServer', $ssrEntry);
        $this->assertStringContainsString('renderToString', $ssrEntry);
        $this->assertStringContainsString('resetBreadcrumbs', $ssrEntry);
        $this->assertStringNotContainsString('document.', $ssrEntry);

        $package = (string)file_get_contents($this->outDir . 'package.json');
        $this->assertStringContainsString('"@inertiajs/vue3"', $package);
        $this->assertStringContainsString('"build:ssr"', $package);
        $this->assertStringNotContainsString('laravel-vite-plugin', $package);

        $types = (string)file_get_contents(
            $this->outDir . 'resources' . DS . 'js' . DS . 'types' . DS . 'auth.ts',
        );
        $this->assertStringContainsString('user: User | null', $types);
        $this->assertStringNotContainsString('@chisel', $types);

        $layout = (string)file_get_contents(
            $this->outDir . 'templates' . DS . 'layout' . DS . 'inertia.php',
        );
        $this->assertStringContainsString('appearance', $layout);
        $this->assertStringContainsString('manifest.json', $layout);
        $this->assertStringContainsString('@vite/client', $layout);

        $rootView = (string)file_get_contents(
            $this->outDir . 'templates' . DS . 'Inertia' . DS . 'app.php',
        );
        $this->assertStringContainsString('$this->Inertia->root(', $rootView);
        $this->assertStringNotContainsString('<div id="app"></div>', $rootView);

        $welcome = (string)file_get_contents(
            $this->outDir . 'resources' . DS . 'js' . DS . 'pages' . DS . 'Welcome.vue',
        );
        $this->assertStringContainsString("from '@/routes'", $welcome);
        $this->assertStringNotContainsString('laravel.com', strtolower($welcome));
        $this->assertStringNotContainsString('@chisel', $welcome);

        $loginPage = (string)file_get_contents(
            $this->outDir . 'resources' . DS . 'js' . DS . 'pages' . DS . 'users' . DS . 'Login.vue',
        );
        $this->assertStringContainsString('name="username"', $loginPage);
        $this->assertStringContainsString('login.form.post()', $loginPage);
        $this->assertStringContainsString('useField', $loginPage);
        $this->assertStringContainsString('FormTokenInputs', $loginPage);
        $this->assertStringContainsString('defineOptions', $loginPage);
        $this->assertStringContainsString('layout:', $loginPage);
        $this->assertStringContainsString("title: 'Log in to your account'", $loginPage);
        $this->assertStringNotContainsString('min-h-screen', $loginPage);

        $authLayout = (string)file_get_contents(
            $this->outDir . 'resources' . DS . 'js' . DS . 'layouts' . DS . 'AuthLayout.vue',
        );
        $this->assertStringContainsString('variant', $authLayout);
        $this->assertStringContainsString('AuthSimpleLayout', $authLayout);
        $this->assertStringContainsString('AuthCardLayout', $authLayout);
        $this->assertStringContainsString('AuthSplitLayout', $authLayout);

        $authSimple = (string)file_get_contents(
            $this->outDir . 'resources' . DS . 'js' . DS . 'layouts' . DS . 'auth' . DS . 'AuthSimpleLayout.vue',
        );
        $this->assertStringContainsString('welcome()', $authSimple);
        $this->assertStringNotContainsString('home()', $authSimple);

        $registerPage = (string)file_get_contents(
            $this->outDir . 'resources' . DS . 'js' . DS . 'pages' . DS . 'users' . DS . 'Register.vue',
        );
        $this->assertStringContainsString('name="password_confirm"', $registerPage);
        $this->assertStringContainsString('register.form.post()', $registerPage);
        $this->assertStringContainsString('name="tos"', $registerPage);

        $changePage = (string)file_get_contents(
            $this->outDir . 'resources' . DS . 'js' . DS . 'pages' . DS . 'users' . DS . 'ChangePassword.vue',
        );
        $this->assertStringContainsString('change.form.post()', $changePage);
        $this->assertStringContainsString('validatePassword', $changePage);

        $errorPage = (string)file_get_contents(
            $this->outDir . 'resources' . DS . 'js' . DS . 'pages' . DS . 'Error.vue',
        );
        $this->assertStringContainsString('props.status', $errorPage);
        $this->assertStringContainsString('Back to home', $errorPage);
        $this->assertStringContainsString('VarNode', $errorPage);
        $this->assertStringContainsString('highlight.js', $errorPage);
        $this->assertStringContainsString('v-html="props.message"', $errorPage);
        $this->assertStringContainsString('BARE_PAGES', $shared);

        foreach (['Error404', 'Error500'] as $prodPage) {
            $prodContent = (string)file_get_contents(
                $this->outDir . 'resources' . DS . 'js' . DS . 'pages' . DS . $prodPage . '.vue',
            );
            $this->assertStringContainsString('Back to home', $prodContent);
            $this->assertStringNotContainsString('VarNode', $prodContent);
            $this->assertStringNotContainsString('highlight.js', $prodContent);
            $this->assertStringNotContainsString('excerpt', $prodContent);
            $this->assertStringNotContainsString('trace', $prodContent);
        }

        $this->assertFileExists(
            $this->outDir . 'resources' . DS . 'js' . DS . 'components' . DS . 'VarNode.vue',
        );

        $formCheckbox = (string)file_get_contents(
            $this->outDir . 'resources' . DS . 'js' . DS . 'components' . DS . 'FormCheckbox.vue',
        );
        $this->assertStringContainsString('useAttrs', $formCheckbox);
        $this->assertStringContainsString(':default-value="props.defaultChecked', $formCheckbox);

        $usersController = (string)file_get_contents(
            $this->outDir . 'src' . DS . 'Controller' . DS . 'UsersController.php',
        );
        $this->assertStringContainsString('EntityForm::collect', $usersController);
        $this->assertStringContainsString('InertiaFormProtectionComponent::class', $usersController);
        $this->assertStringContainsString("'password_confirm'", $usersController);
        $this->assertStringContainsString("'logout'", $usersController);
        $this->assertStringContainsString('unlockedActions', $usersController);
        $this->assertStringNotContainsString('logoutToken', $usersController);
        $this->assertStringNotContainsString('FORM_FIELDS', $usersController);
        $this->assertStringNotContainsString('function render', $usersController);
        $this->assertStringNotContainsString('unlockActions', $usersController);
        $this->assertStringNotContainsString("getSession()->write('errors'", $usersController);

        $this->assertStringContainsString('X-CSRF-Token', $entry);

        $permissions = (string)file_get_contents(
            $this->outDir . 'config' . DS . 'permissions.php',
        );
        $this->assertStringContainsString('CakeDC/Auth.permissions', $permissions);
        $this->assertStringContainsString("'plugin' => false", $permissions);
        $this->assertStringContainsString('resendTokenValidation', $permissions);

        $usersConfig = (string)file_get_contents(
            $this->outDir . 'config' . DS . 'users.php',
        );
        $this->assertStringContainsString("'controller' => 'Users'", $usersConfig);
        $this->assertStringContainsString('unauthorizedHandler', $usersConfig);
        $this->assertStringContainsString("'_name' => 'login'", $usersConfig);
        $this->assertStringNotContainsString('RouteBuilder', $usersConfig);
        $this->assertStringNotContainsString('->connect(', $usersConfig);

        $uiDir = $this->outDir . 'resources' . DS . 'js' . DS . 'components' . DS . 'ui' . DS;
        $this->assertFileExists($uiDir . 'sidebar' . DS . 'Sidebar.vue');
        $this->assertFileExists($uiDir . 'button' . DS . 'Button.vue');
        $this->assertFileExists($uiDir . 'dropdown-menu' . DS . 'DropdownMenu.vue');
        $this->assertFileExists($uiDir . 'table' . DS . 'Table.vue');
        $this->assertFileExists($uiDir . 'tabs' . DS . 'Tabs.vue');
        $this->assertFileExists($uiDir . 'pagination' . DS . 'Pagination.vue');
        $this->assertFileExists($uiDir . 'scroll-area' . DS . 'ScrollArea.vue');
        $uiCount = 0;
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($uiDir, FilesystemIterator::SKIP_DOTS),
        );
        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $uiCount++;
            }
        }

        $this->assertSame(158, $uiCount);
    }

    /**
     * Existing files are kept unless `--force` is given.
     *
     * @return void
     */
    public function testScaffoldForceSemantics(): void
    {
        $entry = $this->outDir . 'resources' . DS . 'js' . DS . 'app.ts';
        $dir = dirname($entry);
        mkdir($dir, 0777, true);
        file_put_contents($entry, '// host-owned');

        $this->exec('inertia scaffold --path ' . escapeshellarg($this->outDir));
        $this->assertExitSuccess();
        $this->assertSame('// host-owned', (string)file_get_contents($entry));

        $this->exec('inertia scaffold --path ' . escapeshellarg($this->outDir) . ' --force');
        $this->assertExitSuccess();
        $this->assertStringContainsString('createInertiaApp', (string)file_get_contents($entry));
    }

    /**
     * ScaffoldRoutes connects starter + auth named routes idempotently per registration.
     *
     * @return void
     */
    public function testScaffoldRoutesRegisterNamedRoutes(): void
    {
        Router::reload();
        ScaffoldRoutes::register(Router::createRouteBuilder('/'));

        $this->assertSame('/', Router::url(['_name' => 'welcome']));
        $this->assertSame('/dashboard', Router::url(['_name' => 'dashboard']));
        $this->assertSame('/settings', Router::url(['_name' => 'settings']));
        $this->assertSame('/login', Router::url(['_name' => 'login']));
        $this->assertSame('/logout', Router::url(['_name' => 'logout']));
        $this->assertSame('/register', Router::url(['_name' => 'register']));
        $this->assertSame('/password/request', Router::url(['_name' => 'password.request']));
        $this->assertSame(
            '/password/reset/abc123',
            Router::url(['_name' => 'password.reset', 'token' => 'abc123']),
        );
        $this->assertSame('/password/change', Router::url(['_name' => 'password.change']));
        $this->assertSame('/verify-email', Router::url(['_name' => 'verify.email']));
        $this->assertSame(
            '/verify-email/abc123',
            Router::url(['_name' => 'verify.token', 'token' => 'abc123']),
        );
    }

    /**
     * Plugin-style URLs resolve to the host controller.
     *
     * Emailed links (validation, password reset) and bookmarks use the
     * `/users/*` shape. These compat routes come after the pretty named
     * routes, so generation keeps the pretty URLs while matching still
     * lands on the host `UsersController` (no plugin key anywhere).
     *
     * @return void
     */
    public function testScaffoldCompatRoutesResolveToHostController(): void
    {
        Router::reload();
        ScaffoldRoutes::register(Router::createRouteBuilder('/'));

        $params = Router::parseRequest(new ServerRequest(['url' => '/users/reset-password/abc123']));
        $this->assertSame('Users', $params['controller']);
        $this->assertSame('resetPassword', $params['action']);
        $this->assertTrue(!isset($params['plugin']) || $params['plugin'] === null);

        $params = Router::parseRequest(new ServerRequest(['url' => '/users/change-password']));
        $this->assertSame('Users', $params['controller']);
        $this->assertSame('changePassword', $params['action']);

        $params = Router::parseRequest(new ServerRequest(['url' => '/users/validate-email/abc123']));
        $this->assertSame('Users', $params['controller']);
        $this->assertSame('validateEmail', $params['action']);

        $this->assertSame('/login', Router::url(['controller' => 'Users', 'action' => 'login']));
        $this->assertSame(
            '/password/reset/abc123',
            Router::url(['controller' => 'Users', 'action' => 'resetPassword', 'token' => 'abc123']),
        );
    }

    /**
     * The command scaffolds the react skeleton with the same shared PHP runtime.
     *
     * @return void
     */
    public function testScaffoldWritesReactSkeleton(): void
    {
        $this->exec('inertia scaffold --platform react --path ' . escapeshellarg($this->outDir));

        $this->assertExitSuccess();

        foreach ($this->expectedReactFiles() as $relative) {
            $this->assertFileExists($this->outDir . $relative, $relative);
        }

        $entry = (string)file_get_contents($this->outDir . 'resources' . DS . 'js' . DS . 'app.tsx');
        $this->assertStringContainsString('createInertiaApp', $entry);
        $this->assertStringContainsString('initializeTheme', $entry);
        $this->assertStringContainsString('resolvePageLayout', $entry);
        $this->assertStringContainsString('lib/inertia-app', $entry);
        $this->assertStringContainsString('X-CSRF-Token', $entry);

        $package = (string)file_get_contents($this->outDir . 'package.json');
        $this->assertStringContainsString('"@inertiajs/react"', $package);
        $this->assertStringContainsString('"@vitejs/plugin-react": "^5', $package);
        $this->assertStringNotContainsString('laravel-vite-plugin', $package);
        $this->assertStringNotContainsString('input-otp', $package);
        $this->assertStringNotContainsString('rolldown', $package);
        $this->assertStringNotContainsString('react-compiler', $package);

        $loginPage = (string)file_get_contents(
            $this->outDir . 'resources' . DS . 'js' . DS . 'pages' . DS . 'users' . DS . 'login.tsx',
        );
        $this->assertStringContainsString('name="username"', $loginPage);
        $this->assertStringContainsString('login.form.post()', $loginPage);
        $this->assertStringContainsString('useField', $loginPage);
        $this->assertStringContainsString('FormTokenInputs', $loginPage);
        $this->assertStringContainsString('Login.layout = {', $loginPage);
        $this->assertStringNotContainsString('min-h-svh', $loginPage);

        $authLayout = (string)file_get_contents(
            $this->outDir . 'resources' . DS . 'js' . DS . 'lib' . DS . 'inertia-app.ts',
        );
        $this->assertStringContainsString('AuthLayout', $authLayout);
        $this->assertStringContainsString('BARE_PAGES', $authLayout);
        $this->assertStringContainsString("'Users/Login'", $authLayout);

        $authComponent = (string)file_get_contents(
            $this->outDir . 'resources' . DS . 'js' . DS . 'layouts' . DS . 'auth-layout.tsx',
        );
        $this->assertStringContainsString('variant', $authComponent);
        $this->assertStringContainsString('AuthSimpleLayout', $authComponent);
        $this->assertStringContainsString('AuthCardLayout', $authComponent);
        $this->assertStringContainsString('AuthSplitLayout', $authComponent);

        $authSimple = (string)file_get_contents(
            $this->outDir . 'resources' . DS . 'js' . DS . 'layouts' . DS . 'auth' . DS . 'auth-simple-layout.tsx',
        );
        $this->assertStringContainsString('welcome()', $authSimple);
        $this->assertStringNotContainsString('home()', $authSimple);
    }

    /**
     * Platform template dirs hold frontend files only; PHP runtime lives in shared.
     *
     * @return void
     */
    public function testPlatformTemplatesContainNoPhp(): void
    {
        $scaffold = dirname(__DIR__, 3) . DS . 'templates' . DS . 'scaffold';
        $this->assertDirectoryExists($scaffold . DS . 'shared');

        foreach (['vue', 'react'] as $platform) {
            $dir = $scaffold . DS . $platform;
            $this->assertDirectoryExists($dir, $platform);

            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
                RecursiveIteratorIterator::LEAVES_ONLY,
            );
            /** @var \SplFileInfo $file */
            foreach ($iterator as $file) {
                $this->assertNotSame(
                    'php',
                    $file->getExtension(),
                    'PHP belongs in templates/scaffold/shared: ' . $file->getPathname(),
                );
            }
        }

        foreach (InertiaScaffoldCommand::SHARED_FILES as $relative) {
            $this->assertFileExists($scaffold . DS . 'shared' . DS . $relative, $relative);
        }
    }

    /**
     * Unknown platforms report an error naming the available ones.
     *
     * @return void
     */
    public function testScaffoldRejectsUnknownPlatform(): void
    {
        $this->exec('inertia scaffold --platform svelte --path ' . escapeshellarg($this->outDir));

        $this->assertExitError();
        $this->assertErrorContains('not scaffolded yet');
    }

    /**
     * Skeleton files relative to the base path.
     *
     * @return array<int, string>
     */
    protected function expectedFiles(): array
    {
        return [
            'package.json',
            'vite.config.ts',
            'tsconfig.json',
            'resources' . DS . 'css' . DS . 'app.css',
            'resources' . DS . 'js' . DS . 'app.ts',
            'resources' . DS . 'js' . DS . 'ssr.ts',
            'resources' . DS . 'js' . DS . 'layouts' . DS . 'AppLayout.vue',
            'resources' . DS . 'js' . DS . 'lib' . DS . 'utils.ts',
            'resources' . DS . 'js' . DS . 'lib' . DS . 'flashToast.ts',
            'resources' . DS . 'js' . DS . 'lib' . DS . 'inertiaApp.ts',
            'resources' . DS . 'js' . DS . 'lib' . DS . 'navIcons.ts',
            'resources' . DS . 'js' . DS . 'composables' . DS . 'useAppearance.ts',
            'resources' . DS . 'js' . DS . 'composables' . DS . 'useInitials.ts',
            'resources' . DS . 'js' . DS . 'composables' . DS . 'useCurrentUrl.ts',
            'resources' . DS . 'js' . DS . 'composables' . DS . 'useDateTime.ts',
            'resources' . DS . 'js' . DS . 'composables' . DS . 'useField.ts',
            'resources' . DS . 'js' . DS . 'composables' . DS . 'usePrecognition.ts',
            'resources' . DS . 'js' . DS . 'types' . DS . 'index.ts',
            'resources' . DS . 'js' . DS . 'types' . DS . 'auth.ts',
            'resources' . DS . 'js' . DS . 'types' . DS . 'form.ts',
            'resources' . DS . 'js' . DS . 'types' . DS . 'ui.ts',
            'resources' . DS . 'js' . DS . 'types' . DS . 'navigation.ts',
            'resources' . DS . 'js' . DS . 'types' . DS . 'pagination.ts',
            'resources' . DS . 'js' . DS . 'types' . DS . 'global.d.ts',
            'resources' . DS . 'js' . DS . 'types' . DS . 'vue-shims.d.ts',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'Welcome.vue',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'Dashboard.vue',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'Error.vue',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'Error404.vue',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'Error500.vue',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'settings' . DS . 'Profile.vue',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'users' . DS . 'Login.vue',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'users' . DS . 'Register.vue',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'users' . DS . 'RequestResetPassword.vue',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'users' . DS . 'ResendTokenValidation.vue',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'users' . DS . 'ChangePassword.vue',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'users' . DS . 'Profile.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'AppLogo.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'AppLogoIcon.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'Heading.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'InputError.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'TextLink.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'PlaceholderPattern.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'Breadcrumbs.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'NavMain.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'NavFooter.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'NavUser.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'UserMenuContent.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'FormTokenInputs.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'FormCheckbox.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'UserInfo.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'AppShell.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'AppContent.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'AppSidebar.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'AppSidebarHeader.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'ClientOnly.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'AppHeader.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'PasswordInput.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'AlertError.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'AppearanceTabs.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'table' . DS . 'SortLink.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'table' . DS . 'TableContainer.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'table' . DS . 'DeleteButton.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'table' . DS . 'Pagination.vue',
            'resources' . DS . 'js' . DS . 'components' . DS . 'VarNode.vue',
            'resources' . DS . 'js' . DS . 'layouts' . DS . 'AppLayout.vue',
            'resources' . DS . 'js' . DS . 'layouts' . DS . 'AuthLayout.vue',
            'resources' . DS . 'js' . DS . 'layouts' . DS . 'auth' . DS . 'AuthSimpleLayout.vue',
            'resources' . DS . 'js' . DS . 'layouts' . DS . 'auth' . DS . 'AuthCardLayout.vue',
            'resources' . DS . 'js' . DS . 'layouts' . DS . 'auth' . DS . 'AuthSplitLayout.vue',
            'resources' . DS . 'js' . DS . 'layouts' . DS . 'app' . DS . 'AppSidebarLayout.vue',
            'resources' . DS . 'js' . DS . 'layouts' . DS . 'app' . DS . 'AppHeaderLayout.vue',
            'resources' . DS . 'js' . DS . 'routes' . DS . 'index.ts',
            'config' . DS . 'permissions.php',
            'config' . DS . 'users.php',
            'templates' . DS . 'Inertia' . DS . 'app.php',
            'templates' . DS . 'layout' . DS . 'inertia.php',
            'src' . DS . 'Controller' . DS . 'WelcomeController.php',
            'src' . DS . 'Controller' . DS . 'DashboardController.php',
            'src' . DS . 'Controller' . DS . 'SettingsController.php',
            'src' . DS . 'Controller' . DS . 'UsersController.php',
            'src' . DS . 'Navigation' . DS . 'AppMenu.php',
            'src' . DS . 'View' . DS . 'AppView.php',
        ];
    }

    /**
     * React skeleton files relative to the base path.
     *
     * @return array<int, string>
     */
    protected function expectedReactFiles(): array
    {
        return [
            'package.json',
            'vite.config.ts',
            'tsconfig.json',
            'resources' . DS . 'css' . DS . 'app.css',
            'resources' . DS . 'js' . DS . 'app.tsx',
            'resources' . DS . 'js' . DS . 'ssr.tsx',
            'resources' . DS . 'js' . DS . 'layouts' . DS . 'app-layout.tsx',
            'resources' . DS . 'js' . DS . 'layouts' . DS . 'auth-layout.tsx',
            'resources' . DS . 'js' . DS . 'layouts' . DS . 'auth' . DS . 'auth-simple-layout.tsx',
            'resources' . DS . 'js' . DS . 'layouts' . DS . 'auth' . DS . 'auth-card-layout.tsx',
            'resources' . DS . 'js' . DS . 'layouts' . DS . 'auth' . DS . 'auth-split-layout.tsx',
            'resources' . DS . 'js' . DS . 'lib' . DS . 'utils.ts',
            'resources' . DS . 'js' . DS . 'lib' . DS . 'inertia-app.ts',
            'resources' . DS . 'js' . DS . 'lib' . DS . 'nav-icons.ts',
            'resources' . DS . 'js' . DS . 'hooks' . DS . 'use-appearance.tsx',
            'resources' . DS . 'js' . DS . 'hooks' . DS . 'use-initials.tsx',
            'resources' . DS . 'js' . DS . 'hooks' . DS . 'use-current-url.ts',
            'resources' . DS . 'js' . DS . 'hooks' . DS . 'use-date-time.ts',
            'resources' . DS . 'js' . DS . 'hooks' . DS . 'use-field.ts',
            'resources' . DS . 'js' . DS . 'hooks' . DS . 'use-precognition.ts',
            'resources' . DS . 'js' . DS . 'hooks' . DS . 'use-breadcrumbs.ts',
            'resources' . DS . 'js' . DS . 'hooks' . DS . 'use-flash-toast.ts',
            'resources' . DS . 'js' . DS . 'types' . DS . 'index.ts',
            'resources' . DS . 'js' . DS . 'types' . DS . 'auth.ts',
            'resources' . DS . 'js' . DS . 'types' . DS . 'form.ts',
            'resources' . DS . 'js' . DS . 'types' . DS . 'ui.ts',
            'resources' . DS . 'js' . DS . 'types' . DS . 'navigation.ts',
            'resources' . DS . 'js' . DS . 'types' . DS . 'pagination.ts',
            'resources' . DS . 'js' . DS . 'types' . DS . 'global.d.ts',
            'resources' . DS . 'js' . DS . 'types' . DS . 'vite-env.d.ts',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'welcome.tsx',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'dashboard.tsx',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'error.tsx',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'error404.tsx',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'error500.tsx',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'settings' . DS . 'profile.tsx',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'users' . DS . 'login.tsx',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'users' . DS . 'register.tsx',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'users' . DS . 'request-reset-password.tsx',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'users' . DS . 'resend-token-validation.tsx',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'users' . DS . 'change-password.tsx',
            'resources' . DS . 'js' . DS . 'pages' . DS . 'users' . DS . 'profile.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'app-logo.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'app-logo-icon.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'app-shell.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'app-content.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'app-sidebar.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'app-sidebar-header.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'app-header.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'heading.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'input-error.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'text-link.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'password-input.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'breadcrumbs.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'nav-main.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'nav-footer.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'nav-user.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'user-menu-content.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'form-token-inputs.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'form-checkbox.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'user-info.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'alert-error.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'appearance-tabs.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'table' . DS . 'sort-link.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'table' . DS . 'table-container.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'table' . DS . 'delete-button.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'table' . DS . 'pagination.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'var-node.tsx',
            'resources' . DS . 'js' . DS . 'components' . DS . 'client-only.tsx',
            'resources' . DS . 'js' . DS . 'layouts' . DS . 'app' . DS . 'app-sidebar-layout.tsx',
            'resources' . DS . 'js' . DS . 'layouts' . DS . 'app' . DS . 'app-header-layout.tsx',
            'resources' . DS . 'js' . DS . 'routes' . DS . 'index.ts',
            'config' . DS . 'permissions.php',
            'config' . DS . 'users.php',
            'templates' . DS . 'Inertia' . DS . 'app.php',
            'templates' . DS . 'layout' . DS . 'inertia.php',
            'src' . DS . 'Controller' . DS . 'WelcomeController.php',
            'src' . DS . 'Controller' . DS . 'DashboardController.php',
            'src' . DS . 'Controller' . DS . 'SettingsController.php',
            'src' . DS . 'Controller' . DS . 'UsersController.php',
            'src' . DS . 'Navigation' . DS . 'AppMenu.php',
            'src' . DS . 'View' . DS . 'AppView.php',
        ];
    }

    /**
     * Remove a directory recursively.
     *
     * @param string $dir Directory
     * @return void
     */
    protected function removeDir(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST,
        );
        foreach ($iterator as $file) {
            /** @var \SplFileInfo $file */
            $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
        }

        rmdir($dir);
    }
}
