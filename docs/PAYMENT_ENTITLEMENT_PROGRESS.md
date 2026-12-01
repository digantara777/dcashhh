# Payment and Entitlement Enforcement Progress

## Implemented

- Idempotent SaaS invoice payment events and activation of paid subscriptions.
- Billing Midtrans/Xendit webhook endpoints with provider signature validation.
- Server-side outlet creation entitlement enforcement.
- Server-side checkout limit enforcement through POS and API checkout entry points.
- Billing payment event test covering duplicate provider events.

## Security

- Payment activation occurs only after provider verification and a locally unique provider event id.
- Duplicate callbacks do not activate a subscription twice.
- Invoice and subscription updates run in database transactions.
- Outlet and transaction creation checks both the active subscription and plan limits.

## Remaining

- Wire webhook routes into `routes/api.php`.
- Replace environment-only provider secrets with tenant-specific provider configuration for SaaS invoices.
- Apply `assertCanCreate()` to user and product creation actions.
- Add overdue/grace-period scheduled reconciliation.
