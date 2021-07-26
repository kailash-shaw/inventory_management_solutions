@include('backend.admin.layouts.partials.header')

<!-- BEGIN: Body-->
<!-- menu-collapsed -->
<!-- navbar-sticky -->
<!-- fixed-footer -->

<body class="vertical-layout h-100 vertical-menu-modern menu-expanded navbar-floating footer-static" data-open="click"
    data-menu="vertical-menu-modern" data-col="2-columns">

    @include('backend.admin.layouts.partials.navbar')

    @include('backend.admin.layouts.partials.sidebar')

    <!-- BEGIN: Content-->
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <div class="content-header row">
                @yield('content_header')
            </div>
            <div class="content-body">
                @yield('content')
            </div>
        </div>
    </div>

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

    @include('backend.admin.layouts.partials.footer')

</body>
<!-- END: Body-->

</html>