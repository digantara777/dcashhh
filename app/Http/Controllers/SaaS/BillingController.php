<?php

namespace App\Http\Controllers\SaaS;

use App\Http\Controllers\Controller;
use App\Models\BillingInvoice;
use App\Services\SaaS\BillingService;
use App\Services\SaaS\EntitlementService;
use App\Support\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class BillingController extends Controller
{
    public function index(TenantContext $context, EntitlementService $entitlements): InertiaResponse
    {
        $tenant = $context->requireTenant();
        $subscription = $entitlements->subscription($tenant);

        return Inertia::render('Billing/Index', [
            'subscription' => $subscription?->load('plan'),
            'invoices' => BillingInvoice::query()->where('tenant_id', $tenant->id)->latest()->limit(50)->get(),
            'usage' => collect(['outlets', 'users', 'products', 'transactions'])->mapWithKeys(fn (string $key) => [
                $key => ['used' => $entitlements->usage($tenant, $key), 'limit' => $entitlements->limit($tenant, $key)],
            ]),
        ]);
    }

    public function createInvoice(Request $request, TenantContext $context, BillingService $billing): RedirectResponse
    {
        $validated = $request->validate([
            'billing_interval' => ['required', Rule::in(['monthly', 'annual'])],
        ]);

        $invoice = $billing->createInvoice($context->requireTenant(), $validated['billing_interval']);

        return redirect()->route('billing.index')->with('status', "Invoice {$invoice->number} dibuat. Pembayaran akan tersedia setelah provider pembayaran dikonfigurasi.");
    }
}
