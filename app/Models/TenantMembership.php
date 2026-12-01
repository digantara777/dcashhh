<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class TenantMembership extends Pivot
{
    use HasFactory;

    protected $table = 'tenant_memberships';

    public $incrementing = true;

    protected $fillable = [
        'tenant_id', 'user_id', 'role', 'status', 'is_owner', 'last_accessed_at',
    ];

    protected function casts(): array
    {
        return [
            'is_owner' => 'boolean',
            'last_accessed_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
