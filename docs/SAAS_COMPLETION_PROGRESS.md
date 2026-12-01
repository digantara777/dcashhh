# SaaS Completion Progress

## Implemented

- Billing Midtrans/Xendit webhook routes are registered separately from POS payment webhooks.
- User and product creation now enforce tenant subscription limits and tenant ownership.
- Automated hourly subscription reconciliation moves expired trials/active periods into grace, then expired.
- Product and user tenant scoping was tightened for API reads and writes.

## Verification

Run:

```bash
php artisan route:list --path=webhooks
php artisan subscriptions:reconcile
php artisan test --filter='BillingServiceTest|SubscriptionBillingPaymentTest|EntitlementServiceTest'
```

## Remaining

- Replace global SaaS provider secrets with tenant-specific provider configuration.
- Add overdue invoice notification delivery.
- Add plan upgrade/downgrade lifecycle and audit trails.
- Reconcile provider webhooks with amount and currency validation.
