<?php
declare(strict_types=1);

namespace Crustum\InertiaUI\Test\TestCase;

use Cake\TestSuite\StringCompareTrait;
use Cake\TestSuite\TestCase as BaseTestCase;

/**
 * Base test case with file comparison support.
 *
 * Mirrors the core bake test case: baked output is compared against
 * files in `tests/comparisons/` through `assertSameAsFile()`.
 * Test classes point `$_compareBasePath` at their comparisons directory.
 */
abstract class TestCase extends BaseTestCase
{
    use StringCompareTrait;
}
