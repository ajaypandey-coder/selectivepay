@extends('layouts.app')

@section('page_title', __('Profile'))

@section('breadcrumb')
<div class="page-header">
  <div class="page-block">
     <div class="row align-items-center">
        <div class="col-md-8">
           <div class="page-header-title">
              <h5 class="m-b-10 f-24">{{__('Profile')}}</h5>
              <p class="m-b-0">&nbsp;</p>
           </div>
        </div>
        <div class="col-md-4">
           <ul class="breadcrumb-title">
              <li class="breadcrumb-item">
                 <a href="{{ route('dashboard') }}"> <i class="fa fa-home"></i> </a>
              </li>
              <li class="breadcrumb-item"><a href="#!">{{__('Profile')}}</a>
              </li>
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
            <h5>{{ __('Profile Information') }}</h5>
        </div>

        <div class="card-block abn-card-block">
            <form action="/admin/profile" method="POST" role="form text-left">
                @csrf
               
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name" class="form-control-label">{{ __('Name') }}</label>
                            <div>
                                <input class="form-control @error('name') error @enderror"
                                    value="{{ old('customer_name',auth()->user()->customer_name) }}" type="text"
                                    placeholder="{{ __('Name') }}" id="customer_name" name="customer_name">
                                @error('customer_name')
                                    <div class="input-error-box input-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                     <div class="col-md-6 mb-3">
                                    <label class="form-label">Mobile</label>
                                    <input type="text" name="customer_mobile" class="form-control" value="{{ old('customer_mobile', auth()->user()->customer_mobile) }}" maxlength="20">
                                    @error('customer_mobile')
                                        <div class="input-error-box input-error">{{ $message }}</div>
                                    @enderror
                                </div>
                   
                </div>
                <div class="row">
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="user-email" class="form-control-label">{{ __('Email') }}</label>
                            <div>
                                <input class="form-control @error('email') error @enderror"
                                    value="{{ auth()->user()->customer_email }}" type="email" placeholder="@example.com"
                                    id="customer_email" name="customer_email">
                                @error('email')
                                    <div class="input-error-box input-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="current_password" class="form-control-label">{{ __('Current Password') }}</label>
                            <div>
                                <input class="form-control @error('current_password') error @enderror" value=""
                                    type="password" id="current_password" name="current_password">
                                <small id="passwordlHelp"
                                    class="form-text text-muted">{{ __("Leave this field empty if you don't want to update password.") }}</small>
                                @error('current_password')
                                    <div class="input-error-box input-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="new_password" class="form-control-label">{{ __('New Password') }}</label>
                            <div>
                                <input class="form-control @error('new_password') error @enderror" value=""
                                    type="password" id="new_password" name="new_password">
                                @error('new_password')
                                    <div class="input-error-box input-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                     <div class="col-md-6">
                        <div class="form-group">
                            <label for="new-password-confirmation"
                                class="form-control-label">{{ __('Confirm New Password') }}</label>
                            <div>
                                <input class="form-control @error('new_password_confirmation') error @enderror"
                                    value="" type="password" id="new-password-confirmation"
                                    name="new_password_confirmation">
                                @error('new_password_confirmation')
                                    <div class="input-error-box input-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
              
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn-primary btn btn-md mt-4 mb-4">{{ __('Save Changes') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
