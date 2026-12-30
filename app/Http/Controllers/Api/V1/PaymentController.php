<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\IdempotencyKey;
use App\Models\Merchant;
use App\Models\Payment;
use App\Services\ValorGatewayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function sale(Request $request, ValorGatewayService $gateway): JsonResponse
    {
        return $this->handleMutation($request, $gateway, 'sale');
    }

    public function authorizePayment(Request $request, ValorGatewayService $gateway): JsonResponse
    {
        return $this->handleMutation($request, $gateway, 'auth');
    }

    public function show(Request $request, string $paymentId): JsonResponse
    {
        $partner = $request->attributes->get('selective_pay_partner');

        $payment = Payment::where('public_uuid', $paymentId)
            ->where('partner_id', $partner->id)
            ->first();

        if (!$payment) {
            return response()->json(['error' => 'payment_not_found'], 404);
        }

        return response()->json($this->formatPaymentResponse($payment), 200);
    }

    public function capture(Request $request, ValorGatewayService $gateway, string $paymentId): JsonResponse
    {
        $partner = $request->attributes->get('selective_pay_partner');

        if ($replay = $this->checkIdempotency($request, $partner->id, $idemKey, $rawHash)) {
            return $replay;
        }

        $payment = Payment::where('public_uuid', $paymentId)
            ->where('partner_id', $partner->id)
            ->first();

        if (!$payment) {
            return response()->json(['error' => 'payment_not_found'], 404);
        }

        // Only authorized payments can be captured
        if ($payment->status !== 'authorized') {
            return response()->json(['error' => 'invalid_payment_state'], 409);
        }

        $validated = $request->validate([
            'amount_minor' => 'sometimes|integer|min:1|max:999999999',
        ]);

        $captureAmount = (int) ($validated['amount_minor'] ?? $payment->amount_minor);
        if ($captureAmount > $payment->amount_minor) {
            return response()->json(['error' => 'capture_amount_exceeds_authorized'], 422);
        }

        $merchant = Merchant::findOrFail($payment->merchant_id);
        $result   = $gateway->capture($merchant, $payment, $captureAmount);

        if (!$result['success']) {
            return $this->storeAndRespond($partner->id, $idemKey, $rawHash, [
                'error'   => $result['failure_code'],
                'message' => $result['failure_message'],
            ], 503);
        }

        $payment->update([
            'status'                => 'succeeded',
            'captured_amount_minor' => $captureAmount,
            'valor_txn_id'          => $result['valor_txn_id'],
            'processed_at'          => now(),
        ]);

        return $this->storeAndRespond($partner->id, $idemKey, $rawHash, $this->formatPaymentResponse($payment), 200);
    }

    public function void(Request $request, ValorGatewayService $gateway, string $paymentId): JsonResponse
    {
        $partner = $request->attributes->get('selective_pay_partner');

        if ($replay = $this->checkIdempotency($request, $partner->id, $idemKey, $rawHash)) {
            return $replay;
        }

        $payment = Payment::where('public_uuid', $paymentId)
            ->where('partner_id', $partner->id)
            ->first();

        if (!$payment) {
            return response()->json(['error' => 'payment_not_found'], 404);
        }

        // Only un-refunded authorized or succeeded payments can be voided
        if (!in_array($payment->status, ['authorized', 'succeeded'], true) || $payment->refunded_amount_minor > 0) {
            return response()->json(['error' => 'invalid_payment_state'], 409);
        }

        $merchant = Merchant::findOrFail($payment->merchant_id);
        $result   = $gateway->void($merchant, $payment);

        if (!$result['success']) {
            return $this->storeAndRespond($partner->id, $idemKey, $rawHash, [
                'error'   => $result['failure_code'],
                'message' => $result['failure_message'],
            ], 503);
        }

        $payment->update([
            'status'       => 'voided',
            'valor_txn_id' => $result['valor_txn_id'],
            'processed_at' => now(),
        ]);

        return $this->storeAndRespond($partner->id, $idemKey, $rawHash, $this->formatPaymentResponse($payment), 200);
    }

    public function refund(Request $request, ValorGatewayService $gateway, string $paymentId): JsonResponse
    {
        $partner = $request->attributes->get('selective_pay_partner');

        if ($replay = $this->checkIdempotency($request, $partner->id, $idemKey, $rawHash)) {
            return $replay;
        }

        $payment = Payment::where('public_uuid', $paymentId)
            ->where('partner_id', $partner->id)
            ->first();

        if (!$payment) {
            return response()->json(['error' => 'payment_not_found'], 404);
        }

        // Only succeeded or partially refunded payments can be refunded
        if (!in_array($payment->status, ['succeeded', 'partially_refunded'], true)) {
            return response()->json(['error' => 'invalid_payment_state'], 409);
        }

        $baseCaptured = $payment->captured_amount_minor > 0 ? $payment->captured_amount_minor : $payment->amount_minor;
        $remaining    = $baseCaptured - $payment->refunded_amount_minor;

        $validated = $request->validate([
            'amount_minor' => 'sometimes|integer|min:1|max:999999999',
        ]);

        $refundAmount = (int) ($validated['amount_minor'] ?? $remaining);
        if ($refundAmount <= 0 || $refundAmount > $remaining) {
            return response()->json(['error' => 'refund_amount_exceeds_refundable_balance'], 422);
        }

        $merchant = Merchant::findOrFail($payment->merchant_id);
        $result   = $gateway->refund($merchant, $payment, $refundAmount);

        if (!$result['success']) {
            return $this->storeAndRespond($partner->id, $idemKey, $rawHash, [
                'error'   => $result['failure_code'],
                'message' => $result['failure_message'],
            ], 503);
        }

        $newRefunded = $payment->refunded_amount_minor + $refundAmount;
        $newStatus   = ($newRefunded >= $baseCaptured) ? 'refunded' : 'partially_refunded';

        $payment->update([
            'status'                => $newStatus,
            'refunded_amount_minor' => $newRefunded,
            'processed_at'          => now(),
        ]);

        return $this->storeAndRespond($partner->id, $idemKey, $rawHash, $this->formatPaymentResponse($payment), 200);
    }

    private function handleMutation(Request $request, ValorGatewayService $gateway, string $mode): JsonResponse
    {
        $partner = $request->attributes->get('selective_pay_partner');

        if ($replay = $this->checkIdempotency($request, $partner->id, $idemKey, $rawHash)) {
            return $replay;
        }

        $validated = $request->validate([
            'merchant_reference' => 'required|uuid',
            'pos_transaction_id' => 'required|string|max:100',
            'amount_minor'       => 'required|integer|min:1|max:999999999',
            'currency'           => 'required|string|in:USD',
            'payment_method'     => 'required|string|in:token,terminal',
            'payment_token'      => 'required_if:payment_method,token|string',
        ]);

        $merchant = Merchant::where('public_uuid', $validated['merchant_reference'])
            ->where('partner_id', $partner->id)
            ->first();
    

        if (!$merchant) {
            return response()->json(['error' => 'merchant_not_found'], 404);
        }

        if (Payment::where('partner_id', $partner->id)->where('pos_transaction_id', $validated['pos_transaction_id'])->exists()) {
            return response()->json(['error' => 'pos_transaction_conflict'], 409);
        }

        $payment = Payment::create([
            'public_uuid'        => (string) Str::uuid(),
            'partner_id'         => $partner->id,
            'merchant_id'        => $merchant->id,
            'pos_transaction_id' => $validated['pos_transaction_id'],
            'amount_minor'       => $validated['amount_minor'],
            'currency'           => $validated['currency'],
            'status'             => 'processing',
        ]);

        $result = $mode === 'auth'
            ? $gateway->authorize($merchant, $validated)
            : $gateway->sale($merchant, $validated);

        $payment->update([
            'status'                => $result['status'],
            'captured_amount_minor' => $result['status'] === 'succeeded' ? $validated['amount_minor'] : 0,
            'valor_txn_id'          => $result['valor_txn_id'],
            'failure_code'          => $result['failure_code'],
            'failure_message'       => $result['failure_message'],
            'processed_at'          => now(),
        ]);

        $httpStatus = match ($result['status']) {
            'succeeded', 'authorized' => 201,
            'declined'                => 402,
            'unknown'                 => 202,
            default                   => 503,
        };

        return $this->storeAndRespond($partner->id, $idemKey, $rawHash, $this->formatPaymentResponse($payment), $httpStatus);
    }

    private function checkIdempotency(Request $request, int $partnerId, ?string &$idemKey, ?string &$rawHash): ?JsonResponse
    {
        $idemKey = $request->header('Idempotency-Key');

        if (!$idemKey || strlen($idemKey) > 128) {
            return response()->json(['error' => 'missing_or_invalid_idempotency_key'], 400);
        }

        $rawHash     = hash('sha256', $request->getContent());
        $existingKey = IdempotencyKey::where('partner_id', $partnerId)
            ->where('key', $idemKey)
            ->first();

        if ($existingKey) {
            if ($existingKey->request_hash !== $rawHash) {
                return response()->json(['error' => 'idempotency_key_reused'], 409);
            }

            return response()->json($existingKey->response_body, $existingKey->response_status);
        }

        return null;
    }

    private function storeAndRespond(int $partnerId, string $idemKey, string $rawHash, array $body, int $status): JsonResponse
    {
        IdempotencyKey::create([
            'partner_id'      => $partnerId,
            'key'             => $idemKey,
            'request_hash'    => $rawHash,
            'response_status' => $status,
            'response_body'   => $body,
        ]);

        return response()->json($body, $status);
    }

    private function formatPaymentResponse(Payment $payment): array
    {
        return [
            'payment_id'            => $payment->public_uuid,
            'pos_transaction_id'    => $payment->pos_transaction_id,
            'status'                => $payment->status,
            'amount_minor'          => $payment->amount_minor,
            'captured_amount_minor' => $payment->captured_amount_minor ?? 0,
            'refunded_amount_minor' => $payment->refunded_amount_minor ?? 0,
            'currency'              => $payment->currency,
            'provider'              => 'selective_pay',
            'failure_code'          => $payment->failure_code,
            'failure_message'       => $payment->failure_message,
            'created_at'            => $payment->created_at?->toIso8601String(),
            'processed_at'          => $payment->processed_at?->toIso8601String(),
        ];
    }
}