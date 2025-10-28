<?php

declare(strict_types=1);

namespace BornMT\ServiceContracts\Tests;

use BornMT\ServiceContracts\Providers\ServiceContractsServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function getPackageProviders($app): array
    {
        return [
            ServiceContractsServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        // Setup default config
        $app['config']->set('service-contracts.auto_discover', true);
    }
}
