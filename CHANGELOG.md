# Changelog

All notable changes to `laravel-postfinance-b2b` will be documented in this file.

## Unreleased

### Changed
- Tests that call the PostFinance test service are in the `live` group: `composer test` runs offline, `composer test-live` runs the live group; CI runs the group in one optional job.
- PHP 8.6 and later are supported (`require.php` `^8.5`).

## v14.0.0 - 2026-12-08

### Breaking
- PHP 8.5 and Laravel 13 are required; PHP 8.2–8.4 and Laravel 12 are no longer supported.
- The version jumps from v12 to v14 to align with the other codebar-ag packages; there is no v13 release.

### Fixed
- The WS-Security password is masked in debug HTTP logs.
- Missing credentials are reported with a clear message.

### Changed
- Allow `guzzlehttp/guzzle` ^8 (^7.8 stays supported).
- Allow `pestphp/pest` ^5 for development.
- Upgrade the SOAP stack to `phpro/soap-client` ^6.3 and `php-soap/psr18-wsse-middleware` ^4.2 (the 3.x / 2.x lines do not support PHP 8.5). Messages are still encoded and decoded by ext-soap into the same `Client\Type` classes; the public API is unchanged.

### Removed
- The direct `robrichards/wse-php` dependency: the WS-Security middleware ships its own XML-Security layer since 4.0.
- The `conflict` with `php-standard-library/php-standard-library`, which only existed for the abandoned `azjezz/psl` of the old SOAP stack.

### 0.0.1beta - 2022-09-15
