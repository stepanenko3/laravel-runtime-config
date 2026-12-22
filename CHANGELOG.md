# Release Notes

## 2.0.0 (unreleased)

- Requires PHP 8.2+ and Laravel 12 or 13 (only `illuminate/support`).
- Fixed: nothing was bound in the container, so an injected `RuntimeConfig` (or `app(RuntimeConfig::class)`)
  was a new, empty store, apart from the facade's. It is a scoped binding now: one store per request, job or
  command, also with Octane and queue workers (the facade no longer caches its instance).
- Fixed: `runtime_config($key, $default)` only accepted a string default (`[]`, `0`, `false` threw a
  `TypeError`).
- `putMany()` accepts any iterable and returns the store (chainable).
- Tests (PHPUnit, Testbench) and CI.

## [1.0.0] - xxx-xx-xx

- First version
