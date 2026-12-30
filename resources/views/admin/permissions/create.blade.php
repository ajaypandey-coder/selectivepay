@php
    $title = 'Create permission';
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
                        <li class="breadcrumb-item"><a href="{{ route('permissions.index') }}">{{ __('Permissions') }}</a>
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
        <!-- Hover table card start -->
        <div class="card">
            <div class="card-header">
                <h5>permission</h5>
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
                        <form method="POST" action="{{ route('permissions.store') }}">
                            @csrf
                         <div class="row">    
                            <div class="col-md-12 mb-3">
                                <label class="form-label">
                                    Permission Name
                                </label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                    placeholder="Example: invoices.view" >
                                <small class="text-muted">
                                    Recommended format: module.action
                                </small>
                                 @error('name')
                                            <div class="input-error-box input-error">{{ $message }}</div>
                                        @enderror
                            </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary waves-effect text-center">Create Permission
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Hover table card end -->
    </div>
@endsection
