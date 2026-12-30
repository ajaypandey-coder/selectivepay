<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Login | Steepleton Tire Company</title>
    <script type="text/javascript" src="{{ asset('assets/js/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{asset('assets\user\css\login.css')}}">
</head>

<body>

    <div class="portal-wrapper">

        <div class="portal-card">

            <!-- LOGIN CONTENT -->

            <div class="portal-content">

                <div class="brand-mini">
                    <svg width="30px" height="30px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle opacity="0.5" cx="12" cy="9" r="3" stroke="#e60000" stroke-width="1.5"></circle> <circle cx="12" cy="12" r="10" stroke="#e60000" stroke-width="1.5"></circle> <path opacity="0.5" d="M17.9691 20C17.81 17.1085 16.9247 15 11.9999 15C7.07521 15 6.18991 17.1085 6.03076 20" stroke="#e60000" stroke-width="1.5" stroke-linecap="round"></path> </g></svg>User Login
                </div>

                <h1 class="portal-title">Welcome Back</h1>

                <p class="portal-subtitle">
                    Sign in to access your account and continue where you left off.
                </p>
                <!-- TABS -->
                 <p class="text-danger" id="message"></p>

                <ul class="nav login-tabs" id="loginTabs">

                    <li class="nav-item">
                        <button class="nav-link active" type="button" data-bs-toggle="tab" data-bs-target="#emailTab">
                            Email
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" type="button" data-bs-toggle="tab" data-bs-target="#mobileTab">
                            Mobile
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" type="button" data-bs-toggle="tab" data-bs-target="#invoicePaymentTab">
                            Invoice Payment
                        </button>
                    </li>

                </ul>


                <div class="tab-content">

                    <!-- EMAIL -->

                    <div class="tab-pane fade show active" id="emailTab">

                        <label class="form-label-custom">
                            Email Address
                        </label>

                        <div class="input-wrapper">

                            <i class="bi bi-envelope input-icon"></i>

                            <input type="email" class="custom-input"name="email"  id="emailInput" placeholder="Enter your email" autocomplete="email">

                        </div>

                        <div class="input-help">
                            Enter the same email address you provided during registration.
                        </div>

                        <button type="button" class="verify-btn" id="emailVerifyBtn">

                            <span class="btn-text">
                                Verify Your Email
                                <i class="bi bi-arrow-right ms-2"></i>
                            </span>

                            <span class="btn-loader d-none">
                                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true">
                                </span>

                                Verifying...
                            </span>

                        </button>

                    </div>


                    <!-- MOBILE -->

                    <div class="tab-pane fade" id="mobileTab">

                        <label class="form-label-custom">
                            Mobile Number
                        </label>

                        <div class="input-wrapper">

                            <i class="bi bi-phone input-icon"></i>

                            <input type="tel" class="custom-input" name="mobile" id="mobileInput" placeholder="Enter your mobile number" autocomplete="tel">

                        </div>

                        <div class="input-help">
                            Enter the mobile number you provided during enrollment.
                        </div>

                        <button type="button" class="verify-btn" id="mobileVerifyBtn">
                            <span class="btn-text">
                                Verify Your Mobile
                                <i class="bi bi-arrow-right ms-2"></i>
                            </span>

                            <span class="btn-loader d-none">
                                <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                                Verifying...
                            </span>
                        </button>

                    </div>

                    <div class="tab-pane fade" id="invoicePaymentTab">

                        <div class="input-help">
                            Continue to make an invoice payment.
                        </div>

                        <a href="{{ route('invoice-payment') }}" class="verify-btn d-flex align-items-center justify-content-center text-center text-decoration-none">
                            Go to Invoice Payment
                            <i class="bi bi-arrow-right ms-2"></i>
                        </a>

                    </div>

                </div>

            </div>


            <!-- BRAND PANEL -->

            <div class="brand-panel">

                <div class="brand-panel-inner">

                    <!-- YOUR LOGO -->
                    <img src="{{asset('assets/img/logo-2.png')}}" alt="Steepleton Tire Company" class="brand-logo">



                </div>

            </div>

        </div>

    </div>


    <!-- OTP MODAL -->

    <div class="modal fade" id="otpModal" tabindex="-1" aria-labelledby="otpModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <!-- HEADER -->

                <div class="otp-modal-header">

                    <div class="d-flex align-items-center justify-content-between">

                        <h2 class="otp-title" id="otpModalLabel">
                            <svg width="30px" height="30px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M10.4901 2.23006L5.50015 4.10005C4.35015 4.53005 3.41016 5.89004 3.41016 7.12004V14.55C3.41016 15.73 4.19017 17.28 5.14017 17.99L9.44016 21.2001C10.8502 22.2601 13.1701 22.2601 14.5801 21.2001L18.8802 17.99C19.8302 17.28 20.6101 15.73 20.6101 14.55V7.12004C20.6101 5.89004 19.6701 4.53005 18.5201 4.10005L13.5302 2.23006C12.6802 1.92006 11.3201 1.92006 10.4901 2.23006Z"
                                        stroke="#e60000" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                    <path opacity="0.4"
                                        d="M11.9997 10.9199C11.9597 10.9199 11.9097 10.9199 11.8697 10.9199C10.9297 10.8899 10.1797 10.1099 10.1797 9.15991C10.1797 8.18991 10.9697 7.3999 11.9397 7.3999C12.9097 7.3999 13.6997 8.18991 13.6997 9.15991C13.6897 10.1199 12.9397 10.8899 11.9997 10.9199Z"
                                        stroke="#e60000" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                    <path opacity="0.4"
                                        d="M10.0091 13.7199C9.04906 14.3599 9.04906 15.4099 10.0091 16.0498C11.0991 16.7799 12.8891 16.7799 13.9791 16.0498C14.9391 15.4099 14.9391 14.3599 13.9791 13.7199C12.8991 12.9899 11.1091 12.9899 10.0091 13.7199Z"
                                        stroke="#e60000" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                </g>
                            </svg> Verification Code
                        </h2>

                        <button type="button" class="otp-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="bi bi-x-lg"></i>
                        </button>

                    </div>

                </div>


                <!-- BODY -->

                <div class="otp-body">

                    <div class="otp-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div class="otp-message">

                        <strong>
                            We've sent a 6-digit verification code
                        </strong>

                        <br> to your
                        <span id="verificationMethod">
                            email
                        </span>.

                        <br>

                        <span class="text-muted">
                            Please check your inbox, including your spam or junk folder.
                            {{-- <br/>Default OTP is <b>123456</b> --}}
                        </span>

                    </div>


                    <!-- OTP INPUTS -->
                     <p class="text-danger" id="messageVerify"></p>
                    <div class="otp-inputs" id="otpInputs">

                        <input type="text" maxlength="1" inputmode="numeric" class="otp-input" autocomplete="one-time-code">

                        <input type="text" maxlength="1" inputmode="numeric" class="otp-input">

                        <input type="text" maxlength="1" inputmode="numeric" class="otp-input">

                        <input type="text" maxlength="1" inputmode="numeric" class="otp-input">

                        <input type="text" maxlength="1" inputmode="numeric" class="otp-input">

                        <input type="text" maxlength="1" inputmode="numeric" class="otp-input">

                    </div>


                    <button type="button" class="otp-verify-btn" id="verifyOtpBtn">
                        <span class="btn-text">
                            Verify OTP

                        </span>

                        <span class="btn-loader d-none">
                            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true">
                            </span>
                            Verifying...
                        </span>

                        <span class="btn-success-state d-none">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            Verified
                        </span>
                    </button>


                   {{--  <div class="resend-wrapper">

                        <span class="resend-text">
                            Didn't receive the code?
                        </span>

                        <button type="button" class="resend-btn" id="resendOtp">
                            Resend Code
                        </button>

                    </div> --}}

                </div>

            </div>

        </div>

    </div>
    <script>
     var otpUrl = "{{route('user.send.otp') }}"
     var csrfToken = '{{ csrf_token() }}'
     var verifyOtpUrl = "{{route('user.verify.otp')}}"
     console.log("verifyOtpUrl:", verifyOtpUrl, "csrfToken:", csrfToken);
    </script>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{asset('assets\user\js\script.js?v1.1')}}"></script>
</body>

</html>
