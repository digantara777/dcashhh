# Tenant Core Progress

## Phase 2 Status

Tenant foundation and isolation middleware are implemented on branch `copilot/tenant-core`.

## Implemented

- Shared-database tenant model and tenant membership tables.
- Subscription plan and subscription core tables.
- Tenant usage, invitations, and legacy backfill migration.
- TenantContext scoped service.
- ResolveTenant middleware for web and API groups.
- Tenant global scopes on Outlet, Warehouse, and Product.
- Tenant ownership relations on User.
- Two-tenant isolation feature tests.

## Security Implications

- No authenticated route operates outside a resolved tenant unless public-route prefixes are explicitly exempted.
- Tenant-owned model writes automatically receive the current tenant ID.
- Existing IDs remain protected by global tenant scopes and ownership assertions are required for route objects.
- Public routes and support routes remain explicit and must not use tenant IDs in ordinary user input.

## Known Gaps

- Every remaining tenant-owned model is not yet scoped.
- Model global scopes are not enabled until all schema backfills are verified.
- The migration needs a production safety pass for foreign keys and index names.
- Email uniqueness and tenancy-aware Spatie permissions require further design.
- Entitlement and plan enforcement is not implemented yet.

## Test Coverage Added

- Cross-tenant Product read isolation.
- Cross-tenant Outlet read isolation.
- Tenant ID overwrite protection during model creation.

## Next Phase

Complete SaaS registration, tenant membership, invitation, and tenant-aware RBAC before enabling full model coverage.
