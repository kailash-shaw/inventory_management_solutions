
@extends('backend.admin.layouts.app')

    
@push('page_css')
<link rel="stylesheet" type="text/css" href="{{ asset('backend_assets/app-assets/vendors/css/charts/apexcharts.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/user-admin/app-assets/vendors/css/pickers/pickadate/pickadate.css') }}">	
@endpush
    
@section('content_header')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-left mb-0">Dashboard</h2>
            <div class="breadcrumb-wrapper col-12">
                <!-- <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">Home</a>
                    </li>
                    <li class="breadcrumb-item"><a href="#">Content</a>
                    </li>
                    <li class="breadcrumb-item active">Grid
                    </li>
                </ol> -->
            </div>
        </div>
    </div>
</div>
@endsection

    

@section('content')
<section id="statistics-card">
	<form name="frmx" id="frmx" action="{{ route('admin.dashboard') }}" method="POST" enctype="multipart/form-data">
	 {{ csrf_field() }}
	<div class="row">
	
	 {{--
		<div class="col-sm-3">
			<div class="form-group">
				<label>From Date: </label>
				 <input type='text' readonly id="search_fromdate" name="searchByFromdate" class="datepicker form-control" placeholder="From date" value="{{$from_date}}">
			</div>
		</div>
		<div class="col-sm-3">
			<div class="form-group">
				<label>To Date: </label>
				 <input type='text' readonly id="search_todate" name="searchByTodate" class="datepicker form-control" placeholder="To date" value="{{$to_date}}">
			</div>
		</div>
		<div class="col-4">
			<div class="form-group pt-2">			
				 
				 <input type="submit" class="btn btn-primary" value="Search">				 
				 <a href="{{ route('admin.dashboard') }}" class="btn btn-dark"> Reset</a>
			</div>	 
		</div>	 

		--}}  
	
	</div>	 
</form>

	<div class="row">	
						
    </div>
					
					
	<div class="row">	
		
		<!--<div class="col-lg-3 col-sm-6 col-12">
				<div class="card bg-transparent">
				   <div class="card-content">
						<div class="card-body text-center">
							<div class="offer-subhead">
								<p>Chart</p>
							</div>
							<h2 class="h2 mt-1">some text</h2>                                        
								<div class="row">
									<div class="col-12 d-flex justify-content-center">
										<div id="chart1"></div>
									</div>
								</div>
							<div class="text-center">
								<p></p>
							</div>                                                                             
						</div>
					</div> 
				</div>
		</div>
			
			<div class="col-lg-3 col-sm-6 col-12">
				<div class="card bg-transparent">
				   <div class="card-content">
						<div class="card-body text-center">
							<div class="offer-subhead">
								<p>Total User</p>
							</div>
							<h2 class="h2 mt-1">Total User</h2>                                        
							<div class="row">
								<div class="col-12 d-flex justify-content-center">
									<div id="chart_total_user_1"></div>
								</div>
							</div>
							<div class="text-center">
								<p></p>
							</div>                                                                             
						</div>
					</div> 
				</div>
			</div>
			
			
			<div class="col-lg-3 col-sm-6 col-12">
				<div class="card bg-transparent">
				   <div class="card-content">
						<div class="card-body text-center">
							<div class="offer-subhead">
								<p></p>
							</div>
							<h2 class="h2 mt-1">Total User</h2>                                        
							<div class="row">
								<div class="col-12 d-flex justify-content-center">
									<div id="chart_total_user"></div>
								</div>
							</div>
							<div class="text-center">
								<p></p>
							</div>                                                                             
						</div>
					</div> 
				</div>
			</div>
			
			
			<div class="col-lg-3 col-sm-6 col-12">
				<div class="card bg-transparent">
				   <div class="card-content">
						<div class="card-body text-center">
							<div class="offer-subhead">
								<p></p>
							</div>
							<h2 class="h2 mt-1">Total Offer</h2>                                        
							<div class="row">
								<div class="col-12 d-flex justify-content-center">
									<div id="chart_total_offer"></div>
								</div>
							</div>
							<div class="text-center">
								<p></p>
							</div>                                                                             
						</div>
					</div> 
				</div>
			</div>
			
			
			
			
			<div class="col-lg-3 col-sm-6 col-12">
				<div class="card bg-transparent">
				   <div class="card-content">
						<div class="card-body text-center">
							<div class="offer-subhead">
								<p></p>
							</div>
							<h2 class="h2 mt-1">Total Upgrade</h2>                                        
							<div class="row">
								<div class="col-12 d-flex justify-content-center">
									<div id="chart_total_upgrade"></div>
								</div>
							</div>
							<div class="text-center">
								<p></p>
							</div>                                                                             
						</div>
					</div> 
				</div>
			</div>
			
			
			<div class="col-lg-3 col-sm-6 col-12">
				<div class="card bg-transparent">
				   <div class="card-content">
						<div class="card-body text-center">
							<div class="offer-subhead">
								<p></p>
							</div>
							<h2 class="h2 mt-1">Total GEMS Purchase</h2>                                        
							<div class="row">
								<div class="col-12 d-flex justify-content-center">
									<div id="chart_total_purchase"></div>
								</div>
							</div>
							<div class="text-center">
								<p></p>
							</div>                                                                             
						</div>
					</div> 
				</div>
			</div>
			
			-->
			
		
		
		</div>		
		
</section>         
@endsection










@push('page_js')
	
<script src="{{ asset('backend_assets/app-assets/vendors/js/charts/apexcharts.min.js') }}"></script>
<script src="{{ asset('backend_assets/app-assets/vendors/js/extensions/tether.min.js') }}"></script>
<script src="{{ asset('backend_assets/app-assets/vendors/js/extensions/shepherd.min.js') }}"></script>

{{--<script src="{{ asset('backend_assets/app-assets/js/scripts/pages/dashboard-analytics.js') }}"></script>--}}

<script src="{{ asset('backend_assets/app-assets/vendors/js/pickers/pickadate/picker.js') }}"></script>
<script src="{{ asset('backend_assets/app-assets/vendors/js/pickers/pickadate/picker.date.js') }}"></script>

<script type="text/javascript">

$(document).ready(function() {
	
	      

$('.datepicker').pickadate();
	
	

	


 
});

</script>


@endpush
