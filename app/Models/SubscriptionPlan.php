<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubscriptionPlan extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['code', 'name', 'description', 'monthly_price', 'annual_price', 'trial_days', 'max_outlets', 'max_users', 'max_products', 'max_transactions', 'storage_limit_bytes', 'api_requests_per_month', 'features', 'support_level', 'is_visible', 'status'];
    protected function casts(): array { return ['features' => 'array', 'is_visible' => 'boolean']; }
    public function subscriptions(): HasMany { return $this->hasMany(Subscription::class, 'plan_id'); }
}
