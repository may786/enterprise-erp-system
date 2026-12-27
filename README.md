# LedgerWorks — ERP inventory operations

Original Laravel portfolio MVP for inventory, receipts, stock sales and an auditable movement ledger. Includes seed products, relational migrations, responsive Blade dashboard, validation, transaction-protected updates and feature tests. Values use integer minor units (fils for AED).

## Local installation
PHP 8.2+, Composer, PDO SQLite extension:
```sh
composer install
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate
php artisan serve
composer test
```
On Windows copy .env.example to .env and create an empty database/database.sqlite file. Open http://127.0.0.1:8000.

## Architecture
- routes/web.php — HTTP routes
- InventoryController — validation and transactional writes; atomic conditional stock decrement
- database/migrations — relational product and movement tables
- resources/views — Blade dashboard
- tests/Feature — oversell, receipt and sale scenarios

The movement ledger tracks inventory transaction values, not double-entry accounting. This local demo is not a full ERP: login, role permissions, invoices, branches, journals and production deployment are future work. Do not expose the unauthenticated demo publicly. AI-assisted starter; tests provided, PHP runtime was not available in the creation environment.

## Continuous integration

[![CI](https://github.com/may786/enterprise-erp-system/actions/workflows/ci.yml/badge.svg)](https://github.com/may786/enterprise-erp-system/actions/workflows/ci.yml)

The GitHub Actions workflow is configured for pushes, pull requests and manual runs. To reproduce the automated verification locally after satisfying the setup prerequisites:

```sh
composer test
```

A configured workflow is not evidence that a run succeeded; check the Actions tab for the latest result. This repository is a portfolio demonstration, not a production deployment.
