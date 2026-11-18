<?php
declare(strict_types=1);

namespace Crustum\InertiaUI;

use Cake\Console\CommandCollection;
use Cake\Core\BasePlugin;
use Crustum\InertiaUI\Command\InertiaScaffoldCommand;
use Override;

/**
 * Plugin for Crustum/InertiaUI
 */
class InertiaUIPlugin extends BasePlugin
{
    /**
     * @inheritDoc
     */
    #[Override]
    public function console(CommandCollection $commands): CommandCollection
    {
        $commands->add('inertia scaffold', InertiaScaffoldCommand::class);

        return $commands;
    }
}
