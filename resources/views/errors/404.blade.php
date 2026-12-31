@php
$title = '404 | Page Not Found!';
@endphp
@extends('layouts.app')
@section('page_title', __($title))


@section('content')
<div class="col-sm-12">
    <div class="custom-404-wrapper">
        <div class="custom-404-card">

            <div class="error-illustration">
                <h1 class="error-404-number">
                    4<span>0</span>4
                </h1>
            </div>

            <h2 class="error-404-title">
                Oops! Page Not Found
            </h2>

            <p class="error-404-description">
                The page you're looking for might have been removed,
                had its name changed, or is temporarily unavailable.
            </p>

            <a href="{{ route('dashboard') }}" class="error-404-btn">
                <i class="fa fa-arrow-left"></i>
                Back to Dashboard
            </a>

            <div class="error-404-footer">
                Don't worry! Let's get you back on track.
            </div>

        </div>
    </div>
</div>

@endsection