<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Display the admin payments list or return server-side DataTables JSON.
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
                $statusFilter = trim((string) $request->input('status_filter', ''));

                $baseQuery    = Payment::with(['partner', 'merchant']);
                $recordsTotal = (clone $baseQuery)->count();

                // Apply status filter and server-side search
                $filteredQuery = (clone $baseQuery)
                    ->when($statusFilter !== '', function ($query) use ($statusFilter) {
                        $query->where('status', $statusFilter);
                    })
                    ->when($globalSearch !== '', function ($query) use ($globalSearch) {
                        $query->where(function ($q) use ($globalSearch) {
                            $q->where('public_uuid', 'like', "%{$globalSearch}%")
                              ->orWhere('pos_transaction_id', 'like', "%{$globalSearch}%")
                              ->orWhere('invoice_number', 'like', "%{$globalSearch}%")
                              ->orWhere('purchase_order', 'like', "%{$globalSearch}%")
                              ->orWhere('status', 'like', "%{$globalSearch}%")
                              ->orWhereHas('partner', function ($pq) use ($globalSearch) {
                                  $pq->where('name', 'like', "%{$globalSearch}%")
                                     ->orWhere('key_id', 'like', "%{$globalSearch}%");
                              })
                              ->orWhereHas('merchant', function ($mq) use ($globalSearch) {
                                  $mq->where('name', 'like', "%{$globalSearch}%");
                              });
                        });
                    });

                $recordsFiltered = (clone $filteredQuery)->count();

                $sortableColumns = [
                    0 => 'public_uuid',
                    2 => 'pos_transaction_id',
                    3 => 'amount_minor',
                    4 => 'payment_method',
                    5 => 'status',
                    6 => 'created_at',
                ];
                $orderColIndex = (int) $request->input('order.0.column', 6);
                $orderDir      = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
                $orderColumn   = $sortableColumns[$orderColIndex] ?? 'created_at';

                $payments = $filteredQuery
                    ->orderBy($orderColumn, $orderDir)
                    ->skip($start)
                    ->take($length)
                    ->get();

                $data = $payments->map(function (Payment $payment) {
                    $shortId = substr($payment->public_uuid, 0, 8) . '...';

                    $paymentIdHtml = '<div class="d-flex align-items-center"><code>' . e($payment->public_uuid) . '</code>
                <button type="button" class="btn btn-sm btn-link p-0 ml-1 copy-key-btn"
                    data-copy="' . e($payment->public_uuid) . '" title="Copy Payment ID">
                    <i class="fa fa-copy text-primary"></i>
                </button></div>';

                    $partnerName  = $payment->partner?->name ?? '-';
                    $merchantName = $payment->merchant?->name ?? '-';
                    $partnerHtml  = '<div><strong>' . e($partnerName) . '</strong></div>
                                     <small class="text-muted">' . e($merchantName) . '</small>';

                   
                    $invoiceInfo = $payment->invoice_number
                        ? '<br><small class="text-muted">Inv: ' . e($payment->invoice_number) . ($payment->purchase_order ? ' | PO: ' . e($payment->purchase_order) : '') . '</small>'
                        : '';
                    $txnHtml = '<span>' . e($payment->pos_transaction_id) . '</span>' . $invoiceInfo;

                    $amountFormatted = '$' . number_format($payment->amount_minor / 100, 2);
                    $refundNote      = $payment->refunded_amount_minor > 0
                        ? '<br><small class="text-danger">Refunded: $' . number_format($payment->refunded_amount_minor / 100, 2) . '</small>'
                        : '';
                    $amountHtml = '<strong>' . e($amountFormatted) . '</strong> <small>' . e($payment->currency) . '</small>' . $refundNote;

                    $methodHtml = '<span class="badge badge-light border">' . e(strtoupper($payment->payment_method)) . '</span>';


                    $statusHtml = '<span class="'. getInvoiceStatusButtonClass ($payment->status) . '">' . e(ucfirst(str_replace('_', ' ', $payment->status))) . '</span>';

                    $dateStr = ($payment->processed_at ?? $payment->created_at)?->format('M d, Y h:i A') ?? '-';

                    $actionHtml = '<button type="button" class="btn btn-sm waves-effect waves-light hor-grd btn-grd-primary  view-payment-btn"
                        data-id="' . e($payment->id) . '" title="View Payment Details">
                        <i class="fa fa-eye"></i> View
                    </button>';

                    return [
                        'payment_id'     => $paymentIdHtml,
                        'partner_store'  => $partnerHtml,
                        'txn_invoice'    => $txnHtml,
                        'amount'         => $amountHtml,
                        'payment_method' => $methodHtml,
                        'status'         => $statusHtml,
                        'created_at'     => e($dateStr),
                        'action'         => $actionHtml,
                    ];
                })->values();

                return response()->json([
                    'draw'            => $draw,
                    'recordsTotal'    => $recordsTotal,
                    'recordsFiltered' => $recordsFiltered,
                    'data'            => $data,
                ], 200);
            }

            return view('admin.payments.index');
        } catch (\Throwable $e) {
            Log::error('Admin payments listing failed', ['error' => $e->getMessage()]);

            if ($request->ajax()) {
                return response()->json([
                    'draw'            => (int) $request->input('draw', 1),
                    'recordsTotal'    => 0,
                    'recordsFiltered' => 0,
                    'data'            => [],
                    'error'           => 'Unable to load payments.',
                ], 500);
            }

            abort(500, 'Unable to load payments list.');
        }
    }

    /**
     * Return full decrypted payment and Level 3 details for the admin modal.
     */
    public function show($id): JsonResponse
    {
        try {
            $payment = Payment::with(['partner', 'merchant'])->findOrFail($id);

            return response()->json([
                'payment_id'            => $payment->public_uuid,
                'pos_transaction_id'    => $payment->pos_transaction_id,
                'partner_name'          => $payment->partner?->name ?? '-',
                'partner_key_id'        => $payment->partner?->key_id ?? '-',
                'merchant_name'         => $payment->merchant?->name ?? '-',
                'merchant_reference'    => $payment->merchant?->public_uuid ?? '-',
                'status'                => $payment->status,
                'payment_method'        => $payment->payment_method,
                'amount_formatted'      => '$' . number_format($payment->amount_minor / 100, 2) . ' ' . $payment->currency,
                'captured_formatted'    => '$' . number_format(($payment->captured_amount_minor ?? 0) / 100, 2),
                'refunded_formatted'    => '$' . number_format(($payment->refunded_amount_minor ?? 0) / 100, 2),
                'valor_txn_id'          => $payment->valor_txn_id ?? '-',
                'is_level3'             => (bool) $payment->is_level3,
                'invoice_number'        => $payment->invoice_number,
                'purchase_order'        => $payment->purchase_order,
                'invoice_payload'       => $payment->invoice_payload,
                'metadata'              => $payment->metadata,
                'failure_code'          => $payment->failure_code,
                'failure_message'       => $payment->failure_message,
                'created_at'            => $payment->created_at?->format('M d, Y h:i:s A'),
                'processed_at'          => $payment->processed_at?->format('M d, Y h:i:s A'),
            ], 200);
        } catch (\Throwable $e) {
            Log::error('Failed to fetch payment details for admin', [
                'id'    => $id,
                'error' => $e->getMessage(),
            ]);

            return response()->json(['error' => 'Payment details not found.'], 404);
        }
    }
}