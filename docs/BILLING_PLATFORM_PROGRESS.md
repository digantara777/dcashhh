# Billing and Platform Operations

## Implemented

- Tenant-scoped billing invoice records and invoice creation from the current subscription plan price.
- Monthly and annual invoice periods with unique invoice numbers and due dates.
- Billing summary page with subscription, usage, and invoice history.
- Read-only platform operations dashboard protected by the `platform-super-admin` role.
- Tests for invoice amount and unsupported billing interval.

## Safety boundaries

- Invoices remain pending; this change does not pretend a payment was made.
- No payment provider callback or manual paid-status endpoint is exposed. Provider signature verification, idempotency, reconciliation, and ledger design must be completed before accepting payments.
- Platform dashboard is read-only. Tenant suspension, refunds, and plan edits need audited commands and explicit policy checks.

## Remaining

- Integrate the selected payment provider and verified webhook lifecycle.
- Add billing notifications and overdue invoice handling.
- Apply `EntitlementService::assertCanCreate()` in all application create services/controllers.
- Add platform audit logs and tenant support tooling.
