<!-- BEGIN: Main Menu-->
<div class="main-menu menu-fixed menu-accordion menu-shadow expanded menu-light" data-scroll-to-active="true">
    {{-- <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
            <li class="nav-item mr-auto"><a class="navbar-brand" href="">
                    <!-- <div class="brand-logo"></div> -->
                    <img src="{{ asset('inventory/assets/img/logo/logo.jpeg') }}" style="width: 35px;">
    <h2 class="brand-text mb-0">Kailash Shaw</h2>
    </a></li>

    </ul>
</div> --}}

<div class="shadow-bottom"></div>

<div class="main-menu-content">
    <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
        <li class=" nav-item @if(isset($chMenu) && $chMenu == 'adminDash') active @endif">
            <a href="{{ route('admin.dashboard') }}"><i class="feather icon-home"></i><span class="menu-title"
                    data-i18n="Dashboard">Dashboard</span>
            </a>
        </li>
        {{-- <li class=" navigation-header"><span>Admin Management</span></li>
            <li class=" nav-item">
                <a href="#"><i class="feather icon-users"></i><span class="menu-title"
                        data-i18n="Admins">Admins</span></a>
                <ul class="menu-content">
                    <li class=" @if(isset($chMenu) && $chMenu == 'adminList') active @endif">
                        <a href="{{ route('admin.list') }}"><i class="feather icon-circle"></i>
        <span class="menu-item" data-i18n="All Admins">All Admin</span>
        </a>
        </li>
        <li class=" @if(isset($chMenu) && $chMenu == 'adminAdd') active @endif">
            <a href="{{ route('admin.add') }}"><i class="feather icon-circle"></i>
                <span class="menu-item" data-i18n="Add new admin">Add Admin</span>
            </a>
        </li>
    </ul>
    </li> --}}
    <li class=" navigation-header"><span>Client Management</span></li>
    <li class=" nav-item">
        <a href="#"><i class="feather icon-users"></i><span class="menu-title" data-i18n="Admins">Clients</span></a>
        <ul class="menu-content">
            <li class=" @if(isset($chMenu) && $chMenu == 'clientList') active @endif">
                <a href="{{ route('client.list') }}"><i class="feather icon-circle"></i>
                    <span class="menu-item" data-i18n="All Admins">All Client</span>
                </a>
            </li>
            <li class=" @if(isset($chMenu) && $chMenu == 'clientAdd') active @endif">
                <a href="{{ route('client.add') }}"><i class="feather icon-circle"></i>
                    <span class="menu-item" data-i18n="Add new admin">Add Client</span>
                </a>
            </li>
        </ul>
    </li>


    {{-- <li class=" navigation-header"><span>CMS Management</span></li>

        <li class=" nav-item">
            <a href="#"><i class="feather icon-layout"></i><span class="menu-title" data-i18n="CMS Pages">CMS
                    Pages</span></a>
            <ul class="menu-content">
                <li class=" @if(isset($chMenu) && $chMenu == 'cmsPageList') active @endif">
                    <a href="{{ route('cms.list') }}"><i class="feather icon-circle"></i>
    <span class="menu-item" data-i18n="All pages">All Pages</span>
    </a>
    </li>
    <li class=" @if(isset($chMenu) && $chMenu == 'cmsPageAdd') active @endif">
        <a href="{{ route('cms.add') }}"><i class="feather icon-circle"></i>
            <span class="menu-item" data-i18n="Add new page">Add Page</span>
        </a>
    </li>
    </ul>
    </li>
    <li class=" nav-item">
        <a href="#"><i class="feather icon-image"></i><span class="menu-title" data-i18n="Admins">Banners</span></a>
        <ul class="menu-content">
            <li class=" @if(isset($chMenu) && $chMenu == 'bannerList') active @endif">
                <a href="{{ route('banner.list') }}"><i class="feather icon-circle"></i>
                    <span class="menu-item" data-i18n="All banners">All Banners</span>
                </a>
            </li>
            <li class=" @if(isset($chMenu) && $chMenu == 'bannerAdd') active @endif">
                <a href="{{ route('banner.add') }}"><i class="feather icon-circle"></i>
                    <span class="menu-item" data-i18n="Add new banner">Add Banner</span>
                </a>
            </li>
        </ul>
    </li>


    <li class=" nav-item">
        <a href="#"><i class="feather icon-life-buoy"></i><span class="menu-title" data-i18n="Admins">Contact
                Us</span></a>
        <ul class="menu-content">
            <li class=" @if(isset($chMenu) && $chMenu == 'contactUsList') active @endif">
                <a href="{{ route('contactus.list') }}"><i class="feather icon-circle"></i>
                    <span class="menu-item" data-i18n="All banners">All</span>
                </a>
            </li>
        </ul>
    </li>

    <li class=" nav-item">
        <a href="#"><i class="feather icon-settings"></i><span class="menu-title" data-i18n="Admins">Settings</span></a>
        <ul class="menu-content">
            <li class=" @if(isset($chMenu) && $chMenu == 'general-setting') active @endif">
                <a href="{{ route('general.setting') }}"><i class="feather icon-circle"></i>
                    <span class="menu-item" data-i18n="General Setting">General Setting</span>
                </a>
            </li>
            <li class=" @if(isset($chMenu) && $chMenu == 'email-template') active @endif">
                <a href="{{ route('email.template') }}"><i class="feather icon-circle"></i>
                    <span class="menu-item" data-i18n="Convertion Rate">Email Template</span>
                </a>
            </li>
        </ul>
    </li> --}}

    </ul>
</div>
</div>
<!-- END: Main Menu-->