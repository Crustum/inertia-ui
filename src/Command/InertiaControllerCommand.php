<?php
declare(strict_types=1);

namespace Crustum\InertiaUI\Command;

use Bake\Command\TestCommand;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\Utility\Inflector;
use Override;

/**
 * Bake an Inertia controller with DTOs.
 *
 * Mirrors the core bake controller command: same action defaults, same
 * helpers, same test skeleton. Differences are the Inertia shape only:
 * new-style actions with DTO type-hints, the protection component, and
 * server-built pagination. Pair with `bake inertia template` for pages.
 */
class InertiaControllerCommand extends InertiaBakeBaseCommand
{
    /**
     * @inheritDoc
     */
    #[Override]
    public static function defaultName(): string
    {
        return 'bake inertia controller';
    }

    /**
     * @inheritDoc
     */
    #[Override]
    public static function getDescription(): string
    {
        return 'Bake an Inertia controller with DTOs';
    }

    /**
     * @inheritDoc
     */
    #[Override]
    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser = $this->_setCommonOptions($parser);

        return $parser
            ->setDescription(static::getDescription())
            ->addArgument('name', [
                'help' => 'Name of the controller to bake (without the `Controller` suffix). ' .
                    'You can use Plugin.name to bake controllers into plugins.',
            ])
            ->addOption('prefix', [
                'help' => 'The namespace/routing prefix to use.',
            ])
            ->addOption('controller', [
                'help' => 'The controller name if you have a controller that does not follow conventions.',
            ])
            ->addOption('components', [
                'help' => 'The comma separated list of components to use.',
            ])
            ->addOption('helpers', [
                'help' => 'The comma separated list of helpers to use.',
            ])
            ->addOption('actions', [
                'help' => 'The comma separated list of actions to generate. ' .
                    'You can include custom methods provided by your template set here.',
            ])
            ->addOption('no-actions', [
                'boolean' => true,
                'help' => 'Do not generate basic CRUD action methods.',
            ])
            ->addOption('no-test', [
                'boolean' => true,
                'help' => 'Do not generate a test skeleton.',
            ])
            ->addOption('list-limit', [
                'help' => 'Row cap for association option lists.',
                'default' => '200',
            ])
            ->addOption('index-columns', [
                'help' => 'Limit for the number of index columns.',
                'default' => '0',
            ])
            ->addOption('print', [
                'boolean' => true,
                'help' => 'Print the route snippet instead of editing config/routes.php.',
            ]);
    }

    /**
     * @inheritDoc
     */
    #[Override]
    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        $loaded = $this->loadData($args, $io);

        if ($loaded === null) {
            return static::CODE_SUCCESS;
        }

        [$controller, $actions, $data] = $loaded;

        $this->bakeControllerFile($controller, $data, $args, $io);
        $this->bakeTestFile($controller, $args, $io);

        if ((bool)$args->getOption('print')) {
            $this->printRoutes($data, $actions, $args, $io);
        }

        return static::CODE_SUCCESS;
    }

    /**
     * Write the baked controller file.
     *
     * @param string $controllerName Controller name
     * @param array<string, mixed> $data Template variables
     * @param \Cake\Console\Arguments $args Console arguments
     * @param \Cake\Console\ConsoleIo $io Console io
     * @return void
     */
    protected function bakeControllerFile(
        string $controllerName,
        array $data,
        Arguments $args,
        ConsoleIo $io,
    ): void {
        $contents = $this->createTemplateRenderer()
            ->set($data)
            ->generate('Crustum/InertiaUI.Controller/inertia_controller');

        $path = $this->controllerPath($args);
        $io->createFile($path . $controllerName . 'Controller.php', $contents, $this->force);
    }

    /**
     * Assembles and writes a unit test file, mirroring the core controller command.
     *
     * @param string $controllerName Controller name
     * @param \Cake\Console\Arguments $args Console arguments
     * @param \Cake\Console\ConsoleIo $io Console io
     * @return void
     */
    protected function bakeTestFile(string $controllerName, Arguments $args, ConsoleIo $io): void
    {
        if ($args->getOption('no-test')) {
            return;
        }

        $test = new TestCommand();
        $testArgs = new Arguments(
            ['controller', $controllerName],
            $args->getOptions(),
            ['type', 'name'],
        );
        $test->execute($testArgs, $io);
    }

    /**
     * Print the route snippet for the baked controller instead of editing routes.
     *
     * @param array<string, mixed> $data Template variables
     * @param array<int, string> $actions Actions
     * @param \Cake\Console\Arguments $args Console arguments
     * @param \Cake\Console\ConsoleIo $io Console io
     * @return void
     */
    protected function printRoutes(
        array $data,
        array $actions,
        Arguments $args,
        ConsoleIo $io,
    ): void {
        $prefix = $this->getPrefix($args);
        $urlPrefix = $prefix === '' ? '' : '/' . strtolower(str_replace('\\', '/', $prefix));
        $base = $urlPrefix . '/' . strtolower(Inflector::underscore($data['currentModelName']));
        $controller = ($prefix === '' ? '' : $prefix . '/') . $data['currentModelName'];

        $routes = [];
        if (in_array('index', $actions, true)) {
            $routes[] = "\$routes->connect('{$base}', ['controller' => '{$controller}', 'action' => 'index', '_method' => 'GET']);";
            $routes[] = "\$routes->connect('{$base}/index', ['controller' => '{$controller}', 'action' => 'index', '_method' => 'GET']);";
        }

        if (in_array('view', $actions, true)) {
            $routes[] = "\$routes->connect('{$base}/view/{id}', ['controller' => '{$controller}', 'action' => 'view', '_method' => 'GET'], ['pass' => ['id']]);";
        }

        if (in_array('add', $actions, true)) {
            $routes[] = "\$routes->connect('{$base}/add', ['controller' => '{$controller}', 'action' => 'add', '_method' => ['GET', 'POST']]);";
        }

        if (in_array('edit', $actions, true)) {
            $routes[] = "\$routes->connect('{$base}/edit/{id}', ['controller' => '{$controller}', 'action' => 'edit', '_method' => ['GET', 'POST']], ['pass' => ['id']]);";
        }

        if (in_array('delete', $actions, true)) {
            $routes[] = "\$routes->connect('{$base}/delete/{id}', ['controller' => '{$controller}', 'action' => 'delete', '_method' => ['POST', 'DELETE']], ['pass' => ['id']]);";
        }

        $io->out('<info>Route snippet (paste into config/routes.php, then run viator routes):</info>');
        foreach ($routes as $route) {
            $io->out($route);
        }
    }
}
