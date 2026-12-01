<?php

namespace Tests\Feature;

use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Tenant;
use App\Services\SaaS\EntitlementService;
use App\Support\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class EntitlementServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_feature_access_comes_from_active_plan(): void
    {
        $tenant = Tenant::create(['slug' => 'feature-tenant', 'name' => 'Feature Tenant', 'status' => 'active']);
        $plan = SubscriptionPlan::create([
            'code' => 'feature-plan', 'name' => 'Feature Plan', 'monthly_price' => 1000,
            'features' => ['inventory' => true], 'status' => 'active', 'is_visible' => true,
        ]);
        Subscription::create(['tenant_id' => $tenant->id, 'plan_id' => $plan->id, 'status' => 'active']);

        $service = app(EntitlementService::class);
        $this->assertTrue($service->allowsFeature($tenant, 'inventory'));
        $this->assertFalse($service->allowsFeature($tenant, 'api_access'));
    }

    public function test_outlet_limit_is_enforced_server_side(): void
    {
        $tenant = Tenant::create(['slug' => 'limit-tenant', 'name' => 'Limit Tenant', 'status' => 'active']);
        $plan = SubscriptionPlan::create([
            'code' => 'one-outlet', 'name' => 'One Outlet', 'max_outlets' => 1,
            'features' => [], 'status' => 'active', 'is_visible' => true,
        ]);
        Subscription::create(['tenant_id' => $tenant->id, 'plan_id' => $plan->id, 'status' => 'active']);
        \Illuminate\DB\Facades\DB::table('outlets')->insert([
            'tenant_id' => $tenant->id, 'code' => 'ONE', 'name' => 'One', 'is_active' => true,
            'is_sales_enabled' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);

        try {
            app(EntitlementService::class)->assertCanCreate($tenant, 'outlets');
            $this->fail('Expected plan limit to be enforced.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('entitlement', $exception->errors());
        }
    }
}
