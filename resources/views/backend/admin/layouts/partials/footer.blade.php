    <!-- BEGIN: Footer-->
    <footer class="footer footer-static footer-light">
        <p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">{{config("constants.site_name")}} &copy; {{date('Y')}}, All Rights Reserved</span>
            <button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
        </p>
    </footer>
    <!-- END: Footer-->


    <!-- BEGIN: Vendor JS-->
    <script src="{{ asset('backend_assets/app-assets/vendors/js/vendors.min.js') }}"></script>
    <script src="{{ asset('backend_assets/app-assets/vendors/js/extensions/toastr.min.js') }}"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
    @stack('page_js')
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Theme JS-->
    <script src="{{ asset('backend_assets/app-assets/js/core/app-menu.js') }}"></script>
    <script src="{{ asset('backend_assets/app-assets/js/core/app.js') }}"></script>
    <script src="{{ asset('backend_assets/app-assets/js/scripts/components.js') }}"></script>
    
    <!-- END: Theme JS-->

    <!-- BEGIN: Page JS-->
    <script>
	$.ajaxSetup({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				}
			});
    $(function() {
        $("body").on('keypress', '.onlyNumber', function(evt) {
            var charCode = (evt.which) ? evt.which : event.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;
            return true;
        });
        $('.decimal').keyup(function(){
            var val = $(this).val();
            if(isNaN(val)){
                val = val.replace(/[^0-9\.]/g,'');
                if(val.split('.').length>2) 
                    val =val.replace(/\.+$/,"");
            }
            $(this).val(val); 
        });
    });
    </script>
    @php
        $toastrMessage = '';
        if(Session::has('msg') && Session::get('msg') != '') {
            $toastrMessage = Session::get('msg');
        } 
    @endphp
    @if(Session::has('msg_class') && Session::get('msg_class') == 'alert alert-success')
    <script>
    $(document).ready(function(){
        toastr.success('{{ $toastrMessage }}', 'Success!', { "closeButton": true, "progressBar": true });
        //toastr.info('I do not think that word means what you think it means.', 'Top Center!', { positionClass: 'toast-top-center', containerId: 'toast-top-center' });
    });
    </script>
    @endif
    @if(Session::has('msg_class') && Session::get('msg_class') == 'alert alert-danger')
    <script>
    $(document).ready(function(){
        toastr.error('{{ $toastrMessage }}');
    });
    </script>
    @endif
    <!-- END: Page JS-->