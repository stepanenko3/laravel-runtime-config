<?php

namespace Stepanenko3\LaravelRuntimeConfig;

use Illuminate\Support\ServiceProvider;

class RuntimeConfigServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // One store for the facade, the helper and injection; scoped, so Octane requests and
        // queue jobs start empty.
        $this->app->scoped(RuntimeConfig::class);
    }
}
