
@extends('backend.admin.layouts.app')

@push('page_css')
<style type="text/css">
.pwd-eye {
	position: absolute;
    top: 32px;
    right: 22px;
}
</style>
@endpush
    
@section('content_header')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-left mb-0">Account Management</h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{ route('my.profile') }}">My Profile</a>
                    </li>
                    <li class="breadcrumb-item active">Change Password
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
        <h4 class="card-title">Change Password</h4>
    </div>
    <div class="card-content">
        <form name="frmx" id="frmx" action="{{ route('update.password') }}" method="POST" enctype="multipart/form-data">
        {{ csrf_field() }}
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label>Current Password : <em class="frm-vali">*</em></label>
                            <input type="password" name="current_password" id="curr_pwd" class="form-control" placeholder="Enter Current Password" autocomplete="off" required="required">
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label>Password : <em class="frm-vali">*</em></label>
                            <input type="text" name="password" id="pwd" class="form-control" placeholder="Enter Login Password" autocomplete="off" required="required" minlength="8" maxlength="16">
                            <a href="javascript:void(0);" id="pwdToggle" class="pwd-eye"><i class="fa fa-eye-slash" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="form-group" style="margin-top: 20px;">
                            <input type="button" id="autoPWD" class="btn btn-outline-primary btn-sm" value="Set Auto Generated Password">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label>Confirm Password : <em class="frm-vali">*</em></label>
                            <input type="text" name="confirm_password" id="cpwd" class="form-control" placeholder="Enter Confirm Password" autocomplete="off" required="required">
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-6">
                        <input type="submit" class="btn btn-primary" value="Change Password">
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
    password: {
        required: true
    },
    confirm_password: {
        required: true,
        equalTo: "#pwd"
    },
    current_password: {
        required: true
    }
  },
  messages: {
    password: {
        required: 'Please enter password'
    },
    confirm_password: {
        required: 'Please enter confirm password',
        equalTo: 'Confirm password not match'
    },
    current_password: {
        required: 'Please enter your current password'
    }
  },
  errorPlacement: function(error, element) {
    error.insertAfter(element);
  }
});
function AutoGeneratePassword() {
  var length = 8,
    charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789",
    retVal = "";
    for (var i = 0, n = charset.length; i < length; ++i) {
        retVal += charset.charAt(Math.floor(Math.random() * n));
    }
    return retVal;
}
$(function() {
    $('#pwdToggle').on('click', function() {
        if($('#pwd').attr('type') == 'password') {
        $('#pwd').attr('type', 'text');
        $('#cpwd').attr('type', 'text');
        $(this).find('.fa').addClass('fa-eye-slash').removeClass('fa-eye');
        } else {
        $('#pwd').attr('type', 'password');
        $('#cpwd').attr('type', 'password');
        $(this).find('.fa').addClass('fa-eye').removeClass('fa-eye-slash');
        }
    });
    $('#autoPWD').on('click', function() {
        var apwd = AutoGeneratePassword();
        $('#pwd').val(apwd);
        $('#cpwd').val(apwd);
    });
});
</script>
@endpush

    

