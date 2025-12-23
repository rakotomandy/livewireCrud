<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

/**
 * Application service provider.
 *
 * Use `register()` to bind services into the container and `boot()` to
 * perform actions after all providers have been registered (route model
 * bindings, event listeners, etc.). Keep provider responsibilities focused.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services into the container.
     * This is the place to bind implementations to interfaces or register
     * small, framework-level services. Avoid heavy logic here.
     */
    public function register(): void
    {
        // Register container bindings or merge configuration here as needed.
    }

    /**
     * Bootstrap any application services.
     * Runs after all providers are registered. Use this for route bindings,
     * setting default string lengths, or registering custom validators.
     */
    public function boot(): void
    {
        // Bootstrapping application services when required.
    }
}
