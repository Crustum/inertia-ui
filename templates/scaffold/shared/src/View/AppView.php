<?php
declare(strict_types=1);

namespace App\View;

use Cake\View\View;
use Crustum\InertiaCakephp\View\InertiaViewTrait;

/**
 * Application view.
 *
 * The trait builds the Inertia page by convention (`{Controller}/{action}`,
 * props from view vars) and renders the shared root template, so actions
 * never call a render helper — setting view vars (or returning redirects)
 * is enough. Controllers that must stay plain HTML opt out explicitly:
 * `$this->viewBuilder()->setClassName(View::class)`.
 */
class AppView extends View
{
    use InertiaViewTrait;

    /**
     * Initialization hook method.
     *
     * Use this method to add common initialization code like adding helpers.
     *
     * e.g. `$this->addHelper('Html');`
     *
     * @return void
     */
    public function initialize(): void
    {
        $this->addHelper('Crustum/InertiaCakephp.Inertia');
    }
}
