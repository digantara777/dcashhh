<?php

use App\Http\Controllers\Api\V1\AdvancedSalesInsightsController as V1AdvancedSalesInsightsController;
use App\Http\Controllers\Api\V1\AuditLogController as V1AuditLogController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BankAccountController as V1BankAccountController;
use App\Http\Controllers\Api\V1\CashierShiftController as V1CashierShiftController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\CrmCampaignController as V1CrmCampaignController;
use App\Http\Controllers\Api\V1\CrmReminderController as V1CrmReminderController;
use App\Http\Controllers\Api\V1\CustomerController;
use App\Http\Controllers\Api\V1\CustomerSegmentController as V1CustomerSegmentController;
use App\Http\Controllers\Api\V1\CustomerVoucherController as V1CustomerVoucherController;
use App\Http\Controllers\Api\V1\DineAreaController as V1DineAreaController;
use App\Http\Controllers\Api\V1\DineOrderController as V1DineOrderController;
use App\Http\Controllers\Api\V1\DineTableController as V1DineTableController;
use App\Http\Controllers\Api\V1\DiscountApprovalController as V1DiscountApprovalController;
use App\Http\Controllers\Api\V1\GoodsReceivingController as V1GoodsReceivingController;
use App\Http\Controllers\Api\V1\MemberController as V1MemberController;
use App\Http\Controllers\Api\V1\OutletController as V1OutletController;
use App\Http\Controllers\Api\V1\PayableController as V1PayableController;
use App\Http\Controllers\Api\V1\PaymentSettingController as V1PaymentSettingController;
use App\Http\Controllers\Api\V1\PermissionController as V1PermissionController;
use App\Http\Controllers\Api\V1\Pos\CartController as PosCartController;
use App\Http\Controllers\Api\V1\Pos\CatalogController as PosCatalogController;
use App\Http\Controllers\Api\V1\Pos\CheckoutController as PosCheckoutController;
use App\Http\Controllers\Api\V1\Pos\ShiftController as PosShiftController;
use App\Http\Controllers\Api\V1\Pos\SyncController as PosSyncController;
use App\Http\Controllers\Api\V1\Pos\TransactionController as PosTransactionController;
use App\Http\Controllers\Api\V1\PriceListController as V1PriceListController;
use App\Http\Controllers\Api\V1\PricingRuleController as V1PricingRuleController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\ProfitReportController as V1ProfitReportController;
use App\Http\Controllers\Api\V1\PurchaseOrderController as V1PurchaseOrderController;
use App\Http\Controllers\Api\V1\ReceivableController as V1ReceivableController;
use App\Http\Controllers\Api\V1\RoleController as V1RoleController;
use App\Http\Controllers\Api\V1\SalesReportController as V1SalesReportController;
use App\Http\Controllers\Api\V1\SalesReturnController as V1SalesReturnController;
use App\Http\Controllers\Api\V1\SettingController as V1SettingController;
use App\Http\Controllers\Api\V1\StockMutationController as V1StockMutationController;
use App\Http\Controllers\Api\V1\StockOpnameController as V1StockOpnameController;
use App\Http\Controllers\Api\V1\StockTransferController as V1StockTransferController;
use App\Http\Controllers\Api\V1\SupplierController;
use App\Http\Controllers\Api\V1\SupplierReturnController as V1SupplierReturnController;
use App\Http\Controllers\Api\V1\TransactionController as V1TransactionController;
use App\Http\Controllers\Api\V1\UnitController as V1UnitController;
use App\Http\Controllers\Api\V1\UserController as V1UserController;
use App\Http\Controllers\Api\V1\WarehouseController;
use App\Http\Controllers\Api\V1\Webhooks\PaymentWebhookController;
use App\Http\Controllers\Api\V1\Webhooks\SubscriptionBillingWebhookController;
use Illuminate\Support\Facades\Route;

