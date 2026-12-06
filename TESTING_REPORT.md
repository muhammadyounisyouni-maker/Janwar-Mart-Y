# Janwar Mart — verification report

**Updated:** 2026-11-26

## Verified

- The feature suite passed: 26 tests and 238 assertions.
- PHP syntax checks passed for 151 project PHP files outside `vendor/` and generated framework storage.
- `composer validate --no-check-publish` passed.
- Blade template compilation (`php artisan view:cache`) passed; generated view cache was cleared afterward.
- `public/js/app.js` and `public/sw.js` passed Node.js syntax checks.
- Urdu and English translation JSON and `public/manifest.webmanifest` parsed successfully.
- Feature tests exercised the project migrations using an in-memory SQLite database. They cover authentication and OTP, listing publication and seller verification, order/payment state transitions, seller messaging, favorites, comparison, seller editing, plan-payment idempotency and expiry, admin controls, invoices, private documents, sitemap/robots output, and API visibility.

## Test environment and limits

Tests ran on PHP 8.5.13 with SQLite. MySQL/MariaDB behavior and a production deployment were not tested. PHPunit was invoked directly with the Composer autoloader because the desktop sandbox's configured PHPUnit bootstrap reported project files as unreadable; the test configuration itself was not changed for that workaround.

Responsive layout was reviewed in source, but no 360/768/1280 browser screenshots were captured. Real SMS delivery and a real payment provider were not tested. No aggregator has been selected, no merchant credentials have been configured, and the plan checkout intentionally remains disabled. The provider-independent tests use a synthetic verified-payment object; this does not demonstrate a live gateway integration.

## Run locally

After `composer install` and configuring a local `.env`, run:

```bash
php artisan test
```

The tests use SQLite in-memory and do not touch the configured MySQL database.
