<?php

namespace App\Models\Concerns;

use App\Support\TenantContext;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait TenantOwnedModel
{
    protected static function bootTenantOwnedModel(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder): void {
            $tenantId = app(TenantContext::class)->id();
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
