@php
    $title = 'Edit Merchant  & Configure Valor Keys';
    $isConfigured = $merchant
        && !empty($merchant->valor_appid)
        && !empty($merchant->valor_appkey)
        && !empty($merchant->valor_epi);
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
                        <li class="breadcrumb-item">
                            <a href="{{ route('users.index') }}">Merchant  List</a>
                        </li>
                        <li class="breadcrumb-item"><a href="#!">Edit</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="col-sm-12">
        <form method="POST" action="{{ route('users.update', $user->id) }}" autocomplete="off">
            @csrf
            @method('PUT')

            <!-- User & Partner Details Card -->
            <div class="card">
                <div class="card-header">
                    <h5>User &amp; Partner Details</h5>
                    @if ($partner)
                        <span class="float-right">
                            <strong>Partner Key ID:</strong>
                            <code>{{ $partner->key_id }}</code>
                        </span>
                    @endif
                </div>
                <div class="card-block">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="account_name"
                                value="{{ old('account_name', $user->name) }}" required maxlength="120">
                        </div>

                        <div class="form-group col-md-6">
                            <label>Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="account_email"
                                value="{{ old('account_email', $user->email) }}" required maxlength="150">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Status <span class="text-danger">*</span></label>
                            @php $currentStatus = old('account_status', $user->status ?? ($partner?->is_active ? 1 : 0)); @endphp
                            <select class="form-control" name="account_status" required>
                                <option value="1" {{ (string) $currentStatus === '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ (string) $currentStatus === '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        <div class="form-group col-md-4">
                            <label>Phone</label>
                            <input type="text" class="form-control" name="partner_phone"
                                value="{{ old('partner_phone', $partner?->phone) }}" maxlength="25">
                        </div>

                        <div class="form-group col-md-4">
                            <label>New Password <small class="text-muted">(Leave blank to keep existing)</small></label>
                            <input type="password" class="form-control" name="account_password" minlength="8" maxlength="100">
                        </div>

                        <div class="form-group col-md-6">
                            <label>Webhook / Callback URL</label>
                            <input type="url" class="form-control" name="callback_url"
                                value="{{ old('callback_url', $partner?->webhook_url) }}"
                                placeholder="https://client-site.com/webhooks/selective-pay">
                        </div>

                        <div class="form-group col-md-6">
                            <label>Allowed IPs <small class="text-muted">(Comma separated, e.g. 127.0.0.1, ::1)</small></label>
                            <input type="text" class="form-control" name="whitelisted_ips"
                                value="{{ old('whitelisted_ips', $partner?->allowed_ips ? implode(', ', $partner->allowed_ips) : '') }}"
                                placeholder="127.0.0.1, ::1">
                        </div>
                    </div>
                </div>
            </div>

            <!-- ValorPay Gateway Keys Card -->
            <div class="card">
                <div class="card-header">
                    <h5>
                        ValorPay Gateway Keys (Encrypted)
                        @if ($isConfigured)
                            <span class="badge badge-success ml-2">Valor Configured</span>
                        @else
                            <span class="badge badge-warning ml-2">Pending Valor Keys</span>
                        @endif
                    </h5>
                    @if ($merchant)
                        <span class="float-right">
                            <strong>Merchant Reference:</strong>
                            <code>{{ $merchant->public_uuid }}</code>
                        </span>
                    @endif
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label>Store Name</label>
                            <input type="text" class="form-control" name="store_name"
                                value="{{ old('store_name', $merchant?->name) }}" maxlength="120">
                        </div>

                        <div class="form-group col-md-4">
                            <label>
                                Valor App ID
                                @if ($merchant?->valor_appid)
                                    <small class="text-success">(Saved — leave blank to keep)</small>
                                @endif
                            </label>
                            <input type="password" class="form-control" name="gateway_app_id"
                                placeholder="{{ $merchant?->valor_appid ? '********' . substr($merchant->valor_appid, -4) : 'Enter Valor APP ID' }}">
                        </div>

                        <div class="form-group col-md-4">
                            <label>
                                Valor App Key
                                @if ($merchant?->valor_appkey)
                                    <small class="text-success">(Saved — leave blank to keep)</small>
                                @endif
                            </label>
                            <input type="password" class="form-control" name="gateway_app_key"
                                placeholder="{{ $merchant?->valor_appkey ? '********' . substr($merchant->valor_appkey, -4) : 'Enter Valor APP KEY' }}">
                        </div>

                        <div class="form-group col-md-6">
                            <label>Valor EPI (10-digit Endpoint ID)</label>
                            <input type="text" class="form-control" name="gateway_epi"
                                value="{{ old('gateway_epi', $merchant?->valor_epi) }}"
                                placeholder="e.g. 1234567890" maxlength="32">
                        </div>

                        <div class="form-group col-md-6">
                            <label>Valor Channel ID <small class="text-muted">(Only for POS Terminal / Valor Connect)</small></label>
                            <input type="text" class="form-control" name="gateway_channel_id"
                                value="{{ old('gateway_channel_id', $merchant?->valor_channel_id) }}"
                                placeholder="Optional POS Channel ID" maxlength="64">
                        </div>
                    </div>

                    <div class="text-right mt-3">
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn waves-effect waves-light hor-grd btn-grd-primary">
                            Update User &amp; Keys
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection