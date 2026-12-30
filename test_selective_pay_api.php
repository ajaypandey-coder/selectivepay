<?php

// Replace with the Sanctum plainTextToken generated via php artisan tinker
$bearerToken = '4wNnw9Y3UnfmqMyMkWvWaMqgXZpMCih0fwQ0cYDh9cf1851a';
$hmacSecret  = 'my_super_secret_key_12345';

$timestamp = time();
$nonce     = bin2hex(random_bytes(16));
$path      = '/api/v1/selective-pay/payments/sale';
$url       = 'https://rundoo-valorpay-api.local' . $path;

// Request payload for sale transaction
$body = json_encode([
    'merchant_reference' => '11111111-1111-4111-8111-111111111111',
    'pos_transaction_id' => 'POS-LOCAL-' . time(),
    'amount_minor'       => 12550,
    'currency'           => 'USD',
    'payment_method'     => 'token',
    'payment_token'      => 'tok_test_123',
]);

// Build canonical string and calculate HMAC-SHA256 signature
$canonical = "POST\n{$path}\n{$timestamp}\n{$nonce}\n" . hash('sha256', $body);
$signature = hash_hmac('sha256', $canonical, $hmacSecret);

// Send POST request to SelectivePay local API
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $body,
    // Disable SSL verification only for Laragon local self-signed certificates
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => 0,
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'Accept: application/json',
        "Authorization: Bearer {$bearerToken}",
        "X-SP-Timestamp: {$timestamp}",
        "X-SP-Nonce: {$nonce}",
        "X-SP-Signature: {$signature}",
        "Idempotency-Key: idem-" . time(),
    ],
]);

$response = curl_exec($ch);
$curlErr  = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($curlErr) {
    echo "cURL Error: {$curlErr}\n";
    exit(1);
}

echo "HTTP Status: {$httpCode}\n";
echo "Response:\n{$response}\n";