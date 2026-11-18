<?php
declare(strict_types=1);

namespace App\Controller;

use Crustum\InertiaCakephp\Controller\ControllerTrait;
use Crustum\InertiaCakephp\Page\PageFactory;

/**
 * Site settings page (appearance theme).
 *
 * Account management lives in the CakeDC Users track (`/profile`,
 * `/password/change`); this page only holds site-wide display settings.
 */
class SettingsController extends AppController
{
    use ControllerTrait;

    /**
     * Render the settings page.
     *
     * @return \Crustum\InertiaCakephp\Page\PageFactory|null
     */
    public function index(): ?PageFactory
    {
        $this->viewBuilder()->setLayout('inertia');

        return $this->inertia('settings/Profile');
    }
}
