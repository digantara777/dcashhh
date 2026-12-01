<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillingPaymentEvent extends Model
{
    protected $fillable = ['billing_invoice_id', 'provider', 'provider_event_id', 'provider_reference', 'status', 'payload'];

    protected function casts(): array
    {
        return ['payload' => 'array'];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(BillingInvoice::class, 'billing_invoice_id');
    }
}
