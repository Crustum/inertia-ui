<?php
declare(strict_types=1);

namespace Crustum\InertiaUI\Test\TestCase\Command;

use Cake\Console\TestSuite\ConsoleIntegrationTestTrait;
use Cake\Utility\Inflector;
use Crustum\InertiaUI\Test\TestCase\TestCase;
use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use TestApp\Application;

/**
 * Inertia bake commands test.
 *
 * Bakes against the relation tables backed by the test schema and asserts
 * the generated controller and Vue pages carry the base bake
 * semantics: associations, validation wiring, sort links, and pagination.
 */
class InertiaBakeCommandsTest extends TestCase
{
    use ConsoleIntegrationTestTrait;

    /**
     * Output directory for baked Vue pages.
     *
     * @var string
     */
    protected string $outDir = '';

    /**
     * @inheritDoc
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->configApplication(Application::class, [CONFIG]);
        $this->outDir = TMP . 'inertia-bake' . DS;
        $this->_compareBasePath = TESTS . 'comparisons' . DS . 'Template' . DS;
    }

    /**
     * @inheritDoc
     */
    protected function tearDown(): void
    {
        $this->removeDir($this->outDir);

        $base = TESTS . 'TestApp' . DS . 'Controller' . DS;
        foreach ([$base . 'UiArticlesController.php', $base . 'UiMeetingsController.php'] as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }

        $this->removeDir(TESTS . 'TestCase' . DS . 'Controller');
        $this->getTableLocator()->clear();

        parent::tearDown();
    }

    /**
     * Bakes the controller with shared request validation.
     *
     * @return void
     */
    public function testBakeControllerArticles(): void
    {
        $this->exec('bake inertia controller UiArticles --no-test');

        $this->assertExitSuccess();

        $controller = (string)file_get_contents(TESTS . 'TestApp' . DS . 'Controller' . DS . 'UiArticlesController.php');
        $this->assertStringContainsString('namespace TestApp\\Controller;', $controller);
        $this->assertStringContainsString('class UiArticlesController extends AppController', $controller);
        $this->assertStringContainsString('use InertiaControllerTrait;', $controller);
        $this->assertStringContainsString('use Crustum\\InertiaUI\\Controller\\InertiaControllerTrait;', $controller);
        $this->assertStringContainsString('use Crustum\\InertiaCakephp\\Validation\\ValidateRequest;', $controller);
        $this->assertStringContainsString('use Crustum\\InertiaCakephp\\Validation\\RequestData;', $controller);
        $this->assertStringContainsString('use TestApp\\Model\\Table\\UiArticlesTable;', $controller);
        $this->assertStringContainsString('use Crustum\\InertiaCakephp\\Controller\\Component\\InertiaFormProtectionComponent;', $controller);
        $this->assertStringContainsString('$this->loadComponent(InertiaFormProtectionComponent::class);', $controller);
        $this->assertStringNotContainsString('FORM_FIELDS', $controller);
        $this->assertStringNotContainsString('unlockedActions', $controller);
        $this->assertStringNotContainsString('formTokenData', $controller);
        $this->assertStringNotContainsString('StoreUiArticleData', $controller);
        $this->assertStringNotContainsString('UpdateUiArticleData', $controller);
        $this->assertStringNotContainsString('TableBackedValidationTrait', $controller);
        $this->assertStringContainsString('public function index()', $controller);
        $this->assertStringContainsString("contain(['UiAuthors'])", $controller);
        $this->assertStringContainsString('paginateInertia($query))', $controller);
        $this->assertStringContainsString('public function add(#[ValidateRequest(table: UiArticlesTable::class)] RequestData $data)', $controller);
        $this->assertStringContainsString("'validate' => 'default'", $controller);
        $this->assertStringContainsString('public function edit(#[ValidateRequest(table: UiArticlesTable::class)] RequestData $data, $id = null)', $controller);
        $this->assertStringContainsString('public function delete($id = null)', $controller);
        $this->assertStringContainsString("allowMethod(['post', 'delete'])", $controller);
        $this->assertStringContainsString("find('list', limit: 200)", $controller);
        $this->assertStringContainsString("\$uiAuthors = \$this->UiArticles->UiAuthors->find('list', limit: 200)->all();", $controller);
        $this->assertStringContainsString("\$uiTags = \$this->UiArticles->UiTags->find('list', limit: 200)->all();", $controller);
        $this->assertStringContainsString("compact('uiArticle', 'uiAuthors', 'uiTags')", $controller);
        $this->assertStringNotContainsString("set('title'", $controller);
        $this->assertStringContainsString('@param \\Crustum\\InertiaCakephp\\Validation\\RequestData $data', $controller);
    }

