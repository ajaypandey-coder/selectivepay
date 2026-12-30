<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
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

        } catch (Exception $e) {
            $message = $e->getMessage() . ', line: ' . $e->getLine() . " Class: " . $e->getFile();
            Log::error('Main Exception: ', ['error' => $message]);
        }

        return view('admin.dashboard.index');
    }
}
