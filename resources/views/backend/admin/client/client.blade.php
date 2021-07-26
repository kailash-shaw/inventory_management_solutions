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
            <h2 class="content-header-title float-left mb-0">Client Management</h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.list') }}">Client List</a>
                    </li>
                    <li class="breadcrumb-item active">{{ isset($clientInfo)?'Create New':'Edit' }} Client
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
        <h4 class="card-title">{{ isset($clientInfo)?'Create':'Edit' }} Client </h4>
    </div>
    <div class="card-content">

        <form name="frmx" id="frmx"
            action="{{ (isset($clientInfo))?route('client.update',$clientInfo->id):route('client.add') }}" method="POST"
            enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label>First name: <em class="frm-vali">*</em></label>
                            <input type="text" name="first_name" id="first_name" class="form-control"
                                placeholder="First Name" required="required" minlength="3" maxlength="180"
                                value="{{ old('first_name', isset($clientInfo)?$clientInfo->first_name:'') }}">
                        </div>
                        @if ($errors->has('first_name'))
                        <span class="roy-vali-error">{{ $errors->get('first_name') }}</span>
                        @endif

                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label>Last name: <em class="frm-vali">*</em></label>
                            <input type="text" name="last_name" id="last_name" class="form-control"
                                placeholder="Last Name" required="required" minlength="2" maxlength="180"
                                value="{{ old('last_name', isset($clientInfo)?$clientInfo->last_name:'') }}">
                        </div>
                        @if ($errors->has('last_name'))
                        <span class="roy-vali-error">{{ $errors->get('last_name') }}</span>
                        @endif
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label>Email: <em class="frm-vali">*</em></label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="Email-id"
                                required="required" maxlength="180"
                                value="{{ old('email', isset($clientInfo)?$clientInfo->email:'') }}">
                            @if($errors->has('email'))
                            <span class="roy-vali-error"><small>{{$errors->first('email')}}</small></span>
                            @endif
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label>Contact No: </label>
                            <input type="text" name="contact_no" id="contact_no" class="form-control onlyNumber"
                                placeholder="Contact Number" maxlength="12"
                                value="{{ old('contact_no', isset($clientInfo)?$clientInfo->contact_no:'') }}">
                        </div>
                        @if ($errors->has('contact_no'))
                        <span class="roy-vali-error">{{ $errors->get('contact_no') }}</span>
                        @endif
                    </div>
                </div>


                <div class="row">
                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label>Password : <em class="frm-vali">*</em></label>
                            <input type="text" name="password" id="pwd" class="form-control"
                                placeholder="Enter Login Password" autocomplete="off"
                                {{ isset($clientInfo)?'':'required' }} minlength="8" maxlength="16">
                            <a href="javascript:void(0);" id="pwdToggle" class="pwd-eye"><i class="fa fa-eye-slash"
                                    aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="form-group" style="margin-top: 20px;">
                            <input type="button" id="autoPWD" class="btn btn-outline-primary btn-sm"
                                value="Set Auto Generated Password">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-6">
                        <input type="submit" class="btn btn-primary"
                            value="{{ isset($clientInfo)?'Create':'Edit' }} Client ">
                        <a href="{{ route('client.list') }}" class="btn btn-dark">Back</a>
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
    $( '#frmx' ).validate( {
        errorElement: 'span',
        errorClass: 'roy-vali-error',
        ignore: [],
        normalizer: function ( value ) {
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
        errorPlacement: function ( error, element ) {
            error.insertAfter( element );
        }
    } );

    function AutoGeneratePassword() {
        var length = 8,
            charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789",
            retVal = "";
        for ( var i = 0, n = charset.length; i < length; ++i ) {
            retVal += charset.charAt( Math.floor( Math.random() * n ) );
        }
        return retVal;
    }
    $( function () {
        $( '#pwdToggle' ).on( 'click', function () {
            if ( $( '#pwd' ).attr( 'type' ) == 'password' ) {
                $( '#pwd' ).attr( 'type', 'text' );
                $( this ).find( '.fa' ).addClass( 'fa-eye-slash' ).removeClass( 'fa-eye' );
            } else {
                $( '#pwd' ).attr( 'type', 'password' );
                $( this ).find( '.fa' ).addClass( 'fa-eye' ).removeClass( 'fa-eye-slash' );
            }
        } );
        $( '#autoPWD' ).on( 'click', function () {
            $( '#pwd' ).val( AutoGeneratePassword() );
        } );
    } );
</script>
@endpush