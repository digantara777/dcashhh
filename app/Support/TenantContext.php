<?php

namespace App\Support;

use App\Models\Tenant;
use App\Models\User;

class TenantContext
{
    private ?Tenant $tenant = null;

    public function setTenant(?Tenant $tenant): void
    {
        $this->tenant = $tenant;
    }

    public function tenant(): ?Tenant
    {
        return $this->tenant;
    }

    public function id(): ?int
    {
        return $this->tenant?->id;
    }

    public function requireTenant(): Tenant
    {
        if (! $this->tenant) {
            abort(401, 'Tenant context is unavailable.');
        }

        return $this->tenant;
    }

    public function resolveForUser(User $user): ?Tenant
    {
        if ($user->tenant_id) {
            $tenant = Tenant::query()->find($user->tenant_id);
            if ($tenant && $tenant->isOperational()) {
                $this->setTenant($tenant);
                return $tenant;
            }
        }

        $membership = $user->tenantMemberships()
            ->where('tenant_memberships.status', 'active')
            ->whereNull('tenants.deleted_at')
            ->first();

        $tenant = $membership?->tenant;
        $this->setTenant($tenant);

        return $tenant;
    }
}
