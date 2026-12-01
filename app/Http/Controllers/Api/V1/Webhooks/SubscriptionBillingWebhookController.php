<?php

namespace App\Http\Controllers\Api\V1\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\BillingInvoice;
use App\Services\SaaS\SubscriptionBillingPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubscriptionBillingWebhookController extends Controller
{
    public function midtrans(Request $request, SubscriptionBillingPaymentService $payments): JsonResponse
    {
        $orderId = (string) $request->input('order_id', '');
        $statusCode = (string) $request->input('status_code', '');
        $grossAmount = (string) $request->input('gross_amount', '');
        $signature = (string) $request->input('signature_key', '');
        $serverKey = (string) env('MIDTRANS_SERVER_KEY', '');

        if ($orderId === '' || $serverKey === '' || ! hash_equals(hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey), $signature)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $paid = in_array(strtolower((string) $request->input('transaction_status')), ['capture', 'settlement'], true)
            && strtolower((string) $request->input('fraud_status', '')) !== 'deny';

        if (! $paid) {
            return response()->json(['status' => 'ignored']);
        }

        $invoice = BillingInvoice::where('number', $orderId)->first();
        if (! $invoice) {
            return response()->json(['message' => 'Invoice not found'], 404);
        }

        if (strtoupper((string) $invoice->currency) !== 'IDR') {
            return response()->json(['message' => 'Unsupported invoice currency'], 422);
        }

        if ((int) round((float) $grossAmount) !== (int) $invoice->total) {
            return response()->json(['message' => 'Payment amount mismatch'], 422);
        }

        $eventId = (string) ($request->input('transaction_id') ?: $orderId);
        $payments->markPaid($invoice, 'midtrans', $eventId, $eventId, $request->all());

        return response()->json(['status' => 'paid']);
    }

    public function xendit(Request $request, SubscriptionBillingPaymentService $payments): JsonResponse
    {
        $callbackToken = (string) $request->header('X-CALLBACK-TOKEN', '');
        $expectedToken = (string) env('XENDIT_CALLBACK_TOKEN', '');

        if ($expectedToken === '' || $callbackToken === '' || ! hash_equals($expectedToken, $callbackToken)) {
            return response()->json(['message' => 'Invalid callback token'], 403);
        }

        $externalId = (string) $request->input('external_id', '');
        $status = strtoupper((string) $request->input('status', ''));
        if (! in_array($status, ['PAID', 'SETTLED'], true)) {
            return response()->json(['status' => 'ignored']);
        }

        $invoice = BillingInvoice::where('number', $externalId)->first();
        if (! $invoice) {
            return response()->json(['message' => 'Invoice not found'], 404);
        }

        if (strtoupper((string) $invoice->currency) !== 'IDR') {
            return response()->json(['message' => 'Unsupported invoice currency'], 422);
        }

        $paidAmount = $request->input('paid_amount', $request->input('amount'));
        if ($paidAmount !== null && (int) round((float) $paidAmount) !== (int) $invoice->total) {
            return response()->json(['message' => 'Payment amount mismatch'], 422);
        }

        $eventId = (string) ($request->input('id') ?: $externalId);
        $payments->markPaid($invoice, 'xendit', $eventId, $eventId, $request->all());

        return response()->json(['status' => 'paid']);
    }
}
