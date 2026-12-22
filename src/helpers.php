<?php

use Stepanenko3\LaravelRuntimeConfig\RuntimeConfig;

if (!function_exists('runtime_config')) {
    /**
     * Get a runtime config value (or all of them).
     */
    function runtime_config(?string $key = null, mixed $default = null): mixed
    {
        $config = app(RuntimeConfig::class);

        if ($key === null) {
            return $config->all();
        }

        return $config->get($key, $default);
    }
}
