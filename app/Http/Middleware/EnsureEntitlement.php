<?php

namespace App\Http\Middleware;

use App\Services\SaaS\EntitlementService;
use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;

class EnsureEntitlement
{
    public function __construct(
        private readonly EntitlementService $entitlements,
        private readonly TenantContext $tenantContext,
    ) {}

    public function handle(Request $request, Closure $next, string $feature)
    {
        $tenant = $this->tenantContext->requireTenant();
        $this->entitlements->assertFeature($tenant, $feature);

        return $next($request);
    }
}
