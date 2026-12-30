@php
    $title = 'Edit User';
@endphp
@extends('layouts.app')
@section('page_title', __($title))


@section('content')
    <div class="col-sm-12">
        <!-- Hover table card start -->
        <div class="card">

            <div class="card-block">
                <div class="container text-center mt-5">
                    <h1 class="display-1">403</h1>
                    <h3>Access Denied</h3>
                    <p>
                        You do not have permission to access this page.
                    </p>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">
                        Go Back
                    </a>
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">
                        Dashboard
                    </a>
                </div>
            </div>
            <!-- Hover table card end -->
        </div>
    @endsection
