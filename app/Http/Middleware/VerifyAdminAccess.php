<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifyAdminAccess
{
    public function handle(Request $request, Closure $next)
    {
        $configuredKey = (string) config('services.selective_pay.admin_key');
        $providedKey   = (string) $request->header('X-Admin-Key');

        // Fail-closed: reject if admin_key is missing or does not match
        if ($configuredKey === '' || $providedKey === '' || !hash_equals($configuredKey, $providedKey)) {
            return response()->json(['error' => 'unauthorized_admin_access'], 401);
        }

        return $next($request);
    }
}