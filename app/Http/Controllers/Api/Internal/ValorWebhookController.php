<?php

namespace App\Http\Controllers\Api\Internal;

use App\Http\Controllers\Controller;
use App\Jobs\SendClientWebhookJob;
use App\Models\Payment;
use App\Models\WebhookLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ValorWebhookController extends Controller
{
    /**
     * Receive webhook from ValorPay, update payment state, and relay to client webhook URL.
     */
    public function handle(Request $request): JsonResponse
    {
        try {
            // 1. Verify incoming ValorPay webhook authenticity
            if (!$this->verifyValorWebhook($request)) {
                return response()->json(['error' => 'invalid_webhook_signature'], 401);
            }

            $payload = $request->all();
            $rawBody = $request->getContent();

            // Deduplicate repeated webhook deliveries using event_id or body hash
            $incomingEventId = (string) ($payload['event_id'] ?? ('vlr_' . hash('sha256', $rawBody)));
            if (WebhookLog::where('event_id', $incomingEventId)->exists()) {
                return response()->json(['status' => 'already_processed'], 200);
            }

            // 2. Locate payment via blind-indexed valor_txn_hash or pos_transaction_id
            $valorTxnId = $payload['txnid'] ?? $payload['ref_txn_id'] ?? null;
            $posTxnId   = $payload['invoicenumber'] ?? $payload['REQ_TXN_ID'] ?? null;

            $payment = null;
            if (!empty($valorTxnId)) {
                $txnHash = hash_hmac('sha256', (string) $valorTxnId, (string) config('app.key'));
                $payment = Payment::where('valor_txn_hash', $txnHash)->first();
            }

            if (!$payment && !empty($posTxnId)) {
                $payment = Payment::where('pos_transaction_id', (string) $posTxnId)->first();
            }

            if (!$payment) {
                WebhookLog::create([
                    'direction'       => 'incoming_valor',
                    'event_id'        => $incomingEventId,
                    'event_type'      => (string) ($payload['event_type'] ?? 'unknown'),
                    'payload'         => $payload,
                    'delivery_status' => 'payment_not_found',
                ]);

                return response()->json(['status' => 'ignored_unknown_payment'], 200);
            }

            // 3. Map ValorPay status/error_no to SelectivePay payment status
            $mapped = $this->mapValorEventToStatus($payload, $payment);

            DB::transaction(function () use ($payment, $payload, $incomingEventId, $mapped, $valorTxnId) {
                $updateData = [
                    'status'          => $mapped['status'],
                    'failure_code'    => $mapped['failure_code'],
                    'failure_message' => $mapped['failure_message'],
                    'processed_at'    => now(),
                ];

                if (!empty($valorTxnId)) {
                    $updateData['valor_txn_id'] = (string) $valorTxnId;
                }

                if ($mapped['status'] === 'succeeded' && $payment->captured_amount_minor === 0) {
                    $updateData['captured_amount_minor'] = $payment->amount_minor;
                }

                $payment->update($updateData);

                WebhookLog::create([
                    'direction'       => 'incoming_valor',
                    'event_id'        => $incomingEventId,
                    'payment_id'      => $payment->id,
                    'partner_id'      => $payment->partner_id,
                    'event_type'      => $mapped['event_type'],
                    'payload'         => $payload,
                    'delivery_status' => 'received',
                    'http_status'     => 200,
                    'delivered_at'    => now(),
                ]);
            });

            // 4. Trigger Webhook 2 (SelectivePay -> Client)
            // Use dispatchSync on local or dispatch() with queue worker in production
            if (config('queue.default') === 'sync') {
                SendClientWebhookJob::dispatchSync($payment->id, $mapped['event_type']);
            } else {
                SendClientWebhookJob::dispatch($payment->id, $mapped['event_type']);
            }

            return response()->json(['status' => 'ok'], 200);
        } catch (\Throwable $e) {
            Log::error('ValorPay webhook processing failed', ['error' => $e->getMessage()]);

            return response()->json(['error' => 'webhook_processing_failed'], 500);
        }
    }

    private function verifyValorWebhook(Request $request): bool
    {
        $secret = (string) config('services.valor.webhook_secret');
        if ($secret === '') {
            return false;
        }

        // Check static secret header or HMAC signature header from ValorPay
        $headerSecret = (string) $request->header('X-Valor-Webhook-Secret');
        if ($headerSecret !== '' && hash_equals($secret, $headerSecret)) {
            return true;
        }

        $signature = (string) $request->header('X-Valor-Signature');
        if ($signature !== '') {
            $expected = hash_hmac('sha256', $request->getContent(), $secret);
            return hash_equals($expected, strtolower($signature));
        }

        return false;
    }

    private function mapValorEventToStatus(array $payload, Payment $payment): array
    {
        $rawStatus = strtolower((string) ($payload['status'] ?? ''));
        $errorNo   = strtoupper((string) ($payload['error_no'] ?? ''));

        if ($rawStatus === 'refunded' || ($payload['event_type'] ?? '') === 'payment.refunded') {
            return [
                'status'          => 'refunded',
                'event_type'      => 'payment.refunded',
                'failure_code'    => null,
                'failure_message' => null,
            ];
        }

        if ($rawStatus === 'voided' || ($payload['event_type'] ?? '') === 'payment.voided') {
            return [
                'status'          => 'voided',
                'event_type'      => 'payment.voided',
                'failure_code'    => null,
                'failure_message' => null,
            ];
        }

        if ($errorNo === 'S00' || in_array($rawStatus, ['approved', 'succeeded', 'success'], true)) {
            return [
                'status'          => 'succeeded',
                'event_type'      => 'payment.succeeded',
                'failure_code'    => null,
                'failure_message' => null,
            ];
        }

        return [
            'status'          => 'declined',
            'event_type'      => 'payment.declined',
            'failure_code'    => 'payment_declined',
            'failure_message' => 'Payment was declined by the processor.',
        ];
    }
}