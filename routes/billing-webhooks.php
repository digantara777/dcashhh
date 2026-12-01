<?php

use App\Http\Controllers\Api\V1\Webhooks\SubscriptionBillingWebhookController;
use Illuminate\Support\Facades\Route;

Route::prefix('api/webhooks/billing')->group(function () {
    Route::post('/midtrans', [SubscriptionBillingWebhookController::class, 'midtrans'])->name('webhooks.billing.midtrans');
    Route::post('/xendit', [SubscriptionBillingWebhookController::class, 'xendit'])->name('webhooks.billing.xendit');
});
