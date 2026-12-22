<?php

namespace Stepanenko3\LaravelRuntimeConfig\Tests;

use Orchestra\Testbench\TestCase;
use PHPUnit\Framework\Attributes\Test;
use Stepanenko3\LaravelRuntimeConfig\Facades\RuntimeConfig as RuntimeConfigFacade;
use Stepanenko3\LaravelRuntimeConfig\RuntimeConfig;
use Stepanenko3\LaravelRuntimeConfig\RuntimeConfigServiceProvider;

class RuntimeConfigTest extends TestCase
{
    #[Test]
    public function values_are_shared_by_the_facade_the_helper_and_the_container(): void
    {
        RuntimeConfigFacade::putMany(['demo' => 100, 'site' => ['name' => 'Shop']]);
        app(RuntimeConfig::class)->put('from-container', true);

        $this->assertSame(100, RuntimeConfigFacade::get('demo'));
        $this->assertSame(100, runtime_config('demo'));
        $this->assertTrue(runtime_config('from-container'));
        $this->assertTrue(RuntimeConfigFacade::get('from-container'));
        $this->assertSame(['name' => 'Shop'], runtime_config('site'));
        $this->assertSame(['demo', 'site', 'from-container'], array_keys(runtime_config()));
    }

    #[Test]
    public function the_default_can_be_any_value(): void
    {
        $this->assertNull(runtime_config('missing'));
        $this->assertSame('x', runtime_config('missing', 'x'));
        $this->assertSame([], runtime_config('missing', []));
        $this->assertSame(5, runtime_config('missing', 5));
        $this->assertFalse(runtime_config('missing', false));
    }

    #[Test]
    public function put_many_can_be_chained(): void
    {
        $config = app(RuntimeConfig::class)->putMany(['a' => 1])->putMany(collect(['b' => 2]));

        $this->assertSame(['a' => 1, 'b' => 2], $config->all());
    }

    #[Test]
    public function values_do_not_leak_into_the_next_request_or_job(): void
    {
        RuntimeConfigFacade::put('tenant', 'first');

        // What Octane and the queue worker do between requests and jobs.
        $this->app->forgetScopedInstances();

        $this->assertNull(runtime_config('tenant'));
        $this->assertNull(RuntimeConfigFacade::get('tenant'));
    }

    protected function getPackageProviders($app): array
    {
        return [RuntimeConfigServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['RuntimeConfig' => RuntimeConfigFacade::class];
    }
}
