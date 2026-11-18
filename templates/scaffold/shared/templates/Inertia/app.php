<?php
/**
 * Inertia root view template.
 *
 * Rendered by `Crustum\InertiaCakephp\Controller\ControllerTrait::inertia()`
 * with the `page` view var (component, props, url, version). Boots the client
 * app: `resources/js/app.(ts|tsx)` reads it via `createInertiaApp`. Rendering goes
 * through `InertiaHelper::root()` so the page is server-rendered when the
 * SSR server is available, falling back to the Inertia v3 contract shape
 * (JSON payload in a `script[data-page]` tag plus an empty mount div).
 *
 * @var \Cake\View\View $view
 * @var array $page
 */
?>
<?= $this->Inertia->root($page ?? []) ?>
