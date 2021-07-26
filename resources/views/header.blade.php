<header>




    <div id="navigation" class="navbar navbar-default  default" role="navigation">
        <div class="container info-top">
            {{-- <div class="container info-top"> --}}
            <div class="col-md-4 col-xs-12 col-sm-12">
                <div class="pull-left">
                    <p><i class="fa fa-envelope-o" aria-hidden="true"></i> ukganguly1958@gmail.com
                    </p>
                </div>


            </div>
            <div class="col-md-6 col-md-offset-2 col-xs-offset-0 col-sm-offset-0 col-sm-12 col-xs-12">

                <div class="pull-right sm-pull-right">
                    <p>
                        <i class="fa fa-phone-square" aria-hidden="true"></i>
                        <span> (+91) 8319773893 / 9425534884</span>
                    </p>
                </div>

            </div>
            {{-- </div> --}}
            <!-- Brand and toggle get grouped for better mobile display -->
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse"
                    data-target="#bs-example-navbar-collapse-1">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="/">
                    <img src="{{ url('inventory') }}/assets/img/logo/nav-logo.jpeg" alt="" class="logo-img">
                    <h5 class="logo-text logo-font visible-lg">
                        <p> INVENTORY MANAGEMENT </p>

                        <p class="text-success" wfd-id="217">AN UNIQUE MATHEMATICAL TECHNIQUE</p>
                    </h5>
                    <h5 class="logo-text logo-font visible-xm hidden-lg hidden-md hidden-sm">
                        INVENTORY
                        MANAGEMENT -

                        <span class="text-success" wfd-id="217">AN UNIQUE MATHEMATICAL TECHNIQUE</span>
                    </h5>
                </a>
            </div>

            <div class="navigation">
                <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                    <nav>
                        <ul class="nav navbar-nav navbar-right">
                            <li class="current"><a class="volume"><i class="fa fa-volume-up  fa-2x"></i></a></li>
                            <li class="current"><a href="{{ route('calculation') }}">Calculation</a></li>
                            @if (Auth::check())
                            <li class="current"><a href="formula-explaination">Formula Explaination</a></li>
                            <li class="current"><a href="{{ route('logout') }}">Logout</a></li>
                            @endif
                        </ul>
                    </nav>
                </div><!-- /.navbar-collapse -->
            </div>

        </div>
    </div>

</header>