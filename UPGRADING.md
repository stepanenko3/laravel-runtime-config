# Upgrading

## To 2.0.0

- PHP 8.2+ and Laravel 12 or 13 are required.
- With Octane or a queue worker, values no longer carry over to the next request or job (they did through
  the facade's cached instance). Set them where each request or job starts.

## To 1.0.0
