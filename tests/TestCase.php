<?php

namespace Crewkit\Tests;

use Crewkit\CrewkitServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }

    protected function getPackageProviders($app): array
    {
        return [CrewkitServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $config = $app['config'];
        $config->set('database.default', 'testing');
        $config->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
        $config->set('crewkit.billing.webhook.enabled', true);
        $config->set('crewkit.billing.webhook.secret', 'whsec_test');
        $config->set('crewkit.billing.plans', ['price_pro' => 'pro']);
    }
}
