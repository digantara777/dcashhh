<?php

namespace App\Services\SaaS;

use App\Models\BillingInvoice;
use App\Models\BillingPaymentEvent;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;

class SubscriptionBillingPaymentService
{
    public function markPaid(BillingInvoice $invoice, string $provider, string $eventId, ?string $reference = null, array $payload = []): bool
    {
        if (blank($eventId)) {
            throw new \InvalidArgumentException('The payment provider event id is required.');
        }

        return DB::transaction(function () use ($invoice, $provider, $eventId, $reference, $payload): bool {
            $invoice = BillingInvoice::whereKey($invoice->id)->lockForUpdate()->firstOrFail();

            if ($invoice->status === 'paid') {
                return false;
            }

            if (! in_array($invoice->status, ['pending', 'overdue'], true)) {
                return false;
            }

            $existing = BillingPaymentEvent::where('provider', $provider)
                ->where('provider_event_id', $eventId)
                ->first();

            if ($existing) {
                return false;
            }

            BillingPaymentEvent::create([
                'billing_invoice_id' => $invoice->id,
                'provider' => $provider,
                'provider_event_id' => $eventId,
                'provider_reference' => $reference,
                'status' => 'paid',
                'payload' => $payload,
            ]);

            $invoice->update(['status' => 'paid', 'paid_at' => now()]);
            $subscription = Subscription::whereKey($invoice->subscription_id)->lockForUpdate()->first();

            if ($subscription) {
                $startsAt = now();
                $endsAt = $invoice->billing_interval === 'annual'
                    ? $startsAt->copy()->addYear()
                    : $startsAt->copy()->addMonth();

                $subscription->update([
                    'status' => 'active',
                    'billing_interval' => $invoice->billing_interval,
                    'starts_at' => $startsAt,
                    'ends_at' => $endsAt,
                    'next_billing_at' => $endsAt,
                    'grace_ends_at' => null,
                    'cancelled_at' => null,
                ]);
            }

            return true;
        });
    }
}
