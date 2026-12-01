# Release QA Status

Branch: `copilot/saas-completion-restored`

## Preserved

- Complete `routes/api.php` from the entitlement baseline.
- Existing POS, CRM, inventory, finance, settings, report, and admin routes.
- Separate SaaS billing webhook registration.

## Added

- Subscription reconciliation command with grace-period and overdue-invoice handling.
- Idempotent payment event processing.
- Midtrans/Xendit amount and currency validation.
- Duplicate-payment regression coverage.

## Required before merge

1. Run `php artisan route:list --path=api/webhooks/billing`.
2. Run `php artisan subscriptions:reconcile` on a copy of production data or a test database.
3. Run focused SaaS tests.
4. Run the full test suite and Pint.
5. Verify route count and route names match `4bdf9bcef081601747ae2cf2661f9791c6d898f2` plus the two billing webhook routes.
