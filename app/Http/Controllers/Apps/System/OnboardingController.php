<?php

namespace App\Http\Controllers\Apps\System;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OnboardingController extends Controller
{
    public function index(Request $request): Response|RedirectResponse
    {
        $tenant = $request->user()?->currentTenant();
        abort_unless($tenant, 403);

        if ($tenant->onboarding_status === 'completed') {
            return redirect()->route('dashboard');
        }

        return Inertia::render('Onboarding/Index', [
            'tenant' => $tenant->only(['id', 'name', 'business_type', 'timezone', 'currency', 'locale', 'onboarding_status', 'onboarding_step']),
        ]);
    }

    public function step(Request $request, int $step): RedirectResponse
    {
        $validated = $request->validate([
            'data' => ['nullable', 'array'],
        ]);

        abort_unless($step >= 1 && $step <= 7, 422);
        $tenant = $request->user()?->currentTenant();
        abort_unless($tenant, 403);

        $progress = (array) $request->session()->get("tenant_onboarding_{$tenant->id}", []);
        $progress = array_replace($progress, $validated['data'] ?? []);
        $request->session()->put("tenant_onboarding_{$tenant->id}", $progress);

        $tenant->update([
            'onboarding_status' => $step >= 7 ? 'completed' : 'in_progress',
            'onboarding_step' => $step,
        ]);

        return redirect()->route('onboarding.index');
    }
}
