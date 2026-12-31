@extends('layouts.login')

@section('page_title', __('Login'))

@section('content')

<link rel="stylesheet" href="{{asset('assets/css/admin/login.css')}}">
<div class="sp-login-page">
    <!-- Main Login Card -->
    <div class="sp-login-card">

        <!-- Left Side -->
        <div class="sp-login-left">

            <div class="sp-left-content">
                  <!-- Logo -->
                <div class="sp-login-logo">
                    <img src="{{ asset('assets/images/selective-pay.png') }}"
                        alt="SelectivePay Logo">
                </div>

                <!-- Payment Security Illustration -->
                <div class="sp-security-art">

                    <div class="sp-shield">
                        <div class="sp-shield-inner">
                            <i class="fa fa-lock"></i>
                        </div>
                    </div>

                    <div class="sp-payment-card">
                        <i class="fa fa-credit-card"></i>
                        <span>•••• •••• •••• 2026</span>

                        <div class="sp-success-icon">
                            <i class="fa fa-check"></i>
                        </div>
                    </div>

                </div>

                <div class="sp-security-note">
                    <i class="fa fa-shield"></i>
                    Secure and protected payment access
                </div>

            </div>

        </div>

        <!-- Right Side -->
        <div class="sp-login-right">

            <form role="form"
                method="POST"
                action="/login"
                class="md-float-material form-material">

                @csrf

                <div class="sp-login-heading">

                    <div class="sp-user-icon">
                        <i class="fa fa-user"></i>
                    </div>

                    <h3>{{ __('Sign In') }}</h3>

                    <p>
                        {{ __('Enter your credentials to access your account.') }}
                    </p>

                </div>

                <!-- Email -->
                <div class="sp-form-group">

                    <label for="email">
                        {{ __('Email / User ID') }}
                    </label>

                    <div class="sp-input-wrapper">

                        <i class="fa fa-envelope"></i>

                        <input type="text"
                            class="form-control sp-form-control @error('email') form-control-danger @enderror"
                            name="email"
                            id="email"
                            placeholder="{{ __('Enter Your Email/User ID') }}"
                            value="{{ old('email') }}"
                            autocomplete="username">

                    </div>

                    @error('email')
                    <div class="sp-input-error">
                        {{ $message }}
                    </div>
                    @enderror

                </div>

                <!-- Password -->
                <div class="sp-form-group">

                    <label for="password">
                        {{ __('Password') }}
                    </label>

                    <div class="sp-input-wrapper">

                        <i class="fa fa-lock"></i>

                        <input type="password"
                            class="form-control sp-form-control @error('password') form-control-danger @enderror"
                            name="password"
                            id="password"
                            placeholder="{{ __('Atleast 8 characters') }}"
                            autocomplete="current-password">

                    </div>

                    @error('password')
                    <div class="sp-input-error">
                        {{ $message }}
                    </div>
                    @enderror

                </div>

                <!-- Remember Me -->
                <div class="sp-remember">

                    <input type="checkbox"
                        name="remember"
                        id="remember"
                        value="1">

                    <label for="remember">
                        {{ __('Remember me') }}
                    </label>

                </div>

                <!-- Login Button -->
                <button type="submit" class="btn sp-login-btn">
                    <i class="fa fa-sign-in"></i>
                    {{ __('Login') }}
                </button>

                <!-- Security Footer -->
                <div class="sp-login-footer">
                    <i class="fa fa-shield"></i>
                    Your security is our priority
                </div>

            </form>

        </div>

    </div>

</div>

@endsection