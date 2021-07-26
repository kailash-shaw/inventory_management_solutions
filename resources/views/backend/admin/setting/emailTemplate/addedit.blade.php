

@extends('backend.admin.layouts.app')



@push('page_css')



@endpush

    

@section('content_header')

<div class="content-header-left col-md-9 col-12 mb-2">

    <div class="row breadcrumbs-top">

        <div class="col-12">

            <h2 class="content-header-title float-left mb-0">Email Template Management</h2>

            <div class="breadcrumb-wrapper col-12">

                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('email.template') }}">Email Template List</a>

                    </li>

                    <li class="breadcrumb-item active">

                        @if(isset($pageInfo)) Edit Email Template @else Add New Email Template @endif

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

        <h4 class="card-title">@if(isset($pageInfo)) Edit Email Template @else Add New Email Template @endif</h4>

    </div>

    <div class="card-content">

        <form name="frmx" id="frmx" action="@if(isset($pageInfo)){{ route('email.template.update', array('id' => $pageInfo->id)) }}@endif" method="POST" enctype="multipart/form-data">

        {{ csrf_field() }}

            <div class="card-body">

                <div class="row">

                    <div class="col-12 col-sm-10">

                        <div class="form-group">

                            <label>Subject: <em class="frm-vali">*</em></label>

                            <input type="text" name="subject" id="subject" class="form-control" placeholder="Subject" required="required" 

                                value="@if(isset($pageInfo)){{ $pageInfo->subject }}@endif">

                        </div>                        

                        <div class="form-group">

                            <label>Content : </label>

                            <textarea name="content" id="content" class="form-control" style="height: 100px;" placeholder="Enter Image Caption">@if(isset($pageInfo)){{ html_entity_decode($pageInfo->content, ENT_QUOTES) }}@endif</textarea>

                        </div>

                       

                       

                    </div>

                    {{--<div class="col-12 col-sm-2">

                        
                        <div class="form-group">

                            <label>Status :</label>

                            <select name="status" class="form-control">

                                <option value="1" @if(isset($pageInfo) && $pageInfo->status == '1') selected="selected" @endif>Active</option>

                                <option value="0" @if(isset($pageInfo) && $pageInfo->status == '0') selected="selected" @endif>Inactive</option>

                            </select>

                        </div>

                    </div>--}}

                </div>

                

                <div class="row">

                    <div class="col-12 col-sm-6">
						<a href="{{ route('email.template') }}" class="btn btn-dark">Back</a>
                        <input type="submit" class="btn btn-primary" @if(isset($pageInfo)) value="Save Changes" @else value="Save Changes" @endif>

                    </div>

                </div>

            </div>

        </form>

    </div>

</section>         

@endsection



@push('page_js')

<script src="{{ asset('assets/ckeditor/ckeditor.js') }}"></script>

<script type="text/javascript" src="{{ asset('assets/jquery_validator/jquery.validate.min.js') }}"></script>

<script type="text/javascript" src="{{ asset('assets/jquery_validator/additional-methods.min.js') }}"></script>

<script type="text/javascript">

var editor_pg_cont = CKEDITOR.replace('content', {

  customConfig: "{{ asset('assets/ckeditor/mini_config.js') }}",

} );



$('#frmx').validate({

  errorElement: 'span',

  errorClass : 'roy-vali-error',

  ignore: [],

  rules: {

    subject: {

      required: true

    },

    

  },

  messages: {

    subject: {

      required: 'Please enter subject'

    },

    

  },

  errorPlacement: function(error, element) {

    if(element.attr('type') == 'file') {

      error.insertAfter(element.parent('div'));

    } else {

      error.insertAfter(element); 

    }

  }

});

$(function() {
    

 
});

</script>

@endpush



    



