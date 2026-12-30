<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Models\Partner;

class VerifySelectivePaySignature
{
    public function handle(Request $request, Closure $next, ?string $requiredScope = null)
    {
        $partner = $request->user();

        if (!$partner instanceof Partner || !$partner->is_active) {
            return response()->json(['error' => 'partner_inactive_or_unauthorized'], 401);
        }

        if ($requiredScope && !$partner->tokenCan($requiredScope)) {
            return response()->json(['error' => 'insufficient_token_scope'], 403);
        }

        $allowedIps = $partner->allowed_ips;
        if (!empty($allowedIps) && !in_array($request->ip(), $allowedIps, true)) {
            return response()->json(['error' => 'ip_not_whitelisted'], 403);
        }

        if (config('services.selective_pay.require_hmac', true)) {
            $timestamp = $request->header('X-SP-Timestamp');
            $nonce     = $request->header('X-SP-Nonce');
            $signature = $request->header('X-SP-Signature');

            if (!$timestamp || !$nonce || !$signature) {
                return response()->json(['error' => 'missing_hmac_headers'], 401);
            }

            if (abs(time() - (int) $timestamp) > 300) {
                return response()->json(['error' => 'timestamp_expired'], 401);
            }

            if (strlen($nonce) < 16 || strlen($nonce) > 128 || !Cache::add("sp_nonce:{$partner->id}:{$nonce}", 1, 300)) {
                return response()->json(['error' => 'invalid_or_replayed_nonce'], 409);
            }

            $path      = '/' . ltrim($request->path(), '/');
            $bodyHash  = hash('sha256', $request->getContent());
            $canonical = strtoupper($request->method()) . "\n" . $path . "\n" . $timestamp . "\n" . $nonce . "\n" . $bodyHash;
            $expected  = hash_hmac('sha256', $canonical, $partner->hmac_secret);

            if (!hash_equals($expected, strtolower($signature))) {
                return response()->json(['error' => 'invalid_signature'], 401);
            }
        }

        $request->attributes->set('selective_pay_partner', $partner);

        $headerKeyId = $request->header('X-SP-Key-Id');
        if ($headerKeyId !== null && $headerKeyId !== '' && !hash_equals((string) $partner->key_id, (string) $headerKeyId)) {
            return response()->json(['error' => 'invalid_partner_key_id'], 401);
        }

        return $next($request);
    }
}