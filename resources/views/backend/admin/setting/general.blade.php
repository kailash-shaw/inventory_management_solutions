

@extends('backend.admin.layouts.app')



@push('page_css')



@endpush

    

@section('content_header')

<div class="content-header-left col-md-9 col-12 mb-2">

    <div class="row breadcrumbs-top">

        <div class="col-12">

            <h2 class="content-header-title float-left mb-0">General Setting</h2>

            <div class="breadcrumb-wrapper col-12">

                <ol class="breadcrumb">

                    <li class="breadcrumb-item">All General Setting</a>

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

        <h4 class="card-title">General Setting </h4>

    </div>

    <div class="card-content">


                                <!-- BEGIN FORM-->
                                <form action="" id="frmx" class="form-horizontal" method="POST" >
                                    {!! csrf_field() !!}

                                  
                                        
<div class="card-body">
                                        

                                     
                                        
										
										
																										
										@foreach ($setting as $v)
										
										
										
										<div class="row">

                    <div class="col-12 col-sm-8">

                        <div class="form-group">

                            <label><?php echo $v->title; ?>: <em class="frm-vali">*</em></label>

                            @if ($v->type == 1)
							<input type="text" name="<?php echo $v->setting_id; ?>" class="form-control @if($v->isNum == '1') numbers @endif" value="{{$v->content}}" @if($v->isNum == '1') style="width: 100px;" @endif />
							@else
							<textarea class="form-control" rows="3" name="<?php echo $v->setting_id; ?>">{{$v->content}}</textarea> 
							@endif

                        </div>

                    </div>

                   
                </div>
										
										
										
										
										
										
										
										
									
									
																	
										@endforeach											
											
										
										
										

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

<script type="text/javascript" src="{{ asset('assets/jquery_validator/jquery.validate.min.js') }}"></script>

<script type="text/javascript" src="{{ asset('assets/jquery_validator/additional-methods.min.js') }}"></script>

<script type="text/javascript">

$('#frmx').validate({

  errorElement: 'span',

  errorClass : 'roy-vali-error',

  ignore: [],

  normalizer: function( value ) {

    return $.trim( value );

  },

  rules: {

  
	
	@foreach ($setting as $v)
	{{$v->setting_id}}: {
		required: true,
		@if ( $v->setting_id == 'commission_percentage')
		min: 1
		@endif
	},
	@endforeach	
	
	
	
	

  },

  messages: {

	@foreach ($setting as $v)
	{{$v->setting_id}}: {
		required: '{{$v->title}} is required.'

	},
	@endforeach		


   

  },

  errorPlacement: function(error, element) {

    error.insertAfter(element);

  }

});


/*****Only neumeric field validation******/
   $("#phone_code").keydown(function(e) {
       // Allow: backspace, delete, tab, escape, enter and .
       if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 110, 190]) !== -1 ||
           // Allow: Ctrl+A, Command+A
           (e.keyCode === 65 && (e.ctrlKey === true || e.metaKey === true)) ||
           // Allow: home, end, left, right, down, up
           (e.keyCode >= 35 && e.keyCode <= 40)) {
           // let it happen, don't do anything
           return;
       }
       // Ensure that it is a number and stop the keypress
       if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
           e.preventDefault();
       }
   });

</script>

@endpush



    



