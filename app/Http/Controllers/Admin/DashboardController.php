<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Column Statsus
     *
     * @var array
     */

    // protected $columnInvoiceType = [];

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            return $next($request);
        });
    }

    /**
     * Read the email message and listing
     *
     * @param Request $request
     * @param Product $productsObj
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        try {
            $todayStart = now()->startOfDay();
            $todayEnd   = now()->endOfDay();
            $weekStart  = now()->startOfWeek();
            $weekEnd    = now()->endOfWeek();

            // Base query for client registrations (excludes Super Admin type = 1)
            $registrationBase = User::where(function ($q) {
                $q->whereNull('type')->orWhere('type', '!=', '1');
            });

            $registrationStats = [
                'today' => (clone $registrationBase)->whereBetween('created_at', [$todayStart, $todayEnd])->count(),
                'week'  => (clone $registrationBase)->whereBetween('created_at', [$weekStart, $weekEnd])->count(),
                'total' => (clone $registrationBase)->count(),
            ];

            // Base query for all payments (for partner dashboard, chain ->where('partner_id', auth()->user()->partner_id))
            $paymentBase = Payment::query();

            $paymentStats = [
                'today' => (clone $paymentBase)->whereBetween('created_at', [$todayStart, $todayEnd])->count(),
                'week'  => (clone $paymentBase)->whereBetween('created_at', [$weekStart, $weekEnd])->count(),
                'total' => (clone $paymentBase)->count(),
            ];

            return view('admin.dashboard.index', compact('registrationStats', 'paymentStats'));
        } catch (\Throwable $e) {
            Log::error('Failed to load dashboard stats', ['error' => $e->getMessage()]);

            $emptyStats = ['today' => 0, 'week' => 0, 'total' => 0];
            return view('admin.dashboard.index', [
                'registrationStats' => $emptyStats,
                'paymentStats'      => $emptyStats,
            ]);
        }
    }
}
