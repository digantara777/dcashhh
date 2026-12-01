<?php

namespace App\Models;

use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    private const POLICY_ABILITIES = ['view', 'viewAny', 'create', 'update', 'delete', 'print', 'refund', 'receive', 'pay', 'complete', 'finalize', 'close', 'cashMovement', 'settle', 'process', 'cancel'];
    use HasApiTokens, HasFactory, HasRoles, Notifiable { hasPermissionTo as protected spatieHasPermissionTo; checkPermissionTo as protected spatieCheckPermissionTo; }
    use MustVerifyEmailTrait;
    protected $fillable = ['name', 'email', 'password', 'avatar', 'locale', 'completed_tours'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['email_verified_at' => 'datetime', 'password' => 'hashed', 'completed_tours' => 'array']; }
    protected function avatar(): Attribute { return Attribute::make(get: function ($value) { if (! $value) return null; if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://') || str_starts_with($value, '/storage/')) return $value; return asset('storage/'.ltrim($value, '/')); }); }
    public function getPermissions() { return $this->getAllPermissions()->mapWithKeys(fn ($permission) => [$permission['name'] => true]); }
    public function isSuperAdmin() { return $this->hasRole('super-admin'); }
    public function hasPermissionTo($permission, $guardName = null): bool { return $this->isSuperAdmin() ? true : $this->spatieHasPermissionTo($permission, $guardName); }
    public function checkPermissionTo($permission, $guardName = null): bool { return $this->isSuperAdmin() ? ! (is_string($permission) && in_array($permission, self::POLICY_ABILITIES, true)) : $this->spatieCheckPermissionTo($permission, $guardName); }
    public function cashierShifts() { return $this->hasMany(CashierShift::class); }
    public function outlets(): BelongsToMany { return $this->belongsToMany(Outlet::class, 'user_outlets')->withPivot('is_default')->withTimestamps(); }
    public function auditLogs() { return $this->hasMany(AuditLog::class); }
    public function kitchenStations(): BelongsToMany { return $this->belongsToMany(KitchenStation::class, 'kitchen_station_user')->withTimestamps(); }
    public function tenantMemberships(): HasMany { return $this->hasMany(TenantMembership::class); }
    public function tenants(): BelongsToMany { return $this->belongsToMany(Tenant::class, 'tenant_memberships')->withPivot(['role', 'status', 'is_owner', 'last_accessed_at'])->withTimestamps(); }
    public function currentTenant(): ?Tenant { return $this->tenant_id ? Tenant::query()->find($this->tenant_id) : null; }
}
