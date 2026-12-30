<?php

namespace App\Services;

use App\Models\Merchant;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ValorGatewayService
{
    public function sale(Merchant $merchant, array $payload): array
    {
        return $this->processTransaction($merchant, $payload, 'sale');
    }

    public function authorize(Merchant $merchant, array $payload): array
    {
        return $this->processTransaction($merchant, $payload, 'auth');
    }

    public function capture(Merchant $merchant, Payment $payment, int $amountMinor): array
    {
        if (config('services.valor.mock')) {
            return [
                'success'         => true,
                'valor_txn_id'    => $payment->valor_txn_id ?? 'vlr_cap_' . Str::random(10),
                'failure_code'    => null,
                'failure_message' => null,
            ];
        }

        // Real Valor API capture implementation will go here once sandbox keys are available
        return $this->unsupportedLiveLifecycle();
    }

    public function void(Merchant $merchant, Payment $payment): array
    {
        if (config('services.valor.mock')) {
            return [
                'success'         => true,
                'valor_txn_id'    => $payment->valor_txn_id ?? 'vlr_void_' . Str::random(10),
                'failure_code'    => null,
                'failure_message' => null,
            ];
        }

        // Real Valor API void implementation will go here once sandbox keys are available
        return $this->unsupportedLiveLifecycle();
    }

    public function refund(Merchant $merchant, Payment $payment, int $amountMinor): array
    {
        if (config('services.valor.mock')) {
            return [
                'success'         => true,
                'valor_txn_id'    => 'vlr_ref_' . Str::random(10),
                'failure_code'    => null,
                'failure_message' => null,
            ];
        }

        // Real Valor API refund implementation will go here once sandbox keys are available
        return $this->unsupportedLiveLifecycle();
    }

    private function processTransaction(Merchant $merchant, array $payload, string $type): array
    {
        if (config('services.valor.mock')) {
            // Simulate a declined transaction when amount_minor is 40200 ($402.00)
            if ((int) $payload['amount_minor'] === 40200) {
                return [
                    'status'          => 'declined',
                    'valor_txn_id'    => 'vlr_mock_' . Str::random(10),
                    'failure_code'    => 'card_declined',
                    'failure_message' => 'Transaction declined by issuer.',
                ];
            }

            return [
                'status'          => $type === 'auth' ? 'authorized' : 'succeeded',
                'valor_txn_id'    => 'vlr_mock_' . Str::random(10),
                'failure_code'    => null,
                'failure_message' => null,
            ];
        }

        try {
            $response = Http::timeout(15)->post(config('services.valor.base_url') . '/?txn_type=' . $type, [
                'appid'         => $merchant->valor_appid ?? config('services.valor.app_id'),
                'appkey'        => $merchant->valor_appkey ?? config('services.valor.app_key'),
                'epi'           => $merchant->valor_epi ?? config('services.valor.epi'),
                'amount'        => number_format($payload['amount_minor'] / 100, 2, '.', ''),
                'invoicenumber' => $payload['pos_transaction_id'],
            ]);

            $data = $response->json();

            if ($response->successful() && ($data['error_no'] ?? '') === 'S00') {
                return [
                    'status'          => $type === 'auth' ? 'authorized' : 'succeeded',
                    'valor_txn_id'    => $data['txnid'] ?? null,
                    'failure_code'    => null,
                    'failure_message' => null,
                ];
            }

            return [
                'status'          => 'declined',
                'valor_txn_id'    => $data['txnid'] ?? null,
                'failure_code'    => 'payment_declined',
                'failure_message' => 'Payment could not be processed.',
            ];
        } catch (\Throwable $e) {
            return [
                'status'          => 'unknown',
                'valor_txn_id'    => null,
                'failure_code'    => 'gateway_timeout',
                'failure_message' => 'Unable to confirm transaction status.',
            ];
        }
    }

    private function unsupportedLiveLifecycle(): array
    {
        return [
            'success'         => false,
            'valor_txn_id'    => null,
            'failure_code'    => 'provider_not_configured',
            'failure_message' => 'Live gateway credentials are not configured yet.',
        ];
    }
}