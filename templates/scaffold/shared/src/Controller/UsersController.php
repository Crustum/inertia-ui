<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use CakeDC\Users\Controller\UsersController as BaseUsersController;
use Crustum\InertiaCakephp\Controller\Component\InertiaFormProtectionComponent;
use Crustum\InertiaCakephp\Controller\ControllerTrait;
use Crustum\InertiaCakephp\Support\EntityForm;

/**
 * Application users controller.
 *
 * Inherits every action from the CakeDC Users plugin untouched — no action
 * is copied or rewritten here. Inertia integration is centralized below:
 * the protection component owns per-action locked tokens, layout plus 422
 * status in `beforeRender()`, and the trait renders JSON pages for Inertia
 * (XHR) visits. Validation errors travel inside the entities; the view
 * layer reads them (like `FormHelper` does) and maps them onto the shared
 * error bag. Plugin messages surface via the core flash contract natively
 * (`flash.toast` / `flash.toasts` shared props), so no custom session
 * handling lives here. The logout action is unlocked from tamper
 * validation: it carries no fields and its button lives in the persistent
 * layout while tokens are page-scoped, so validation could only fail it.
 *
 * Extend freely: add actions or listen to the plugin events
 * (`EVENT_BEFORE_REGISTER`, `EVENT_AFTER_LOGIN_FAILURE`, …).
 */
class UsersController extends BaseUsersController
{
    use ControllerTrait;

    /**
     * @inheritDoc
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent(InertiaFormProtectionComponent::class, [
            'fields' => [
                'login' => ['username', 'password'],
                'register' => ['username', 'email', 'password', 'password_confirm', 'tos'],
                'requestResetPassword' => ['reference'],
                'changePassword' => ['current_password', 'password', 'password_confirm'],
                'resendTokenValidation' => ['reference'],
                'profile' => [],
            ],
        ]);

        if ($this->components()->has('FormProtection')) {
            $this->FormProtection->setConfig(
                'unlockedActions',
                array_values(array_unique(array_merge(
                    (array)$this->FormProtection->getConfig('unlockedActions'),
                    ['logout'],
                ))),
            );
        }
    }

    /**
     * @inheritDoc
     */
    public function beforeRender(EventInterface $event): void
    {
        parent::beforeRender($event);

        // Pages resolve by convention (`Users/login` => `pages/Users/Login.(vue|tsx)`);
        // view vars set by the traits become props automatically.
        $this->viewBuilder()->setLayout('inertia');

        if (!$this->request->is(['post', 'put', 'patch', 'delete'])) {
            return;
        }

        $state = EntityForm::collect($this->viewBuilder()->getVars());
        if (($state['errors'] ?? []) !== []) {
            $this->setResponse($this->getResponse()->withStatus(422));
        }
    }
}
