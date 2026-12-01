# SaaS Architecture

## Tenancy Strategy

The selected strategy is shared database with tenant_id, tenant-aware Eloquent global scopes, middleware resolved tenant context, and outlet authorization. This is the safest and least disruptive strategy for the existing Laravel modular monolith.

## Tenant Context

Implement `App\Support\TenantContext` as the single per-request tenant service. It holds the authenticated tenant, prevents switching to unauthorized tenants, and exposes tenant ID consistently.

A `ResolveTenant` middleware will:

- Skip public and platform-only routes explicitly.
- Require authenticated users to belong to exactly one current tenant context.
- Establish tenant context from the user relation or signed current-tenant session.
- Reject suspended, expired, or cancelled tenant access according to subscription policy.
- Resolve personal access tokens only through the token owner's tenant.

## Isolation Layers

1. Database: tenant_id on tenant-owned tables, composite indexes, foreign keys, and tenant-scoped unique constraints.
2. Models: global tenant scopes and tenant_id fill protection.
3. Controllers/Actions: validate ownership by tenant and outlet before mutation.
4. Routes: tenant middleware and object policies.
5. API: authenticated tenant context and permission abilities.
6. Jobs: capture tenant_id and restore TenantContext before execution.
7. Cache: prefix keys with tenant ID.
8. Files: `tenants/{tenant_id}/...` storage paths.
9. Exports/notifications: always filter within TenantContext.

## Core SaaS Entities

- tenants
- tenant_memberships
- subscription_plans
- subscriptions
- subscription_plan_features
- tenant_feature_overrides
- tenant_usage_metrics
- onboarding_progress
- tenant_invitations
- payments
- invoices
- subscription_events
- platform_settings
- audit_logs tenant/platform scope

## Role Model

Tenant permissions should continue using Spatie Laravel Permission. SaaS tenant roles map to existing permission names and remain customizable.

- Platform Super Admin
- Platform Support
- Business Owner
- Business Admin
- Manager
- Cashier
- Inventory Staff

Platform roles must not be ordinary tenant Spatie roles. Platform routes use explicit platform guards/policies and never inherit tenant permissions.

## Entitlement Enforcement

`EntitlementService` will be the only centralized service for:

- outlet, user, product, and transaction limits;
- feature checks;
- storage and API limits;
- subscription state checks;
- usage snapshots and upgrade explanations.

Middleware and actions call EntitlementService; plan checks must not be copied across controllers.

## Outlets

Existing warehouses are the inventory dimension and outlets are the sales/business dimension. Each tenant owns outlets and warehouses, and warehouse/outlet relationships must share a tenant_id.

## Public and Support Routes

Public routes are tenant-aware through opaque access tokens and must never list or accept tenant IDs as user input. Support access requires an explicit support session, tenant scope, audit record, and least-privilege permissions.

## Scaling

The modular monolith remains the primary unit. Redis is recommended for cache, rate limiting, locks, and queues when horizontal scaling begins. Database indexes and tenant-scoped read queries provide the initial scaling path. Microservices are not warranted at this stage.
