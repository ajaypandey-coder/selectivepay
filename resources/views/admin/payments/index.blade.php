@php
    $title = 'Payments List';
@endphp
@extends('layouts.app')
@section('page_title', __($title))



@section('breadcrumb')
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">{{ __($title) }}</h5>
                        <p class="m-b-0">&nbsp;</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a>
                        </li>
                        <li class="breadcrumb-item"><a href="#!">{{ __($title) }}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Transactions</h5>
                <div class="form-inline">
                    <label class="mr-2 mb-0">Status:</label>
                    <select id="payment-status-filter" class="form-control form-control-sm">
                        <option value="">All Statuses</option>
                        <option value="succeeded">Succeeded</option>
                        <option value="authorized">Authorized</option>
                        <option value="partially_refunded">Partially Refunded</option>
                        <option value="refunded">Refunded</option>
                        <option value="voided">Voided</option>
                        <option value="declined">Declined</option>
                        <option value="unknown">Unknown</option>
                    </select>
                </div>
            </div>

            <div class="card-block table-border-style">
                <div class="table-responsive">
                    <table id="payments-datatable" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th width="20%">Trans ID</th>
                                <th width="20%">Partner / Store</th>
                                <th width="20%">POS Txn / Invoice</th>
                                <th width="12.5%">Amount</th>
                                <th>Method</th>
                                <th width="15%">Status</th>
                                <th width="12.5%">Date</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Details Modal -->
    <div class="modal fade" id="payment-detail-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Payment Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="payment-modal-body">
                    <p class="text-center text-muted mb-0">Loading...</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('dashboard')
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>

    <script>
        $(function () {
            // Escape HTML characters safely before rendering modal content
            function escapeHtml(value) {
                if (value === null || value === undefined) return '-';
                return String(value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            // Initialize server-side AJAX DataTable for payments
            const paymentsTable = $('#payments-datatable').DataTable({
                processing: true,
                serverSide: true,
                searching: true,
                searchDelay: 400,
                order: [[6, 'desc']],
                pageLength: {{ max(1, (int) config('constant.pagpagination_records_per_page', 10)) }},
                ajax: {
                    url: '{{ route('admin.payments.index') }}',
                    type: 'GET',
                    data: function (d) {
                        d.status_filter = $('#payment-status-filter').val();
                    },
                    error: function (xhr) {
                        console.error('Payments DataTable AJAX Error:', xhr.status, xhr.responseText);
                    }
                },
                columns: [
                    { data: 'payment_id', name: 'public_uuid' },
                    { data: 'partner_store', name: 'partner_store', orderable: false },
                    { data: 'txn_invoice', name: 'pos_transaction_id' },
                    { data: 'amount', name: 'amount_minor' },
                    { data: 'payment_method', name: 'payment_method' },
                    { data: 'status', name: 'status' },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ]
            });

            // Reload table when status filter changes
            $('#payment-status-filter').on('change', function () {
                paymentsTable.ajax.reload();
            });

            // Click-to-copy handler for Payment ID
            $(document).on('click', '.copy-key-btn', async function () {
                const btn = $(this);
                const textToCopy = btn.attr('data-copy');
                const icon = btn.find('i');
                if (!textToCopy) return;

                try {
                    if (navigator.clipboard && window.isSecureContext) {
                        await navigator.clipboard.writeText(textToCopy);
                    } else {
                        const temp = $('<textarea>').val(textToCopy).css({ position: 'fixed', opacity: '0' }).appendTo('body');
                        temp[0].select();
                        document.execCommand('copy');
                        temp.remove();
                    }

                    icon.removeClass('fa-copy text-primary').addClass('fa-check text-success');
                    setTimeout(() => icon.removeClass('fa-check text-success').addClass('fa-copy text-primary'), 1500);

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Copied!', showConfirmButton: false, timer: 1500 });
                    }
                } catch (err) {
                    console.error('Copy failed:', err);
                }
            });

            // Load full payment & Level 3 invoice details in modal
            $(document).on('click', '.view-payment-btn', async function () {
                const id = $(this).attr('data-id');
                const detailUrl = '{{ url('/admin/payments') }}/' + encodeURIComponent(id);

                $('#payment-modal-body').html('<p class="text-center text-muted mb-0">Loading...</p>');
                $('#payment-detail-modal').modal('show');

                try {
                    const res = await fetch(detailUrl, { headers: { 'Accept': 'application/json' } });
                    const p = await res.json();

                    if (!res.ok) {
                        $('#payment-modal-body').html('<div class="alert alert-danger mb-0">' + escapeHtml(p.error || 'Unable to load details.') + '</div>');
                        return;
                    }

                    let html = `
                        <table class="table table-sm table-bordered mb-3">
                            <tr><th width="30%">Payment ID</th><td><code>${escapeHtml(p.payment_id)}</code></td></tr>
                            <tr><th>Partner / Key ID</th><td>${escapeHtml(p.partner_name)} (<code>${escapeHtml(p.partner_key_id)}</code>)</td></tr>
                            <tr><th>Store / Merchant Ref</th><td>${escapeHtml(p.merchant_name)} (<small>${escapeHtml(p.merchant_reference)}</small>)</td></tr>
                            <tr><th>POS Txn ID</th><td>${escapeHtml(p.pos_transaction_id)}</td></tr>
                            <tr><th>Processor Txn Ref</th><td><code>${escapeHtml(p.valor_txn_id)}</code></td></tr>
                            <tr><th>Amount / Captured / Refunded</th><td><strong>${escapeHtml(p.amount_formatted)}</strong> | Captured: ${escapeHtml(p.captured_formatted)} | Refunded: ${escapeHtml(p.refunded_formatted)}</td></tr>
                            <tr><th>Status / Method</th><td>${escapeHtml(p.status)} (${escapeHtml(p.payment_method)})</td></tr>
                            <tr><th>Processed At</th><td>${escapeHtml(p.processed_at || p.created_at)}</td></tr>
                        </table>
                    `;

                    if (p.failure_message) {
                        html += `<div class="alert alert-danger"><strong>Failure:</strong> ${escapeHtml(p.failure_code)} - ${escapeHtml(p.failure_message)}</div>`;
                    }

                    if (p.is_level3 && p.invoice_payload) {
                        const inv = p.invoice_payload;
                        html += `<h6 class="mt-3">Invoice (${escapeHtml(p.invoice_number)} | PO: ${escapeHtml(p.purchase_order)})</h6>`;
                        html += `<p class="mb-2"><small>Tax: $${((inv.tax_minor || 0) / 100).toFixed(2)} | Freight: $${((inv.freight_minor || 0) / 100).toFixed(2)} | Discount: $${((inv.discount_minor || 0) / 100).toFixed(2)}</small></p>`;

                        if (Array.isArray(inv.line_items) && inv.line_items.length) {
                            html += `<table class="table table-sm table-striped"><thead><tr><th>Code</th><th>Description</th><th>Qty</th><th>Unit Price</th><th>Tax</th></tr></thead><tbody>`;
                            inv.line_items.forEach(item => {
                                html += `<tr>
                                    <td>${escapeHtml(item.product_code)}</td>
                                    <td>${escapeHtml(item.description)}</td>
                                    <td>${escapeHtml(item.quantity)}</td>
                                    <td>$${((item.unit_price_minor || 0) / 100).toFixed(2)}</td>
                                    <td>$${((item.tax_minor || 0) / 100).toFixed(2)}</td>
                                </tr>`;
                            });
                            html += `</tbody></table>`;
                        }
                    }

                    $('#payment-modal-body').html(html);
                } catch (err) {
                    console.error('Failed to load payment details:', err);
                    $('#payment-modal-body').html('<div class="alert alert-danger mb-0">Failed to load payment details.</div>');
                }
            });
        });
    </script>
@endpush