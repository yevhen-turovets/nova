<?php

declare(strict_types=1);

namespace Webdeva\Tabs\Tests;

use Webdeva\Tabs\TabsServiceProvider;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            TabsServiceProvider::class,
        ];
    }
}