    /**
     * Named validator sets resolve per action when the table defines them.
     *
     * @return void
     */
    public function testBakeControllerUsesNamedSets(): void
    {
        $this->exec('bake inertia controller UiMeetings --no-test');

        $this->assertExitSuccess();

        $controller = (string)file_get_contents(TESTS . 'TestApp' . DS . 'Controller' . DS . 'UiMeetingsController.php');
        $this->assertStringContainsString("'validate' => 'create'", $controller);
        $this->assertStringContainsString("'validate' => 'update'", $controller);
        $this->assertStringContainsString("public function add(#[ValidateRequest(table: UiMeetingsTable::class, set: 'create')] RequestData \$data)", $controller);
        $this->assertStringContainsString("public function edit(#[ValidateRequest(table: UiMeetingsTable::class, set: 'update')] RequestData \$data, \$id = null)", $controller);
    }

    /**
     * Bakes the controller test skeleton like the core command.
     *
     * @return void
     */
    public function testBakeControllerWritesTest(): void
    {
        $this->exec('bake inertia controller UiArticles');

        $this->assertExitSuccess();
        $this->assertFileExists(TESTS . 'TestCase' . DS . 'Controller' . DS . 'UiArticlesControllerTest.php');
    }

    /**
     * Bakes Vue pages bound to Viator actions.
     *
     * @return void
     */
    public function testBakeTemplateArticles(): void
    {
        $this->exec('bake inertia template UiArticles --path ' . escapeshellarg($this->outDir));

        $this->assertExitSuccess();

        $index = $this->vuePage('UiArticles', 'Index.vue');
        $this->assertSameAsFile('vue/' . __FUNCTION__ . '-Index.vue', $index);

        $add = $this->vuePage('UiArticles', 'Add.vue');
        $this->assertSameAsFile('vue/' . __FUNCTION__ . '-Add.vue', $add);

        $edit = $this->vuePage('UiArticles', 'Edit.vue');
        $this->assertSameAsFile('vue/' . __FUNCTION__ . '-Edit.vue', $edit);

        $view = $this->vuePage('UiArticles', 'View.vue');
        $this->assertSameAsFile('vue/' . __FUNCTION__ . '-View.vue', $view);
    }

    /**
     * Bakes the remaining input mappings from column types.
     *
     * @return void
     */
    public function testBakeTemplateMeetingsCoversInputMappings(): void
    {
        $this->exec('bake inertia template UiMeetings --path ' . escapeshellarg($this->outDir));

        $this->assertExitSuccess();

        $add = $this->vuePage('UiMeetings', 'Add.vue');
        $this->assertSameAsFile('vue/' . __FUNCTION__ . '-Add.vue', $add);

        $meetingIndex = $this->vuePage('UiMeetings', 'Index.vue');
        $this->assertSameAsFile('vue/' . __FUNCTION__ . '-Index.vue', $meetingIndex);
    }

    /**
     * The precognition flag wires live validation into baked forms.
     *
     * @return void
     */
    public function testBakeTemplateWithPrecognition(): void
    {
        $this->exec('bake inertia template UiArticles --path ' . escapeshellarg($this->outDir) . ' --with-precognition');

        $this->assertExitSuccess();

        $add = $this->vuePage('UiArticles', 'Add.vue');
        $this->assertSameAsFile('vue/' . __FUNCTION__ . '-Add.vue', $add);

        $edit = $this->vuePage('UiArticles', 'Edit.vue');
        $this->assertSameAsFile('vue/' . __FUNCTION__ . '-Edit.vue', $edit);
    }

