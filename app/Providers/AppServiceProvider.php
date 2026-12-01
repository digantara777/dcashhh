<?php

namespace App\Providers;

use App\Support\ProductionSecurityBaseline;
use App\Support\TenantContext;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void { $this->app->scoped(TenantContext::class, fn () => new TenantContext()); }
    public function boot(): void
    {
        Model::preventLazyLoading(! app()->isProduction());
        RateLimiter::for('api', fn (Request $request) => Limit::perMinute(env('API_RATE_LIMIT_PER_MINUTE', 120))->by($request->user()?->id ?: $request->ip()));
        Gate::define('viewApiDocs', fn () => true);
        $issues = ProductionSecurityBaseline::issues();
        if ($issues !== []) Log::warning('Production security baseline check failed.', ['issues' => $issues]);
    }
}
