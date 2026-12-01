# Repository Project Audit

Date: 2026-12-01
Repository: digantara777/dcashhh
Baseline: upstream commit 99afaccf6e5773c1ecb803446c9c9c37de882177

## Existing Architecture

- Laravel 13 modular monolith using PHP 8.3+.
- Inertia.js 3 and React 19 frontend, with Vite and Tailwind CSS.
- MySQL for production and SQLite in-memory for PHPUnit tests.
- Sanctum API tokens and Spatie Laravel Permission for authentication and RBAC.
- Action/Service/Query/Data layering for transactional write operations and presentation reads.
- REST API v1 in routes/api.php, interactive Scramble documentation.
- Queue-backed jobs and scheduled tasks; database-backed queue/cache may be replaced with Redis in production.
- Optional separate Node.js WhatsApp gateway using whatsapp-web.js.
- PWA and IndexedDB offline transaction synchronization via client UUID.

## Existing POS Capabilities

- POS product search, barcode, cart, held carts, split payments, discounts, tax, customer selection, and receipts.
- Cashier shifts, cash movements, opening/closing cash, and reconciliation reports.
- Sales, sales returns, store credit, transaction cancellation/approval, public invoice links.
- Warehouses and outlets; user-specific outlet access; active shift outlet locking.
- Stock transactions, stock mutations, stock opname, stock transfers, FEFO batches, composite products, units, and reorder support.
- Purchasing, goods receiving, supplier returns, payables, receivables, and partial payments.
- Dine-in, QR menus, kitchen display, table sessions, bills, and kitchen ticket routing.
- CRM, customer segments, loyalty, vouchers, campaigns, and WhatsApp automation.
- Sales, profit, and insights reports plus PDF and Excel exports.

## Missing SaaS Features

- A tenant/business entity and tenant lifecycle.
- Tenant ownership on users and all tenant-specific tables.
- Central tenant resolution and server-side tenant scoping.
- SaaS registration, onboarding progress, and tenant invitations.
- Platform Super Admin and Support roles with separate management areas.
- Configurable plans, subscriptions, trials, invoices, payments, and entitlement enforcement.
- Platform analytics and tenant usage accounting.
- Centralized tenant-aware cache, storage, jobs, exports, notifications, and API context.
- Database and automated test coverage for cross-tenant isolation.

## Critical Risks

1. Existing outlet support is not a tenant boundary and has no tenant_id in the outlet model.
2. Many master and transaction tables lack tenant ownership. Some isolation can only come from warehouses/outlets but is not consistently enforced.
3. The current setup is effectively installation-based (`app_setup_completed`) rather than SaaS tenant registration.
4. The global `super-admin` role and one application owner may bypass intended tenant boundaries.
5. Global unique constraints, notably outlet and warehouse codes, cannot safely scale across tenants.
6. Existing records need a backfill tenant before tenant scoping can be enabled.
7. Spatie permissions are currently global to the application; SaaS tenant role isolation requires tenant-aware role/permission configuration or strict team context.
8. Public invoice and dine-in routes use access tokens but must remain tenant-safe and avoid exposing enumeration fields.

## Database Strategy

Use a shared database and shared schema with strict tenant_id columns. This preserves the existing modular architecture and avoids operational complexity of schema-per-tenant or database-per-tenant.

Safe migration sequence:

1. Create tenants, plans, subscriptions, payments, onboarding, usage, and platform settings tables.
2. Create one legacy tenant and backfill existing owners and records through controlled migrations/seed scripts.
3. Add tenant_id to every tenant-owned table, including users, outlets, warehouses, products, categories, customers, suppliers, sales, purchases, finance, CRM, settings, audit logs, and files.
4. Replace global uniqueness with tenant-scoped unique constraints where applicable.
5. Add composite indexes beginning with tenant_id for frequent lookup patterns.
6. Introduce model global scopes and a tenant context service.
7. Add ownership assertions to all route model binding and public resource lookups.

## Security Improvements

- Tenant and outlet context middleware for authenticated web and API requests.
- Fail closed: requests cannot operate without a resolvable tenant except approved platform/public routes.
- Cross-tenant IDOR tests for all resource types.
- Tenant-scoped roles and permissions with owner/super-admin separation.
- Rate limiting on registration, login, API, password reset, and support access.
- Tenant-scoped storage paths and signed download URLs.
- Webhook idempotency and signature verification.
- Audit support impersonation and all subscription/tenant administrative actions.
- Secure secret handling and strict environment/production configuration.

## Recommended Implementation Strategy

Adopt a backward-compatible, incremental transformation:

- Phase 1: audit and baseline docs.
- Phase 2: tenant, context, global scopes, migration/backfill, and isolation tests.
- Phase 3: SaaS roles, registration, invitations, password recovery, and verification.
- Phase 4: onboarding persistence and wizard UI.
- Phase 5: plans, subscriptions, entitlements, usage limits.
- Phase 6: platform admin dashboards.
- Phase 7+: preserve and tenantize existing outlet/POS workflows.

Do not enable tenant enforcement until a legacy tenant backfill and model coverage are complete. Do not expose all records to super-admin routes unless the request has an explicit platform-admin context.

## Phase 1 Status

Completed repository audit and implementation baseline. No application behavior or database schema changed in this phase.
