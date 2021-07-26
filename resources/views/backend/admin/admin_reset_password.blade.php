<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">

<!-- BEGIN: Head-->



<head>

  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">

  <meta name="description" content="">

  <meta name="keywords" content="">

  <meta name="author" content="">

  <title>{{config("constants.site_name")}} - reset password</title>

  <link rel="apple-touch-icon" href="{{ asset('inventory/assets/img/logo/logo.jpeg') }}">

  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('inventory/assets/img/logo/logo.jpeg') }}">

  <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">



  <!-- BEGIN: Vendor CSS-->

  <link rel="stylesheet" type="text/css" href="{{ asset('backend_assets/app-assets/vendors/css/vendors.min.css') }}">

  <link rel="stylesheet" type="text/css"
    href="{{ asset('backend_assets/app-assets/vendors/css/extensions/toastr.css') }}">

  <!-- END: Vendor CSS-->



  <!-- BEGIN: Theme CSS-->

  <link rel="stylesheet" type="text/css" href="{{ asset('backend_assets/app-assets/css/bootstrap.css') }}">

  <link rel="stylesheet" type="text/css" href="{{ asset('backend_assets/app-assets/css/bootstrap-extended.css') }}">

  <link rel="stylesheet" type="text/css" href="{{ asset('backend_assets/app-assets/css/colors.css') }}">

  <link rel="stylesheet" type="text/css" href="{{ asset('backend_assets/app-assets/css/components.css') }}">



  <!-- BEGIN: Page CSS-->

  <link rel="stylesheet" type="text/css" href="{{ asset('backend_assets/app-assets/css/pages/authentication.css') }}">

  <link rel="stylesheet" type="text/css"
    href="{{ asset('backend_assets/app-assets/css/plugins/extensions/toastr.css') }}">

  <!-- END: Page CSS-->



  <!-- BEGIN: Custom CSS-->

  <link rel="stylesheet" type="text/css" href="{{ asset('backend_assets/assets/css/style.css') }}">

  <!-- END: Custom CSS-->

  <style type="text/css">
    .frm-vali,
    .roy-vali-error {

      color: red;

      font-weight: normal;

    }
  </style>



</head>

<!-- END: Head-->



<!-- BEGIN: Body-->



