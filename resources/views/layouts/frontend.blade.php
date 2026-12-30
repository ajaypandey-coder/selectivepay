<!DOCTYPE html>
<html>
<head>
	<title>@hasSection('page_title')@yield('page_title') @endif </title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" type="image/ico" href="{{asset('assets/images/favicon.png')}}">
  <link href="{{asset('assets/css/bootstrap.min.css')}}" rel="stylesheet" />
  <link href="{{asset('assets/frontend/css/style.css')}}" rel="stylesheet" />
  <link href="{{asset('assets/css/font-awesome.min.css')}}" rel="stylesheet" />

</head>
<body>
<!-- Content Area --->
@yield('content')
<!--   Core JS Files   -->
<script src="{{asset('assets/js/jquery/jquery.min.js')}}" ></script>
<script src="{{asset('assets/js/jquery-ui/jquery-ui.min.js')}}"></script>
<script src="{{asset('assets/js/popper.js/popper.min.js')}}"></script>
<script src="{{asset('assets/js/bootstrap/js/bootstrap.min.js')}}"></script>
</body>
</html>
