<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use DB;
use Illuminate\Support\Facades\Schema;


class UserController extends Controller
{
    /**
     * Column Statsus
     *
     * @var array
     */
    protected $userStatus = [];
    protected $roleName;
    protected $userId;

    public function __construct()
    {

        $this->roleName = "";
        $this->userId = 0;
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            $this->userId = $user->id;
            return $next($request);
        });
    }

    /**
     * Users listing
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    /**
     * Display the users list view or return server-side DataTables JSON via AJAX.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $draw         = (int) $request->input('draw', 1);
                $start        = max(0, (int) $request->input('start', 0));
                $length       = (int) $request->input('length', 10);
                $length       = ($length > 0 && $length <= 100) ? $length : 10;
                $globalSearch = trim((string) $request->input('search.value', ''));

                // Exclude admins and users whose merchants have all been soft deleted
                $baseQuery = User::with(['partner.merchants'])
                    ->whereNot('type', '1')
                    ->where(function ($q) {
                        $q->whereNull('partner_id')
                            ->orWhereHas('partner.merchants');
                    });
                $recordsTotal = (clone $baseQuery)->count();

                // Server-side search across user name, email, and partner key_id
                $filteredQuery = (clone $baseQuery)
                    ->when($globalSearch !== '', function ($query) use ($globalSearch) {
                        $query->where(function ($q) use ($globalSearch) {
                            $q->where('name', 'like', "%{$globalSearch}%")
                                ->orWhere('email', 'like', "%{$globalSearch}%")
                                ->orWhereHas('partner', function ($pq) use ($globalSearch) {
                                    $pq->where('key_id', 'like', "%{$globalSearch}%");
                                });
                        });
                    });

                $recordsFiltered = (clone $filteredQuery)->count();

                // Map sortable DataTables column indices to database columns
                $sortableColumns = [
                    0 => 'name',
                    1 => 'email',
                    5 => 'status',
                    6 => 'created_at',
                ];
                $orderColIndex = (int) $request->input('order.0.column', 6);
                $orderDir      = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
                $orderColumn   = $sortableColumns[$orderColIndex] ?? 'created_at';

                $users = $filteredQuery
                    ->orderBy($orderColumn, $orderDir)
                    ->skip($start)
                    ->take($length)
                    ->get();

                $data = $users->map(function ($user) {
                    $partner  = $user->partner;
                    $merchant = $partner?->merchants?->first();

                    // Render Partner Key ID cleanly with closing div in the right branch
                    $partnerKeyHtml = $partner?->key_id
                        ? '<div class="prt-kay d-flex align-items-center">
                            <code style="background:transparent;display:inline-block;">' . e($partner->key_id) . '</code>
                            <button type="button" class="btn btn-sm btn-link p-0 ml-1 copy-key-btn"
                                data-copy="' . e($partner->key_id) . '" title="Copy Partner Key ID">
                                <i class="fa fa-copy text-primary"></i>
                            </button>
                        </div>'
                        : '<span class="text-muted">-</span>';

                    // Check if real ValorPay credentials are configured for this merchant
                    $isConfigured = $merchant
                        && !empty($merchant->valor_appid)
                        && !empty($merchant->valor_appkey)
                        && !empty($merchant->valor_epi);

                    $merchantHtml = $merchant
                        ? '<div>
                            <small class="text-muted">' . e($merchant->public_uuid) . '</small>
                            <button type="button" class="btn btn-sm btn-link p-0 ml-1 copy-key-btn"
                                data-copy="' . e($merchant->public_uuid) . '" title="Copy Merchant Reference">
                                <i class="fa fa-copy text-primary"></i>
                            </button>
                        </div>'
                        . ($isConfigured
                            ? '<span class="badge badge-success">Valor Configured</span>'
                            : '<span class="badge badge-warning">Pending Valor Keys</span>')
                        : '<span class="text-muted">-</span>';

                    $isActive    = $user->status ?? ($partner?->is_active ?? false);
                    $statusClass = function_exists('geStatusButtonClass')
                        ? geStatusButtonClass($isActive)
                        : ($isActive ? 'badge badge-success' : 'badge badge-danger');
                    $statusLabel = ucfirst($isActive ? 'Active' : 'Inactive');

                    $createdAt = function_exists('showDateWithFormat')
                        ? showDateWithFormat($user->created_at, 'M d, Y')
                        : ($user->created_at?->format('M d, Y') ?? '-');

                    $editUrl   = route('users.edit', $user->id);
                    // Pass $user->id to users.destroy (or $merchant->id if calling merchants.destroy)
                    $deleteUrl = route('users.destroy', $user->id);
                    $csrfField = csrf_field();
                    $methodDel = method_field('DELETE');

                    $actionHtml = '
                        <div class="dropdown">
                            <button class="btn btn-link p-0" type="button" data-toggle="dropdown"
                                aria-expanded="false" style="font-size: 24px; text-decoration: none;">
                                ⋮
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="' . e($editUrl) . '">
                                    <i class="fa fa-pencil mr-2"></i> Edit / Configure Keys
                                </a>
                                <div class="dropdown-divider"></div>
                                <form action="' . e($deleteUrl) . '" method="POST" style="display:inline-block">
                                    ' . $csrfField . '
                                    ' . $methodDel . '
                                    <a class="dropdown-item" href="javascript:void(0);"
                                        onclick="if (confirm(\'Are you sure you want to delete this user?\')) { this.closest(\'form\').submit(); }">
                                        <i class="fa fa-times text-danger mr-2"></i> Delete
                                    </a>
                                </form>
                            </div>
                        </div>';

                    return [
                        'name'         => e($user->name),
                        'email'        => e($user->email),
                        'partner_key' => $partnerKeyHtml,
                        'phone' => e($partner?->phone ?? '-'),
                        'valor_status' => $merchantHtml,
                        'status'       => '<label class="' . e($statusClass) . '">' . e($statusLabel) . '</label>',
                        'created_at'   => e($createdAt),
                        'action'       => $actionHtml,
                    ];
                })->values();

                return response()->json([
                    'draw'            => $draw,
                    'recordsTotal'    => $recordsTotal,
                    'recordsFiltered' => $recordsFiltered,
                    'data'            => $data,
                ], 200);
            }

            return view('admin.users.index');
        } catch (\Throwable $e) {
            Log::error('Users DataTable fetch failed', ['error' => $e->getMessage()]);

            if ($request->ajax()) {
                return response()->json([
                    'draw'            => (int) $request->input('draw', 1),
                    'recordsTotal'    => 0,
                    'recordsFiltered' => 0,
                    'data'            => [],
                    'error'           => 'Unable to load users.',
                ], 500);
            }

            abort(500, 'Unable to load users list.');
        }
    }


    /**
     * Show the edit form for a user, linked partner, and ValorPay merchant credentials.
     */
    public function edit($id)
    {
        try {
            $user = User::with(['partner.merchants'])
                ->whereNot('type', '1')
                ->findOrFail($id);

            $partner  = $user->partner;
            $merchant = $partner?->merchants?->first();

            return view('admin.users.edit', compact('user', 'partner', 'merchant'));
        } catch (\Throwable $e) {
            Log::error('Failed to open user edit form', [
                'user_id' => $id,
                'error'   => $e->getMessage(),
            ]);

            return redirect()->route('users.index')
                ->with('error', 'User not found or unable to load edit form.');
        }
    }

    /**
     * Update user profile, partner settings, and encrypted ValorPay credentials.
     */
    public function update(Request $request, $id)
    {
        try {
            $user = User::with(['partner.merchants'])
                ->whereNot('type', '1')
                ->findOrFail($id);

            $partner  = $user->partner;
            $merchant = $partner?->merchants?->first();

            // Keep form input names distinct from internal database columns
            $validated = $request->validate([
                'account_name'       => 'required|string|max:120',
                'account_email'      => 'required|email|max:150|unique:users,email,' . $user->id,
                'account_status'     => 'required|in:0,1',
                'account_password'   => 'nullable|string|min:8|max:100',
                'partner_phone'      => 'nullable|string|max:25',
                'callback_url'       => 'nullable|url|max:255',
                'whitelisted_ips'    => 'nullable|string|max:500',
                'store_name'         => 'nullable|string|max:120',
                'gateway_app_id'     => 'nullable|string|max:128',
                'gateway_app_key'    => 'nullable|string|max:128',
                'gateway_epi'        => 'nullable|string|max:32',
                'gateway_channel_id' => 'nullable|string|max:64',
            ]);

            $normalizedEmail = strtolower(trim($validated['account_email']));
            $emailHash       = hash_hmac('sha256', $normalizedEmail, (string) config('app.key'));

            // Ensure email_hash stays unique across partners
            if ($partner && Partner::where('email_hash', $emailHash)->where('id', '!=', $partner->id)->exists()) {
                return back()
                    ->withErrors(['account_email' => 'This email is already linked to another partner.'])
                    ->withInput();
            }

            // Parse and validate comma-separated IP addresses
            $allowedIps = null;
            if (!empty($validated['whitelisted_ips'])) {
                $ips = array_values(array_filter(array_map('trim', explode(',', $validated['whitelisted_ips']))));
                foreach ($ips as $ip) {
                    if (!filter_var($ip, FILTER_VALIDATE_IP)) {
                        return back()
                            ->withErrors(['whitelisted_ips' => "Invalid IP address: {$ip}"])
                            ->withInput();
                    }
                }
                $allowedIps = !empty($ips) ? $ips : null;
            }

            DB::transaction(function () use ($user, $partner, $merchant, $validated, $normalizedEmail, $emailHash, $allowedIps) {
                // 1. Update User login account
                $user->name  = $validated['account_name'];
                $user->email = $normalizedEmail;

                if (Schema::hasColumn('users', 'status')) {
                    $user->status = (int) $validated['account_status'];
                }

                if (!empty($validated['account_password'])) {
                    $user->password = $validated['account_password'];
                }

                $user->save();

                // 2. Update linked Partner record (encrypted fields handled by model casts)
                if ($partner) {
                    $partner->update([
                        'name'        => $validated['account_name'],
                        'email'       => $normalizedEmail,
                        'email_hash'  => $emailHash,
                        'phone'       => $validated['partner_phone'] ?? $partner->phone,
                        'webhook_url' => $validated['callback_url'] ?? null,
                        'allowed_ips' => $allowedIps,
                        'is_active'   => (bool) $validated['account_status'],
                    ]);

                    // 3. Update or create Merchant and set encrypted ValorPay keys if provided
                    $merchantData = [
                        'name' => !empty($validated['store_name'])
                            ? $validated['store_name']
                            : ($merchant?->name ?? $validated['account_name'] . ' Default Store'),
                    ];

                    if (!empty($validated['gateway_app_id'])) {
                        $merchantData['valor_appid'] = trim($validated['gateway_app_id']);
                    }
                    if (!empty($validated['gateway_app_key'])) {
                        $merchantData['valor_appkey'] = trim($validated['gateway_app_key']);
                    }
                    if (!empty($validated['gateway_epi'])) {
                        $merchantData['valor_epi'] = trim($validated['gateway_epi']);
                    }
                    if (array_key_exists('gateway_channel_id', $validated) && $validated['gateway_channel_id'] !== null) {
                        $merchantData['valor_channel_id'] = trim($validated['gateway_channel_id']) ?: null;
                    }

                    if ($merchant) {
                        $merchant->update($merchantData);
                    } else {
                        Merchant::create(array_merge([
                            'partner_id'  => $partner->id,
                            'public_uuid' => (string) Str::uuid(),
                        ], $merchantData));
                    }
                }
            });

            return redirect()->route('users.index')
                ->with('success', 'User and ValorPay settings updated successfully.');
        } catch (\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Failed to update user', [
                'user_id' => $id,
                'error'   => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['error' => 'Unable to update user at this time.'])
                ->withInput();
        }
    }

    /**
     * Soft delete a merchant while keeping historical payments intact.
     */
    public function destroyMerchant($id)
    {
        try {
            $merchant = Merchant::findOrFail($id);
            $merchant->delete();

            return redirect()->route('users.index')
                ->with('success', 'Merchant soft deleted successfully.');
        } catch (\Throwable $e) {
            Log::error('Failed to soft delete merchant', [
                'merchant_id' => $id,
                'error'       => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Unable to soft delete merchant.');
        }
    }


    /**
     * Soft delete user, soft delete linked merchants, and deactivate partner.
     */
    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $user = User::findOrFail($id);

                if ($user->partner_id) {
                    Merchant::where('partner_id', $user->partner_id)->delete();
                    Partner::where('id', $user->partner_id)->update(['is_active' => false]);
                }

                $user->delete();
            });

            return redirect()->route('users.index')
                ->with('success', 'User and merchant soft deleted successfully.');
        } catch (\Throwable $e) {
            Log::error('Failed to soft delete user', [
                'user_id' => $id,
                'error'   => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Unable to delete user: ' . $e->getMessage());
        }
    }
}
