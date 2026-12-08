# Changelog

All notable changes to `laravel-postfinance-b2b` will be documented in this file.

## Unreleased

### Breaking
- PHP 8.5 and Laravel 13 are required; older versions are no longer supported.

### Changed
- Allow `guzzlehttp/guzzle` ^8 (^7.8 stays supported).
- Upgrade the SOAP stack to `phpro/soap-client` ^6.3 and `php-soap/psr18-wsse-middleware` ^4.2 (the 3.x / 2.x lines do not support PHP 8.5). Messages are still encoded and decoded by ext-soap into the same `Client\Type` classes; the public API is unchanged.

### Removed
- The direct `robrichards/wse-php` dependency: the WS-Security middleware ships its own XML-Security layer since 4.0.
- The `conflict` with `php-standard-library/php-standard-library`, which only existed for the abandoned `azjezz/psl` of the old SOAP stack.

### 0.0.1beta - 2022-09-15
