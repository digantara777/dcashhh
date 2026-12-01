# Implementation Roadmap

## Phase 1 — Audit and Baseline

- Inspect architecture and feature coverage.
- Document existing features and transformation risks.
- Create database migration strategy.
- Status: completed.

## Phase 2 — Tenant Foundation

- Add tenant, membership, subscription, plan, usage, onboarding, invitation, and audit structures.
- Add tenant_id to users, outlets, warehouses, products, categories, sales, settings, and key records.
- Backfill one legacy tenant.
- Add TenantContext, ResolveTenant middleware, tenant/global scopes, and ownership assertions.
- Add critical two-tenant isolation tests.

## Phase 3 — Authentication and Roles

- Multi-tenant registration and login.
- Platform and tenant role separation.
- Invitations and role assignment.
- Email verification and password recovery.
- Tenant switching for authorized users.

## Phase 4 — Onboarding

- Account, business, outlet, products, staff, subscription, and finish steps.
- Persist wizard progress.
- CSV/Excel product import and sample product option.
- Redirect completed tenants to the dashboard.

## Phase 5 — Subscription Engine

- Configurable plans and entitlements.
- Trial and lifecycle states.
- Usage tracking and limit enforcement.
- Upgrade, downgrade, cancellation, grace, suspension, and renewal.

## Phase 6 — Platform Admin

- Platform dashboard and tenant management.
- Plan and subscription management.
- Payment monitoring and platform audit logs.
- Sensitive actions require explicit platform authorization.

## Phase 7 — Multi-Outlet Hardening

- Tenant-aware outlet CRUD and limit enforcement.
- Outlet authorization on every operation.
- Tenant-scoped warehouse, transactions, settings, and reports.

## Phases 8–12

- POS workflow optimization.
- Abstract billing/webhooks/invoices.
- Database-backed tenant and platform analytics.
- Security test suite and performance review.
- Deployment, backup, monitoring, queue, scheduler, and rollback documentation.

## Delivery Guardrails

- Never enable tenant middleware until backfill and ownership tests pass.
- Do not rewrite existing POS controllers/services unless isolation or entitlement requires it.
- Every database migration must be reversible or explicitly document data retention behavior.
- Run PHP and React tests after every significant phase.
- No production credentials or secrets are committed.
