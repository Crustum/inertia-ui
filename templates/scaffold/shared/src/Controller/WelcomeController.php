<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Response;
use Crustum\InertiaCakephp\Controller\ControllerTrait;
use Crustum\InertiaCakephp\Page\PageFactory;

/**
 * Landing page.
 *
 * Extend freely: add props, swap the layout, gate behind auth once the
 * users track lands.
 */
class WelcomeController extends AppController
{
    use ControllerTrait;

    /**
     * Render the Welcome page.
     *
     * @return \Crustum\InertiaCakephp\Page\PageFactory|\Cake\Http\Response|null
     */
    public function index(): PageFactory|Response|null
    {
        $this->viewBuilder()->setLayout('inertia');

        return $this->inertia('Welcome', [
            'name' => 'CakePHP',
        ]);
    }
}
