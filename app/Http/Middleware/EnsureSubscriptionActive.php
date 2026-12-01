<?php

namespace App\Http\Middleware;

use App\Services\SaaS\EntitlementService;
use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;

class EnsureSubscriptionActive
{
    public function __construct(
        private readonly EntitlementService $entitlements,
        private readonly TenantContext $tenantContext,
    ) {}

    public function handle(Request $request, Closure $next)
    {
        $this->entitlements->assertSubscriptionUsable($this->tenantContext->requireTenant());

        return $next($request);
    }
}
