
@extends('backend.admin.layouts.app')

	
@push('page_css')	
<link rel="stylesheet" type="text/css" href="{{ asset('backend_assets/app-assets/vendors/css/tables/datatable/datatables.min.css') }}">	
@endpush	
    
@section('content_header')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-left mb-0">Email Template Management</h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <!-- <li class="breadcrumb-item"><a href="index.html">Home</a>
                    </li> -->
                    <li class="breadcrumb-item active">All Email Template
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
        <h4 class="card-title">All Email Template @if(isset($allRecords)) ({{ $allRecords }}) @endif</h4>
    </div>
    <div class="card-content">
        <div class="card-body">
            <div class="card-text">
                <div class="row">
                    <div class="col-12 col-sm-12">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped arCsDT zero-configuration">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Mail ID</th>
                                        <th>Mail Subject</th>
										<th>Created On</th>
                                        <th>Updated On</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(isset($listRecords) && !empty($listRecords) && count($listRecords))
                                        @php $sl = 1; @endphp
                                        @foreach($listRecords as $v)
                                            <tr>
                                                <td>{{ $sl }}</td>
												<td>{{ $v->mail_id }}</td>
                                                <td>{{ $v->subject }}</td>                                                
                                                <td>{{ date('d F, Y', strtotime($v->created_at)) }}</td>
												<td>{{ date('d F, Y', strtotime($v->created_at)) }}</td>
                                                <td>
                                                    <a class="arcs-action" href="{{ route('email.template.edit', array('id' => $v->id)) }}" data-toggle="tooltip" data-placement="top" title="" data-original-title="View"><i class="feather icon-edit"></i></a>													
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
						{{--@if(isset($listRecords) && count($listRecords)) {{ $listRecords->appends(request()->query())->links() }} @endif--}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>         
@endsection

@push('page_js')

<script src="{{ asset('backend_assets/app-assets/vendors/js/tables/datatable/pdfmake.min.js') }}"></script>
<script src="{{ asset('backend_assets/app-assets/vendors/js/tables/datatable/vfs_fonts.js') }}"></script>
<script src="{{ asset('backend_assets/app-assets/vendors/js/tables/datatable/datatables.min.js') }}"></script>
<script src="{{ asset('backend_assets/app-assets/vendors/js/tables/datatable/datatables.buttons.min.js') }}"></script>
<script src="{{ asset('backend_assets/app-assets/vendors/js/tables/datatable/buttons.html5.min.js') }}"></script>
<script src="{{ asset('backend_assets/app-assets/vendors/js/tables/datatable/buttons.print.min.js') }}"></script>
<script src="{{ asset('backend_assets/app-assets/vendors/js/tables/datatable/buttons.bootstrap.min.js') }}"></script>
<script src="{{ asset('backend_assets/app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js') }}"></script>


<script type="text/javascript">


/*=========================================================================================
    File Name: datatables-basic.js
    Description: Basic Datatable
    ----------------------------------------------------------------------------------------
    Item Name: Vuexy  - Vuejs, HTML & Laravel Admin Dashboard Template
    Author: PIXINVENT
    Author URL: http://www.themeforest.net/user/pixinvent
==========================================================================================*/

$(document).ready(function() {

    /****************************************
    *       js of zero configuration        *
    ****************************************/

    $('.zero-configuration').DataTable();   


    /**************************************************************
    * js of Tab for COLUMN SELECTORS WITH EXPORT AND PRINT OPTIONS *
    ***************************************************************/

    $('.dataex-html5-selectors').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'copyHtml5',
                exportOptions: {
                    columns: [ 0, ':visible' ]
                }
            },
            {
                extend: 'pdfHtml5',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                text: 'JSON',
                action: function ( e, dt, button, config ) {
                    var data = dt.buttons.exportData();

                    $.fn.dataTable.fileSave(
                        new Blob( [ JSON.stringify( data ) ] ),
                        'Export.json'
                    );
                }
            },
            {
                extend: 'print',
                exportOptions: {
                    columns: ':visible'
                }
            }
        ]
    });

    

    /*$('#example').DataTable( {
        "processing": true,
        "serverSide": true,
        "ajax": "../server_side/scripts/server_processing.php"
    } );*/


});


</script>




@endpush    

