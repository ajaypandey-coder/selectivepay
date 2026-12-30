@extends('layouts.app')
@section('page_title', __('View Invoice'))

@section('breadcrumb')

    <!-- Page-header start -->
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Invoice Details</h5>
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
                        <li class="breadcrumb-item"><a href="#!">View</a>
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
        <!-- Hover table card start -->
        <div class="card">
            <div class="card-header">
                <h5> Invoice Details</h5>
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
                <div class="card">


                    <div class="card-body">

                        {{-- Invoice Information --}}
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered table-striped mb-0">
                                <tbody>
                                    <tr>
                                        <th width="20%">Invoice Number</th>
                                        <td>{{ $invoice->invoice_no ?? '-' }}</td>

                                        <th width="20%">Invoice Date</th>
                                        <td>
                                            {{ $invoice->invoice_date ? showDateWithFormat($invoice->invoice_date, 'M d, Y') : '-' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Customer ID</th>
                                        <td>{{ $invoice->customer->customer_code ?? '-' }}</td>

                                        <th>Customer Name</th>
                                        <td>{{ $invoice->customer->customer_name ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Email</th>
                                        <td>{{ $invoice->customer->customer_email ?? '-' }}</td>

                                        <th>Phone</th>
                                        <td>{{ $invoice->customer->customer_mobile ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Payment Status</th>
                                        <td>
                                            <span class="badge {{ getInvoiceStatusButtonClass($invoice->status ?? '') }} badge-lg">
                                                {{ getInvoiceStatus($invoice->status ?? $invoice->status) }}
                                            </span>
                                        </td>
                                        <th>Transaction ID</th>
                                        <td>
                                            {{ $invoice->transaction_id ?? '-' }}
                                        </td>
                                    </tr>

                                      <tr>
                                        <th>Transaction Date</th>
                                        <td>
                                            {{ $invoice->trans_date ? showDateWithFormat($invoice->trans_date, 'M d, Y') : '-' }}
                                        </td>

                                         <th>Notes</th>
                                        <td>
                                            {{ $invoice->notes ?? '-' }}
                                        </td>
                                        
                                    </tr>
                                    @if ($invoice->payment_note)
                                    <tr>
                                        <th>Payment Note</th>
                                        <td colspan="3">{{ $invoice->payment_note }}</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>


                        {{-- Billing / Shipping --}}
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered table-striped mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th colspan="4">Billing Information</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <th width="15%">Address 1</th>
                                        <td>
                                            {{ $invoice->customer->address1 ?? '-' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Address 2</th>
                                        <td>
                                            {{ $invoice->customer->address2 ?? '-' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>City</th>
                                        <td>{{ $invoice->customer->city ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th>State</th>
                                        <td>{{ $invoice->customer->state ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Zip Code</th>
                                        <td>{{ $invoice->customer->zip ?? '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        {{-- Invoice Items --}}
                        <h5 class="mb-3">Invoice Line Items</h5>

                        <div class="table-responsive">
                            @php
                                $subtotal = $invoice->items->sum('extension');
                                $salesTax = $invoice->sales_tax ?? 0;
                                $totalCost = $subtotal + $salesTax;
                            @endphp

                            <table class="table table-bordered table-hover">

                                <thead class="thead-light">
                                    <tr>
                                        <th>Line #</th>
                                        <th>SKU</th>
                                        <th>Description</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-right">Unit Cost</th>
                                        <th class="text-right">Tax</th>
                                        <th class="text-right">Total</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($invoice->items as $index => $item)
                                        @php
                                            $i = $index + 1;
                                            // Calculate tax based on item's extension
                                            $taxAmt =   $subtotal > 0  ? number_format(($item->extension / $subtotal) * $salesTax, 2) : '0.00';
                                            // Item total
                                            $itemTotal = ($item->extension ?? 0) + (float) $taxAmt;
                                            $id = $item->id;
                                        @endphp

                                        <tr>
                                            <td>
                                                <div class="num_value"> {{ $item->line_number ?? $i }}<span>
                                                    @can('edit.item.price')
                                                    @if($item->invoice->status != 'paid')
                                                        <a href="javascript:void(0);"
                                                            id="editPriceModel{{ $i }}"
                                                            data-item_id="{{ $id }}"
                                                            data-extentions_price="{{ $item->extension ?? 0 }}"
                                                            data-tax="{{ $taxAmt }}"
                                                            class="open-edit-modal editPriceModel">
                                                            <img src="{{ asset('assets/images/edit_6772571.png') }}"
                                                                style="width:19px" title="Edit item price">
                                                        </a>
                                                        @endif
                                                    @endcan    
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                {{ $item->product_code ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $item->description ?? '-' }}
                                            </td>

                                            <td class="text-center">
                                                {{ $item->quantity ?? 0 }}
                                            </td>

                                            <td class="text-right">
                                                ${{ number_format($item->price ?? 0, 2) }}
                                            </td>

                                            <td class="text-right">
                                                ${{ $taxAmt }}
                                            </td>

                                            <td class="text-right">
                                                ${{ number_format($itemTotal, 2) }}
                                            </td>
                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="7" class="text-center">
                                                No invoice items found.
                                            </td>
                                        </tr>
                                    @endforelse

                                </tbody>

                                <tfoot>
                                    <tr>
                                        <th colspan="5"></th>
                                        <th class="text-right">Subtotal</th>
                                        <th class="text-right">
                                            ${{ number_format($subtotal, 2) }}
                                        </th>
                                    </tr>

                                    <tr>
                                        <th colspan="5"></th>
                                        <th class="text-right">Sales Tax</th>
                                        <th class="text-right">
                                            ${{ number_format($salesTax, 2) }}
                                        </th>
                                    </tr>

                                    <tr>
                                        <th colspan="5"></th>
                                        <th class="text-right">Total</th>
                                        <th class="text-right">
                                            ${{ number_format($totalCost, 2) }}
                                        </th>
                                    </tr>
                                </tfoot>

                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        {{-- Edit invoice item price --}}
        <div class="modal fade" id="editModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
            aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 id="details_text" class="modal-title">Edit Item Price</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body" id="editModalBody">
                        <form id="update_item_price" class="filter-form">
                            @csrf
                            <input type="hidden" name="item_id" id="item_id">
                            <div class="row">

                                <div class="form-group col-12 col-sm-6 col-md-6 col-lg-4 col-xl">
                                    <label class="form-label">Price</label>
                                    <input type="text" class="form-control" name="total_price" id="total_price">
                                    <span class="text-danger error-total_price"></span>
                                </div>

                                {{--  <div class="form-group col-12 col-sm-6 col-md-6 col-lg-4 col-xl">
                                    <label class="form-label">Tax</label>
                                    <input type="text" class="form-control" name="tax" id="tax">
                                </div> --}}
                                <div class="mb-3  col-12">
                                    <label class="form-label">Notes</label>
                                    <textarea class="form-control" name="notes" id="notes"></textarea>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary" id="updateDetails">Update</button>
                        </form>
                        <div class="mt-3" id="divErros"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('dashboard')
    <script>
        $(document).ready(function() {
            $('.editPriceModel').click(function() {
                // item_id  total_price tax
                let item_id = $(this).data('item_id');
                let extentions_price = $(this).data('extentions_price');
                let tax = $(this).data('tax');
                $('#item_id').val(item_id);
                $('#total_price').val(extentions_price);
                $('#tax').val(tax);
                $('#editModal').modal('show');
            });

            $('#updateDetails').click(function() {
                let formData = $('#update_item_price').serialize();
                $("#divErros").html('');
                $('#updateDetails').prop('disabled', true).text('Updating...');
                $.ajax({
                    url: `{{ route('edit.item.price') }}`, // your update route
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        $("#divErros").html('<span class="text-success">' + response.message +
                            '</span>');
                        setTimeout(function() {
                            window.location.reload(true);
                        }, 2000);
                    },
                    error: function(xhr) {
                        $('#updateDetails').prop('disabled', false).text('Update');
                        $("#divErros").html('Failed to update. Please check the form data.');
                        if (xhr.status === 422) {
                            $("#divErros").html('');
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(field, messages) {
                                $('.error-' + field).text(messages[0]);
                            });

                        } else {
                            $("#divErros").html('<span class="text-danger">' + xhr.responseJSON
                                .message + '</span>');
                        }
                    }
                });
            });
        });
    </script>
@endpush
