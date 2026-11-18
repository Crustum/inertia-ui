<?php
/**
 * Inertia layout.
 *
 * Dark mode: `dark` class comes from the `appearance` cookie
 * (`useAppearance()` writes it; first paint reads it here).
 * Assets: Vite dev server when no build manifest exists, hashed build
 * files from `webroot/dist/.vite/manifest.json` otherwise.
 *
 * Use it via `$this->viewBuilder()->setLayout('inertia');`
 *
 * @var \Cake\View\View $this
 */
$appearance = $this->request->getCookie('appearance');
$dark = $appearance === 'dark';
?>
<!DOCTYPE html>
<html lang="en"<?= $dark ? ' class="dark"' : '' ?>>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php
    // SSR head tags (including the per-page `<title>`) when the SSR server
    // renders the page; the static title when it does not. The empty-page
    // guard keeps error paths that reuse this layout from dispatching.
    $fallbackTitle = '<title>' . $this->fetch('title', 'CakePHP + Inertia') . '</title>';
    echo !empty($page) ? $this->Inertia->head($page, $fallbackTitle) : $fallbackTitle;
    ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?php
    $manifestPath = ROOT . DS . 'webroot' . DS . 'dist' . DS . '.vite' . DS . 'manifest.json';
    if (is_file($manifestPath)) {
        $manifest = json_decode((string)file_get_contents($manifestPath), true);
        $cssEntry = $manifest['resources/css/app.css'] ?? null;
        if (is_array($cssEntry) && isset($cssEntry['file'])) {
            echo $this->Html->css('/dist/' . $cssEntry['file']);
        }
        // Entry name depends on the scaffolded platform (`app.ts` for vue,
        // `app.tsx` for react); only the installed one exists in the manifest.
        $jsEntry = $manifest['resources/js/app.tsx'] ?? $manifest['resources/js/app.ts'] ?? null;
        foreach ((array)(($jsEntry['css'] ?? [])) as $css) {
            echo $this->Html->css('/dist/' . $css);
        }
        if (is_array($jsEntry) && isset($jsEntry['file'])) {
            echo $this->Html->script('/dist/' . $jsEntry['file'], ['type' => 'module']);
        }
    } else {
        echo $this->Html->script('http://localhost:5173/@vite/client', ['type' => 'module']);
        // Dev entry depends on the scaffolded platform; probe the host tree.
        $devEntry = is_file(ROOT . DS . 'resources' . DS . 'js' . DS . 'app.tsx')
            ? 'resources/js/app.tsx'
            : 'resources/js/app.ts';
        echo $this->Html->script('http://localhost:5173/' . $devEntry, ['type' => 'module']);
    }
    ?>
    <?= $this->fetch('script') ?>
</head>
<body>
    <?= $this->fetch('content') ?>
</body>
</html>
