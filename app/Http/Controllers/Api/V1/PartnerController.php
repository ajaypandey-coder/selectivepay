<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\Partner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class PartnerController extends Controller
{
    /**
     * Register a partner, linked login user, and default merchant store.
     */
    public function register(Request $request): JsonResponse
    {
        try {
            // Keep API payload keys different from internal database column names
            $validated = $request->validate([
                'partner_name'      => 'required|string|max:120',
                'partner_email'     => 'required|email:rfc|max:150|unique:users,email',
                'partner_phone'     => 'required|string|min:7|max:25',
                'account_password'  => 'required|string|min:8|max:100',
                'callback_url'      => 'nullable|url|max:255',
                'store_name'        => 'nullable|string|max:120',
                'whitelisted_ips'   => 'nullable|array|max:20',
                'whitelisted_ips.*' => 'ip',
            ]);

            $normalizedEmail = strtolower(trim($validated['partner_email']));
            $emailHash       = hash_hmac('sha256', $normalizedEmail, (string) config('app.key'));

            if (Partner::where('email_hash', $emailHash)->exists()) {
                return response()->json([
                    'message' => 'The partner email has already been taken.',
                    'errors'  => ['partner_email' => ['The partner email has already been taken.']],
                ], 422);
            }

            $scopes = [
                'payments:create',
                'payments:authorize',
                'payments:read',
                'payments:capture',
                'payments:void',
                'payments:refund',
            ];

            $result = DB::transaction(function () use ($validated, $normalizedEmail, $emailHash, $scopes) {
                do {
                    $keyId = 'spk_' . Str::lower(Str::random(20));
                } while (Partner::where('key_id', $keyId)->exists());

                $hmacSecret    = 'sps_' . bin2hex(random_bytes(24));
                $webhookSecret = 'whsec_' . bin2hex(random_bytes(24));

                // 1. Create API Partner record (sensitive columns are encrypted via model casts)
                $partner = Partner::create([
                    'name'           => $validated['partner_name'],
                    'email'          => $normalizedEmail,
                    'email_hash'     => $emailHash,
                    'phone'          => $validated['partner_phone'],
                    'webhook_url'    => $validated['callback_url'] ?? null,
                    'key_id'         => $keyId,
                    'hmac_secret'    => $hmacSecret,
                    'webhook_secret' => $webhookSecret,
                    'scopes'         => $scopes,
                    'allowed_ips'    => $validated['whitelisted_ips'] ?? null,
                    'is_active'      => true,
                ]);

                // 2. Create User record for simple email/password login
                User::create([
                    'partner_id' => $partner->id,
                    'name'       => $validated['partner_name'],
                    'email'      => $normalizedEmail,
                    'password'   => $validated['account_password'],
                ]);

                // 3. Create default Merchant UUID for ValorPay mapping
                $merchant = Merchant::create([
                    'partner_id'   => $partner->id,
                    'public_uuid'  => (string) Str::uuid(),
                    'name'         => $validated['store_name'] ?? ($validated['partner_name'] . ' Default Store'),
                    'valor_appid'  => null,
                    'valor_appkey' => null,
                    'valor_epi'    => null,
                ]);

                $plainToken = $partner->createToken('default-api-token', $scopes)->plainTextToken;

                return [
                    'partner'     => $partner,
                    'merchant'    => $merchant,
                    'plain_token' => $plainToken,
                    'hmac_secret' => $hmacSecret,
                    'wh_secret'   => $webhookSecret,
                ];
            });

            return response()->json([
                'message'            => 'Registration successful. Store API secrets securely; they will not be shown again.',
                'partner_name'       => $result['partner']->name,
                'partner_email'      => $result['partner']->email,
                'key_id'             => $result['partner']->key_id,
                'api_token'          => $result['plain_token'],
                'hmac_secret'        => $result['hmac_secret'],
                'webhook_secret'     => $result['wh_secret'],
                'merchant_reference' => $result['merchant']->public_uuid,
                'scopes'             => $scopes,
                'whitelisted_ips'    => $result['partner']->allowed_ips,
                'created_at'         => $result['partner']->created_at?->toIso8601String(),
            ], 201);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Registration failed', ['error' => $e->getMessage()]);

            return response()->json([
                'error'   => 'registration_failed',
                'message' => 'Unable to complete registration at this time.',
            ], 500);
        }
    }

    /**
     * Authenticate a registered user and issue a login token.
     */
    public function login(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'account_email'    => 'required|email:rfc',
                'account_password' => 'required|string',
            ]);

            $normalizedEmail = strtolower(trim($validated['account_email']));
            $user            = User::with('partner')->where('email', $normalizedEmail)->first();

            if (!$user || !Hash::check($validated['account_password'], $user->password)) {
                return response()->json(['error' => 'invalid_credentials'], 401);
            }

            if ($user->partner && !$user->partner->is_active) {
                return response()->json(['error' => 'account_suspended'], 403);
            }

            $loginToken = $user->createToken('dashboard-token', ['dashboard:access'])->plainTextToken;

            $stores = $user->partner_id
                ? Merchant::where('partner_id', $user->partner_id)->get()->map(fn(Merchant $m) => [
                    'merchant_reference' => $m->public_uuid,
                    'store_name'         => $m->name,
                    'is_configured'      => !empty($m->valor_appid) && !empty($m->valor_appkey) && !empty($m->valor_epi),
                ])->values()
                : [];

            return response()->json([
                'message'        => 'Login successful.',
                'login_token'    => $loginToken,
                'account_name'   => $user->name,
                'account_email'  => $user->email,
                'partner_key_id' => $user->partner?->key_id,
                'stores'         => $stores,
            ], 200);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Login failed', ['error' => $e->getMessage()]);

            return response()->json([
                'error'   => 'login_failed',
                'message' => 'Unable to process login at this time.',
            ], 500);
        }
    }

    /**
     * Retrieve the authenticated partner's decrypted profile and linked store references.
     */
    public function getProfile(Request $request): JsonResponse
    {
        try {
            $partner = $request->attributes->get('selective_pay_partner');

            if (!$partner) {
                return response()->json(['error' => 'partner_not_found'], 404);
            }

            // Fetch linked merchant stores without exposing internal processor credentials
            $stores = Merchant::where('partner_id', $partner->id)
                ->get()
                ->map(function (Merchant $merchant) {
                    return [
                        'merchant_reference' => $merchant->public_uuid,
                        'store_name'         => $merchant->name,
                        'is_configured'      => !empty($merchant->valor_appid)
                            && !empty($merchant->valor_appkey)
                            && !empty($merchant->valor_epi),
                    ];
                })
                ->values();

            // Model casts automatically decrypt email, phone, webhook_url, and allowed_ips
            return response()->json([
                'partner_id'  => $partner->id,
                'partner_key_id'  => $partner->key_id,
                'partner_name'    => $partner->name,
                'partner_email'   => $partner->email,
                'partner_phone'   => $partner->phone,
                'callback_url'    => $partner->webhook_url,
                'whitelisted_ips' => $partner->allowed_ips,
                'account_active'  => $partner->is_active,
                'granted_scopes'  => $partner->scopes ?? [],
                'stores'          => $stores,
                'registered_at'   => $partner->created_at?->toIso8601String(),
                'last_updated_at' => $partner->updated_at?->toIso8601String(),
            ], 200);
        } catch (\Throwable $e) {
            Log::error('Failed to fetch partner profile', [
                'partner_id' => $request->attributes->get('selective_pay_partner')?->id,
                'error'      => $e->getMessage(),
            ]);

            return response()->json([
                'error'   => 'profile_fetch_failed',
                'message' => 'Unable to retrieve partner profile at this time.',
            ], 500);
        }
    }

    /**
     * Allow the authenticated partner to rotate their dummy HMAC and webhook secrets.
     */
    public function rotateKeys(Request $request): JsonResponse
    {
        $partner = $request->attributes->get('selective_pay_partner');

        $newHmacSecret    = 'sps_' . bin2hex(random_bytes(24));
        $newWebhookSecret = 'whsec_' . bin2hex(random_bytes(24));

        $partner->update([
            'hmac_secret'    => $newHmacSecret,
            'webhook_secret' => $newWebhookSecret,
        ]);

        return response()->json([
            'message'        => 'Secrets rotated successfully. Update your client configuration immediately.',
            'key_id'         => $partner->key_id,
            'hmac_secret'    => $newHmacSecret,
            'webhook_secret' => $newWebhookSecret,
            'rotated_at'     => now()->toIso8601String(),
        ], 200);
    }
}
