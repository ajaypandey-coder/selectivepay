@php
    $title = 'Customer List';
@endphp
@extends('layouts.app')
@section('page_title', __($title))

@section('breadcrumb')

    <!-- Page-header start -->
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
                            <a href="{{ route('dashboard') }}"> <i class="fa fa-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="#!">{{ __($title) }}</a>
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
         @if($roleName != 'Customer')
        <div class="card">
            <div class="card-header">
                <h5>Search Customers</h5>
                <div class="card-block">
                    <form class="filter-form" method="GET" autocomplete="off">
                        <div class="row">
                            <div class="form-group col-12 col-sm-6 col-md-6 col-lg-4 col-xl">
                                <label>Customer ID</label>
                                <input type="text" class="form-control" name="customer_code" id="customer_code"
                                    placeholder="{{ __('Customer ID') }}" maxlength="50" value="{{ $customerCode }}">
                            </div>
                                 <div class="form-group col-12 col-sm-6 col-md-6 col-lg-4 col-xl">
                                <label>Customer Name</label>
                                <input type="text" class="form-control" name="customer_name" id="customer_name"
                                    placeholder="{{ __('Customer Name') }}" maxlength="50" value="{{ $customerName }}">
                            </div>
                            <div class="form-group col-12 col-sm-6 col-md-6 col-lg-4 col-xl">
                                <label>Email</label>
                                <input type="text" class="form-control" name="email" id="email"
                                    placeholder="{{ __('Email') }}" maxlength="50" value="{{ $email }}">
                            </div>

                            <div class="form-group col-12 col-sm-6 col-md-6 col-lg-4 col-xl">
                                <label>Business Number</label>
                                <input type="text" class="form-control" name="business_number" id="business_number"
                                    placeholder="{{ __('Business Number') }}" maxlength="50" value="{{ $businessNumber }}">
                            </div>

                        </div>
                        <div class="row form-button">
                            <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl text-right">
                                <button type="submit" class="btn waves-effect waves-light hor-grd btn-grd-primary"
                                    value="{{ __('Search') }}">{{ __('Search') }}</button>
                                <button type="button" class="btn btn-secondary reset-btn waves-effect waves-light"
                                    value="{{ __('Reset') }}"
                                    onclick="resetFilter('{{ route('customers.index') }}')">{{ __('Reset') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
        <!-- Hover table card start -->
        <div class="card">
            <div class="card-header">
                <h5>Users</h5>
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
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Customer ID</th>
                                <th>Customer Name</th>
                                <th>Email</th>
                                <th>Customer Number</th> 
                                <th>Business Number</th>
                                <th>Created Date</th>
                                <th style="width:110px;">Status</th>
                                <th style="width:110px;">Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $customer)
                             @php
                                $bgcolor = "background-color:#fff;";
                                if($loop->even) {
                                    $bgcolor = "background-color:#f8fafb;";
                                }
                                @endphp
                                <tr style="{{$bgcolor}}">
                                    <td>{{ $customer->customer_code }}</td>
                                    <td>{{ $customer->customer_name }}</td>
                                    <td>{{ $customer->customer_email }}</td>
                                    <td>{{ $customer->customer_mobile }}</td>
                                    <td>{{ $customer->business_number }}</td>
                                    <td>{{ showDateWithFormat($customer->created_at, 'M d, Y') }}</td>
                                    <td>
                                       <label class="{{geStatusButtonClass($customer->status)}}">{{ucfirst($customer->status)}}</label>
                                    </td>
                                    <td>
                                        @forelse($customer->roles as $role)
                                            <label class="label label-md label-info">{{ $role->name }}</label>
                                        @empty
                                            <label class="label label-md label-danger">No Role</label>
                                        @endforelse
                                    </td>
                                     <td class="text-center">
                                        @can('customers.list')
                                            <div class="dropdown">
                                                <button class="btn btn-link p-0" type="button" data-toggle="dropdown"
                                                    aria-expanded="false" style="font-size: 24px; text-decoration: none;">
                                                    ⋮
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    @can('customers.view')
                                                        <a class="dropdown-item" href="{{ route('customers.view', $customer) }}">
                                                            <i class="fa fa-pencil mr-2"></i> View
                                                        </a>
                                                        <div class="dropdown-divider"></div>
                                                    @endcan
                                                    @can('customers.edit')
                                                        <a class="dropdown-item" href="{{ route('customers.edit', $customer) }}">
                                                            <i class="fa fa-edit mr-2"></i> Edit
                                                        </a>
                                                    @endcan

                                                </div>
                                            </div>
                                            @endcan
                                        </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                       Customer not found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @if ($customers->count() > 0)
                        <div class="pagination_wrapper m-t-10">
                            {{ $customers->onEachSide(config('constant.pagination_links_each_side'))->withQueryString()->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <!-- Hover table card end -->
    </div>
@endsection
