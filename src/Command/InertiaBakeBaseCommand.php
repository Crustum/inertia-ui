<?php
declare(strict_types=1);

namespace Crustum\InertiaUI\Command;

use Bake\Command\TemplateCommand;
use Bake\Utility\TableScanner;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Core\Configure;
use Cake\Core\Plugin;
use Cake\Datasource\ConnectionManager;
use Cake\ORM\Table;
use Crustum\InertiaCakephp\Controller\Component\InertiaFormProtectionComponent;
use Crustum\InertiaCakephp\Validation\RequestData;
use Crustum\InertiaCakephp\Validation\ValidateRequest;
use Crustum\InertiaUI\Controller\InertiaControllerTrait;
use Throwable;

/**
 * Shared Inertia bake plumbing.
 *
 * Mirrors the core bake controller + template commands: same model
 * introspection (`_loadController`), same action defaults, same helpers in
 * Twig (`Bake.*`), same output conventions. Differences are the Inertia
 * shape only: new-style actions with DTO type-hints, the protection
 * component, and server-built pagination. Pair with `bake inertia template`
 * for pages. Templates live in `templates/bake/` and render through the
 * shared `TemplateRenderer`, so host themes override them like any core
 * template.
 */
abstract class InertiaBakeBaseCommand extends TemplateCommand
{
    /**
     * Load controller and template variables, mirroring both core commands.
     *
     * Lists available tables and returns null when no name is given.
     *
     * @param \Cake\Console\Arguments $args Console arguments
     * @param \Cake\Console\ConsoleIo $io Console io
     * @return array{0: string, 1: array<int, string>, 2: array<string, mixed>}|null Controller, actions, variables
     */
    protected function loadData(Arguments $args, ConsoleIo $io): ?array
    {
        $this->extractCommonProperties($args);
        $name = $args->getArgument('name') ?? '';
        $name = $this->_getName($name);

        if (empty($name)) {
            /** @var \Cake\Database\Connection $connection */
            $connection = ConnectionManager::get($this->connection);
            $scanner = new TableScanner($connection);
            $io->out('Possible controllers based on your current database:');
            foreach ($scanner->listUnskipped() as $table) {
                $io->out('- ' . $this->_camelize($table));
            }

            return null;
        }

        $controller = $this->_camelize($name);

        $actions = $this->bakedActions($args, $controller, $io);
        $this->model($controller);
        $this->controller($args, $controller, (string)$args->getOption('controller'));

        $vars = $this->_loadController($io);

        return [$controller, $actions, $this->controllerVars($controller, $actions, $args, $vars)];
    }

    /**
     * Resolve the action list, mirroring the core controller command.
     *
     * The scaffold owns auth pages, so a `login` action is never baked here.
     *
     * @param \Cake\Console\Arguments $args Console arguments
     * @param string $controller Controller name
     * @param \Cake\Console\ConsoleIo $io Console io
     * @return array<int, string> Actions
     */
    protected function bakedActions(Arguments $args, string $controller, ConsoleIo $io): array
    {
        $actions = [];
        if (!$args->getOption('no-actions') && !$args->getOption('actions')) {
            $actions = ['index', 'view', 'add', 'edit', 'delete'];
        }

        if ($args->getOption('actions')) {
            $actions = array_map(trim(...), explode(',', (string)$args->getOption('actions')));
            $actions = array_values(array_filter($actions));
        }

        if (!$args->getOption('actions') && Plugin::isLoaded('Authentication') && $controller === 'Users') {
            $actions[] = 'login';
        }

        $login = array_search('login', $actions, true);
        if ($login !== false) {
            unset($actions[$login]);
            $io->warning('Skipping `login`: auth pages come from the scaffold.');
        }

        return array_values($actions);
    }

