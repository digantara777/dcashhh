# Database Design

## Database Strategy

Use shared MySQL/PostgreSQL-compatible relational tables with tenant_id. SQLite remains supported for tests. This repo currently uses MySQL conventions and Laravel migrations.

## Core SaaS Tables

### tenants

- id
- slug unique
- name, legal_name, business_type
- owner_user_id nullable with FK
- email, phone, address
- logo_path, tax_id
- timezone, currency, locale
- status
- onboarding_step/status
- last_activity_at
- timestamps and soft deletes

### users

Add tenant_id, platform_role, current_outlet_id, status, and last_activity_at. Existing global email uniqueness must be evaluated: SaaS likely permits the same owner email across tenants with membership records. A tenant-scoped membership table becomes authoritative.

### tenant_memberships

- tenant_id
- user_id
- status
- is_owner
- last_accessed_at
- timestamps
- unique tenant_id/user_id

### outlets

Add tenant_id and tenant-scoped code uniqueness. Recommended unique constraint: tenant_id/code.

### warehouses

Add tenant_id and tenant-scoped code uniqueness.

### subscription_plans

- code, name, description
- monthly_price, annual_price
- trial_days
- max_outlets, max_users, max_products, max_transactions
- storage_mb, api_requests_per_month
- feature_key JSON or feature entitlements table
- support_level, visibility, status
- timestamps and soft deletes

### subscriptions

- tenant_id
- plan_id
- status
- trial_ends_at, starts_at, ends_at
- next_billing_at, cancelled_at, grace_ends_at
- billing_interval
- timestamps

### tenant_usage_metrics

- tenant_id
- period_start, period_end
- users_count, outlets_count, products_count, transaction_count
- storage_bytes, api_requests
- timestamps

### invoices and payments

- tenant_id, subscription_id
- provider, provider_reference, amount, currency
- status, due_at, paid_at
- idempotency_key unique provider/reference
- payload protected, receipt path
- timestamps

### onboarding_progress

- tenant_id
- owner_user_id
- step
- completed_steps JSON
- draft JSON with explicit validation
- timestamps

## Tenant-Owned Existing Tables

The minimum tenant ownership set includes:

- users/memberships
- outlets/warehouses/user_outlets
- categories/products/product_warehouse/units/batches/modifiers
- customers, suppliers
- transactions, transaction_details, transaction_tenders, carts
- stock mutations/transfers/opnames
- purchases, goods receiving, supplier returns
- receivables/payables
- sales returns
- cashier shifts/cash movements
- settings/payment/bank accounts
- dine-in, kitchen, CRM/loyalty/campaigns
- audit logs and uploaded files

## Backfill Rule

Create one legacy tenant for all records from the pre-SaaS installation. The backfill must:

1. Resolve the existing installed owner safely.
2. Create a tenant and owner membership.
3. Assign existing users to that tenant.
4. Add tenant_id to all legacy records.
5. Verify counts before and after backfill.
6. Fail migration if an existing record cannot be assigned unambiguously.

## Indexes

Every frequent tenant-owned table should include:

- tenant_id in indexes;
- tenant_id plus business lookup key;
- tenant_id plus created_at for reports;
- tenant_id plus warehouse/outlet;
- tenant_id plus status.

## Constraints

- Foreign keys use cascade where child data is tenant-owned and restricted for financial/platform references.
- Unique constraints are tenant scoped rather than global where tenants naturally reuse codes/SKUs.
- Cross-table foreign keys must be checked for tenant equality in application actions.

## Transactions

Sales, inventory, payments, subscriptions, and onboarding writes must use DB transactions and appropriate row locks. Existing stock operations already use locked inventory patterns and must retain them.

## Rollback

Tenant SaaS migration is additive during rollout. Rollback removes SaaS routes/features first and only drops new tables after legacy tenant data is confirmed exportable. Do not remove tenant_id columns or backfilled records during an application rollback.
