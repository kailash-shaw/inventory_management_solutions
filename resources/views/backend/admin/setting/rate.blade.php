
@extends('backend.admin.layouts.app')


@push('page_css')

@endpush


@section('content_header')

<div class="content-header-left col-md-9 col-12 mb-2">

    <div class="row breadcrumbs-top">

        <div class="col-12">

            <h2 class="content-header-title float-left mb-0">Rate Setting</h2>

            <div class="breadcrumb-wrapper col-12">

                <ol class="breadcrumb">

                    <li class="breadcrumb-item">All Rate Setting</a>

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

        <h4 class="card-title">Rate Setting </h4>

    </div>

    <div class="card-content">
        


    <!-- BEGIN FORM-->
    <form action="" id="frmx" class="form-horizontal" method="POST" >
        {!! csrf_field() !!}

                                  
                                        
    <div class="card-body">
        <div class="container-fluid fluid-1">
            <div class="row no-gutters">

                <div class="col-sm-12 col-md-10 col-lg-8 col-xl-6">
                    <div class="row">

                        <div class="col-12 col-sm-12 col-md-3 col-lg-3">
                            <div class="form-group">
                                <label class="rate-date"> Date: </label><br/>
                                <h4>{{ date('d F, Y', strtotime($rateDate)) }}<h4>
                            </div>
                        </div>
                    
                        <div class="col-6 col-sm-4 col-md-3 col-lg-3">

                            <div class="form-group">

                                <label> Dollar($): <em class="frm-vali">*</em></label>

                                
                                <input type="number" name="rate_amount" class="form-control onlyNumber" value="1" min="1" />
                                

                            </div>

                        </div>
                        
                        <div class="col-6 col-sm-4 col-md-3 col-lg-3">

                            <div class="form-group">

                                <label>Gems: <em class="frm-vali">*</em></label>

                                
                                <input type="number" name="rate_credit" class="form-control onlyNumber" value="1" min="1" />
                                

                            </div>

                        </div>
                        
                        <div class="col-12 col-sm-4 col-md-3 col-lg-3">
                            <div class="form-group">
                            <label></label>
                            <input type="submit" class="btn btn-primary update-btn" value="Update">
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>							


 <div class="card-text">
                <div class="row">
                    <div class="col-12 col-sm-12">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped arCsDT">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Date</th>										
                                        <th>Amount($)</th>     
										<th>Gems</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(isset($cmsPages) && !empty($cmsPages) && count($cmsPages))
                                        @php $sl = 1; @endphp
                                        @foreach($cmsPages as $v)
                                            <tr>
                                                <td>{{ $sl }}</td>
												<td>{{ date('d F, Y H:i:s', strtotime($v->created_at)) }}</td>  
                                                <td>{{ $v->rate_amount }}</td> 
												<td>{{ $v->rate_credit }}</td>
                                            </tr>
                                            @php $sl++; @endphp
                                        @endforeach
                                    @endif
                                </tbody>
                            </table> 
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12">
                        <div class="float-right">
                            @if(isset($cmsPages) && count($cmsPages)) {{ $cmsPages->appends(request()->query())->links() }} @endif
                        </div>
                    </div>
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

  
	
	
	
	

  },

  messages: {

	

   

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



    



