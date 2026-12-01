<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Users\DeleteUsersAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Http\Traits\ApiResponder;
use App\Models\Outlet;
use App\Models\User;
use App\Queries\Users\UserQuery;
use App\Services\AuditLogService;
use App\Services\SaaS\EntitlementService;
use App\Support\TenantContext;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    use ApiResponder;

    public function __construct(
        protected readonly AuditLogService $auditLogService,
        protected readonly UserQuery $userQuery,
        protected readonly DeleteUsersAction $deleteUsersAction,
        protected readonly TenantContext $tenantContext,
        protected readonly EntitlementService $entitlements,
    ) {}

    public function storeUser(StoreUserRequest $request): JsonResponse
    {
        $tenant = $this->tenantContext->resolveForUser($request->user()) ?? $this->tenantContext->requireTenant();
        $this->entitlements->assertCanCreate($tenant, 'users');

        $validated = $request->validated();
        $avatarPath = ($validated['avatar'] ?? null) ? $request->file('avatar')->store('avatars', 'public') : null;

        $user = User::create([
            'tenant_id' => $tenant->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'avatar' => $avatarPath,
        ]);
        $user->assignRole($validated['selectedRoles']);
        $user->outlets()->sync($this->userQuery->outletAssignments($request));

        $this->auditLogService->log(event: 'user.created', module: 'users', auditable: $user, description: 'Pengguna baru dibuat.', after: $this->userQuery->userPayload($user, $this->auditLogService->roleNames($validated['selectedRoles']), $avatarPath !== null));

        return $this->created($user->load('roles:id,name'));
    }

    public function listUsers(Request $request): JsonResponse
    {
        $tenant = $this->tenantContext->resolveForUser($request->user()) ?? $this->tenantContext->requireTenant();
        $users = User::query()->where('tenant_id', $tenant->id)->with('roles:id,name')->latest()->paginate($this->perPage())->withQueryString();
        return $this->paginated($users);
    }

    public function createData(): JsonResponse
    {
        return $this->ok(['roles' => Role::query()->select('id', 'name')->orderBy('name')->get(), 'outlets' => Outlet::active()->orderBy('name')->get(['id', 'code', 'name'])]);
    }

    public function editData(User $user): JsonResponse
    {
        $user->load(['roles:id,name', 'roles.permissions:id,name', 'outlets']);
        return $this->ok(['user' => $user, 'roles' => Role::query()->select('id', 'name')->orderBy('name')->get(), 'outlets' => Outlet::active()->orderBy('name')->get(['id', 'code', 'name'])]);
    }

    public function updateUser(UpdateUserRequest $request, User $user): JsonResponse
    {
        $validated = $request->validated();
        $beforeRoles = $user->roles()->pluck('name')->all();
        $before = $this->userQuery->userPayload($user, $beforeRoles, false);
        $avatarPath = $user->getRawOriginal('avatar');

        if ($validated['avatar'] ?? null) {
            if ($avatarPath) Storage::disk('public')->delete($avatarPath);
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        if (! empty($validated['password'])) $user->update(['password' => bcrypt($validated['password'])]);
        $user->update(['name' => $validated['name'], 'email' => $validated['email'], 'avatar' => $avatarPath]);
        $user->syncRoles($validated['selectedRoles']);
        $user->outlets()->sync($this->userQuery->outletAssignments($request));

        $afterRoles = $this->auditLogService->roleNames($validated['selectedRoles']);
        $after = $this->userQuery->userPayload($user->fresh(), $afterRoles, (bool) ($validated['avatar'] ?? false));
        $this->auditLogService->log(event: 'user.updated', module: 'users', auditable: $user, description: 'Data pengguna diperbarui.', before: $before, after: $after);

        return $this->ok($user->fresh()->load('roles:id,name'));
    }

    public function destroyUser($id): JsonResponse
    {
        try {
            $this->deleteUsersAction->execute((string) $id, auth()->id());
        } catch (DomainException $e) {
            return $this->error($e->getMessage(), 422);
        }
        return $this->noContent();
    }
}
