# SaaS Completion Restored

## What changed

- Created the restored branch from `copilot/payment-entitlement-enforcement` so the complete API route file remains unchanged.
- Added separate SaaS billing webhook routes.
- Added amount and currency validation for Midtrans and Xendit.
- Made paid-event processing transactional and idempotent.
- Added hourly subscription and invoice reconciliation.

## Verification

```bash
php artisan route:list --path=api/webhooks/billing
php artisan subscriptions:reconcile
php artisan test --filter='SubscriptionBillingPaymentTest|BillingServiceTest|EntitlementServiceTest'
php artisan test
vendor/bin/pint
```
