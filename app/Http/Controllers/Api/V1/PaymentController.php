<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\IdempotencyKey;
use App\Models\Merchant;
use App\Models\Payment;
use App\Services\ValorGatewayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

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
        try {
            $partner = $request->attributes->get('selective_pay_partner');

            $payment = Payment::where('public_uuid', $paymentId)
                ->where('partner_id', $partner->id)
                ->first();

            if (!$payment) {
                return response()->json(['error' => 'payment_not_found'], 404);
            }

            return response()->json($this->formatPaymentResponse($payment), 200);
        } catch (\Throwable $e) {
            Log::error('Payment inquiry failed', ['payment_id' => $paymentId, 'error' => $e->getMessage()]);

            return response()->json(['error' => 'payment_inquiry_failed'], 500);
        }
    }

    public function capture(Request $request, ValorGatewayService $gateway, string $paymentId): JsonResponse
    {
        try {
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

            DB::transaction(function () use ($payment, $captureAmount, $result) {
                $payment->update([
                    'status'                => 'succeeded',
                    'captured_amount_minor' => $captureAmount,
                    'valor_txn_id'          => $result['valor_txn_id'],
                    'processed_at'          => now(),
                ]);
            });

            return $this->storeAndRespond($partner->id, $idemKey, $rawHash, $this->formatPaymentResponse($payment->fresh()), 200);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Payment capture failed', ['payment_id' => $paymentId, 'error' => $e->getMessage()]);

            return response()->json(['error' => 'capture_failed'], 500);
        }
    }

    public function void(Request $request, ValorGatewayService $gateway, string $paymentId): JsonResponse
    {
        try {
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

            DB::transaction(function () use ($payment, $result) {
                $payment->update([
                    'status'       => 'voided',
                    'valor_txn_id' => $result['valor_txn_id'],
                    'processed_at' => now(),
                ]);
            });

            return $this->storeAndRespond($partner->id, $idemKey, $rawHash, $this->formatPaymentResponse($payment->fresh()), 200);
        } catch (\Throwable $e) {
            Log::error('Payment void failed', ['payment_id' => $paymentId, 'error' => $e->getMessage()]);

            return response()->json(['error' => 'void_failed'], 500);
        }
    }

    public function refund(Request $request, ValorGatewayService $gateway, string $paymentId): JsonResponse
    {
        try {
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

            DB::transaction(function () use ($payment, $refundAmount, $baseCaptured) {
                $newRefunded = $payment->refunded_amount_minor + $refundAmount;
                $newStatus   = ($newRefunded >= $baseCaptured) ? 'refunded' : 'partially_refunded';

                $payment->update([
                    'status'                => $newStatus,
                    'refunded_amount_minor' => $newRefunded,
                    'processed_at'          => now(),
                ]);
            });

            return $this->storeAndRespond($partner->id, $idemKey, $rawHash, $this->formatPaymentResponse($payment->fresh()), 200);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Payment refund failed', ['payment_id' => $paymentId, 'error' => $e->getMessage()]);

            return response()->json(['error' => 'refund_failed'], 500);
        }
    }

    private function handleMutation(Request $request, ValorGatewayService $gateway, string $mode): JsonResponse
    {
        try {
            $partner = $request->attributes->get('selective_pay_partner');

            if ($replay = $this->checkIdempotency($request, $partner->id, $idemKey, $rawHash)) {
                return $replay;
            }

            // Strictly block raw card data for PCI-DSS compliance
            foreach (['card_number', 'pan', 'cvv', 'cvc', 'pin', 'track_data'] as $forbiddenField) {
                if ($request->has($forbiddenField)) {
                    return response()->json(['error' => 'raw_card_data_not_allowed'], 422);
                }
            }

            // Prefer X-Merchant-Reference header for safer routing, with body fallback
            $merchantReference = $request->header('X-Merchant-Reference') ?: $request->input('merchant_reference');
            if (!$merchantReference || !Str::isUuid((string) $merchantReference)) {
                return response()->json(['error' => 'missing_or_invalid_merchant_reference'], 422);
            }

            // Validate core transaction and Level 2 / Level 3 invoice payload
            $validated = $request->validate([
                'pos_transaction_id'                  => 'required|string|max:100',
                'amount_minor'                        => 'required|integer|min:1|max:999999999',
                'currency'                            => 'required|string|in:USD',
                'payment_method'                      => 'required|string|in:token,terminal',
                'payment_token'                       => 'required_if:payment_method,token|string|max:255',
                'terminal_reference'                  => 'required_if:payment_method,terminal|string|max:100',
                'invoice'                             => 'sometimes|array',
                'invoice.invoice_number'              => 'required_with:invoice|string|max:64',
                'invoice.purchase_order'              => 'required_with:invoice|string|max:64',
                'invoice.tax_minor'                   => 'sometimes|integer|min:0',
                'invoice.freight_minor'               => 'sometimes|integer|min:0',
                'invoice.discount_minor'              => 'sometimes|integer|min:0',
                'invoice.duty_minor'                  => 'sometimes|integer|min:0',
                'invoice.destination_zip'             => 'sometimes|string|max:16',
                'invoice.line_items'                  => 'required_with:invoice|array|min:1',
                'invoice.line_items.*.product_code'     => 'required|string|max:64',
                'invoice.line_items.*.description'      => 'required|string|max:255',
                'invoice.line_items.*.commodity_code'   => 'sometimes|string|max:32',
                'invoice.line_items.*.unit_of_measure'  => 'sometimes|string|max:16',
                'invoice.line_items.*.quantity'         => 'required|integer|min:1',
                'invoice.line_items.*.unit_price_minor' => 'required|integer|min:0',
                'invoice.line_items.*.tax_minor'        => 'sometimes|integer|min:0',
                'metadata'                            => 'sometimes|array',
            ]);

            // Reconcile Level 3 invoice line items against amount_minor
            if (!empty($validated['invoice'])) {
                if ($mismatch = $this->validateLevel3Reconciliation($validated['invoice'], (int) $validated['amount_minor'])) {
                    return $mismatch;
                }
            }

            $merchant = Merchant::where('public_uuid', $merchantReference)
                ->where('partner_id', $partner->id)
                ->first();

            if (!$merchant) {
                return response()->json(['error' => 'merchant_not_found'], 404);
            }

            if (!config('services.valor.mock')) {
                if (!$merchant->valor_appid || !$merchant->valor_appkey || !$merchant->valor_epi) {
                    return response()->json(['error' => 'merchant_gateway_not_configured'], 503);
                }
            }

            if (Payment::where('partner_id', $partner->id)->where('pos_transaction_id', $validated['pos_transaction_id'])->exists()) {
                return response()->json(['error' => 'pos_transaction_conflict'], 409);
            }
            $invoice  = $validated['invoice'] ?? null;
            $isLevel3 = !empty($invoice);

            // Create payment inside a fast transaction and assign URN format
            $payment = DB::transaction(function () use ($partner, $merchant, $validated, $invoice, $isLevel3) {
                $created = Payment::create([
                    // Temporary unique value within 36-char limit before setting URN
                    'public_uuid'        => (string) Str::uuid(),
                    'partner_id'         => $partner->id,
                    'merchant_id'        => $merchant->id,
                    'pos_transaction_id' => $validated['pos_transaction_id'],
                    'amount_minor'       => $validated['amount_minor'],
                    'currency'           => $validated['currency'],
                    'payment_method'     => $validated['payment_method'],
                    'is_level3'          => $isLevel3,
                    'invoice_number'     => $invoice['invoice_number'] ?? null,
                    'purchase_order'     => $invoice['purchase_order'] ?? null,
                    'invoice_payload'    => $invoice,
                    'metadata'           => $validated['metadata'] ?? null,
                    'status'             => 'processing',
                ]);

                // Replace temporary UUID with URN format (e.g. URN2026123000015)
                $urn = 'TRN' . now()->format('Ymd') . str_pad((string) $created->id, 5, '0', STR_PAD_LEFT);
                $created->update(['public_uuid' => $urn]);

                return $created;
            });
`   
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

            return $this->storeAndRespond($partner->id, $idemKey, $rawHash, $this->formatPaymentResponse($payment->fresh()), $httpStatus);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Payment mutation failed', ['mode' => $mode, 'error' => $e->getMessage()]);

            return response()->json(['error' => 'payment_processing_failed'], 500);
        }
    }

    /**
     * Reconcile Level 3 line item totals, taxes, freight, duty, and discount with amount_minor.
     */
    private function validateLevel3Reconciliation(array $invoice, int $amountMinor): ?JsonResponse
    {
        $itemsSubtotal = 0;
        $itemsTaxSum   = 0;

        foreach ($invoice['line_items'] as $item) {
            $itemsSubtotal += ((int) $item['quantity']) * ((int) $item['unit_price_minor']);
            $itemsTaxSum   += (int) ($item['tax_minor'] ?? 0);
        }

        $invoiceTax = (int) ($invoice['tax_minor'] ?? $itemsTaxSum);
        $freight    = (int) ($invoice['freight_minor'] ?? 0);
        $duty       = (int) ($invoice['duty_minor'] ?? 0);
        $discount   = (int) ($invoice['discount_minor'] ?? 0);

        $reconciledTotal = $itemsSubtotal + $invoiceTax + $freight + $duty - $discount;

        if ($reconciledTotal !== $amountMinor) {
            return response()->json([
                'error'            => 'invoice_amount_mismatch',
                'message'          => 'Invoice line items, tax, freight, duty, and discount must reconcile to amount_minor.',
                'expected_minor'   => $reconciledTotal,
                'received_minor'   => $amountMinor,
            ], 422);
        }

        return null;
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
            'payment_method'        => $payment->payment_method,
            'is_level3'             => (bool) $payment->is_level3,
            'invoice_number'        => $payment->invoice_number,
            'purchase_order'        => $payment->purchase_order,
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