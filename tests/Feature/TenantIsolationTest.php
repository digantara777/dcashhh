<?php

namespace Tests\Feature;

use App\Models\Outlet;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_is_not_visible_across_tenants(): void
    {
        $tenantA = Tenant::create(['slug' => 'tenant-a', 'name' => 'Tenant A', 'status' => 'active']);
        $tenantB = Tenant::create(['slug' => 'tenant-b', 'name' => 'Tenant B', 'status' => 'active']);

        $userA = User::factory()->create(['tenant_id' => $tenantA->id]);
        $userB = User::factory()->create(['tenant_id' => $tenantB->id]);

        $categoryId = null;
        if (class_exists(\App\Models\Category::class)) {
            $category = \App\Models\Category::create([
                'tenant_id' => $tenantA->id,
                'title' => 'Test category',
            ]);
            $categoryId = $category->id;
        }

        $productA = Product::create([
            'tenant_id' => $tenantA->id,
            'title' => 'Tenant A Product',
            'category_id' => $categoryId,
            'buy_price' => 100,
            'sell_price' => 150,
            'stock' => 10,
            'tax_rate' => 0,
        ]);

        app(TenantContext::class)->setTenant($tenantA);
        $this->assertDatabaseHas('products', ['id' => $productA->id, 'tenant_id' => $tenantA->id]);
        $this->assertSame($productA->id, Product::query()->findOrFail($productA->id)->id);

        app(TenantContext::class)->setTenant($tenantB);
        $this->assertNull(Product::query()->find($productA->id));
        $this->assertFalse((bool) Outlet::query()->whereKey($productA->id)->exists());

        $this->assertSame($tenantA->id, $userA->tenant_id);
        $this->assertSame($tenantB->id, $userB->tenant_id);
    }

    public function test_tenant_cannot_create_outlet_with_another_tenants_id(): void
    {
        $tenantA = Tenant::create(['slug' => 'tenant-a', 'name' => 'Tenant A', 'status' => 'active']);
        $tenantB = Tenant::create(['slug' => 'tenant-b', 'name' => 'Tenant B', 'status' => 'active']);

        app(TenantContext::class)->setTenant($tenantA);
        $outletA = Outlet::create([
            'tenant_id' => $tenantB->id,
            'code' => 'A-OUTLET',
            'name' => 'Tenant A Outlet',
        ]);

        $this->assertSame($tenantA->id, $outletA->tenant_id);

        app(TenantContext::class)->setTenant($tenantB);
        $this->assertNull(Outlet::query()->find($outletA->id));
    }
}
