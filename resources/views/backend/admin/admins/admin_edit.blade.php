
@extends('backend.admin.layouts.app')

@push('page_css')

@endpush
    
@section('content_header')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-left mb-0">Admin Management</h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.list') }}">Admin List</a>
                    </li>
                    <li class="breadcrumb-item active">Edit Admin
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

    

@section('content')
@if(isset($adminInfo))
<section id="addAdminSection" class="card">
    <div class="card-header">
        <h4 class="card-title">Edit Admin</h4>
    </div>
    <div class="card-content">
        <form name="frmx" id="frmx" action="{{ route('admin.update', array('id' => $adminInfo->id)) }}" method="POST" enctype="multipart/form-data">
        {{ csrf_field() }}
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label>First name: <em class="frm-vali">*</em></label>
                            <input type="text" name="first_name" id="first_name" class="form-control" placeholder="First Name" required="required" minlength="3" maxlength="180"
                                value="{{ $adminInfo->first_name }}">
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label>Last name: <em class="frm-vali">*</em></label>
                            <input type="text" name="last_name" id="last_name" class="form-control" placeholder="Last Name" required="required" minlength="2" maxlength="180"
                                value="{{ $adminInfo->last_name }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label>Email: <em class="frm-vali">*</em></label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="Email-id" required="required" maxlength="180"
                                value="{{ $adminInfo->email }}">
                            @if($errors->has('email'))
                                <span class="roy-vali-error"><small>{{$errors->first('email')}}</small></span>
                            @endif
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label>Contact No: </label>
                            <input type="text" name="contact_no" id="contact_no" class="form-control onlyNumber" placeholder="Contact Number" maxlength="12"
                                value="{{ $adminInfo->contact_no }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-6">
                        <input type="submit" class="btn btn-primary" value="Save Changes">
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endif         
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
    first_name: {
      required: true
    },
    last_name: {
      required: true
    },
    email: {
        required: true,
        email: true
    },
    password: {
        required: true
    }
  },
  messages: {
    first_name: {
      required: 'Please enter first name'
    },
    last_name: {
      required: 'Please enter last name'
    },
    email: {
        required: 'Please enter email-id',
        email: 'Please enter valid email-id'
    },
    password: {
        required: 'Please enter password'
    }
  },
  errorPlacement: function(error, element) {
    error.insertAfter(element);
  }
});
</script>
@endpush

    

