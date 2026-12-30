@php
    $title = 'Edit User';
@endphp
@extends('layouts.app')
@section('page_title', __($title))


@section('content')
    <div class="col-sm-12" >
        <!-- Hover table card start -->
        <div class="card">

            <div class="card-block abn-card-block">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="container text-center mt-5">
                            <h1 class="display-1">404</h1>
                            <h3>Page Not Found</h3>
                            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                                Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Hover table card end -->
        </div>
    @endsection
