<?php

declare(strict_types=1);

namespace Sharifuddin\LaravelSmartAutoSlug\Providers;

use Illuminate\Support\ServiceProvider;

class SmartAutoSlugServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/smart-auto-slug.php',
            'smart-auto-slug'
        );

        $this->registerFacades();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->publishResources();
    }

    /**
     * Register package facades.
     */
    private function registerFacades(): void
    {
        $this->app->singleton('smart-auto-slug', function ($app) {
            return new \Sharifuddin\LaravelSmartAutoSlug\SmartAutoSlug();
        });
    }

    /**
     * Publish package resources.
     */
    private function publishResources(): void
    {
        if ($this->app->runningInConsole()) {
            // For Laravel 8+ we can use the publish method
            $this->publishes([
                __DIR__ . '/../../config/smart-auto-slug.php' => config_path('smart-auto-slug.php'),
            ], 'smart-auto-slug-config');
        }
    }
}
