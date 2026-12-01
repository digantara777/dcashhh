<?php

namespace Tests\Feature;

use App\Models\BillingInvoice;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Tenant;
use App\Services\SaaS\BillingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BillingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_billing_invoice_is_created_for_tenant_subscription_with_plan_price(): void
    {
        $tenant = Tenant::create(['slug' => 'billing-tenant', 'name' => 'Billing Tenant', 'currency' => 'IDR']);
        $plan = SubscriptionPlan::create([
            'code' => 'billing-test', 'name' => 'Billing Test', 'monthly_price' => 120000,
            'annual_price' => 1200000, 'features' => [], 'status' => 'active', 'is_visible' => true,
        ]);
        $subscription = Subscription::create(['tenant_id' => $tenant->id, 'plan_id' => $plan->id, 'status' => 'active']);

        $invoice = app(BillingService::class)->createInvoice($tenant, 'annual');

        $this->assertSame($tenant->id, $invoice->tenant_id);
        $this->assertSame($subscription->id, $invoice->subscription_id);
        $this->assertSame(1200000, $invoice->total);
        $this->assertSame('pending', $invoice->status);
        $this->assertNotEmpty($invoice->number);
    }

    public function test_invoice_creation_rejects_unsupported_billing_interval(): void
    {
        $tenant = Tenant::create(['slug' => 'billing-invalid', 'name' => 'Invalid']);
        $this->expectException(\Illuminate\Validation\ValidationException::class);
        app(BillingService::class)->createInvoice($tenant, 'weekly');
    }
}
