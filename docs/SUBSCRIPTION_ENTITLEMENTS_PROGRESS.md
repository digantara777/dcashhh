# SaaS Subscription and Entitlement Foundation

## Implemented

- Central `EntitlementService` for plan feature decisions, subscription usability, usage counts, and resource limits.
- `subscription.active` and `entitlement:{feature}` middleware aliases.
- Server-side `assertCanCreate()` for outlet, user, product, and transaction limits.
- Starter, Growth, and Business plan seeder with editable database values.
- Feature-access and outlet-limit service tests.

## Important Integration Rule

Creation handlers must call `EntitlementService::assertCanCreate($tenant, 'outlets'|'users'|'products'|'transactions')` before inserts. Feature routes can use `entitlement:inventory` or `entitlement:advanced_reports`. The UI must display usage from the same service; browser-only checks are not enforcement.

## Not Yet Implemented

- Billing invoices/payments and payment gateway webhooks.
- Upgrade/downgrade lifecycle, scheduled renewal, cancellation, and payment reconciliation.
- Admin CRUD for plans.
- Enforcement calls at every existing create action/controller.
- Automated trial-expiration command and notification delivery.
