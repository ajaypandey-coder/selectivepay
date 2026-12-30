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
        $invoice  = $payload['invoice'] ?? null;
        $isLevel3 = !empty($invoice);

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
                'valor_txn_id'    => ($isLevel3 ? 'vlr_l3_mock_' : 'vlr_mock_') . Str::random(10),
                'failure_code'    => null,
                'failure_message' => null,
            ];
        }

        try {
            $baseUrl = rtrim((string) config('services.valor.base_url'), '/');

            // Valor Connect (Physical Terminal) flow
            if ($payload['payment_method'] === 'terminal') {
                $terminalPayload = [
                    'TRAN_MODE'  => '1',
                    'TRAN_CODE'  => $type === 'auth' ? '19' : '1',
                    'AMOUNT'     => (string) $payload['amount_minor'],
                    'REQ_TXN_ID' => $payload['pos_transaction_id'],
                ];

                // Attach Level 3 tags if invoice data is provided
                if ($isLevel3) {
                    $terminalPayload['IS_L3_ENABLED']         = '1';
                    $terminalPayload['UNIQUE_INVOICE_NUMBER'] = substr((string) ($invoice['invoice_number'] ?? $payload['pos_transaction_id']), 0, 15);
                    $terminalPayload['TAX_AMOUNT']            = (string) ($invoice['tax_minor'] ?? 0);
                    $terminalPayload['SHIPPING_AMOUNT']       = (string) ($invoice['freight_minor'] ?? 0);
                    $terminalPayload['DISCOUNT_AMOUNT']       = (string) ($invoice['discount_minor'] ?? 0);
                    $terminalPayload['DUTY_AMOUNT']           = (string) ($invoice['duty_minor'] ?? 0);
                    if (!empty($invoice['destination_zip'])) {
                        $terminalPayload['DEST_POSTAL_CODE'] = $invoice['destination_zip'];
                    }
                }

                $response = Http::timeout(15)->post($baseUrl . '/?status=', [
                    'appid'      => $merchant->valor_appid,
                    'appkey'     => $merchant->valor_appkey,
                    'epi'        => $merchant->valor_epi,
                    'txn_type'   => 'vc_publish',
                    'channel_id' => $merchant->valor_channel_id,
                    'version'    => '1',
                    'payload'    => $terminalPayload,
                ]);
            } else {
                // Online Tokenized Sale: route to Valor L2/L3 endpoint when invoice data is provided
                $endpoint = $isLevel3 ? '/?l2l3_token=' : '/api/v1/sale?direct-sale=';

                $body = [
                    'appid'              => $merchant->valor_appid,
                    'appkey'             => $merchant->valor_appkey,
                    'epi'                => $merchant->valor_epi,
                    'txn_type'           => $type,
                    'amount'             => number_format($payload['amount_minor'] / 100, 2, '.', ''),
                    'token'              => $payload['payment_token'],
                    'invoicenumber'      => $invoice['invoice_number'] ?? $payload['pos_transaction_id'],
                    'surchargeIndicator' => $merchant->surcharge_indicator ?? '0',
                ];

                if ($isLevel3) {
                    $body['po_number']       = $invoice['purchase_order'] ?? $payload['pos_transaction_id'];
                    $body['tax_amount']      = number_format(($invoice['tax_minor'] ?? 0) / 100, 2, '.', '');
                    $body['shipping_amount'] = number_format(($invoice['freight_minor'] ?? 0) / 100, 2, '.', '');
                    $body['discount_amount'] = number_format(($invoice['discount_minor'] ?? 0) / 100, 2, '.', '');
                    $body['duty_amount']     = number_format(($invoice['duty_minor'] ?? 0) / 100, 2, '.', '');
                    $body['line_items']      = collect($invoice['line_items'] ?? [])->map(function ($item) {
                        return [
                            'product_code'    => $item['product_code'],
                            'description'     => $item['description'],
                            'commodity_code'  => $item['commodity_code'] ?? null,
                            'unit_of_measure' => $item['unit_of_measure'] ?? 'EA',
                            'quantity'        => $item['quantity'],
                            'unit_cost'       => number_format($item['unit_price_minor'] / 100, 2, '.', ''),
                            'tax_amount'      => number_format(($item['tax_minor'] ?? 0) / 100, 2, '.', ''),
                        ];
                    })->values()->all();
                }

                $response = Http::timeout(15)->post($baseUrl . $endpoint, $body);
            }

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
            Log::error('ValorPay transaction failed', ['error' => $e->getMessage()]);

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