    /**
     * Enum columns with labels bake index pages like plain values.
     *
     * @return void
     */
    public function testBakeTemplateIndexWithEnum(): void
    {
        $this->exec('bake inertia template UiMeetings --actions index --path ' . escapeshellarg($this->outDir));

        $this->assertExitSuccess();

        $index = $this->vuePage('UiMeetings', 'Index.vue');
        $this->assertSameAsFile('vue/' . __FUNCTION__ . '.vue', $index);
    }

    /**
     * Enum columns with labels bake view pages like plain values.
     *
     * @return void
     */
    public function testBakeTemplateViewWithEnum(): void
    {
        $this->exec('bake inertia template UiMeetings --actions view --path ' . escapeshellarg($this->outDir));

        $this->assertExitSuccess();

        $view = $this->vuePage('UiMeetings', 'View.vue');
        $this->assertSameAsFile('vue/' . __FUNCTION__ . '.vue', $view);
    }

    /**
     * Enum columns without labels bake index pages like plain values.
     *
     * @return void
     */
    public function testBakeTemplateIndexWithEnumNoLabel(): void
    {
        $this->exec('bake inertia template UiArticles --actions index --path ' . escapeshellarg($this->outDir));

        $this->assertExitSuccess();

        $index = $this->vuePage('UiArticles', 'Index.vue');
        $this->assertSameAsFile('vue/' . __FUNCTION__ . '.vue', $index);
    }

    /**
     * Enum columns without labels bake view pages like plain values.
     *
     * @return void
     */
    public function testBakeTemplateViewWithEnumNoLabel(): void
    {
        $this->exec('bake inertia template UiArticles --actions view --path ' . escapeshellarg($this->outDir));

        $this->assertExitSuccess();

        $view = $this->vuePage('UiArticles', 'View.vue');
        $this->assertSameAsFile('vue/' . __FUNCTION__ . '.vue', $view);
    }

    /**
     * React: bakes the controller pages as TSX.
     *
     * @return void
     */
    public function testBakeTemplateReactArticles(): void
    {
        $this->exec('bake inertia template UiArticles --platform react --path ' . escapeshellarg($this->outDir));

        $this->assertExitSuccess();

        $index = $this->reactPage('UiArticles', 'index.tsx');
        $this->assertSameAsFile('react/' . __FUNCTION__ . '-Index.tsx', $index);

        $add = $this->reactPage('UiArticles', 'add.tsx');
        $this->assertSameAsFile('react/' . __FUNCTION__ . '-Add.tsx', $add);

        $edit = $this->reactPage('UiArticles', 'edit.tsx');
        $this->assertSameAsFile('react/' . __FUNCTION__ . '-Edit.tsx', $edit);

        $view = $this->reactPage('UiArticles', 'view.tsx');
        $this->assertSameAsFile('react/' . __FUNCTION__ . '-View.tsx', $view);
    }

    /**
     * React: bakes the remaining input mappings from column types.
     *
     * @return void
     */
    public function testBakeTemplateReactMeetingsCoversInputMappings(): void
    {
        $this->exec('bake inertia template UiMeetings --platform react --path ' . escapeshellarg($this->outDir));

        $this->assertExitSuccess();

        $add = $this->reactPage('UiMeetings', 'add.tsx');
        $this->assertSameAsFile('react/' . __FUNCTION__ . '-Add.tsx', $add);

        $meetingIndex = $this->reactPage('UiMeetings', 'index.tsx');
        $this->assertSameAsFile('react/' . __FUNCTION__ . '-Index.tsx', $meetingIndex);
    }

    /**
     * React: the precognition flag wires live validation into baked forms.
     *
     * @return void
     */
    public function testBakeTemplateReactWithPrecognition(): void
    {
        $this->exec('bake inertia template UiArticles --platform react --path ' . escapeshellarg($this->outDir) . ' --with-precognition');

        $this->assertExitSuccess();

        $add = $this->reactPage('UiArticles', 'add.tsx');
        $this->assertSameAsFile('react/' . __FUNCTION__ . '-Add.tsx', $add);

        $edit = $this->reactPage('UiArticles', 'edit.tsx');
        $this->assertSameAsFile('react/' . __FUNCTION__ . '-Edit.tsx', $edit);
    }

