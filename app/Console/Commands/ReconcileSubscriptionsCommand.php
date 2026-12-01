<?php

namespace App\Console\Commands;

use App\Models\BillingInvoice;
use App\Models\Subscription;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ReconcileSubscriptionsCommand extends Command
{
    protected $signature = 'subscriptions:reconcile';
    protected $description = 'Reconcile expired subscriptions and overdue invoices.';

    public function handle(): int
    {
        $now = now();
        $subscriptionsChanged = 0;
        $invoicesChanged = 0;

        DB::transaction(function () use ($now, &$subscriptionsChanged, &$invoicesChanged): void {
            Subscription::query()->whereIn('status', ['trial', 'active'])->where(function ($query) use ($now) {
                $query->where(function ($q) use ($now) {
                    $q->where('status', 'trial')->whereNotNull('trial_ends_at')->where('trial_ends_at', '<=', $now);
                })->orWhere(function ($q) use ($now) {
                    $q->where('status', 'active')->whereNotNull('ends_at')->where('ends_at', '<=', $now);
                });
            })->lockForUpdate()->get()->each(function (Subscription $subscription) use ($now, &$subscriptionsChanged): void {
                $subscription->update(['status' => 'grace_period', 'grace_ends_at' => $now->copy()->addDays(7)]);
                $subscriptionsChanged++;
            });

            Subscription::query()->where('status', 'grace_period')
                ->whereNotNull('grace_ends_at')
                ->where('grace_ends_at', '<=', $now)
                ->lockForUpdate()
                ->get()
                ->each(function (Subscription $subscription) use (&$subscriptionsChanged): void {
                    $subscription->update(['status' => 'expired']);
                    $subscriptionsChanged++;
                });

            BillingInvoice::query()->where('status', 'pending')
                ->whereNotNull('due_at')
                ->where('due_at', '<', $now)
                ->lockForUpdate()
                ->get()
                ->each(function (BillingInvoice $invoice) use (&$invoicesChanged): void {
                    $invoice->update(['status' => 'overdue']);
                    $invoicesChanged++;
                });
        });

        $this->info("Reconciled {$subscriptionsChanged} subscriptions and {$invoicesChanged} overdue invoices.");
        return self::SUCCESS;
    }
}
