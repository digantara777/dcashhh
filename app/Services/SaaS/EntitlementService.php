<?php

namespace App\Services\SaaS;

use App\Models\Subscription;
use App\Models\Tenant;
use Illuminate\Validation\ValidationException;

class EntitlementService
{
    private const RESOURCE_TABLES = [
        'outlets' => 'outlets',
        'users' => 'users',
        'products' => 'products',
        'transactions' => 'transactions',
    ];

    public function subscription(Tenant $tenant): ?Subscription
    {
        return $tenant->subscriptions()
            ->with('plan')
            ->whereIn('status', ['trial', 'active', 'grace_period'])
            ->latest('id')
            ->first();
    }

    public function allowsFeature(Tenant $tenant, string $feature): bool
    {
        $subscription = $this->subscription($tenant);
        if (! $subscription || ! $subscription->plan) {
            return false;
        }

        if (! $this->isSubscriptionUsable($subscription)) {
            return false;
        }

        $features = $subscription->plan->features ?? [];

        return (bool) ($features[$feature] ?? false);
    }

    public function assertFeature(Tenant $tenant, string $feature): void
    {
        if (! $this->allowsFeature($tenant, $feature)) {
            throw ValidationException::withMessages([
                'entitlement' => "The {$feature} feature is not available on the current subscription.",
            ]);
        }
    }

    public function usage(Tenant $tenant, string $resource): int
    {
        if (! isset(self::RESOURCE_TABLES[$resource])) {
            throw new \InvalidArgumentException("Unsupported entitlement resource [{$resource}].");
        }

        $table = self::RESOURCE_TABLES[$resource];

        return \Illuminate\Support\Facades\DB::table($table)
            ->where('tenant_id', $tenant->id)
            ->count();
    }

    public function limit(Tenant $tenant, string $resource): ?int
    {
        $subscription = $this->subscription($tenant);
        if (! $subscription || ! $subscription->plan) {
            return 0;
        }

        $column = match ($resource) {
            'outlets' => 'max_outlets',
            'users' => 'max_users',
            'products' => 'max_products',
            'transactions' => 'max_transactions',
            default => throw new \InvalidArgumentException("Unsupported entitlement resource [{$resource}]."),
        };

        return $subscription->plan->{$column};
    }

    public function assertCanCreate(Tenant $tenant, string $resource): void
    {
        $this->assertSubscriptionUsable($tenant);
        $limit = $this->limit($tenant, $resource);
        $usage = $this->usage($tenant, $resource);

        if ($limit !== null && $usage >= $limit) {
            throw ValidationException::withMessages([
                'entitlement' => "You have reached the maximum of {$limit} {$resource} for your current plan. Upgrade your subscription to add more.",
                'usage' => "{$usage}/{$limit}",
            ]);
        }
    }

    public function assertSubscriptionUsable(Tenant $tenant): void
    {
        $subscription = $this->subscription($tenant);

        if (! $subscription || ! $this->isSubscriptionUsable($subscription)) {
            throw ValidationException::withMessages([
                'subscription' => 'This business subscription is not active. Review billing to restore access.',
            ]);
        }
    }

    private function isSubscriptionUsable(Subscription $subscription): bool
    {
        if (in_array($subscription->status, ['trial', 'active'], true)) {
            if ($subscription->status === 'trial' && $subscription->trial_ends_at?->isPast()) {
                return false;
            }
            if ($subscription->ends_at?->isPast()) {
                return false;
            }

            return true;
        }

        return $subscription->status === 'grace_period'
            && $subscription->grace_ends_at !== null
            && $subscription->grace_ends_at->isFuture();
    }
}
