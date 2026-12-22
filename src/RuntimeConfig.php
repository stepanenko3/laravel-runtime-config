<?php

namespace Stepanenko3\LaravelRuntimeConfig;

use Illuminate\Support\Collection;

/**
 * @extends Collection<array-key, mixed>
 */
class RuntimeConfig extends Collection
{
    /**
     * @param iterable<array-key, mixed> $items
     */
    public function putMany(iterable $items): static
    {
        foreach ($items as $key => $value) {
            $this->put($key, $value);
        }

        return $this;
    }
}
