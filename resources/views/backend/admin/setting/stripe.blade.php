
@extends('backend.admin.layouts.app')



@push('page_css')



@endpush

    

@section('content_header')

<div class="content-header-left col-md-9 col-12 mb-2">

    <div class="row breadcrumbs-top">

        <div class="col-12">

            <h2 class="content-header-title float-left mb-0">Stripe Setting</h2>

            <div class="breadcrumb-wrapper col-12">

                <ol class="breadcrumb">

                    <li class="breadcrumb-item">All Stripe Setting</a>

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

        <h4 class="card-title">Stripe Setting </h4>

    </div>

    <div class="card-content">


                                <!-- BEGIN FORM-->
                                <form action="" id="frmx" class="form-horizontal" method="POST" >
                                    {!! csrf_field() !!}

                                  
                                        
<div class="card-body">
                                        

                                     										
										
										<div class="row">
										<div class="col-12 col-sm-8">										
										<div class="form-group">
                                            <label>Key
                                                <em class="frm-vali">*</em>
                                            </label>
                                                <input type="text" name="stripe_key" class="form-control" value="@if (isset($setting->stripe_key)){{$setting->stripe_key}}@endif" /> 
                                        </div>										
										</div>
										</div>
										
										
                                        <div class="row">
										<div class="col-12 col-sm-8">										
										<div class="form-group">
                                            <label>Secret
                                                <em class="frm-vali">*</em>
                                            </label>
                                                <input type="text" name="stripe_secret" class="form-control" value="@if (isset($setting->stripe_secret)){{$setting->stripe_secret}}@endif" /> 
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

  
	 stripe_key: {
                    required: true
                },
                stripe_secret: {
                    required: true
                },
				
	
	
	
	
	

  },

  messages: {

	
	stripe_key: {
                    required: 'Key is required.'
                },
                stripe_secret: {
                    required: 'Secret is required.'
                },
				
   

  },

  errorPlacement: function(error, element) {

    error.insertAfter(element);

  }

});




</script>

@endpush