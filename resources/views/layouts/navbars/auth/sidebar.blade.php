<nav class="pcoded-navbar">
    <div class="sidebar_toggle"><a href="#"><i class="icon-close icons"></i></a></div>
    <div class="pcoded-inner-navbar main-menu m-t-15">
        <ul class="pcoded-item pcoded-left-item">
            <li class="{{ Request::is('admin/dashboard') || Request::is('admin/product*') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-home"></i><b>D</b></span>
                    <span class="pcoded-mtext" data-i18n="nav.dash.main">{{ __('Dashboard') }}</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>
    
            <li class="pcoded-hasmenu {{ Request::is('admin/users') || Request::is('admin/users/*') ? 'pcoded-trigger active' : '' }}" dropdown-icon="style1" subitem-icon="style5">
                <a href="javascript:void(0)" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-layout-grid2-alt"></i></span>
                    <span class="pcoded-mtext" data-i18n="nav.basic-components.main">User Mannagement</span>
                    <span class="pcoded-mcaret"></span>
                </a>

                <ul class="pcoded-submenu">
                    <li class="{{ Request::is('admin/users') ? 'active' : '' }}">
                        <a href="{{route('users.index')}}" class="waves-effect waves-dark">
                            <span class=""><i class="ti-list"></i></span>
                            <span class="" data-i18n="nav.basic-components.alert">View Users List</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                    </li>
                       
                </ul>
            </li>
        </ul>
    </div>
</nav>
