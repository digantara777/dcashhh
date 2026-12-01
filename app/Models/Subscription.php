<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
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

    public function tenant(): BelongsTo { return $this->belongsTo(Tenant::class); }
    public function plan(): BelongsTo { return $this->belongsTo(SubscriptionPlan::class, 'plan_id'); }
}
