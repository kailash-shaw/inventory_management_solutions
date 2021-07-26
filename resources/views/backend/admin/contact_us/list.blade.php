
@extends('backend.admin.layouts.app')

@push('page_css')	
<link rel="stylesheet" type="text/css" href="{{ asset('backend_assets/app-assets/vendors/css/tables/datatable/datatables.min.css') }}">	
<link rel="stylesheet" type="text/css" href="{{ asset('assets/user-admin/app-assets/vendors/css/pickers/pickadate/pickadate.css') }}">	


@endpush
    
@section('content_header')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-left mb-0">Contact Us Management</h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">All Contact Us Pages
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
        <h4 class="card-title">All Contact Us @if(isset($allRecords)) ({{ $allRecords }}) @endif</h4>
    </div>
    <div class="card-content">
        <div class="card-body">
            <div class="card-text">
			<div class="row">
						<div class="col-sm-3">
                        
						<div class="form-group">
                            <label>From Date: </label>
                             <input type='text' readonly id='search_fromdate' class="datepicker form-control" placeholder='From date'>
                        </div>
						</div>
						<div class="col-sm-3">
						<div class="form-group">
                            <label>To Date: </label>
                             <input type='text' readonly id='search_todate' class="datepicker form-control" placeholder='To date'>
                        </div>
						</div>
						<div class="col-4">
						<div class="form-group pt-2">
						
                             <input type='button' id="btn_search" value="Search"  class="btn btn-primary">
							 <input type='button' id="btn_reset" value="Reset"  class="btn btn-dark">
                        </div>	 
						</div>	   
						</div>	 
                <div class="row">
				
				
				
				
				
                    <div class="col-12 col-sm-12">
						
						   
							 
						   
						   
						   
						   
                        <div class="table-responsive">
						
                            <table class="table table-bordered table-hover table-striped arCsDT " id="example"><!--dataex-html5-selectors-->
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>First Name</th>
										<th>Last Name</th>
                                        <th>Email</th>                                       
                                        <th>Created At</th>                                        
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   
                                </tbody>
                            </table> 
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12">
                        <div class="float-right">
						{{--@if(isset($cmsPages) && count($cmsPages)) {{ $cmsPages->appends(request()->query())->links() }} @endif--}}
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

<script src="{{ asset('backend_assets/app-assets/vendors/js/pickers/pickadate/picker.js') }}"></script>
<script src="{{ asset('backend_assets/app-assets/vendors/js/pickers/pickadate/picker.date.js') }}"></script>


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
	
	// Datapicker 
  /* $( ".datepicker" ).datepicker({
      "dateFormat": "yy-mm-dd"
   });*/
   
   $('.datepicker').pickadate();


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
            /*{
                extend: 'copyHtml5',
                exportOptions: {
                    columns: [ 0, ':visible' ]
                }
            },*/
            {
                extend: 'pdfHtml5',
                /*exportOptions: {
                    columns: ':visible'					
                }*/
				exportOptions: {     
					columns: [ 0, 1, 2, 3, 4 ]
                }
            },
			{
                extend: 'csvHtml5',
                exportOptions: {
                    columns: ':visible'
                }
            },
            /*{
                text: 'JSON',
                action: function ( e, dt, button, config ) {
                    var data = dt.buttons.exportData();

                    $.fn.dataTable.fileSave(
                        new Blob( [ JSON.stringify( data ) ] ),
                        'Export.json'
                    );
                }
            },*/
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




$(document).ready(function() {
    var buttonCommon = {
        exportOptions: {
            format: {
                body: function ( data, row, column, node ) {
                    // Strip $ from salary column to make it numeric
                    return column === 5 ?
                        data.replace( /[$,]/g, '' ) :
                        data;
                }
            }
        }
    };
 
    var table =  $('#example').DataTable( {
		'processing': true,
		'serverSide': true,
		'serverMethod': 'post',
		'stateSave': true,
		'lengthMenu': [[10, 25, 50, -1], [10, 25, 50, "All"]],
		'length': 10, // default record count per page
		
		
		
		
		
		
		
        
		'ajax': {
          'url':'{{ route('contactus.ajx.list') }}',
		  'data': function(data){
          // Read values
          var from_date = $('#search_fromdate').val();
          var to_date = $('#search_todate').val();

          // Append to data
          data.searchByFromdate = from_date;
          data.searchByTodate = to_date;
       }
		},
		'columnDefs': [{// define columns sorting options(by default all columns are sortable extept the first checkbox column)
                        "orderable": false,
                        "targets": [0,5]
                    }],
		'order': [
			[4, "desc"]
		], // set first column as a default sort by asc
        
        dom: 'Blfrtip',
        /*buttons: [
            $.extend( true, {}, buttonCommon, {
                extend: 'copyHtml5'
            } ),
            $.extend( true, {}, buttonCommon, {
                extend: 'excelHtml5'
            } ),
            $.extend( true, {}, buttonCommon, {
                extend: 'pdfHtml5'
            } )
        ]*/
		buttons: [
            /*{
                extend: 'copyHtml5',
                exportOptions: {
                    columns: [ 0, ':visible' ]
                }
            },*/
            {
                extend: 'pdfHtml5',
                /*exportOptions: {
                    columns: ':visible'					
                }*/
				exportOptions: {     
					columns: [ 0, 1, 2, 3, 4 ]
                }
            },
			{
                extend: 'csvHtml5',
                /*exportOptions: {
                    columns: ':visible'
                }*/
				exportOptions: {     
					columns: [ 0, 1, 2, 3, 4 ]
                }
            }
            /*{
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
            }*/
        ]
    } );


	// Search button
  $('#btn_search').click(function(){
     table.draw();
  });
  
  $('#btn_reset').click(function(){
	  
	  
	  $('#search_fromdate').val('');
	  $('#search_todate').val('');
     table.draw();
  });



} );


</script>




@endpush 
