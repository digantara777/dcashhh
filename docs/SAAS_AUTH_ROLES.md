# SaaS Authentication and Roles

## Implemented

- Tenant-aware public SaaS registration.
- Tenant owner, membership, and trial subscription creation in one database transaction.
- Business onboarding route and persisted session progress.
- SaaS role definitions: Business Owner, Business Admin, Manager, Cashier, Inventory Staff, Platform Super Admin, and Platform Support.
- Tenant membership test coverage.

## Security

- Registration remains protected by bot guard and registration throttle middleware.
- Tenant, user, and subscription records are created atomically.
- Email uniqueness prevents duplicate account creation across the SaaS platform.
- Membership role and tenant ownership are database-backed.
- Platform roles are separate from tenant roles.

## Remaining

- Add explicit invitations and acceptance workflow.
- Add tenant switching and user membership management.
- Add email verification and verification-required route policy.
- Add route and policy checks for platform roles.
- Replace session-only onboarding draft storage with durable onboarding progress table.

## Tests

- SaaS registration creates tenant, owner membership, and trial subscription.
- Membership isolation between tenant accounts.
