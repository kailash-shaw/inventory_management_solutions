
@extends('backend.admin.layouts.app')

@push('page_css')

@endpush
    
@section('content_header')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-left mb-0">Contact Us Management</h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('contactus.list') }}">Contact Us List</a>
                    </li>
                    <li class="breadcrumb-item active">
                        @if(isset($pageInfo)) View Page @else Create New Page @endif
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

    

@section('content')
<section class="card">
    <div class="card-header">
        <h4 class="card-title">@if(isset($pageInfo)) View Page @else Create New Page @endif</h4>
    </div>
    <div class="card-content">
       
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-sm-10">
                        <div class="form-group">
                            <label>First Name: </label>
                            @if(isset($pageInfo)){{ $pageInfo->first_name }}@endif
                        </div>
                    </div>
                </div>
				<div class="row">
                    <div class="col-12 col-sm-10">
                        <div class="form-group">
                            <label>Last Name: </label>
                            @if(isset($pageInfo)){{ $pageInfo->last_name }}@endif
                        </div>
                    </div>
                </div>
				<div class="row">
                    <div class="col-12 col-sm-10">
                        <div class="form-group">
                            <label>Email: </label>
                            @if(isset($pageInfo)){{ $pageInfo->email }}@endif
                        </div>
                    </div>
                </div>
				<div class="row">
                    <div class="col-12 col-sm-10">
                        <div class="form-group">
                            <label>Message: </label>
                            @if(isset($pageInfo)){{ $pageInfo->msg }}@endif
                        </div>
                    </div>
                </div>
				
				
              
                <div class="row">
                    <div class="col-12 col-sm-6">
                       
                        
                    </div>
                </div>
            </div>
        
    </div>
</section>         
@endsection

@push('page_js')

@endpush

    

