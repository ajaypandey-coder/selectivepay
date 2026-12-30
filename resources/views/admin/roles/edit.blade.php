@php
    $title = 'Edit Role';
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
                        <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">{{ __('Roles') }}</a></li>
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
                <h5>Role</h5>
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
                        <form method="POST" action="{{ route('roles.update', $role) }}">

                            @csrf
                            @method('PUT')

                            <div class="mb-3">

                                <label class="form-label">
                                    Role Name
                                </label>

                                <input type="text" name="name" class="form-control" readonly
                                    value="{{ old('name', $role->name) }}" required>

                            </div>


                            <div class="mb-3">

                                <label class="form-label">
                                    Permissions
                                </label>

                                <div class="row ml-1">

                                    @foreach ($permissions as $permission)
                                        <div class="col-md-4 mb-2">
                                            <div class="form-check">

                                                <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                                    class="form-check-input" id="permission_{{ $permission->id }}"
                                                    {{ in_array($permission->id, old('permissions',  $rolePermissionIds)) ? 'checked' : '' }}
                                                    @if ($role->name === 'Super Admin' && in_array($permission->id, $rolePermissionIds) ) onclick="return false;" @endif>

                                                <label class="form-check-label" for="permission_{{ $permission->id }}">
                                                    {{ $permission->name }}
                                                </label>

                                            </div>
                                        </div>
                                    @endforeach

                                </div>

                            </div>


                            <button type="submit" class="btn btn-primary">
                                Update Role
                            </button>

                            <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                                Cancel
                            </a>

                        </form>
                    </div>
                </div>
            </div>
            <!-- Hover table card end -->
        </div>
    @endsection
