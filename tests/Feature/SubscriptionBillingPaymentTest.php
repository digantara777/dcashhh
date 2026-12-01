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
        $invoice = BillingInvoice::create([
            'tenant_id' => $tenant->id,
            'subscription_id' => $subscription->id,
            'number' => 'INV-TEST-001',
            'status' => 'pending',
            'currency' => 'IDR',
            'subtotal' => 100000,
            'tax_amount' => 0,
            'total' => 100000,
            'billing_interval' => 'monthly',
        ]);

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
        $invoice = BillingInvoice::create([
            'tenant_id' => $tenant->id,
            'subscription_id' => $subscription->id,
            'number' => 'INV-TEST-002',
            'status' => 'pending',
            'currency' => 'IDR',
            'subtotal' => 50000,
            'tax_amount' => 0,
            'total' => 50000,
            'billing_interval' => 'monthly',
        ]);

        $service = app(SubscriptionBillingPaymentService::class);

        $this->assertTrue($service->markPaid($invoice, 'midtrans', 'evt-002'));
        $endsAt = $subscription->fresh()->ends_at?->toISOString();

        $this->assertFalse($service->markPaid($invoice, 'midtrans', 'evt-002'));
        $this->assertSame($endsAt, $subscription->fresh()->ends_at?->toISOString());
    }
}
