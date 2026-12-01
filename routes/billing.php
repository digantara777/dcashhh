<?php

use App\Http\Controllers\SaaS\BillingController;
use App\Http\Controllers\SaaS\Platform\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'tenant'])->group(function () {
    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::post('/billing/invoices', [BillingController::class, 'createInvoice'])
        ->middleware('throttle:10,1')
        ->name('billing.invoices.store');
});

Route::get('/platform/admin', DashboardController::class)
    ->middleware(['auth', 'role:platform-super-admin'])
    ->name('platform.admin.dashboard');