/* Public POS/payment webhooks */
Route::prefix('webhooks')->group(function () {
    Route::post('/midtrans', [PaymentWebhookController::class, 'midtrans'])->name('webhooks.midtrans');
    Route::post('/xendit', [PaymentWebhookController::class, 'xendit'])->name('webhooks.xendit');
    Route::post('/billing/midtrans', [SubscriptionBillingWebhookController::class, 'midtrans'])->name('webhooks.billing.midtrans');
    Route::post('/billing/xendit', [SubscriptionBillingWebhookController::class, 'xendit'])->name('webhooks.billing.xendit');
});

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('api.auth.login');
        Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,10')->name('api.auth.register');
    });

    Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
        Route::prefix('auth')->group(function () {
            Route::get('/me', [AuthController::class, 'me'])->name('api.auth.me');
            Route::post('/logout', [AuthController::class, 'logout'])->name('api.auth.logout');
            Route::post('/confirm-password', [AuthController::class, 'confirmPassword'])->name('api.auth.confirm-password');
        });

        Route::apiResource('products', ProductController::class)
            ->middlewareFor(['index', 'show'], 'abilities:products-access')
            ->middlewareFor('store', 'abilities:products-create')
            ->middlewareFor('update', 'abilities:products-edit')
            ->middlewareFor('destroy', 'abilities:products-delete')
            ->names(['index' => 'api.products.index', 'store' => 'api.products.store', 'show' => 'api.products.show', 'update' => 'api.products.update', 'destroy' => 'api.products.destroy']);

        Route::apiResource('customers', CustomerController::class)->names(['index' => 'api.customers.index', 'store' => 'api.customers.store', 'show' => 'api.customers.show', 'update' => 'api.customers.update', 'destroy' => 'api.customers.destroy']);
        Route::apiResource('categories', CategoryController::class)->names(['index' => 'api.categories.index', 'store' => 'api.categories.store', 'show' => 'api.categories.show', 'update' => 'api.categories.update', 'destroy' => 'api.categories.destroy']);
        Route::apiResource('warehouses', WarehouseController::class)->names(['index' => 'api.warehouses.index', 'store' => 'api.warehouses.store', 'show' => 'api.warehouses.show', 'update' => 'api.warehouses.update', 'destroy' => 'api.warehouses.destroy']);
        Route::apiResource('suppliers', SupplierController::class)->names(['index' => 'api.suppliers.index', 'store' => 'api.suppliers.store', 'show' => 'api.suppliers.show', 'update' => 'api.suppliers.update', 'destroy' => 'api.suppliers.destroy']);

        Route::prefix('pos')->middleware('abilities:pos-access')->group(function () {
            Route::post('/checkout', [PosCheckoutController::class, 'checkout'])->name('api.pos.checkout');
        });

        Route::get('/users', [V1UserController::class, 'listUsers'])->middleware('abilities:users-access')->name('api.users.index');
        Route::get('/users/create', [V1UserController::class, 'createData'])->middleware('abilities:users-create')->name('api.users.create');
        Route::post('/users', [V1UserController::class, 'storeUser'])->middleware(['abilities:users-create', 'api_step_up'])->name('api.users.store');
        Route::get('/users/{user}', [V1UserController::class, 'editData'])->middleware('abilities:users-update')->name('api.users.edit');
        Route::put('/users/{user}', [V1UserController::class, 'updateUser'])->middleware(['abilities:users-update', 'api_step_up'])->name('api.users.update');
        Route::delete('/users/{id}', [V1UserController::class, 'destroyUser'])->middleware(['abilities:users-delete', 'api_step_up'])->name('api.users.destroy');

        Route::get('/settings/outlets', [V1OutletController::class, 'listOutlets'])->middleware('abilities:outlets-access')->name('api.settings.outlets.index');
        Route::post('/settings/outlets', [V1OutletController::class, 'storeOutlet'])->middleware(['abilities:outlets-create', 'api_step_up'])->name('api.settings.outlets.store');
        Route::put('/settings/outlets/{outlet}', [V1OutletController::class, 'updateOutlet'])->middleware(['abilities:outlets-update', 'api_step_up'])->name('api.settings.outlets.update');
        Route::delete('/settings/outlets/{outlet}', [V1OutletController::class, 'destroyOutlet'])->middleware(['abilities:outlets-delete', 'api_step_up'])->name('api.settings.outlets.destroy');

        Route::get('/audit-logs', [\App\Http\Controllers\Api\V1\AuditLogController::class, 'listAuditLogs'])->middleware('abilities:audit-logs-access')->name('api.audit-logs.index');
        Route::get('/audit-logs/{auditLog}', [\App\Http\Controllers\Api\V1\AuditLogController::class, 'showAuditLog'])->middleware('abilities:audit-logs-access')->name('api.audit-logs.show');
    });
});
