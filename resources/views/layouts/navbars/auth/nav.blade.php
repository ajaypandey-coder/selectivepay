<nav class="navbar header-navbar pcoded-header">
    <div class="navbar-wrapper">
        <div class="navbar-logo">
            <a class="mobile-menu waves-effect waves-light " id="mobile-collapse" href="#!">
                <i class="ti-menu m-l-20"></i>
            </a>
            <a href="{{ route('dashboard') }}">
                <img class="img-fluid" src="{{ asset('assets/images/selective-pay.png') }}" alt="Logo" style="width:120px;" />
            </a>
            <a class="mobile-options waves-effect waves-light ">
                <i class="ti-more"></i>
            </a>
        </div>
        <div class="navbar-container container-fluid">
            <ul class="nav-left">
                <li>
                    <div class="sidebar_toggle"><a href="javascript:void(0)"><i class="ti-menu"></i></a></div>
                </li>
            </ul>
            <ul class="nav-right">
                <li class="user-profile header-notification">
                    <a href="#!" class="waves-effect waves-light">
                        <img src="{{ asset('assets/images/avatar-blank.jpg') }}" class="img-radius"
                            alt="User-Profile-Image">
                        <span>
                            {{ auth()->user()?->name }}
                        </span>
                        <i class="ti-angle-down"></i>
                    </a>
                    <ul class="show-notification profile-notification">
                        
                        <li class="waves-effect waves-light">
                     
                            <a href="">
                                <i class="ti-user"></i>{{__('Profile')}}
                            </a>
                   
                        <li class="waves-effect waves-light">
                            <a href="{{ route('logout') }}" class="clearfix">
                                <i class="ti-lock"></i>{{__('Logout')}}
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
