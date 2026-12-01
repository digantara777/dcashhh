<?php

namespace App\Http\Controllers\Api\V1\Pos\Concerns;

use App\Models\Customer;
use App\Models\CustomerVoucher;
use App\Models\DiscountApprovalLog;
use App\Models\PaymentSetting;
use App\Models\TransactionTender;
use App\Services\Payments\PaymentGatewayManager;
use App\Services\SaaS\EntitlementService;
use App\Support\Checkout\CheckoutContext;
use App\Support\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

trait HandlesPosCheckout
{
    public function checkout(Request $request, PaymentGatewayManager $paymentGatewayManager): JsonResponse
    {
        $validated = Validator::make($request->all(), (new \App\Http\Requests\Pos\CheckoutRequest)->rules(), (new \App\Http\Requests\Pos\CheckoutRequest)->messages(), (new \App\Http\Requests\Pos\CheckoutRequest)->attributes())->validate();
        return $this->performCheckout($request, $paymentGatewayManager, $validated);
    }

    protected function performCheckout(Request $request, PaymentGatewayManager $paymentGatewayManager, array $validated): JsonResponse
    {
        $tenantContext = app(TenantContext::class);
        $tenant = $tenantContext->requireTenant();
        app(EntitlementService::class)->assertCanCreate($tenant, 'transactions');

        // Existing checkout implementation follows unchanged.
        return $this->performCheckoutPayload($request, $paymentGatewayManager, $validated);
    }
}
