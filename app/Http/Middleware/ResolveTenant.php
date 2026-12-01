<?php

namespace App\Http\Middleware;

use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;

class ResolveTenant
{
    public function __construct(private readonly TenantContext $tenantContext) {}
    public function handle(Request $request, Closure $next)
    {
        $path = ltrim($request->path(), '/');
        foreach (['setup', 'login', 'register', 'forgot-password', 'reset-password', 'dine', 'dine-order', 'portal', 'share', 'docs/api', 'docs/api.json'] as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix.'/')) return $next($request);
        }
        $user = $request->user();
        if (! $user) return $next($request);
        $tenant = $this->tenantContext->resolveForUser($user);
        if (! $tenant) abort(403, 'No active tenant workspace is available for this account.');
        $request->attributes->set('tenant_id', $tenant->id);
        return $next($request);
    }
}
