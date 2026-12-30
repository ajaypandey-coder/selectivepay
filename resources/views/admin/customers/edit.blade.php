@php

    $title = (request()->segment(2) == 'edit-profile') ? 'Profile' : 'Customer';
    $nameLabel = (request()->segment(2) == 'edit-profile') ? 'Name' : 'Customer Name';
    $roleName = (request()->segment(2) == 'edit-profile') ? $roleName : 'Customer';
@endphp
@extends('layouts.app')
@section('page_title', __($title))

@section('breadcrumb')
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Edit {{ __($title) }}</h5>
                        <p class="m-b-0">&nbsp;</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a>
                        </li>
                        @if($title == 'Customer')
                        <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">{{ __('Customers') }}</a></li>
                        @endif
                        <li class="breadcrumb-item"><a href="#!">Edit {{ __($title) }}</a></li>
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
                <h5>{{$title}} Information</h5>
            </div>
            <div class="card-block abn-card-block">
                <div class="row">
                    <div class="col-lg-12">
                        <form action="{{ route('customers.update', $customer) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="role" class="form-control" value="{{$roleName}}" />
                            <input type="hidden" name="profile_edit" class="form-control" value="{{request()->segment(2)}}" />
                            <div class="row">
                               @if(request()->segment(2) != 'edit-profile')
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Customer Code <span class="text-danger">*</span></label>
                                    <input type="number" name="customer_code" class="form-control" min="0" step="1" inputmode="numeric" value="{{ old('customer_code', $customer->customer_code) }}">
                                    @error('customer_code')
                                        <div class="input-error-box input-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                @endif
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{$nameLabel}} <span class="text-danger">*</span></label>
                                    <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', $customer->customer_name) }}" >
                                    @error('customer_name')
                                        <div class="input-error-box input-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="customer_email" class="form-control" value="{{ old('customer_email', $customer->customer_email) }}" >
                                    @error('customer_email')
                                        <div class="input-error-box input-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mobile </label>
                                    <input type="text" name="customer_mobile" class="form-control" pattern="\+?[0-9]{10,15}" maxlength="16" value="{{ old('customer_mobile', $customer->customer_mobile) }}">
                                    @error('customer_mobile')
                                        <div class="input-error-box input-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Company Name</label>
                                    <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $customer->company_name) }}">
                                    @error('company_name')
                                        <div class="input-error-box input-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Business Number</label>
                                    <input type="text" name="business_number" class="form-control" value="{{ old('business_number', $customer->business_number) }}">
                                    @error('business_number')
                                        <div class="input-error-box input-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Fax Number</label>
                                    <input type="text" name="fax_number" class="form-control" value="{{ old('fax_number', $customer->fax_number) }}">
                                    @error('fax_number')
                                        <div class="input-error-box input-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Address 1</label>
                                    <input type="text" name="address1" class="form-control" value="{{ old('address1', $customer->address1) }}">
                                    @error('address1')
                                        <div class="input-error-box input-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Address 2</label>
                                    <input type="text" name="address2" class="form-control" value="{{ old('address2', $customer->address2) }}">
                                    @error('address2')
                                        <div class="input-error-box input-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">City</label>
                                    <input type="text" name="city" class="form-control" value="{{ old('city', $customer->city) }}">
                                    @error('city')
                                        <div class="input-error-box input-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">State</label>
                                    <input type="text" name="state" class="form-control" value="{{ old('state', $customer->state) }}">
                                    @error('state')
                                        <div class="input-error-box input-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Zip</label>
                                    <input type="text" name="zip" class="form-control" value="{{ old('zip', $customer->zip) }}">
                                    @error('zip')
                                        <div class="input-error-box input-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                @if(request()->segment(2) != 'edit-profile')
                                 <div class="col-md-6 mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-control" >
                                        <option value=""> Select Status</option>
                                        <option value="active"
                                            {{ old('status', $customer->status) == 'active' ? 'selected' : '' }}>
                                            Active
                                        </option>
                                        <option value="inactive"
                                            {{ old('status', $customer->status) == 'inactive' ? 'selected' : '' }}>
                                            Inactive
                                        </option>
                                    </select>
                                    @error('status')
                                            <div class="input-error-box input-error">{{ $message }}</div>
                                        @enderror
                                </div>
                                @endif
                            </div>
                            <div class="d-flex justify-content-end">
                                 @if(request()->segment(2) != 'edit-profile')
                                <a href="{{ route('customers.index') }}" class="btn btn-secondary mr-2">Cancel</a>
                                @endif
                                <button type="submit" class="btn btn-primary waves-effect text-center">
                                    {{ (request()->segment(2) == 'edit-profile') ? 'Update Profile': 'Update Customer'}}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
