@extends('layouts.app')
@section('page_title', __('Work Order list'))

@section('breadcrumb')
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Work Orders</h5>
                        <p class="m-b-0">&nbsp;</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a>
                        </li>
                        <li class="breadcrumb-item"><a href="#!">Work Orders</a></li>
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
                <h5>Search Work Orders</h5>
                <div class="card-block">
                    <form class="filter-form" method="GET" autocomplete="off">
                        <div class="row">
                            <div class="form-group col-12 col-sm-6 col-md-4">
                                <label>Work Order ID</label>
                                <input type="text" class="form-control" name="work_order_id"
                                    placeholder="Work Order ID" maxlength="50" value="{{ $workOrderId }}">
                            </div>
                             @if($roleName != 'Customer')
                            <div class="form-group col-12 col-sm-6 col-md-4">
                                <label>Customer</label>
                                <select name="customer_name" class="form-control select2">
                                    <option value="">Select Customer</option>
                                    @foreach ($customerList as $customer)
                                        <option value="{{ $customer->customer_code }}"
                                            {{ $customerId == $customer->customer_code ? 'selected' : '' }}>
                                            {{ ucwords(strtolower($customer->customer_name)) }}
                                            ({{ $customer->customer_code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @endif
                            <div class="form-group col-12 col-sm-6 col-md-4">
                                <label>Status</label>
                                <select name="status" class="form-select">
                                    <option value="">Select Status</option>
                                    @foreach ($statusOptions as $key => $statusLabel)
                                        <option value="{{ $key }}" {{ $status == $key ? 'selected' : '' }}>
                                            {{ $statusLabel }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 text-right">
                                <button type="submit" class="btn waves-effect waves-light hor-grd btn-grd-primary">
                                    {{ __('Search') }}
                                </button>
                                <button type="button" class="btn btn-secondary reset-btn waves-effect waves-light"
                                    onclick="resetFilter('{{ route('admin.work.order') }}')">
                                    {{ __('Reset') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Work Order List</h5>
            </div>
            <div class="card-block table-border-style">
                <div class="table-responsive work-order-table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Work Order ID</th>
                                <th>Customer ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Tax</th>
                                <th>Total</th>
                                <th>Work Order Date</th>
                                <th style="width:115px;">Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($workOrders as $workOrder)
                                <tr>
                                    <td>{{ $workOrder->invoice_no }}</td>
                                    <td>{{ $workOrder->customer->customer_code ?? '' }}</td>
                                    <td>{{ $workOrder->customer->customer_name ?? '' }}</td>
                                    <td>{{ $workOrder->customer->customer_email ?? '' }}</td>
                                    <td>${{ number_format((float) $workOrder->sales_tax, 2) }}</td>
                                    <td>${{ number_format((float) $workOrder->invoice_total, 2) }}</td>
                                    <td>{{ $workOrder->invoice_date ? showDateWithFormat($workOrder->invoice_date, 'M d, Y') : '-' }}</td>
                                    <td>
                                        <label class="{{ getInvoiceStatusButtonClass($workOrder->status) }}">
                                            {{ getInvoiceStatus($workOrder->status) }}
                                        </label>
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown work-order-action-dropdown">
                                            <button class="btn btn-link p-0" type="button" data-toggle="dropdown"
                                                aria-expanded="false" style="font-size: 24px; text-decoration: none;">
                                                ⋮
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                @can('work.order.view')
                                                    <a class="dropdown-item"
                                                        href="{{ route('admin.work.order.view', ['id' => encryptId($workOrder->invoice_no)]) }}">
                                                        <i class="fa fa-eye mr-2"></i> View
                                                    </a>
                                                @endcan
                                                @if (in_array($workOrder->status, ['pending', 'overdue'], true))
                                                    <div class="dropdown-divider"></div>

                                                    <a class="dropdown-item copy-public-payment-link"
                                                        href="{{ route('payment.public.work-order', ['id' => encryptId($workOrder->id)]) }}">
                                                        <i class="fa fa-share-alt mr-2"></i> Public Payment Link
                                                    </a>
                                                @endif

                                                @if (in_array($workOrder->status, ['pending', 'failed'], true))
                                                    @can('work.order.singlePay')
                                                        <div class="dropdown-divider"></div>
                                                        <a class="dropdown-item"
                                                            href="{{ route('admin.work.order.pay', ['id' => encryptId($workOrder->invoice_no)]) }}">
                                                            <i class="ti-credit-card mr-2"></i> Auth
                                                        </a>
                                                    @endcan
                                                @elseif ($workOrder->status === 'authorized')
                                                    @can('work.order.payment')
                                                        <div class="dropdown-divider"></div>
                                                        <form method="POST"
                                                            action="{{ route('admin.work.order.capture', ['id' => encryptId($workOrder->invoice_no)]) }}">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item">
                                                                <i class="ti-credit-card mr-2"></i> Capture
                                                            </button>
                                                        </form>
                                                    @endcan
                                                @endif
                                                @can('work.order.download')
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item"
                                                        href="{{ route('admin.work.order.download', ['id' => encryptId($workOrder->invoice_no)]) }}">
                                                        <i class="fa fa-download mr-2"></i> Invoice Download
                                                    </a>
                                                @endcan
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td align="center" class="v-align-middle" colspan="9">
                                        <p>{{ __('Work Order data not found.') }}</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    @if ($workOrders->count() > 0)
                        <div class="pagination_wrapper m-t-10 float-right">
                            {{ $workOrders->onEachSide(config('constant.pagination_links_each_side'))->withQueryString()->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('push_js')
    <script>
        $(document).on('shown.bs.dropdown', '.work-order-action-dropdown', function() {
            const dropdown = $(this);
            const button = dropdown.find('[data-toggle="dropdown"]')[0];
            const menu = dropdown.find('.dropdown-menu');

            menu.data('work-order-dropdown-parent', dropdown);
            $('body').append(menu);

            const buttonRect = button.getBoundingClientRect();
            const menuWidth = menu.outerWidth();
            const left = Math.max(8, buttonRect.right - menuWidth);

            menu.css({
                display: 'block',
                position: 'fixed',
                top: `${buttonRect.bottom + 4}px`,
                left: `${left}px`,
                zIndex: 1060
            });
        });

        $(document).on('hide.bs.dropdown', '.work-order-action-dropdown', function() {
            const dropdown = $(this);
            const menu = $('body > .dropdown-menu').filter(function() {
                return $(this).data('work-order-dropdown-parent')?.[0] === dropdown[0];
            });

            menu.removeAttr('style').removeData('work-order-dropdown-parent');
            dropdown.append(menu);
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
                    copyPaymentLinkFallback(paymentUrl);
                });
        } else {
            copyPaymentLinkFallback(paymentUrl);
        }
    });

    function copyPaymentLinkFallback(text) {
        const textarea = document.createElement('textarea');

        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';

        document.body.appendChild(textarea);
        textarea.select();

        try {
            if (document.execCommand('copy')) {
                alert('Public payment link copied successfully!');
            } else {
                alert('Unable to copy payment link.');
            }
        } catch (error) {
            alert('Unable to copy payment link.');
        }

        textarea.remove();
    }
</script>
@endsection
