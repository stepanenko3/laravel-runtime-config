# Runtime Config

[![Latest Version on Packagist](https://img.shields.io/packagist/v/stepanenko3/laravel-runtime-config.svg?style=flat-square)](https://packagist.org/packages/stepanenko3/laravel-runtime-config)
[![Total Downloads](https://img.shields.io/packagist/dt/stepanenko3/laravel-runtime-config.svg?style=flat-square)](https://packagist.org/packages/stepanenko3/laravel-runtime-config)
[![License](https://poser.pugx.org/stepanenko3/laravel-runtime-config/license)](https://packagist.org/packages/stepanenko3/laravel-runtime-config)

## Description

Runtime config based on collection for Laravel

## Requirements

- `php: ^8.2`
- `laravel/framework: ^12.0|^13.0`

## Installation

```bash
# Install the package
composer require stepanenko3/laravel-runtime-config
```

## Usage

```php
use Stepanenko3\LaravelRuntimeConfig\Facades\RuntimeConfig;

RuntimeConfig::putMany([
    'demo' => 100,
]);

RuntimeConfig::get('demo'); // result: 100
runtime_config('demo'); // result: 100
runtime_config('missing', []); // the default can be any value
runtime_config(); // all values

// The same store can be injected:
public function handle(\Stepanenko3\LaravelRuntimeConfig\RuntimeConfig $config) { ... }
```

Values live for the current request, job or command: the store is a scoped binding, so with Octane or a
queue worker every request and job starts empty.

## Credits

- [Artem Stepanenko](https://github.com/stepanenko3)

## Contributing

Thank you for considering contributing to this package! Please create a pull request with your contributions with detailed explanation of the changes you are proposing.

## License

This package is open-sourced software licensed under the [MIT license](LICENSE.md).