    /**
     * React: enum columns with labels bake index pages like plain values.
     *
     * @return void
     */
    public function testBakeTemplateReactIndexWithEnum(): void
    {
        $this->exec('bake inertia template UiMeetings --platform react --actions index --path ' . escapeshellarg($this->outDir));

        $this->assertExitSuccess();

        $index = $this->reactPage('UiMeetings', 'index.tsx');
        $this->assertSameAsFile('react/' . __FUNCTION__ . '.tsx', $index);
    }

    /**
     * React: enum columns with labels bake view pages like plain values.
     *
     * @return void
     */
    public function testBakeTemplateReactViewWithEnum(): void
    {
        $this->exec('bake inertia template UiMeetings --platform react --actions view --path ' . escapeshellarg($this->outDir));

        $this->assertExitSuccess();

        $view = $this->reactPage('UiMeetings', 'view.tsx');
        $this->assertSameAsFile('react/' . __FUNCTION__ . '.tsx', $view);
    }

    /**
     * React: enum columns without labels bake index pages like plain values.
     *
     * @return void
     */
    public function testBakeTemplateReactIndexWithEnumNoLabel(): void
    {
        $this->exec('bake inertia template UiArticles --platform react --actions index --path ' . escapeshellarg($this->outDir));

        $this->assertExitSuccess();

        $index = $this->reactPage('UiArticles', 'index.tsx');
        $this->assertSameAsFile('react/' . __FUNCTION__ . '.tsx', $index);
    }

    /**
     * React: enum columns without labels bake view pages like plain values.
     *
     * @return void
     */
    public function testBakeTemplateReactViewWithEnumNoLabel(): void
    {
        $this->exec('bake inertia template UiArticles --platform react --actions view --path ' . escapeshellarg($this->outDir));

        $this->assertExitSuccess();

        $view = $this->reactPage('UiArticles', 'view.tsx');
        $this->assertSameAsFile('react/' . __FUNCTION__ . '.tsx', $view);
    }

    /**
     * Unknown platforms report an error naming the supported ones.
     *
     * @return void
     */
    public function testBakeTemplateRejectsUnknownPlatform(): void
    {
        $this->exec('bake inertia template UiArticles --path ' . escapeshellarg($this->outDir) . ' --platform svelte');

        $this->assertExitError();
        $this->assertErrorContains('not baked yet');
    }

    /**
     * The route snippet prints instead of editing routes.
     *
     * @return void
     */
    public function testBakeControllerPrintOutputsRouteSnippet(): void
    {
        $this->exec('bake inertia controller UiArticles --no-test --print');

        $this->assertExitSuccess();
        $this->assertOutputContains("\$routes->connect('/ui_articles/view/{id}'");
        $this->assertOutputContains("'action' => 'add'");
        $this->assertOutputContains('_method');
    }

    /**
     * Read a baked React page (dasherized dir, lowercase file).
     *
     * @param string $controller Controller name
     * @param string $page Page file name
     * @return string Page contents
     */
    protected function reactPage(string $controller, string $page): string
    {
        $path = $this->outDir . 'resources' . DS . 'js' . DS . 'pages' . DS .
            Inflector::dasherize($controller) . DS . $page;
        $this->assertFileExists($path, $page);

        return (string)file_get_contents($path);
    }

    /**
     * Read a baked Vue page.
     *
     * @param string $controller Controller name
     * @param string $page Page file name
     * @return string Page contents
     */
    protected function vuePage(string $controller, string $page): string
    {
        $path = $this->outDir . 'resources' . DS . 'js' . DS . 'Pages' . DS . $controller . DS . $page;
        $this->assertFileExists($path, $page);

        return (string)file_get_contents($path);
    }

    /**
     * Remove a directory recursively.
     *
     * @param string $dir Directory
     * @return void
     */
    protected function removeDir(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST,
        );
        foreach ($iterator as $file) {
            /** @var \SplFileInfo $file */
            $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
        }

        rmdir($dir);
    }
}
