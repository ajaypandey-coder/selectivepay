@extends('layouts.login')

@section('page_title', __('Login'))

@section('content')

<body themebg-pattern="theme2">
  <!-- Pre-loader start -->
  <div class="theme-loader">
      <div class="loader-track">
          <div class="preloader-wrapper">
              <div class="spinner-layer spinner-blue">
                  <div class="circle-clipper left">
                      <div class="circle"></div>
                  </div>
                  <div class="gap-patch">
                      <div class="circle"></div>
                  </div>
                  <div class="circle-clipper right">
                      <div class="circle"></div>
                  </div>
              </div>
              <div class="spinner-layer spinner-red">
                  <div class="circle-clipper left">
                      <div class="circle"></div>
                  </div>
                  <div class="gap-patch">
                      <div class="circle"></div>
                  </div>
                  <div class="circle-clipper right">
                      <div class="circle"></div>
                  </div>
              </div>
            
              <div class="spinner-layer spinner-yellow">
                  <div class="circle-clipper left">
                      <div class="circle"></div>
                  </div>
                  <div class="gap-patch">
                      <div class="circle"></div>
                  </div>
                  <div class="circle-clipper right">
                      <div class="circle"></div>
                  </div>
              </div>
            
              <div class="spinner-layer spinner-green">
                  <div class="circle-clipper left">
                      <div class="circle"></div>
                  </div>
                  <div class="gap-patch">
                      <div class="circle"></div>
                  </div>
                  <div class="circle-clipper right">
                      <div class="circle"></div>
                  </div>
              </div>
          </div>
      </div>
  </div>
  <!-- Pre-loader end -->

    <section class="login-block login-container">
        <!-- Container-fluid starts -->
        <div class=" login-left">
            <div class="row">
                <div class="col-sm-12">
                    <!-- Authentication card start -->
                    
           
                          <form role="form" method="POST" action="/login" class="md-float-material form-material">
                            @csrf
                            <div class="text-center">
                                <img src="{{ asset('assets/images/auth/logo-login.png') }}" alt="logo.png" style="width:220px;" >
                            </div>
                            <div class="auth-box card">
                                <div class="card-block">
                                    <div class="row m-b-20">
                                        <div class="col-md-12">
                                            <h3 class="text-center">{{__('Sign In')}}</h3>
                                            <p class="text-center">{{__('Enter your credentials to access your account.')}}</p>
                                        </div>
                                    </div>
                                    <div class="form-group form-primary">
                                      <label for="email" class="m-b-5">{{ __('Email / User ID') }}</label>
                                        <input type="text" class="form-control @error('email') form-control-danger @enderror"
                                        name="email" id="email" placeholder="{{ __('Enter Your Email/User ID') }}">
                                    @error('email')
                                        <div class="input-error-box input-error">{{ $message }}</div>
                                    @enderror
                                        <span class="form-bar"></span>
                        
                                    </div>
                                    <div class="form-group form-primary">
                                      <label for="password" class="m-b-5">{{ __('Password') }}</label>
                                        <input type="password" class="form-control @error('password') form-control-danger @enderror"
                                        name="password" id="password" placeholder="{{ __('Atleast 8 characters') }}" autocomplete="false">
                                    @error('password')
                                        <div class="input-error-box input-error">{{ $message }}</div>
                                    @enderror
                                        <span class="form-bar"></span>
                                       
                                    </div>
                                    <div class="row m-t-25 text-left">
                                        <div class="col-12">
                                            <div class="checkbox-fade fade-in-primary d-">
                                                <label>
                                                    <input type="checkbox" value="">
                                                    <span class="cr"><i class="cr-icon icofont icofont-ui-check txt-primary"></i></span>
                                                    <span class="text-inverse">{{ __('Remember me') }}</span>
                                                </label>
                                            </div>
                                            <!--div class="forgot-phone text-right f-right">
                                                <a href="#" class="text-right f-w-600"> Forgot Password?</a>
                                            </div -->
                                        </div>
                                    </div>
                                    <div class="row m-t-30">
                                        <div class="col-md-12 text-center">
                                            <button type="submit" class="btn-primary btn btn-md m-t-4 m-b-4  waves-effect waves-light text-center ">{{ __('Login') }}</button>
                                        </div>
                                    </div>
                                    <hr/>
                                   
                                </div>
                            </div>
                        </form>
                        <!-- end of form -->
                </div>
                <!-- end of col-sm-12 -->
            </div>
            <!-- end of row -->
        </div>
        <!-- end of container-fluid -->
    </section>
@endsection

