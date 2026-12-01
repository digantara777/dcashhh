<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends \Illuminate\Database\Eloquent\Model
{
    protected $fillable = [
        'tenant_id', 'plan_id', 'status', 'billing_interval', 'trial_ends_at', 'starts_at',
        'ends_at', 'next_billing_at', 'grace_ends_at', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'trial_ends_at' => 'datetime', 'starts_at' => 'datetime', 'ends_at' => 'datetime',
            'next_billing_at' => 'datetime', 'grace_ends_at' => 'datetime', 'cancelled_at' => 'datetime',
        ];
    }

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function plan() { return $this->belongsTo(SubscriptionPlan::class, 'plan_id'); }
}

class SubscriptionPlan extends \Illuminate\Database\Eloquent\Model
{
    protected $fillable = [
        'code', 'name', 'description', 'monthly_price', 'annual_price', 'trial_days',
        'max_outlets', 'max_users', 'max_products', 'max_transactions', 'storage_limit_bytes',
        'api_requests_per_month', 'features', 'support_level', 'is_visible', 'status',
    ];

    protected function casts(): array
    {
        return ['features' => 'array', 'is_visible' => 'boolean'];
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'plan_id');
    }
}
