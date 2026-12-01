<?php

namespace App\Http\Middleware;

use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;

class ResolveTenant
{
    public function __construct(private TenantContext $tenantContext) {}

    public function handle(Request $request, Closure $next)
    {
        $path = ltrim($request->path(), '/');

        if (
            str_starts_with($path, 'setup') ||
            str_starts_with($path, 'login') ||
            str_starts_with($path, 'register') ||
            str_starts_with($path, 'forgot-password') ||
            str_starts_with($path, 'reset-password') ||
            str_starts_with($path, 'dine') ||
            str_starts_with($path, 'portal') ||
            str_starts_with($path, 'share')
        ) {
            return $next($request);
        }

        $user = $request->user();
        if (! $user) {
            return $next($request);
        }

        $tenant = $this->tenantContext->resolveForUser($user);
        if (! $tenant) {
            abort(403, 'No active tenant workspace is available for this account.');
        }

        $request->attributes->set('tenant_id', $tenant->id);

        return $next($request);
    }
}
