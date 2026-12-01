<?php

namespace App\Support;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait TenantOwnedModel
{
    protected static function bootTenantOwnedModel(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder): void {
            $tenantId = app(TenantContext::class)->id();

            // Authenticated application routes are required to establish context
            // in ResolveTenant. Outside a tenant request this scope is intentionally
            // omitted to preserve the existing public, token-based POS routes while
            // they are upgraded to resolve context from opaque access tokens.
            if ($tenantId !== null) {
                $builder->where($builder->getModel()->qualifyColumn('tenant_id'), $tenantId);
            }
        });

        static::creating(function ($model): void {
            $tenantId = app(TenantContext::class)->id();
            if ($tenantId !== null && $model->getAttribute('tenant_id') === null) {
                $model->setAttribute('tenant_id', $tenantId);
            }
        });
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function belongsToCurrentTenant(): bool
    {
        $tenantId = app(TenantContext::class)->id();

        return $tenantId !== null && (int) $this->getAttribute('tenant_id') === $tenantId;
    }
}
