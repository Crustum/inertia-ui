<?php
declare(strict_types=1);

namespace App\Controller;

use Crustum\InertiaCakephp\Controller\ControllerTrait;
use Crustum\InertiaCakephp\Page\PageFactory;

/**
 * Application home page.
 *
 * Extend freely: replace the placeholder grid with real widgets, feed
 * breadcrumbs from the navigation tree once U4 lands.
 */
class DashboardController extends AppController
{
    use ControllerTrait;

    /**
     * Render the Dashboard page.
     *
     * @return \Crustum\InertiaCakephp\Page\PageFactory|null
     */
    public function index(): ?PageFactory
    {
        $this->viewBuilder()->setLayout('inertia');

        return $this->inertia('Dashboard', [
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'href' => '/dashboard'],
            ],
        ]);
    }
}