    /**
     * Build controller template variables, mirroring the core controller command.
     *
     * @param string $controllerName Controller name
     * @param array<int, string> $actions Actions
     * @param \Cake\Console\Arguments $args Console arguments
     * @param array<string, mixed> $vars Template variables
     * @return array<string, mixed> Controller variables
     */
    protected function controllerVars(
        string $controllerName,
        array $actions,
        Arguments $args,
        array $vars,
    ): array {
        $helpers = $this->getHelpers($args);
        $components = $this->getComponents($args);

        $prefix = $this->getPrefix($args);
        if ($prefix) {
            $prefix = '\\' . str_replace('/', '\\', $prefix);
        }

        $baseNamespace = Configure::read('App.namespace');
        $namespace = $baseNamespace;
        if ($this->plugin) {
            $namespace = $this->_pluginNamespace($this->plugin);
        }

        if ($this->plugin && class_exists("{$namespace}\\Controller\\AppController")) {
            $baseNamespace = $namespace;
        }

        $currentModelName = $controllerName;
        $plugin = $this->plugin;
        $pluginPath = $plugin;
        if ($pluginPath) {
            $pluginPath .= '.';
        }

        if ($this->getTableLocator()->exists($pluginPath . $currentModelName)) {
            $modelObj = $this->getTableLocator()->get($pluginPath . $currentModelName);
        } else {
            $modelObj = $this->getTableLocator()->get($pluginPath . $currentModelName, [
                'connectionName' => $this->connection,
            ]);
        }

        $pluralName = $this->_variableName($currentModelName);
        $singularName = $this->_singularName($currentModelName);
        $singularHumanName = $this->_singularHumanName($controllerName);
        $pluralHumanName = $this->_pluralHumanName($controllerName);

        if ($singularName === $pluralName) {
            $singularName .= 'Entity';
        }

        $defaultModel = sprintf('%s\Model\Table\%sTable', $namespace, $controllerName);
        if (!class_exists($defaultModel)) {
            $defaultModel = null;
        }

        $entityClassName = $this->_entityName($modelObj->getAlias());

        $hasStore = in_array('add', $actions, true);
        $hasUpdate = in_array('edit', $actions, true);
        $storeSet = $modelObj->hasValidator('create') ? 'create' : 'default';
        $updateSet = $modelObj->hasValidator('update') ? 'update' : 'default';

        $tableClass = $modelObj::class;
        $tableShortName = null;
        if ($tableClass !== Table::class) {
            $tableShortName = substr($tableClass, (int)strrpos($tableClass, '\\') + 1);
        }

        $tableReference = $tableShortName !== null
            ? $tableShortName . '::class'
            : "'" . $pluginPath . $currentModelName . "'";

        $storeRules = 'table: ' . $tableReference;
        if ($storeSet !== 'default') {
            $storeRules .= ", set: '{$storeSet}'";
        }

        $updateRules = 'table: ' . $tableReference;
        if ($updateSet !== 'default') {
            $updateRules .= ", set: '{$updateSet}'";
        }

        $classImports = [
            InertiaControllerTrait::class,
            InertiaFormProtectionComponent::class,
            RequestData::class,
        ];
        if ($hasStore || $hasUpdate) {
            $classImports[] = ValidateRequest::class;
        }

        if ($tableShortName !== null) {
            $classImports[] = $tableClass;
        }

        $vars['associations'] = $this->associationFieldTypes($modelObj, $vars['associations'] ?? []);

        return ['actions' => $actions, 'components' => $components, 'currentModelName' => $currentModelName, 'defaultModel' => $defaultModel, 'entityClassName' => $entityClassName, 'helpers' => $helpers, 'modelObj' => $modelObj, 'namespace' => $namespace, 'baseNamespace' => $baseNamespace, 'plugin' => $plugin, 'pluralHumanName' => $pluralHumanName, 'pluralName' => $pluralName, 'prefix' => $prefix, 'singularHumanName' => $singularHumanName, 'singularName' => $singularName] + [
            'name' => $controllerName,
            'tableShortName' => $tableShortName,
            'storeRules' => $storeRules,
            'updateRules' => $updateRules,
            'hasStore' => $hasStore,
            'hasUpdate' => $hasUpdate,
            'storeSet' => $storeSet,
            'updateSet' => $updateSet,
            'withPrecognition' => (bool)$args->getOption('with-precognition'),
            'classImports' => $classImports,
            'listLimit' => (int)$args->getOption('list-limit'),
            'indexColumns' => $args->getOption('index-columns'),
            'pluginPath' => $pluginPath,
            'controllerAlias' => $controllerName,
            'actionsPath' => '@/actions/' . $this->actionsPrefix($args) . $controllerName,
        ] + $vars;
    }

