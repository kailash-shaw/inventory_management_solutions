
@extends('backend.admin.layouts.app')



@push('page_css')



@endpush

    

@section('content_header')

<div class="content-header-left col-md-9 col-12 mb-2">

    <div class="row breadcrumbs-top">

        <div class="col-12">

            <h2 class="content-header-title float-left mb-0">Paypal Setting</h2>

            <div class="breadcrumb-wrapper col-12">

                <ol class="breadcrumb">

                    <li class="breadcrumb-item">All Paypal Setting</a>

                    </li>

                    
                </ol>

            </div>

        </div>

    </div>

</div>

@endsection



    



@section('content')

<section id="addAdminSection" class="card">

    <div class="card-header">

        <h4 class="card-title">Paypal Setting </h4>

    </div>

    <div class="card-content">


                                <!-- BEGIN FORM-->
                                <form action="" id="frmx" class="form-horizontal" method="POST" >
                                    {!! csrf_field() !!}

                                  
                                        
<div class="card-body">
                                        

                                     										
										
										<div class="row">
										<div class="col-12 col-sm-8">										
										<div class="form-group">
                                            <label>Business Name
                                                <em class="frm-vali">*</em>
                                            </label>
                                                <input type="text" name="business_name" class="form-control" value="@if (isset($setting->business_name)){{$setting->business_name}}@endif" /> 
                                        </div>										
										</div>
										</div>
										
										
                                        <div class="row">
										<div class="col-12 col-sm-8">
                                        <div class="form-group">
                                            <label >Sandbox Url
                                                <em class="frm-vali">*</em>
                                            </label>
                                            <textarea class="form-control" rows="3" name="sandbox_url" >@if (isset($setting->sandbox_url )){{$setting->sandbox_url}}@endif</textarea>
                                        </div>
										</div>
										</div>
										
										<div class="row">
										<div class="col-12 col-sm-8">
										<div class="form-group">
                                            <label >Sandbox Ipn Url
                                                <em class="frm-vali">*</em>
                                            </label>
                                            <textarea class="form-control" rows="3" name="sandbox_ipn_url" >@if (isset($setting->sandbox_ipn_url )){{$setting->sandbox_ipn_url}}@endif</textarea>
                                        </div>
										</div>
										</div>
										
										<div class="row">
										<div class="col-12 col-sm-8">
                                        <div class="form-group">
                                            <label >Sandbox User
                                                <em class="frm-vali">*</em>
                                            </label>
                                            <textarea class="form-control" rows="3" name="sandbox_user" >@if (isset($setting->sandbox_user )){{$setting->sandbox_user}}@endif</textarea>
                                        </div>
										</div>
										</div>
										
										<div class="row">
										<div class="col-12 col-sm-8">
                                        <div class="form-group">
                                            <label >Sandbox Password
                                                <em class="frm-vali">*</em>
                                            </label>
                                            <textarea class="form-control" rows="3" name="sandbox_password" >@if (isset($setting->sandbox_password )){{$setting->sandbox_password}}@endif</textarea>
                                        </div>
										</div>
										</div>
                                        
										<div class="row">
										<div class="col-12 col-sm-8">
                                        <div class="form-group">
                                            <label >Live Url
                                                <em class="frm-vali">*</em>
                                            </label>
                                            <textarea class="form-control" rows="3" name="live_url" >@if (isset($setting->live_url )){{$setting->live_url}}@endif</textarea>
                                        </div>
										</div>
										</div>
										
										<div class="row">
										<div class="col-12 col-sm-8">
										<div class="form-group">
                                            <label >Live Ipn Url
                                                <em class="frm-vali">*</em>
                                            </label>
                                            <textarea class="form-control" rows="3" name="live_ipn_url" >@if (isset($setting->live_ipn_url )){{$setting->live_ipn_url}}@endif</textarea>
                                        </div>
										</div>
										</div>
                                        
										<div class="row">
										<div class="col-12 col-sm-8">
                                        <div class="form-group">
                                            <label >Live User
                                                <em class="frm-vali">*</em>
                                            </label>
                                            <textarea class="form-control" rows="3" name="live_user" >@if (isset($setting->live_user )){{$setting->live_user}}@endif</textarea>
                                        </div>
										</div>
										</div>
										
										<div class="row">
										<div class="col-12 col-sm-8">
                                        <div class="form-group">
                                            <label >Live Password
                                                <em class="frm-vali">*</em>
                                            </label>
                                            <textarea class="form-control" rows="3" name="live_password" >@if (isset($setting->live_password )){{$setting->live_password}}@endif</textarea>
                                        </div>
										</div>
										</div>							
									
										<div class="row">
										<div class="col-12 col-sm-8">							
										<div class="custom-control custom-switch switch-lg custom-switch-success mr-2 mb-1">
                                                <p class="mb-0">Payment Type</p>
                                                <input type="checkbox" class="custom-control-input" id="payment_type" name="payment_type"  <?php if($setting->payment_type == 1){ ?> checked <?php } ?> >
                                                <label class="custom-control-label" for="payment_type">
                                                    <span class="switch-text-left">Live</span>
                                                    <span class="switch-text-right">Sandbox</span>
                                                </label>
                                            </div>								
										</div>
										</div>		
										
										
										

                                     <div class="row">

                    <div class="col-12 col-sm-6">

                        <input type="submit" class="btn btn-primary" value="Update">

                    </div>

                </div>

            </div>

        </form>

    </div>

</section>        
@endsection



@push('page_js')

<script type="text/javascript" src="{{ asset('public/assets/jquery_validator/jquery.validate.min.js') }}"></script>

<script type="text/javascript" src="{{ asset('public/assets/jquery_validator/additional-methods.min.js') }}"></script>



<script type="text/javascript">

$('#frmx').validate({

  errorElement: 'span',

  errorClass : 'roy-vali-error',

  ignore: [],

  normalizer: function( value ) {

    return $.trim( value );

  },

  rules: {

  
	 business_name: {
                    required: true
                },
                sandbox_url: {
                    required: true
                },
				sandbox_ipn_url: {
                    required: true
                },	
                live_url: {
                    required: true
                },
                live_ipn_url: {
                    required: true
                },
	
	
	
	
	

  },

  messages: {

	
	business_name: {
                    required: 'Business name is required.'
                },
                sandbox_url: {
                    required: 'Sandbox Url is required.'
                },
				 sandbox_ipn_url: {
                    required: 'Sandbox IPN Url is required.'
                },	
                live_url: {
                    required: 'Live Url is required.'
                },
                live_ipn_url: {
                    required: 'Live IPN Url is required.'
                },

   

  },

  errorPlacement: function(error, element) {

    error.insertAfter(element);

  }

});




</script>

@endpush