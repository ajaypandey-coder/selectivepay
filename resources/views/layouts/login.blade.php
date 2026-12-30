<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" type="image/png" href="{{asset('assets/images/selective-pay-fav.png')}}">
  <title>@hasSection('page_title')@yield('page_title')@endif</title>
  <link rel="shortcut icon" href="{{asset('assets/images/selective-pay-fav.png')}}" type="image/x-icon">
  <link rel="apple-touch-icon" sizes="180x180" href="{{asset('assets/images/selective-pay-fav.png')}}" />
  <!-- Google font-->     
  <link href="https://fonts.googleapis.com/css?family=Roboto:400,500" rel="stylesheet">
  <!-- Required Fremwork -->
  <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap/css/bootstrap.min.css')}}">
  <!-- waves.css -->
  <link rel="stylesheet" href="{{asset('assets/pages/waves/css/waves.min.css')}}" type="text/css" media="all')}}">
  <!-- themify-icons line icon -->
  <link rel="stylesheet" type="text/css" href="{{asset('assets/icon/themify-icons/themify-icons.css')}}">
  <!-- ico font -->
  <link rel="stylesheet" type="text/css" href="{{asset('assets/icon/icofont/css/icofont.css')}}">
  <!-- Font Awesome -->
  <link rel="stylesheet" type="text/css" href="{{asset('assets/icon/font-awesome/css/font-awesome.min.css')}}">
  <!-- Style.css -->
  <link rel="stylesheet" type="text/css" href="{{asset('assets/css/style.css')}}">
</head>

<body>
 <!-- Content Area --->
 @yield('content')
<!-- Required Jquery -->

    <!--   Core JS Files   -->
    <script type="text/javascript" src="{{ asset('assets/js/jquery/jquery.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/jquery-ui/jquery-ui.min.js') }} "></script>
    <script type="text/javascript" src="{{ asset('assets/js/popper.js/popper.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/bootstrap/js/bootstrap.min.js') }} "></script>
    <!-- waves js -->
    <script src="{{ asset('assets/pages/waves/js/waves.min.js') }}"></script>
    <!-- jquery slimscroll js -->
    <script type="text/javascript" src="{{ asset('assets/js/jquery-slimscroll/jquery.slimscroll.js') }} "></script>
    <!-- modernizr js -->
    <script type="text/javascript" src="{{ asset('assets/js/SmoothScroll.js') }}"></script>


<!-- modernizr js -->
   
<script src="{{asset('assets/js/jquery.mCustomScrollbar.concat.min.js ')}}"></script>
<script type="text/javascript" src="{{asset('assets/js/common-pages.js')}}"></script>

  @stack('dashboard')

</body>
</html>
