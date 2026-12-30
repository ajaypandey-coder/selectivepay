@extends('layouts.app')
@section('page_title', __('View Work Order'))

@section('breadcrumb')
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Work Order Details</h5>
                        <p class="m-b-0">&nbsp;</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.work.order') }}">Work Orders</a>
                        </li>
                        <li class="breadcrumb-item"><a href="#!">View</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h5>Work Order Details</h5>
                {{-- @if ($workOrder->status === 'authorized')
                    @can('invoices.checkout')
                        <form method="POST" action="{{ route('admin.work.order.capture', ['id' => encryptId($workOrder->invoice_no)]) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-credit-card mr-2"></i> Capture Payment
                            </button>
                        </form>
                    @endcan
                @endif --}}
            </div>
            <div class="card-block table-border-style">
                <div class="card-body">
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered table-striped mb-0">
                            <tbody>
                                <tr>
                                    <th width="20%">Work Order Number</th>
                                    <td>{{ $workOrder->invoice_no }}</td>
                                    <th width="20%">Work Order Date</th>
                                    <td>
                                        {{ $workOrder->invoice_date ? showDateWithFormat($workOrder->invoice_date, 'M d, Y') : '-' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Customer ID</th>
                                    <td>{{ $workOrder->customer->customer_code ?? '-' }}</td>
                                    <th>Customer Name</th>
                                    <td>{{ $workOrder->customer->customer_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $workOrder->customer->customer_email ?? '-' }}</td>
                                    <th>Phone</th>
                                    <td>{{ $workOrder->customer->customer_mobile ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Payment Status</th>
                                    <td>
                                        <span class="{{ getInvoiceStatusButtonClass($workOrder->status) }}">
                                            {{ getInvoiceStatus($workOrder->status) }}
                                        </span>
                                    </td>
                                    <th>Transaction ID</th>
                                    <td>{{ $workOrder->transaction_id ?? '-' }}</td>
                                </tr>
                                @if ($workOrder->payment_note)
                                <tr>
                                    <th>Payment Note</th>
                                    <td colspan="3">{{ $workOrder->payment_note }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <th>Notes During Payment</th>
                                    <td colspan="3">{{ $workOrder->notes ?? '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-responsive mb-4">
                        <table class="table table-bordered  mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th colspan="4">Customer Billing Information</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th width="15%">Address 1</th>
                                    <td>{{ $workOrder->customer->address1 ?? '-' }}</td>
                                    <th>City</th>
                                    <td>{{ $workOrder->customer->city ?? '-' }}</td>
                                </tr>
                                 <tr>
                                    <th width="15%">Address 2</th>
                                    <td>{{ $workOrder->customer->address2 ?? '-' }}</td>
                                      <th>State</th>
                                    <td>{{ $workOrder->customer->state ?? '-' }}</td>
                                </tr>
                                <tr>
                                  
                                    <th>Zip Code</th>
                                    <td>{{ $workOrder->customer->zip ?? '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <h5 class="mb-3">Work Order Line Items</h5>
                    @php
                        $subtotal = $workOrder->items->sum('extension');
                        $salesTax = (float) ($workOrder->sales_tax ?? 0);
                        $totalCost = $subtotal + $salesTax;
                    @endphp
                    <div class="table-responsive">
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
                                @forelse ($workOrder->items as $index => $item)
                                    @php
                                      $i = $index + 1;
                                        $taxAmount = $subtotal > 0 ? number_format(($item->extension / $subtotal) * $salesTax, 2)  : '0.00';
                                        $itemTotal = ($item->extension ?? 0) + (float) $taxAmount;
                                        $id = $item->id;
                                    @endphp
                                    <tr>
                                        <td> <div class="num_value">{{ $item->line_number ?? $index + 1 }}
                                            @if(!in_array($workOrder->status, ['captured', 'authorized']))
                                            <span>
                                                <a href="javascript:void(0);"
                                                    id="editPriceModel{{ $i }}"
                                                    data-item_id="{{ $id }}"
                                                    data-extentions_price="{{ $item->extension ?? 0 }}"
                                                    data-tax="{{ $taxAmount }}"
                                                    class="open-edit-modal editPriceModel">
                                                    <img src="{{ asset('assets/images/edit_6772571.png') }}"
                                                        style="width:19px" title="Edit item price">
                                                </a>
                                            </span>
                                            @endif
                                            </div>
                                        </td>
                                        <td>{{ $item->product_code ?? '-' }}</td>
                                        <td>{{ $item->description ?? '-' }}</td>
                                        <td class="text-center">{{ $item->quantity ?? 0 }}</td>
                                        <td class="text-right">${{ number_format($item->price ?? 0, 2) }}</td>
                                        <td class="text-right">${{ $taxAmount }}</td>
                                        <td class="text-right">${{ number_format($itemTotal, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No work order items found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="5"></th>
                                    <th class="text-right">Subtotal</th>
                                    <th class="text-right">${{ number_format($subtotal, 2) }}</th>
                                </tr>
                                <tr>
                                    <th colspan="5"></th>
                                    <th class="text-right">Sales Tax</th>
                                    <th class="text-right">${{ number_format($salesTax, 2) }}</th>
                                </tr>
                                <tr>
                                    <th colspan="5"></th>
                                    <th class="text-right">Total</th>
                                    <th class="text-right">${{ number_format($totalCost, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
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
