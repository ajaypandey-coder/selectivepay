@php
    $title = 'Roles List';
@endphp

@use('App\Models\{Flight, Airport}')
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
        <!-- Hover table card start -->
        <div class="card">
            <div class="row">
                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl text-right">
                    @can('users.create')
                        <a href="{{ route('roles.create') }}" class="btn waves-effect waves-light btn-info m-t-10 m-r-20">
                            <i class="fas fa-plus"></i>
                            Create Role
                        </a>
                    @endcan
                </div>
            </div>
            <div class="card-header">
                <h5>Roles</h5>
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
                        <table class="table table-bordered table-striped">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Role</th>
                                    <th>Permissions</th>
                                    <th width="180">Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($roles as $role)
                                @php
                                     $bgcolor = "background-color:#fff;";
                                if($loop->even) {
                                    $bgcolor = "background-color:#f8fafb;";
                                }
                                @endphp

                        <tr style="{{$bgcolor}}">

                                        <td>
                                            {{ $roles->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            {{ $role->name }}
                                        </td>

                                        <td>
                                           
                                            <label class="badge badge-lg bg-info">{{ $role->permissions_count }}</label>
                                        </td>

                                        <td class="text-center">
                                            @canany(['roles.edit', 'roles.delete'])
                                            <div class="dropdown">
                                                <button class="btn btn-link p-0" type="button" data-toggle="dropdown"
                                                    aria-expanded="false" style="font-size: 24px; text-decoration: none;">
                                                    ⋮
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    @can('roles.edit')
                                                        <a class="dropdown-item" href="{{ route('roles.edit', $role) }}">
                                                            <i class="fa fa-pencil mr-2"></i> Edit
                                                        </a>
                                                    @endcan
                                                       
                                                        @can('roles.delete')
                                        
                                                            @if ($role->name !== 'Super Admin')
                                                            <div class="dropdown-divider"></div>
                                                                <form action="{{ route('roles.destroy', $role) }}"
                                                                    method="POST" style="display:inline-block">

                                                                    @csrf
                                                                    @method('DELETE')

                                                                    <a class="dropdown-item" href="javascript:void(0);"
                                                                        onclick="if (confirm('Are you sure you want to delete this role?')) {  this.closest('form').submit();}">
                                                                        <i class="fa fa-times text-danger mr-2"></i> Delete
                                                                    </a>
                                                                </form>
                                                            @endif
                                                        @endcan
                                                </div>
                                            </div>
                                            @endcanany
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">
                                            No roles found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        @if ($roles->count() > 0)
                            <div class="pagination_wrapper m-t-10">
                                {{ $roles->onEachSide(config('constant.pagination_links_each_side'))->withQueryString()->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <!-- Hover table card end -->
        </div>
    @endsection
