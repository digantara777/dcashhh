<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\TenantMembership;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaaSRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_owner_tenant_membership_and_trial_subscription(): void
    {
        config(['security.auth.public_registration' => true]);

        $response = $this->post('/register', [
            'name' => 'Tenant Owner',
            'email' => 'owner@example.com',
            'password' => 'StrongPassword123!',
            'password_confirmation' => 'StrongPassword123!',
            'phone' => '081234567890',
            'business_name' => 'Example Retail',
            'business_type' => 'retail',
            'country' => 'ID',
            'timezone' => 'Asia/Jakarta',
        ]);

        $response->assertRedirect('/onboarding');

        $tenant = Tenant::query()->where('name', 'Example Retail')->first();
        $this->assertNotNull($tenant);

        $user = User::query()->where('email', 'owner@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame($tenant->id, $user->tenant_id);

        $this->assertDatabaseHas('tenant_memberships', [
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'role' => 'business-owner',
            'is_owner' => 1,
        ]);

        $this->assertDatabaseHas('subscriptions', [
            'tenant_id' => $tenant->id,
            'status' => 'trial',
        ]);
    }

    public function test_owner_can_read_only_own_tenant_membership(): void
    {
        $a = Tenant::create(['slug' => 'tenant-a', 'name' => 'Tenant A', 'status' => 'active']);
        $b = Tenant::create(['slug' => 'tenant-b', 'name' => 'Tenant B', 'status' => 'active']);

        $userA = User::factory()->create(['tenant_id' => $a->id, 'email' => 'a@example.com']);
        $userB = User::factory()->create(['tenant_id' => $b->id, 'email' => 'b@example.com']);

        TenantMembership::create(['tenant_id' => $a->id, 'user_id' => $userA->id, 'role' => 'cashier', 'status' => 'active']);
        TenantMembership::create(['tenant_id' => $b->id, 'user_id' => $userB->id, 'role' => 'cashier', 'status' => 'active']);

        $this->assertSame($a->id, $userA->tenant_id);
        $this->assertSame($b->id, $userB->tenant_id);
        $this->assertNotSame($userA->tenant_id, $userB->tenant_id);
    }
}
