@php
    $title = 'View Customer';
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
                        <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">{{ __('Customers') }}</a></li>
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
        <!-- Hover table card start -->
        <div class="card">
            <div class="card-header">
                <h5>Detail</h5>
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
            <div class="card-block abn-card-block">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Customer Code</th>
                                    <td>{{ $customer->customer_code }}</td>
                                </tr>
                                <tr>
                                    <th>Customer Name</th>
                                    <td>{{ $customer->customer_name }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $customer->customer_email ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Company Name</th>
                                    <td>{{ $customer->company_name }}</td>
                                </tr>
                                <tr>
                                    <th>Mobile</th>
                                    <td>{{ $customer->customer_mobile ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Fax Number</th>
                                    <td>{{ $customer->fax_number ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Business Number</th>
                                    <td>{{ $customer->business_number }}</td>
                                </tr>
                                <tr>
                                    <th>Address 1</th>
                                    <td>{{ $customer->address1 }}</td>
                                </tr>
                                <tr>
                                    <th>Address 2</th>
                                    <td>{{ $customer->address2 ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>City</th>
                                    <td>{{ $customer->city }}</td>
                                </tr>
                                <tr>
                                    <th>State</th>
                                    <td>{{ $customer->state }}</td>
                                </tr>
                                <tr>
                                    <th>Zip</th>
                                    <td>{{ $customer->zip }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td><label class="{{geStatusButtonClass($customer->status)}}">{{ucfirst($customer->status)}}</label></td>
                                </tr>
                                <tr>
                                    <th>Role</th>
                                    <td>@forelse($customer->roles as $role)
                                            <label class="label label-md label-info">{{ $role->name }}</label>
                                        @empty
                                            <label class="label label-md label-danger">No Role</label>
                                        @endforelse</td>
                                </tr>
                            </table>
                            <a href="{{ route('customers.index') }}" class="btn btn-secondary reset-btn waves-effect waves-light">
                                Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Hover table card end -->
        </div>
    @endsection
