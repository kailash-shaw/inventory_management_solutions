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

  <title>{{config("constants.site_name")}} - Login</title>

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

                        <h4 class="mb-0">Admin Login</h4>

                      </div>

                    </div>

                    <p class="px-2"></p>

                    <div class="card-content">

                      <div class="card-body pt-1">

                        <form name="frmx" id="frmx" action="{{ route('admin.login.action') }}" method="POST">

                          {{ csrf_field() }}

                          @if (Session::has('msg'))
                          <span
                            class="text-{{ Session::has('text-color')?Session::get('text-color'):'danger' }}">{{ Session::get('msg') }}</span>
                          @endif

                          <fieldset class="form-label-group form-group position-relative has-icon-left">

                            <input type="email" name="email" class="form-control" id="userName" placeholder="Email-id"
                              required value="{{old('email')}}">

                            <div class="form-control-position">

                              <i class="feather icon-user"></i>

                            </div>

                            <label for="user-name">Email</label>

                          </fieldset>



                          <fieldset class="form-label-group position-relative has-icon-left">

                            <input type="password" name="password" class="form-control" id="userPassword"
                              placeholder="Password" required value="{{ old('password') }}">

                            <div class="form-control-position">

                              <i class="feather icon-lock"></i>

                            </div>

                            <label for="user-password">Password</label>

                          </fieldset>

                          <div class="form-group d-flex justify-content-between align-items-center">

                            <div class="text-left">

                              {{-- <fieldset class="checkbox">

                                <div class="vs-checkbox-con vs-checkbox-primary">

                                  <input type="checkbox" name="remember_me" value="1" @if(isset($_COOKIE) &&
                                    !empty($_COOKIE['config("constants.app_name")_admin_email']) &&
                                    !empty($_COOKIE['config("constants.app_name")_admin_password'])) checked="checked"
                                    @endif>

                                  <span class="vs-checkbox">

                                    <span class="vs-checkbox--check">

                                      <i class="vs-icon feather icon-check"></i>

                                    </span>

                                  </span>

                                  <span class="">Remember me</span>

                                </div>

                              </fieldset> --}}
                              <button type="submit" class="btn btn-primary btn-inline">Login</button>
                            </div>

                            <div class="text-right"><a href="{{ route('forgetPassword') }}" class="card-link">Forgot
                                Password?</a></div>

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

        email: {

          required: true,

          email: true

        },

        password: {

          required: true

        }

      },

      messages: {

        email: {

          required: 'Please enter email-id',

          email: 'Please enter valid email-id'

        },

        password: {

          required: 'Please enter password'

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
<?php 
/*

@extends('layouts/fullLayoutMaster')

@section('title', 'Login Page')

@section('page-style')
  {{-- Page Css files --}}
  <link rel="stylesheet" href="{{ asset(mix('css/base/plugins/forms/form-validation.css')) }}">
  <link rel="stylesheet" href="{{ asset(mix('css/base/pages/page-auth.css')) }}">
@endsection

@section('content')
<div class="auth-wrapper auth-v1 px-2">
  <div class="auth-inner py-2">
    <!-- Login v1 -->
    <div class="card mb-0">
      <div class="card-body">
        <a href="javascript:void(0);" class="brand-logo">
          <svg
            viewbox="0 0 139 95"
            version="1.1"
            xmlns="http://www.w3.org/2000/svg"
            xmlns:xlink="http://www.w3.org/1999/xlink"
            height="28"
          >
            <defs>
              <lineargradient id="linearGradient-1" x1="100%" y1="10.5120544%" x2="50%" y2="89.4879456%">
                <stop stop-color="#000000" offset="0%"></stop>
                <stop stop-color="#FFFFFF" offset="100%"></stop>
              </lineargradient>
              <lineargradient id="linearGradient-2" x1="64.0437835%" y1="46.3276743%" x2="37.373316%" y2="100%">
                <stop stop-color="#EEEEEE" stop-opacity="0" offset="0%"></stop>
                <stop stop-color="#FFFFFF" offset="100%"></stop>
              </lineargradient>
            </defs>
            <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
              <g id="Artboard" transform="translate(-400.000000, -178.000000)">
                <g id="Group" transform="translate(400.000000, 178.000000)">
                  <path
                    class="text-primary"
                    id="Path"
                    d="M-5.68434189e-14,2.84217094e-14 L39.1816085,2.84217094e-14 L69.3453773,32.2519224 L101.428699,2.84217094e-14 L138.784583,2.84217094e-14 L138.784199,29.8015838 C137.958931,37.3510206 135.784352,42.5567762 132.260463,45.4188507 C128.736573,48.2809251 112.33867,64.5239941 83.0667527,94.1480575 L56.2750821,94.1480575 L6.71554594,44.4188507 C2.46876683,39.9813776 0.345377275,35.1089553 0.345377275,29.8015838 C0.345377275,24.4942122 0.230251516,14.560351 -5.68434189e-14,2.84217094e-14 Z"
                    style="fill: currentColor"
                  ></path>
                  <path
                    id="Path1"
                    d="M69.3453773,32.2519224 L101.428699,1.42108547e-14 L138.784583,1.42108547e-14 L138.784199,29.8015838 C137.958931,37.3510206 135.784352,42.5567762 132.260463,45.4188507 C128.736573,48.2809251 112.33867,64.5239941 83.0667527,94.1480575 L56.2750821,94.1480575 L32.8435758,70.5039241 L69.3453773,32.2519224 Z"
                    fill="url(#linearGradient-1)"
                    opacity="0.2"
                  ></path>
                  <polygon
                    id="Path-2"
                    fill="#000000"
                    opacity="0.049999997"
                    points="69.3922914 32.4202615 32.8435758 70.5039241 54.0490008 16.1851325"
                  ></polygon>
                  <polygon
                    id="Path-21"
                    fill="#000000"
                    opacity="0.099999994"
                    points="69.3922914 32.4202615 32.8435758 70.5039241 58.3683556 20.7402338"
                  ></polygon>
                  <polygon
                    id="Path-3"
                    fill="url(#linearGradient-2)"
                    opacity="0.099999994"
                    points="101.428699 0 83.0667527 94.1480575 130.378721 47.0740288"
                  ></polygon>
                </g>
              </g>
            </g>
          </svg>
          <h2 class="brand-text text-primary ml-1">Vuexy</h2>
        </a>

        <h4 class="card-title mb-1">Welcome to Vuexy! 👋</h4>
        <p class="card-text mb-2">Please sign-in to your account and start the adventure</p>

        <form class="auth-login-form mt-2" action="/" method="GET">
          <div class="form-group">
            <label for="login-email" class="form-label">Email</label>
            <input
              type="text"
              class="form-control"
              id="login-email"
              name="login-email"
              placeholder="john@example.com"
              aria-describedby="login-email"
              tabindex="1"
              autofocus
            />
          </div>

          <div class="form-group">
            <div class="d-flex justify-content-between">
              <label for="login-password">Password</label>
              <a href="{{url('auth/forgot-password-v1')}}">
                <small>Forgot Password?</small>
              </a>
            </div>
            <div class="input-group input-group-merge form-password-toggle">
              <input
                type="password"
                class="form-control form-control-merge"
                id="login-password"
                name="login-password"
                tabindex="2"
                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                aria-describedby="login-password"
              />
              <div class="input-group-append">
                <span class="input-group-text cursor-pointer"><i data-feather="eye"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group">
            <div class="custom-control custom-checkbox">
              <input class="custom-control-input" type="checkbox" id="remember-me" tabindex="3" />
              <label class="custom-control-label" for="remember-me"> Remember Me </label>
            </div>
          </div>
          <button class="btn btn-primary btn-block" tabindex="4">Sign in</button>
        </form>

        <p class="text-center mt-2">
          <span>New on our platform?</span>
          <a href="{{url('auth/register-v1')}}">
            <span>Create an account</span>
          </a>
        </p>

        <div class="divider my-2">
          <div class="divider-text">or</div>
        </div>

        <div class="auth-footer-btn d-flex justify-content-center">
          <a href="javascript:void(0)" class="btn btn-facebook">
            <i data-feather="facebook"></i>
          </a>
          <a href="javascript:void(0)" class="btn btn-twitter white">
            <i data-feather="twitter"></i>
          </a>
          <a href="javascript:void(0)" class="btn btn-google">
            <i data-feather="mail"></i>
          </a>
          <a href="javascript:void(0)" class="btn btn-github">
            <i data-feather="github"></i>
          </a>
        </div>
      </div>
    </div>
    <!-- /Login v1 -->
  </div>
</div>
@endsection

@section('vendor-script')
<script src="{{asset(mix('vendors/js/forms/validation/jquery.validate.min.js'))}}"></script>
@endsection

@section('page-script')
<script src="{{asset(mix('js/scripts/pages/page-auth-login.js'))}}"></script>
@endsection

*/
?>