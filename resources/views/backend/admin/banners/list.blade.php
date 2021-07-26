
@extends('backend.admin.layouts.app')


    
@section('content_header')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-left mb-0">Banner Management</h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">All Banners
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

    

@section('content')
<section id="listAdminSection" class="card">
    <div class="card-header">
        <h4 class="card-title">All Banners @if(isset($allRecords)) ({{ $allRecords }}) @endif</h4>
    </div>
    <div class="card-content">
        <div class="card-body">
            <div class="card-text">
                <div class="row">
                    <div class="col-12 col-sm-12">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped arCsDT">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Alt Tag</th>
                                        {{--<th>Status</th>--}}
                                        <th>Created At</th>
                                        <th>Modified At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(isset($banners) && !empty($banners) && count($banners))
                                        @php $sl = 1; @endphp
                                        @foreach($banners as $v)
                                            <tr>
                                                <td>{{ $sl }}</td>
                                                <td><img src="{{ asset('public/uploads/images/thumb/'. $v->image) }}" style="width: 90px;" class="img-thumbnail"></td>
                                                <td>{{ $v->name }}</td>
                                                <td>{{ $v->alt_title }}</td>
													{{--<td>
                                                    @if($v->status == 1)
                                                        <a href="{{ route('active.inactive') }}?operate={{ base64_encode('banners') }}&change=0&target={{ base64_encode($v->id) }}" class="arcs-ai btn btn-flat-success round waves-effect waves-light" onclick="return confirm('Are you sure, are you want to inactive this banner?');">
                                                            <span><i class="feather icon-check-circle"></i> Active</span>
                                                        </a>
                                                    @endif
                                                    @if($v->status == 0)
                                                        <a href="{{ route('active.inactive') }}?operate={{ base64_encode('banners') }}&change=1&target={{ base64_encode($v->id) }}" class="arcs-ai btn btn-flat-danger round waves-effect waves-light" onclick="return confirm('Are you sure, are you want to active this banner?');">
                                                            <span><i class="feather icon-slash"></i> Inactive</span>
                                                        </a>
                                                    @endif
													</td>--}}
                                                <td>{{ date('d F, Y', strtotime($v->created_at)) }}</td>
                                                <td>@if($v->updated_at != ''){{ date('d F, Y', strtotime($v->updated_at)) }}@endif</td>
                                                <td>
                                                    <a class="arcs-action" href="{{ route('banner.edit', array('id' => $v->id)) }}"><i class="feather icon-edit"></i></a>
														{{--<a class="arcs-action" href="{{ route('banner.delete', array('id' => $v->id)) }}" onclick="return confirm('Are you sure, are you delete this banner?');"><i class="feather icon-trash"></i></a>--}}
                                                </td>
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
                            @if(isset($banners) && count($banners)) {{ $banners->appends(request()->query())->links() }} @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>         
@endsection

    

