<?php

namespace App\Support;

use App\Models\Tenant;

trait TenantOwnedModel
{
    protected static function bootTenantOwnedModel(): void
    {
        static::addGlobalScope('tenant', function ($builder) {
            $tenantId = app(TenantContext::class)->id();

            if ($tenantId !== null) {
                $builder->where($builder->getModel()->getTable() . '.tenant_id', $tenantId);
            }
        });

        static::creating(function ($model) {
            $tenantId = app(TenantContext::class)->id();
            if ($tenantId !== null && $model->getAttribute('tenant_id') === null) {
                $model->setAttribute('tenant_id', $tenantId);
            }
        });
    }

    public function tenant(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
