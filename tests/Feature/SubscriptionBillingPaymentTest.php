<?php

namespace Tests\Feature;

use App\Models\BillingInvoice;
use App\Models\BillingPaymentEvent;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Tenant;
use App\Services\SaaS\SubscriptionBillingPaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionBillingPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_activation_is_idempotent(): void
    {
        $tenant = Tenant::create(['slug' => 'paid-billing', 'name' => 'Paid Billing', 'status' => 'trial']);
        $plan = SubscriptionPlan::create(['code' => 'paid-plan', 'name' => 'Paid Plan', 'monthly_price' => 100000, 'features' => [], 'status' => 'active']);
        $subscription = Subscription::create(['tenant_id' => $tenant->id, 'plan_id' => $plan->id, 'status' => 'trial']);
        $invoice = $this->invoice($tenant, $subscription, 'INV-TEST-001', 100000);

        $service = app(SubscriptionBillingPaymentService::class);

        $this->assertTrue($service->markPaid($invoice, 'xendit', 'evt-001', 'pay-001', ['test' => true]));
        $this->assertFalse($service->markPaid($invoice, 'xendit', 'evt-001', 'pay-001', ['test' => true]));
        $this->assertDatabaseHas('billing_invoices', ['id' => $invoice->id, 'status' => 'paid']);
        $this->assertDatabaseHas('subscriptions', ['id' => $subscription->id, 'status' => 'active']);
        $this->assertSame(1, BillingPaymentEvent::where('billing_invoice_id', $invoice->id)->count());
    }

    public function test_duplicate_event_does_not_extend_subscription_twice(): void
    {
        $tenant = Tenant::create(['slug' => 'duplicate-billing', 'name' => 'Duplicate Billing', 'status' => 'active']);
        $plan = SubscriptionPlan::create(['code' => 'duplicate-plan', 'name' => 'Duplicate Plan', 'monthly_price' => 50000, 'features' => [], 'status' => 'active']);
        $subscription = Subscription::create(['tenant_id' => $tenant->id, 'plan_id' => $plan->id, 'status' => 'active']);
        $invoice = $this->invoice($tenant, $subscription, 'INV-TEST-002', 50000);
        $service = app(SubscriptionBillingPaymentService::class);

        $this->assertTrue($service->markPaid($invoice, 'midtrans', 'evt-002'));
        $endsAt = $subscription->fresh()->ends_at?->toISOString();

        $this->assertFalse($service->markPaid($invoice, 'midtrans', 'evt-002'));
        $this->assertSame($endsAt, $subscription->fresh()->ends_at?->toISOString());
    }

    public function test_paid_invoice_does_not_record_an_unrelated_payment_event(): void
    {
        $tenant = Tenant::create(['slug' => 'already-paid', 'name' => 'Already Paid', 'status' => 'active']);
        $plan = SubscriptionPlan::create(['code' => 'already-paid-plan', 'name' => 'Already Paid Plan', 'monthly_price' => 1000, 'features' => [], 'status' => 'active']);
        $subscription = Subscription::create(['tenant_id' => $tenant->id, 'plan_id' => $plan->id, 'status' => 'active']);
        $invoice = $this->invoice($tenant, $subscription, 'INV-TEST-003', 1000, 'paid');

        $this->assertFalse(app(SubscriptionBillingPaymentService::class)->markPaid($invoice, 'xendit', 'evt-unrelated'));
        $this->assertDatabaseMissing('billing_payment_events', ['provider_event_id' => 'evt-unrelated']);
    }

    public function test_cancelled_invoice_cannot_be_marked_paid(): void
    {
        $tenant = Tenant::create(['slug' => 'cancelled-invoice', 'name' => 'Cancelled Invoice', 'status' => 'active']);
        $plan = SubscriptionPlan::create(['code' => 'cancelled-plan', 'name' => 'Cancelled Plan', 'monthly_price' => 1000, 'features' => [], 'status' => 'active']);
        $subscription = Subscription::create(['tenant_id' => $tenant->id, 'plan_id' => $plan->id, 'status' => 'active']);
        $invoice = $this->invoice($tenant, $subscription, 'INV-TEST-004', 1000, 'cancelled');

        $this->assertFalse(app(SubscriptionBillingPaymentService::class)->markPaid($invoice, 'midtrans', 'evt-cancelled'));
        $this->assertDatabaseHas('billing_invoices', ['id' => $invoice->id, 'status' => 'cancelled']);
        $this->assertDatabaseMissing('billing_payment_events', ['provider_event_id' => 'evt-cancelled']);
    }

    private function invoice(Tenant $tenant, Subscription $subscription, string $number, int $total, string $status = 'pending'): BillingInvoice
    {
        return BillingInvoice::create([
            'tenant_id' => $tenant->id,
            'subscription_id' => $subscription->id,
            'number' => $number,
            'status' => $status,
            'currency' => 'IDR',
            'subtotal' => $total,
            'tax_amount' => 0,
            'total' => $total,
            'billing_interval' => 'monthly',
        ]);
    }
}
