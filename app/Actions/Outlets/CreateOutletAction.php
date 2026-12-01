<?php

namespace App\Actions\Outlets;

use App\Data\Outlets\CreateOutletData;
use App\Models\Outlet;
use App\Models\Product;
use App\Models\User;
use App\Services\SaaS\EntitlementService;
use App\Support\TenantContext;
use Illuminate\Support\Facades\DB;

class CreateOutletAction
{
    public function __construct(
        private readonly TenantContext $tenantContext,
        private readonly EntitlementService $entitlements,
    ) {}

    public function execute(CreateOutletData $data, User $actor): Outlet
    {
        $tenant = $this->tenantContext->resolveForUser($actor) ?? $actor->tenant;
        if (! $tenant) {
            throw new \RuntimeException('Tenant context is unavailable.');
        }

        $this->entitlements->assertCanCreate($tenant, 'outlets');

        return DB::transaction(function () use ($data, $actor, $tenant): Outlet {
            $outlet = Outlet::create([
                'tenant_id' => $tenant->id,
                'code' => $data->code,
                'name' => $data->name,
                'is_active' => true,
                'is_sales_enabled' => $data->isSalesEnabled,
                'address' => $data->address,
                'phone' => $data->phone,
                'email' => $data->email,
            ]);

            $warehouse = $outlet->warehouses()->create([
                'tenant_id' => $tenant->id,
                'code' => $data->warehouseCode,
                'name' => $data->warehouseName,
                'type' => $outlet->is_sales_enabled ? 'branch' : 'warehouse',
                'address' => $outlet->address,
                'phone' => $outlet->phone,
                'is_active' => true,
                'sort_order' => 0,
            ]);

            $warehouse->products()->syncWithPivotValues(Product::where('tenant_id', $tenant->id)->pluck('id'), ['stock' => 0]);

            if (! $actor->isSuperAdmin()) {
                $actor->outlets()->syncWithoutDetaching([
                    $outlet->id => ['is_default' => true],
                ]);
            }

            return $outlet;
        });
    }
}
