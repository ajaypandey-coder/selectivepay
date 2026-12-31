<?php

namespace App\Jobs;

use App\Models\Partner;
use App\Models\Payment;
use App\Models\WebhookLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SendClientWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [10, 60, 300];

    public function __construct(
        public int $paymentId,
        public string $eventType
    ) {}

    /**
     * Deliver white-labeled SelectivePay webhook to the partner's callback URL.
     */
    public function handle(): void
    {
        try {
            $payment = Payment::with('partner')->find($this->paymentId);
            $partner = $payment?->partner;

            if (!$payment || !$partner || empty($partner->webhook_url)) {
                return;
            }

            $eventId   = 'evt_' . Str::lower(Str::random(24));
            $timestamp = (string) time();

            // Build strictly white-labeled payload (never include Valor fields)
            $payload = [
                'event_id'   => $eventId,
                'event_type' => $this->eventType,
                'created_at' => now()->toIso8601String(),
                'data'       => [
                    'payment_id'            => $payment->public_uuid,
                    'pos_transaction_id'    => $payment->pos_transaction_id,
                    'status'                => $payment->status,
                    'amount_minor'          => $payment->amount_minor,
                    'captured_amount_minor' => $payment->captured_amount_minor ?? 0,
                    'refunded_amount_minor' => $payment->refunded_amount_minor ?? 0,
                    'currency'              => $payment->currency,
                    'provider'              => 'selective_pay',
                ],
            ];

            $rawBody   = json_encode($payload, JSON_UNESCAPED_SLASHES);
            $signature = hash_hmac('sha256', $timestamp . '.' . $rawBody, (string) $partner->webhook_secret);

            $log = WebhookLog::create([
                'direction'       => 'outgoing_client',
                'event_id'        => $eventId,
                'payment_id'      => $payment->id,
                'partner_id'      => $partner->id,
                'event_type'      => $this->eventType,
                'payload'         => $payload,
                'delivery_status' => 'pending',
                'attempts'        => 1,
            ]);

            $response = Http::timeout(10)
                // Bypass SSL verification only in local environment for Laragon
                ->when(app()->environment('local'), fn($http) => $http->withoutVerifying())
                ->withHeaders([
                    'Content-Type'     => 'application/json',
                    'X-SP-Event'       => $this->eventType,
                    'X-SP-Webhook-Id'  => $eventId,
                    'X-SP-Timestamp'   => $timestamp,
                    'X-SP-Signature'   => $signature,
                ])
                ->withBody($rawBody, 'application/json')
                ->post($partner->webhook_url);

            $log->update([
                'delivery_status' => $response->successful() ? 'delivered' : 'failed',
                'http_status'     => $response->status(),
                'delivered_at'    => $response->successful() ? now() : null,
            ]);

            if ($response->failed()) {
                Log::warning('Client webhook delivery returned non-2xx', [
                    'partner_id' => $partner->id,
                    'status'     => $response->status(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Client webhook delivery failed', [
                'payment_id' => $this->paymentId,
                'error'      => $e->getMessage(),
            ]);
        }
    }
}
