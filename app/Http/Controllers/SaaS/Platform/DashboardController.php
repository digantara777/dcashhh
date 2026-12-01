<?php

namespace App\Http\Controllers\SaaS\Platform;

use App\Http\Controllers\Controller;
use App\Models\BillingInvoice;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        abort_unless($request->user()?->hasRole('platform-super-admin'), 403);

        return Inertia::render('Platform/Admin/Overview', [
            'metrics' => [
                'tenants' => Tenant::query()->count(),
                'active_tenants' => Tenant::query()->whereIn('status', ['active', 'trial'])->count(),
                'users' => User::query()->count(),
                'subscriptions' => Subscription::query()->count(),
                'pending_invoices' => BillingInvoice::query()->where('status', 'pending')->count(),
                'plans' => SubscriptionPlan::query()->count(),
            ],
            'recentTenants' => Tenant::query()->latest()->limit(10)->get(['id', 'name', 'slug', 'status', 'created_at']),
            'recentInvoices' => BillingInvoice::query()->with('tenant:id,name')->latest()->limit(10)->get(),
        ]);
    }
}
