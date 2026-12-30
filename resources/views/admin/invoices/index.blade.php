@extends('layouts.app')
@section('page_title', __('Invoice list'))

@section('breadcrumb')

<style>
    /* SweetAlert2 should appear above Bootstrap modal */
    #updateStatus {
        z-index: 1050 !important;
    }

    .modal-backdrop {
        z-index: 1040 !important;
    }

    .swal2-container {
        z-index: 200000 !important;
    }

    .swal2-popup {
        position: relative;
        z-index: 200001 !important;
    }
</style>
<!-- Page-header start -->
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="page-header-title">
                    <h5 class="m-b-10">Invoices</h5>
                    <p class="m-b-0">&nbsp;</p>
                </div>
            </div>
            <div class="col-md-4">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"> <i class="fa fa-home"></i> </a>
                    </li>

                    <li class="breadcrumb-item"><a href="#!">Invoices</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- Page-header end -->
@endsection
@section('content')
<div class="col-sm-12">

    <div class="card">
        <div class="card-header">
            <h5>Search Invoices</h5>
            <div class="card-block">
                <form class="filter-form" method="GET" autocomplete="off">
                    <div class="row">
                        <div class="form-group col-12 col-sm-6 col-md-6 col-lg-4 col-xl">
                            <label>Invoice ID</label>
                            <input type="text" class="form-control" name="invoice_id" id="invoice_id"
                                placeholder="{{ __('Invoice ID') }}" maxlength="50" value="{{ $invoceId }}">
                        </div>
                        @if($roleName != 'Customer')
                        <div class="form-group col-6 col-sm-6 col-md-6 col-lg-4 ">
                            <label>Customers Name, Customers Id</label>
                            <select name="customer_name" id="customer_name" class="form-control select2">
                                <option value="">Select Customer</option>
                                @foreach ($customerList as $customer_list)
                                <option value="{{ $customer_list->customer_code }}" {{ $customerId == $customer_list->customer_code ? 'selected' : '' }}>
                                    {{ ucwords(strtolower($customer_list->customer_name)) }}
                                    ({{ $customer_list->customer_code }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        <!-- Invoice Type -->
                        {{-- <div class="form-group col-12 col-sm-6 col-md-6 col-lg-4 col-xl">
                            <label>Invoice Type</label>
                            <select name="invoice_type" id="invoice_type" class="form-select">
                                <option value="">Select Invoice Type</option>
                                @foreach ($columnInvoiceType as $key => $type)
                                <option value="{{ $key }}" {{ $srcInvoiceType == $key ? 'selected' : '' }}>
                        {{ ucfirst($type) }}
                        </option>
                        @endforeach
                        </select>
                    </div> --}}
                    <div class="form-group col-12 col-sm-6 col-md-6 col-lg-4 col-xl">
                        <label>Payment Status</label>
                        <select name="payment_status" id="payment_status" class="form-select">
                            <option value="">Select Status</option>
                            @foreach ($paymentStatusSelect as $key => $status)
                            <option value="{{ $key }}" {{ $srcStatus == $key ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
            </div>

            <div class="row">

                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl text-right">
                    <button id="invoice-search-btn" type="submit" class="btn waves-effect waves-light hor-grd btn-grd-primary"
                        value="{{ __('Search') }}">{{ __('Search') }}</button>
                    <button type="button" class="btn btn-secondary reset-btn waves-effect waves-light"
                        value="{{ __('Reset') }}"
                        onclick="resetFilter('{{ route('admin.invoices.index') }}')">{{ __('Reset') }}</button>
                </div>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- Hover table card start -->
<div class="card">
    <div class="card-header">
        <h5> Invoice List</h5>
        <div class="card-header-right">
            <ul class="list-unstyled card-option">
                <li><i class="fa fa fa-wrench open-card-option"></i></li>
                <li><i class="fa fa-window-maximize full-card"></i></li>
                <li><i class="fa fa-minus minimize-card"></i></li>
                <li><i class="fa fa-refresh reload-card"></i></li>
                <!--li><i class="fa fa-trash close-card"></i></li-->
            </ul>
        </div>
    </div>
    <div class="card-block table-border-style">
        <div class="table-responsive">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="mb-0">Invoices</h5>
                </div>

                <form id="payment-form" method="POST" action="{{ route('admin.invoices.checkout') }}">
                    @csrf

                    <input type="hidden" name="customer_id" id="payment_customer_id">

                    <div id="selected-invoices"></div>

                    <button type="button" id="pay-selected" class="btn-pay w-100 mt-3"> <img src="{{asset('assets/img/pay.png')}}" alt="Pay Now" style="height: 22px;width: 24px;">
                        Pay Selected</button>
                </form>
            </div>

            <table class="table table-hover">
                <thead>
                    <tr>
                        @if($srcStatus != 'paid')
                        <th>
                            <input type="checkbox"
                                id="select-all"
                                data-toggle="tooltip"
                                data-original-title="Select All">
                        </th>
                        @endif
                        <th>Invoice ID</th>
                        <th>Customer ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Tax</th>
                        <th>Total</th>
                        <th>Invoice Date</th>
                        <th style="width:115px;">Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                    $i = 1;
                    $planStatusClass = '';
                    @endphp

                    @if ($invoices->count() > 0)

                    @foreach ($invoices as $invoice)

                    @php
                    $customerName = explode(' ', $invoice->customer?->customer_name ?? '');
                    $name = isset($customerName[0]) ? $customerName[0] . ' ' : '';
                    $planStatusClass = getInvoiceStatusButtonClass($invoice->status);
                    $name .= isset($customerName[1]) ? $customerName[1] : '';

                    $bgcolor = "background-color:#fff;";
                    if($loop->even) {
                    $bgcolor = "background-color:#f8fafb;";
                    }
                    @endphp

                    <tr style="{{$bgcolor}}">
                        @if($srcStatus != 'paid')
                        <td>
                            <input type="checkbox"
                                class="invoice-checkbox"
                                name="invoice_no[]"
                                value="{{ $invoice->invoice_no }}"
                                {{ $srcStatus == 'paid' ? 'disabled' : '' }}>
                        </td>
                        @endif
                        <td>{{ $invoice->invoice_no }}</td>
                        <!-- <td>{{ invoiceType($invoice->type) }}</td> -->
                        <td>{{ $invoice->customer->customer_code ?? '' }}</td>
                        <td>{{ $name }}</td>
                        <td>{{ $invoice->customer->customer_email ?? '' }}</td>
                        <td>${{ $invoice->sales_tax }}</td>
                        <td>${{ $invoice->invoice_total }}</td>
                        <td>{{ showDateWithFormat($invoice->invoice_date, 'M d, Y') }}</td>
                        <td>
                            <label class="{{ $planStatusClass }}">
                                {{ getInvoiceStatus($invoice->status) }}
                            </label>
                        </td>
                        <td class="text-center">
                            @canany(['invoices.view', 'invoices.singlePay'])
                            <div class="dropdown">
                                <button class="btn btn-link p-0"
                                    type="button"
                                    data-toggle="dropdown"
                                    aria-expanded="false"
                                    style="font-size: 24px; text-decoration: none;">
                                    ⋮
                                </button>

                                <div class="dropdown-menu dropdown-menu-right">
                                    @can('invoices.view')
                                    <a class="dropdown-item" href="{{route('admin.invoices.view', ['id' => encryptId($invoice->invoice_no)])}}">
                                        <i class="fa fa-eye mr-2"></i> View
                                    </a>
                                    @endcan


                                    @if($invoice->status != 'paid')
                                    @can('invoices.singlePay')
                                    <div class="dropdown-divider"></div>

                                    <a class="dropdown-item"
                                        href="{{ route('admin.invoices.singlePay', ['id' => encryptId($invoice->invoice_no)]) }}">
                                        <i class="ti-credit-card"></i> Pay
                                    </a>

                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-success update-status"
                                        href="javascript:void(0);" data-toggle="modal" data-target="#updateStatus" data-invoice-id="{{$invoice->id}}" data-invoice-number="{{$invoice->invoice_no}}">
                                        <i class="ti-check"></i> Mark as Paid
                                    </a>
                                    @endcan
                                    @endif

                                    @if(in_array($invoice->status, ['pending', 'overdue'], true))
                                        <div class="dropdown-divider"></div>

                                        <a class="dropdown-item copy-public-payment-link"
                                            href="{{ route('payment.public.invoice', ['id' => encryptId($invoice->id)]) }}">

                                            <i class="fa fa-share-alt mr-2"></i> Public Payment Link
                                        </a>
                                    @endif


                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{route('admin.invoices.download', ['id' => encryptId($invoice->invoice_no)])}}">
                                        <i class="fa fa-download mr-2"></i> Invoice Download
                                    </a>

                                </div>
                            </div>
                            @endcanany

                        </td>
                    </tr>

                    @endforeach

                    @else

                    <tr>
                        <td align="center"
                            class="v-align-middle"
                            colspan="10">
                            <p>{{ __('Invoice data not found.') }}</p>
                        </td>
                    </tr>

                    @endif
                </tbody>
            </table>

            @if ($invoices->count() > 0)
            <div class="pagination_wrapper m-t-10 float-right">
                {{ $invoices->onEachSide(config('constant.pagination_links_each_side'))->withQueryString()->links() }}
            </div>
            @endif
        </div>
    </div>
    <!-- Hover table card end -->
</div>


<div class="modal fade" id="updateStatus" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="details_text" class="modal-title">Paid Invoice ID: <span id="invoiceIDRender"></span> </h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body" id="editModalBody">
                <span class="text-danger error-transaction_id"></span>
                <form id="mark-as-paid" class="">
                    @csrf
                    <input type="hidden" name="invoice_id_for_paid" id="invoice_id-for-paid">
                    <div class="row">
                        <div class="form-group col-12 col-sm-6 col-md-6 col-lg-4 col-xl">
                            <label class="form-label">Transaction Number</label>
                            <input type="text" class="form-control" oninput="this.value = this.value.replace(/[^0-9 ]/g, '');" name="transaction_id" id="transaction_id">
                            <span class="text-danger error-total_price"></span>
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-6 col-lg-4 col-xl">
                            <label class="form-label">Transaction Date</label>
                            <input type="date" class="form-control" name="trans_date" id="trans_date" required>
                            <span class="text-danger error-total_price"></span>
                        </div>

                        <div class="mb-3  col-12">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" id="notes"></textarea>
                        </div>
                    </div>
                    <button type="button" class="btn btn-success" id="markPaid">Paid</button>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection

@section('push_js')

<script>
    $(document).ready(function() {
        // Select / Unselect all
        $('#select-all').on('change', function() {
            $('.invoice-checkbox:not(:disabled)').prop('checked', this.checked);


        });

        // Individual checkbox
        $(document).on('change', '.invoice-checkbox', function() {

            let total = $('.invoice-checkbox:not(:disabled)').length;
            let checked = $('.invoice-checkbox:not(:disabled):checked').length;

            $('#select-all').prop(
                'checked',
                total > 0 && total === checked
            );
        });

        $('#customer_name').on('change', function() {
            $('#invoice-search-btn').trigger('click');
        });

        $('#pay-selected').on('click', function(e) {

            // Customer check
            let customer = $('select[name="customer_name"]').val();

            // Get all selected invoice IDs
            let invoiceIds = $('.invoice-checkbox:checked').map(function() {
                return $(this).val();
            }).get();

            // Customer is required only when multiple invoices are selected
            if (invoiceIds.length > 1 && !customer) {
                showSwal(
                    'error',
                    'Customer Not Selected',
                    'Please select a customer first.'
                );
                return;
            }


            // Check invoice selection
            if (invoiceIds.length === 0) {
                showSwal(
                    'error',
                    'No Invoice Selected',
                    'Please select at least one invoice to proceed with payment.'
                );
                return;
            }

            // Append invoice IDs to form
            let form = $('#payment-form');

            // Remove previously appended invoice IDs
            form.find('input[name="invoice_no[]"]').remove();

            // Append all selected invoice IDs
            invoiceIds.forEach(function(invoiceId) {
                form.append(
                    $('<input>', {
                        type: 'hidden',
                        name: 'invoice_no[]',
                        value: invoiceId
                    })
                );
            });

            // Append customer
            form.find('input[name="customer_id"]').remove();

            form.append(
                $('<input>', {
                    type: 'hidden',
                    name: 'customer_id',
                    value: customer
                })
            );

            // Submit form
            form.submit();
        });


        $(document).on('click', '.update-status', function() {
            const invoiceNumber = $(this).data('invoice-number');
            const invoiceId = $(this).data('invoice-id');

            $('#invoiceIDRender').text(invoiceNumber);
            $('#invoice_id-for-paid').val(invoiceId);
        });



        $(document).on('click', '#markPaid', function(e) {
            e.preventDefault();

            let form = $('#mark-as-paid');
            let button = $(this);

            // Clear previous errors
            form.find('.text-danger').text('');
            form.find('.is-invalid').removeClass('is-invalid');

            // Transaction Date is required
            let transDate = $('#trans_date').val();

            if (!transDate) {
                $('#trans_date').addClass('is-invalid');
                $('.error-trans_date').text('Transaction date is required.');

                Swal.fire({
                    title: 'Validation Error',
                    text: 'Please select the transaction date.',
                    icon: 'warning'
                });

                return;
            }


            Swal.fire({
                target: document.body,
                title: 'Mark Invoice as Paid?',
                text: 'Are you sure you want to mark this invoice as paid?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Mark as Paid',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                heightAuto: false,
                didOpen: function() {
                    Swal.getContainer().style.setProperty(
                        'z-index',
                        '200000',
                        'important'
                    );
                }
            }).then(function(result) {

                if (!result.isConfirmed) {
                    return;
                }

                button.prop('disabled', true).text('Processing...');

                $.ajax({
                    url: "{{ route('invoices.markAsPaid') }}",
                    type: 'POST',
                    data: form.serialize(),

                    success: function(response) {
                        if (response.status) {
                            $('#updateStatus').modal('hide');
                            form[0].reset();

                            Swal.fire({
                                target: document.body,
                                title: 'Success!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'OK',
                                heightAuto: false
                            }).then(function() {
                                location.reload();
                            });

                        } else {
                            Swal.fire({
                                target: document.body,
                                title: 'Error!',
                                text: response.message || 'Unable to update invoice.',
                                icon: 'error'
                            });
                        }
                    },

                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            let errors = xhr.responseJSON.errors;

                            $.each(errors, function(field, messages) {
                                $('[name="' + field + '"]').addClass('is-invalid');
                                $('.error-' + field).text(messages[0]);
                            });

                            Swal.fire({
                                target: document.body,
                                title: 'Validation Error',
                                text: xhr.responseJSON.message ||
                                    'Please check the entered details.',
                                icon: 'warning'
                            });

                        } else {
                            Swal.fire({
                                target: document.body,
                                title: 'Error!',
                                text: xhr.responseJSON?.message ||
                                    'Something went wrong. Please try again.',
                                icon: 'error'
                            });
                        }
                    },

                    complete: function() {
                        button.prop('disabled', false).text('Paid');
                    }
                });
            });

        });



    // copy url



    });
</script>

<script>
    $(document).on('click', '.copy-public-payment-link', function (e) {
        e.preventDefault();

        const paymentUrl = this.href;

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(paymentUrl)
                .then(function () {
                    alert('Public payment link copied successfully!');
                })
                .catch(function () {
                    copyFallback(paymentUrl);
                });
        } else {
            copyFallback(paymentUrl);
        }
    });

    function copyFallback(text) {
        const textarea = document.createElement('textarea');

        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';

        document.body.appendChild(textarea);
        textarea.select();

        try {
            const copied = document.execCommand('copy');

            if (copied) {
                alert('Public payment link copied successfully!');
            } else {
                alert('Unable to copy the payment link.');
            }
        } catch (error) {
            alert('Unable to copy the payment link.');
        }

        textarea.remove();
    }
</script>


@endsection
