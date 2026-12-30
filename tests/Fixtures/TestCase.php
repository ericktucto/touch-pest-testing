<?php

declare(strict_types=1);

namespace Touch\Testing\Pest\Tests\Fixtures;

use Touch\Application;
use Touch\Testing\TestCase as BaseTestCase;

/** The tests run against the application of the fixtures. */
abstract class TestCase extends BaseTestCase
{
    #[\Override]
    protected function createApplication(): Application
    {
        return require __DIR__ . '/app/bootstrap/app.php';
    }
}
