<?php

namespace App\Services\SaaS;

use App\Models\BillingInvoice;
use App\Models\Subscription;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BillingService
{
    public function createInvoice(Tenant $tenant, string $interval = 'monthly'): BillingInvoice
    {
        if (! in_array($interval, ['monthly', 'annual'], true)) {
            throw ValidationException::withMessages(['billing_interval' => 'Choose monthly or annual billing.']);
        }

        return DB::transaction(function () use ($tenant, $interval): BillingInvoice {
            $subscription = $tenant->subscriptions()->with('plan')->latest('id')->lockForUpdate()->first();
            if (! $subscription || ! $subscription->plan) {
                throw ValidationException::withMessages(['subscription' => 'No subscription plan is available for billing.']);
            }
            if (in_array($subscription->status, ['cancelled', 'expired', 'suspended'], true)) {
                throw ValidationException::withMessages(['subscription' => 'This subscription cannot be renewed.']);
            }

            $amount = (int) ($interval === 'annual'
                ? $subscription->plan->annual_price
                : $subscription->plan->monthly_price);

            $startsAt = $subscription->ends_at?->copy()->isFuture()
                ? $subscription->ends_at->copy()
                : now();
            $endsAt = $interval === 'annual' ? $startsAt->copy()->addYear() : $startsAt->copy()->addMonth();

            return BillingInvoice::create([
                'tenant_id' => $tenant->id,
                'subscription_id' => $subscription->id,
                'number' => 'INV-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)),
                'status' => 'pending',
                'currency' => $tenant->currency ?: 'IDR',
                'subtotal' => $amount,
                'tax_amount' => 0,
                'total' => $amount,
                'billing_interval' => $interval,
                'period_starts_at' => $startsAt,
                'period_ends_at' => $endsAt,
                'due_at' => now()->addDays(7),
                'metadata' => ['plan_code' => $subscription->plan->code],
            ]);
        });
    }
}
