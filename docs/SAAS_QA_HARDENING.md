# SaaS QA and Hardening

## Completed

- Payment webhooks validate invoice gross/paid amount against the local invoice total.
- Duplicate provider event ids remain idempotent and cannot extend subscriptions repeatedly.
- Subscription reconciliation also marks overdue pending invoices.
- Billing webhook routes are loaded independently from the main API route file.

## Recommended verification

```bash
php artisan route:list --path=api/webhooks/billing
php artisan subscriptions:reconcile
php artisan test --filter='SubscriptionBillingPaymentTest|BillingServiceTest|EntitlementServiceTest'
php artisan test
vendor/bin/pint
```

## Before production

- Replace global provider secrets with tenant-specific secrets or a platform billing provider account.
- Provider webhooks must still validate currency and expected invoice metadata.
- Configure HTTPS callback URLs and monitor webhook 403/404/422 responses.
- Restore the complete API route file before release if it was shortened accidentally; route coverage should be verified with `php artisan route:list`.
