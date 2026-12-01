<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\Api\StoreProductRequest;
use App\Http\Requests\Product\Api\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Http\Traits\ApiResponder;
use App\Models\Product;
use App\Models\Warehouse;
use App\Services\OutletAccessService;
use App\Services\SaaS\EntitlementService;
use App\Support\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ApiResponder;

    public function __construct(private readonly OutletAccessService $outletAccessService) {}

    public function store(StoreProductRequest $request, TenantContext $tenantContext, EntitlementService $entitlements): JsonResponse
    {
        $tenant = $tenantContext->resolveForUser($request->user()) ?? $tenantContext->requireTenant();
        $entitlements->assertCanCreate($tenant, 'products');
        $validated = $request->validated();

        $product = Product::create([
            ...$validated,
            'tenant_id' => $tenant->id,
            'image' => $validated['image'] ?? '',
            'description' => $validated['description'] ?? '',
            'stock' => $validated['stock'] ?? 0,
            'min_stock' => $validated['min_stock'] ?? 0,
            'max_stock' => $validated['max_stock'] ?? 0,
            'tax_type' => $validated['tax_type'] ?? 'exclusive',
            'tax_rate' => $validated['tax_rate'] ?? 0,
            'is_composite' => $validated['is_composite'] ?? false,
        ]);

        $warehouseId = $request->integer('warehouse_id');
        if ($warehouseId) {
            $warehouse = Warehouse::where('tenant_id', $tenant->id)->findOrFail($warehouseId);
            abort_unless($this->outletAccessService->canUseWarehouse($request->user(), $warehouse), 403);
            $product->warehouses()->syncWithoutDetaching([$warehouseId => ['stock' => $validated['stock'] ?? 0]]);
        } else {
            $default = Warehouse::where('tenant_id', $tenant->id)->active()->orderBy('code')->first();
            if ($default) {
                $product->warehouses()->syncWithoutDetaching([$default->id => ['stock' => $validated['stock'] ?? 0]]);
            }
        }

        return $this->created(new ProductResource($product->load('category')), 'Produk berhasil dibuat');
    }

    public function index(Request $request): JsonResponse
    {
        $warehouseIds = $this->outletAccessService->warehousesFor($request->user())->pluck('id');
        $tenantId = app(TenantContext::class)->resolveForUser($request->user())?->id;
        $products = Product::query()->where('tenant_id', $tenantId)->with(['category', 'warehouses' => fn ($query) => $query->whereIn('warehouses.id', $warehouseIds)])->latest()->paginate($this->perPage());
        return $this->paginated($products, ProductResource::collection($products));
    }

    public function show(Request $request, Product $product): JsonResponse
    {
        $tenantId = app(TenantContext::class)->resolveForUser($request->user())?->id;
        abort_unless($product->tenant_id === $tenantId, 404);
        $warehouseIds = $this->outletAccessService->warehousesFor($request->user())->pluck('id');
        $product->load(['category', 'warehouses' => fn ($query) => $query->whereIn('warehouses.id', $warehouseIds)]);
        return $this->ok(new ProductResource($product));
    }

    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        $tenantId = app(TenantContext::class)->resolveForUser($request->user())?->id;
        abort_unless($product->tenant_id === $tenantId, 404);
        $product->update($request->validated());
        return $this->ok(new ProductResource($product->load('category')), 'Produk berhasil diperbarui');
    }

    public function destroy(Request $request, Product $product): JsonResponse
    {
        $tenantId = app(TenantContext::class)->resolveForUser($request->user())?->id;
        abort_unless($product->tenant_id === $tenantId, 404);
        $product->delete();
        return $this->noContent();
    }
}
