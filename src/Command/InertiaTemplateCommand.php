<?php
declare(strict_types=1);

namespace Crustum\InertiaUI\Command;

use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\Utility\Inflector;
use Override;

/**
 * Bake Inertia pages (Vue `.vue` or React `.tsx`).
 *
 * Mirrors the core bake template command: same model introspection
 * (`_loadController`), same per-action files, same helpers in Twig
 * (`Bake.*`). Differences are the Inertia shape only: pages bound to Viator
 * actions, server-built links, and the shared form row pattern.
 * Pair with `bake inertia controller` for the matching backend.
 */
class InertiaTemplateCommand extends InertiaBakeBaseCommand
{
    /**
     * @inheritDoc
     */
    #[Override]
    public static function defaultName(): string
    {
        return 'bake inertia-template';
    }

    /**
     * @inheritDoc
     */
    #[Override]
    public static function getDescription(): string
    {
        return 'Bake Inertia pages';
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
                'help' => 'Name of the controller views to bake. You can use Plugin.name as a shortcut for plugin baking.',
            ])
            ->addOption('prefix', [
                'help' => 'The routing prefix to use.',
            ])
            ->addOption('controller', [
                'help' => 'The controller name if you have a controller that does not follow conventions.',
            ])
            ->addOption('actions', [
                'help' => 'The comma separated list of actions to generate pages for.',
            ])
            ->addOption('no-actions', [
                'boolean' => true,
                'help' => 'Do not generate any pages.',
            ])
            ->addOption('index-columns', [
                'help' => 'Limit for the number of index columns.',
                'default' => '0',
            ])
            ->addOption('list-limit', [
                'help' => 'Row cap for association option lists.',
                'default' => '200',
            ])
            ->addOption('platform', [
                'help' => 'Frontend platform (vue or react).',
                'default' => 'vue',
            ])
            ->addOption('path', [
                'help' => 'Base application path for generated pages (defaults to the host ROOT).',
            ])
            ->addOption('with-precognition', [
                'boolean' => true,
                'help' => 'Wire live precognitive validation into baked forms (blur/change per input).',
            ]);
    }

    /**
     * @inheritDoc
     */
    #[Override]
    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        $platform = (string)$args->getOption('platform');
        if ($platform !== 'vue' && $platform !== 'react') {
            $io->error(sprintf(
                'Platform "%s" is not baked yet (vue and react are supported).',
                $platform,
            ));

            return static::CODE_ERROR;
        }

        $loaded = $this->loadData($args, $io);

        if ($loaded === null) {
            return static::CODE_SUCCESS;
        }

        [, $actions, $data] = $loaded;

        $this->bakePages($data, $actions, $args, $io, $platform);

        return static::CODE_SUCCESS;
    }

    /**
     * Write the baked pages for a platform.
     *
     * @param array<string, mixed> $data Template variables
     * @param array<int, string> $actions Actions
     * @param \Cake\Console\Arguments $args Console arguments
     * @param \Cake\Console\ConsoleIo $io Console io
     * @param string $platform Frontend platform
     * @return void
     */
    protected function bakePages(
        array $data,
        array $actions,
        Arguments $args,
        ConsoleIo $io,
        string $platform,
    ): void {
        $extension = $platform === 'react' ? 'tsx' : 'vue';
        $pages = [];
        foreach ($actions as $action) {
            if ($action === 'index') {
                $pages['Index'] = $platform . '/index';
            } elseif ($action === 'view') {
                $pages['View'] = $platform . '/view';
            } elseif ($action === 'add') {
                $pages['Add'] = $platform . '/form:add';
            } elseif ($action === 'edit') {
                $pages['Edit'] = $platform . '/form:edit';
            }
        }

        foreach ($pages as $file => $template) {
            [$template, $formAction] = array_pad(explode(':', $template), 2, null);
            $renderer = $this->createTemplateRenderer()->set($data);
            if ($formAction !== null) {
                $renderer->set('action', $formAction);
            }

            $contents = $renderer->generate('Crustum/InertiaUI.' . $template);

            if ($platform === 'react') {
                $pageDir = Inflector::dasherize($data['currentModelName']);
                $pageFile = strtolower($file) . '.' . $extension;
            } else {
                $pageDir = $data['currentModelName'];
                $pageFile = $file . '.' . $extension;
            }

            $path = $this->pagePath($args, $platform) . $pageDir . '/';
            $io->createFile($path . $pageFile, $contents, $this->force);
        }
    }
}