<body
  class="vertical-layout vertical-menu-modern 1-column  navbar-floating footer-static bg-full-screen-image  blank-page blank-page"
  data-open="click" data-menu="vertical-menu-modern" data-col="1-column">

  <!-- BEGIN: Content-->

  <div class="app-content content">

    <div class="content-overlay"></div>

    <div class="header-navbar-shadow"></div>

    <div class="content-wrapper">

      <div class="content-header row">

      </div>

      <div class="content-body">

        <section class="row flexbox-container">

          <div class="col-xl-12 col-11 d-flex justify-content-center">

            <div class="card rounded-0 mb-0">

              <div class="row m-0">

                <div class="col-lg-6 d-lg-block d-none text-center align-self-center py-0">

                  <img src="{{ asset('inventory/assets/img/logo/logo.jpeg') }}" alt="branding logo" class="img-fluid">

                </div>

                <div class="col-lg-6 col-12 p-0">

                  <div class="card rounded-0 mb-0 px-2">

                    <div class="card-header pb-1">

                      <div class="card-title">

                        <h4 class="mb-0">Admin Reset Password</h4>

                      </div>

                    </div>

                    <p class="px-2"></p>

                    <div class="card-content">

                      <div class="card-body pt-1">

                        <form name="frmx" id="frmx" action="{{ route('resetPasswordAction') }}" method="POST">

                          {{ csrf_field() }}
                          <input type="hidden" name="token"
                            value="{{ Session::has('token')?Session::get('token'):'' }}">

                          @if (Session::has('msg'))
                          <span class="text-danger">{{ Session::get('msg') }}</span>
                          @endif


                          <fieldset class="form-label-group position-relative has-icon-left">

                            <input type="password" name="password" class="form-control" id="userPassword"
                              placeholder="Password" required value="{{ old('password') }}">

                            @error('password')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror

                            <div class="form-control-position">

                              <i class="feather icon-lock"></i>

                            </div>

                            <label for="user-password">New Password</label>

                          </fieldset>



                          <fieldset class="form-label-group position-relative has-icon-left">

                            <input type="password" name="confirm_password" class="form-control" id="userConfirmPassword"
                              placeholder="Confirm password" required value="{{ old('confirm_password') }}">


                            @error('confirm_password')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <div class="form-control-position">

                              <i class="feather icon-lock"></i>

                            </div>

                            <label for="user-password">Confirm Password</label>

                          </fieldset>

                          <div class="form-group d-flex justify-content-between align-items-center">

                            <div class="text-left">


                              <button type="submit" class="btn btn-primary btn-inline">Update Password</button>
                            </div>

                            <div class="text-right">
                              {{-- <a href="{{ route('forgetPassword') }}" class="card-link">Forgot
                              Password?</a> --}}
                            </div>

                          </div>

                          <!-- <a href="auth-register.html" class="btn btn-outline-primary float-left btn-inline">Register</a> -->



                        </form>

                      </div>

                    </div>

                    <div class="login-footer">

                      <div class="divider">

                        <!-- <div class="divider-text">OR</div> -->

                      </div>

                      <div class="footer-btn d-inline">

                        <!-- <a href="#" class="btn btn-facebook"><span class="fa fa-facebook"></span></a>

                                                <a href="#" class="btn btn-twitter white"><span class="fa fa-twitter"></span></a>

                                                <a href="#" class="btn btn-google"><span class="fa fa-google"></span></a>

                                                <a href="#" class="btn btn-github"><span class="fa fa-github-alt"></span></a> -->

                      </div>

                    </div>

                  </div>

                </div>

              </div>

            </div>

          </div>

        </section>



      </div>

    </div>

  </div>

  <!-- END: Content-->





  <!-- BEGIN: Vendor JS-->

  <script src="{{ asset('backend_assets/app-assets/vendors/js/vendors.min.js') }}"></script>

  <script src="{{ asset('backend_assets/app-assets/vendors/js/extensions/toastr.min.js') }}"></script>

  <!-- BEGIN Vendor JS-->



  <!-- BEGIN: Page Vendor JS-->

  <!-- END: Page Vendor JS-->



  <!-- BEGIN: Theme JS-->

  <script src="{{ asset('backend_assets/app-assets/js/core/app-menu.js') }}"></script>

  <script src="{{ asset('backend_assets/app-assets/js/core/app.js') }}"></script>

  <script src="{{ asset('backend_assets/app-assets/js/scripts/components.js') }}"></script>

  <!-- END: Theme JS-->

  @php

  $toastrMessage = '';

  $toastrTitle = '';

  if(Session::has('msg') && Session::get('msg') != '') {

  $toastrMessage = Session::get('msg');

  }

  if(Session::has('msg_title') && Session::get('msg_title') != '') {

  $toastrTitle = Session::get('msg_title');

  }

  @endphp

  @if(Session::has('msg_class') && Session::get('msg_class') == 'alert alert-success')

  <script>
    $( document ).ready( function () {

      toastr.success( '{{ $toastrMessage }}', 'Success!', {
        "closeButton": true,
        "progressBar": true
      } );

      //toastr.info('I do not think that word means what you think it means.', 'Top Center!', { positionClass: 'toast-top-center', containerId: 'toast-top-center' });

    } );
  </script>

  @endif

  @if(Session::has('msg_class') && Session::get('msg_class') == 'alert alert-danger')

  <script>
    $( document ).ready( function () {

      toastr.error( '{{ $toastrMessage }}', '{{ $toastrTitle }}', {
        "closeButton": true,
        "progressBar": true
      } );

    } );
  </script>

  @endif

  <!-- BEGIN: Page JS-->

  <!-- END: Page JS-->

  <script type="text/javascript" src="{{ asset('assets/jquery_validator/jquery.validate.min.js') }}"></script>

  <script type="text/javascript" src="{{ asset('assets/jquery_validator/additional-methods.min.js') }}"></script>

  <script type="text/javascript">
    $( '#frmx' ).validate( {

      errorElement: 'span',

      errorClass: 'roy-vali-error',

      ignore: [],

      normalizer: function ( value ) {

        return $.trim( value );

      },

      rules: {


        password: {

          required: true,
          minlength: 8

        },
        confirm_password {
          required: true,
          minlength: 8,
          equalTo: "#userPassword"
        },

      },

      messages: {

        password: {

          required: 'Please enter password'

        },
        confirm_password: {

          required: 'Please enter confirm password',
          equalTo: 'The confirm password should be same as the password.'

        }

      },

      errorPlacement: function ( error, element ) {

        error.insertAfter( element );

      }

    } );
  </script>

</body>

<!-- END: Body-->



</html>