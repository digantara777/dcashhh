<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Tenant;
use App\Models\TenantMembership;
use App\Models\User;
use App\Support\BotGuard;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    public function create(): Response
    {
        abort_unless(config('security.auth.public_registration'), 404);

        return Inertia::render('Auth/Register', [
            'botGuard' => BotGuard::payload(),
            'plans' => SubscriptionPlan::query()
                ->where('is_visible', true)
                ->where('status', 'active')
                ->orderBy('monthly_price')
                ->get(['id', 'code', 'name', 'monthly_price', 'annual_price', 'trial_days', 'features']),
        ]);
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        abort_unless(config('security.auth.public_registration'), 404);
        $validated = $request->validated();

        $user = null;
        $tenant = null;

        DB::transaction(function () use ($validated, &$user, &$tenant) {
            $tenant = Tenant::create([
                'slug' => Str::slug($validated['business_name']).'-'.Str::lower(Str::random(6)),
                'name' => $validated['business_name'],
                'business_type' => $validated['business_type'] ?? null,
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['business_address'] ?? null,
                'tax_id' => $validated['tax_id'] ?? null,
                'timezone' => $validated['timezone'] ?? 'Asia/Jakarta',
                'currency' => 'IDR',
                'locale' => 'id',
                'status' => 'trial',
                'onboarding_status' => 'pending',
                'onboarding_step' => 1,
            ]);

            $user = User::create([
                'tenant_id' => $tenant->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => Hash::make($validated['password']),
            ]);

            $tenant->owner_user_id = $user->id;
            $tenant->save();

            TenantMembership::create([
                'tenant_id' => $tenant->id,
                'user_id' => $user->id,
                'role' => 'business_owner',
                'status' => 'active',
                'is_owner' => true,
            ]);

            $plan = SubscriptionPlan::query()->where('status', 'active')->where('is_visible', true)->orderBy('monthly_price')->first();
            if ($plan) {
                Subscription::create([
                    'tenant_id' => $tenant->id,
                    'plan_id' => $plan->id,
                    'status' => 'trial',
                    'billing_interval' => 'monthly',
                    'trial_ends_at' => now()->addDays($plan->trial_days),
                ]);
            }

            if (Role::where('name', 'business-owner')->exists()) {
                $user->assignRole('business-owner');
            } elseif (Role::where('name', 'super-admin')->exists()) {
                $user->assignRole('super-admin');
            }
        });

        event(new Registered($user));
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('onboarding.index');
    }
}