    /**
     * Attach column types to association field lists.
     *
     * Core bake ships only field names per relation; the View page needs
     * types to format related dates and numbers like the main entity.
     * Unknown targets fall back to plain text rendering.
     *
     * @param \Cake\ORM\Table $modelObj Main model
     * @param array<string, array<string, array<string, mixed>>> $associations Associations
     * @return array<string, array<string, array<string, mixed>>> Associations with field types
     */
    protected function associationFieldTypes(Table $modelObj, array $associations): array
    {
        foreach ($associations as $type => $aliases) {
            foreach ($aliases as $alias => $details) {
                try {
                    $target = $modelObj->associations()->get($alias)->getTarget();
                    $relatedSchema = $target->getSchema();
                    $types = [];
                    foreach ((array)($details['fields'] ?? []) as $field) {
                        $types[$field] = $relatedSchema->getColumnType($field) ?? 'string';
                    }

                    $associations[$type][$alias]['fieldTypes'] = $types;
                } catch (Throwable) {
                    $associations[$type][$alias]['fieldTypes'] = [];
                }
            }
        }

        return $associations;
    }

    /**
     * Viator actions import prefix for the baked pages.
     *
     * @param \Cake\Console\Arguments $args Console arguments
     * @return string Import path prefix, empty when unprefixed
     */
    protected function actionsPrefix(Arguments $args): string
    {
        $prefix = $this->getPrefix($args);

        return $prefix === '' ? '' : trim(str_replace('\\', '/', $prefix), '/') . '/';
    }

    /**
     * Get the list of components for the controller, mirroring the core command.
     *
     * @param \Cake\Console\Arguments $args Console arguments
     * @return array<string>
     */
    public function getComponents(Arguments $args): array
    {
        $components = [];
        if ($args->getOption('components')) {
            $components = explode(',', (string)$args->getOption('components'));
            $components = array_values(array_filter(array_map(trim(...), $components)));
        } elseif (Plugin::isLoaded('Authorization')) {
            $components[] = 'Authorization.Authorization';
        }

        return $components;
    }

    /**
     * Get the list of helpers for the controller, mirroring the core command.
     *
     * @param \Cake\Console\Arguments $args Console arguments
     * @return array<string>
     */
    public function getHelpers(Arguments $args): array
    {
        $helpers = [];
        if ($args->getOption('helpers')) {
            $helpers = explode(',', (string)$args->getOption('helpers'));
            $helpers = array_values(array_filter(array_map(trim(...), $helpers)));
        }

        return $helpers;
    }

    /**
     * Base output directory for PHP files, mirroring the core path logic.
     *
     * @param \Cake\Console\Arguments $args Console arguments
     * @param string $fragment Path fragment under src/
     * @return string Directory path
     */
    protected function phpPath(Arguments $args, string $fragment): string
    {
        $path = APP . $fragment;
        if ($this->plugin) {
            $path = $this->_pluginPath($this->plugin) . 'src' . DIRECTORY_SEPARATOR . $fragment;
        }

        $prefix = $this->getPrefix($args);
        if ($prefix) {
            $path .= $prefix . DIRECTORY_SEPARATOR;
        }

        return str_replace('/', DIRECTORY_SEPARATOR, $path);
    }

    /**
     * Output directory for the baked controller.
     *
     * @param \Cake\Console\Arguments $args Console arguments
     * @return string Directory path
     */
    protected function controllerPath(Arguments $args): string
    {
        return $this->phpPath($args, 'Controller' . DIRECTORY_SEPARATOR);
    }

    /**
     * Output directory for the baked pages. React follows frontend
     * conventions (lowercase `pages/`), Vue keeps the historical `Pages/`.
     *
     * @param \Cake\Console\Arguments $args Console arguments
     * @param string $platform Frontend platform
     * @return string Directory path
     */
    protected function pagePath(Arguments $args, string $platform = 'vue'): string
    {
        $option = $args->getOption('path');
        $base = is_string($option) && $option !== '' ? $option : dirname(APP);
        $fragment = $platform === 'react' ? 'resources/js/pages/' : 'resources/js/Pages/';
        $path = rtrim(str_replace('\\', '/', $base), '/') . '/' . $fragment;
        $prefix = $this->getPrefix($args);
        if ($prefix !== '') {
            $path .= $prefix . '/';
        }

        return $path;
    }
}
