<?php

namespace Stepanenko3\LaravelRuntimeConfig\Facades;

use Illuminate\Support\Facades\Facade;

class RuntimeConfig extends Facade
{
    /**
     * Always ask the container: the store is scoped (a new one per Octane request and queue job).
     *
     * @var bool
     */
    protected static $cached = false;

    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return \Stepanenko3\LaravelRuntimeConfig\RuntimeConfig::class;
    }
}
