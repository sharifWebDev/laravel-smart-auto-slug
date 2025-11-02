<?php

declare(strict_types=1);

namespace Sharifuddin\LaravelSmartAutoSlug\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Sharifuddin\LaravelSmartAutoSlug\Providers\SmartAutoSlugServiceProvider;

abstract class TestCase extends Orchestra
{
    /**
     * Get package providers.
     *
     * @param  \Illuminate\Foundation\Application  $app
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            SmartAutoSlugServiceProvider::class,
        ];
    }

    /**
     * Define environment setup.
     *
     * @param  \Illuminate\Foundation\Application  $app
     */
    protected function getEnvironmentSetUp($app): void
    {
        // Setup default database to use sqlite :memory:
        $app['config']->set('database.default', 'testbench');
        $app['config']->set('database.connections.testbench', [
            'driver'   => 'sqlite',
            'database' => ':memory:',
            'prefix'   => '',
        ]);

        // Load package configuration
        $app['config']->set('smart-auto-slug', require __DIR__ . '/../config/smart-auto-slug.php');
    }

    /**
     * Define database migrations.
     */
    protected function defineDatabaseMigrations(): void
    {
        // For Laravel 8+ compatibility
        if (method_exists($this, 'loadMigrationsFrom')) {
            $this->loadMigrationsFrom(__DIR__ . '/Database/Migrations');
        }
    }
}
