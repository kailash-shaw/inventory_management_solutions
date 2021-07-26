
@extends('backend.admin.layouts.app')

@push('page_css')

@endpush
    
@section('content_header')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-left mb-0">Banner Management</h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('banner.list') }}">Banners List</a>
                    </li>
                    <li class="breadcrumb-item active">
                        @if(isset($bannerInfo)) Edit Banner @else Add New Banner @endif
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
        <h4 class="card-title">@if(isset($bannerInfo)) Edit Banner @else Add New Banner @endif</h4>
    </div>
    <div class="card-content">
        <form name="frmx" id="frmx" action="@if(isset($bannerInfo)){{ route('banner.update', array('id' => $bannerInfo->id)) }}@else{{ route('banner.save') }}@endif" method="POST" enctype="multipart/form-data">
        {{ csrf_field() }}
            <div class="card-body">
                <div class="row">					
					<div class="col-8">
						<div class="col-sm-12">
							<div class="form-group">
								<label>Banner Name: <em class="frm-vali">*</em></label>
								<input type="text" name="name" id="name" class="form-control" placeholder="Banner Name" required="required" maxlength="190" value="@if(isset($bannerInfo)){{ $bannerInfo->name }}@endif">
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group">
								<label>Image Alt Text: <em class="frm-vali">*</em></label>
								<input type="text" name="alt_title" class="form-control" placeholder="Enter Image Alt Text" value="@if(isset($bannerInfo)){{ $bannerInfo->alt_title }}@endif">
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group">
                            <label>Image Title: </label>
                            <input type="text" name="title" class="form-control" placeholder="Enter Image Title" value="@if(isset($bannerInfo)){{ $bannerInfo->title }}@endif">
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group">
								<label>Upload Banner Image: <em class="frm-vali">*</em>  [<small>Minimum width & height - 800 x 600</small>]</label><br/>
								<input type="file" name="banner_image" id="banner_image" accept="image/*" @if(!isset($bannerInfo)) required="required" @endif>
								@if($errors->has('banner_image'))                                
									<span style="color:RED;"><small>{{$errors->first('banner_image')}}</small></span>                            
								@endif                            
								<br/>                            
								<img id="banner_image_preview" style="width: 300px;" class="img-thumbnail mt-2" @if(isset($bannerInfo)) src="{{ asset('public/uploads/images/thumb/'. $bannerInfo->image) }}" @endif>                            
								<div id="banner-err" class="roy-vali-error"></div>                        
							</div>						
						</div>																		
						<div class="col-sm-12">
							<div class="form-group">
                            <label>Image Caption : </label>
                            <textarea name="caption" id="caption" class="form-control" style="height: 100px;" placeholder="Enter Image Caption">@if(isset($bannerInfo)){{ html_entity_decode($bannerInfo->caption, ENT_QUOTES) }}@endif</textarea>
							</div>						
						</div>						
						<div class="col-sm-12">
							<div class="form-group">
                            <label>Button Text : </label>
                            <input type="text" name="button_txt" class="form-control" placeholder="Enter Button Text" value="@if(isset($bannerInfo)){{ $bannerInfo->button_txt }}@endif">
							</div>						
						</div>
						<div class="col-sm-12">
							<div class="form-group">
								<label>Button Link : </label>
								<input type="text" name="button_link" class="form-control" placeholder="Enter Button Link" value="@if(isset($bannerInfo)){{ $bannerInfo->button_link }}@endif">
							</div>						
						</div>
						</div>					
						<div class="col-4">					
							<div class="col-sm-12">
							<div class="form-group">
                            <label>Order :</label>
                            <input type="text" name="display_order" id="display_order" class="form-control onlyNumber" value="@if(isset($bannerInfo)){{ $bannerInfo->display_order }}@endif">
							</div>						
						</div>						
						<div class="col-sm-12">
                        <div class="form-group">
                            <label>Status :</label>
                            <select name="status" class="form-control">
                                <option value="1" @if(isset($bannerInfo) && $bannerInfo->status == '1') selected="selected" @endif>Active</option>
                                {{--<option value="0" @if(isset($bannerInfo) && $bannerInfo->status == '0') selected="selected" @endif>Inactive</option>--}}
                            </select>
                        </div>						
						</div>												
						<div class="col-sm-12">						
						<div class="form-group">                            
						<label>YouTube Code</label>                            
							<input type="text" name="youtube_code" class="form-control" placeholder="YouTube Code" value="@if(isset($bannerInfo)){{ $bannerInfo->youtube_code }}@endif">                        
						</div>						
						</div>												
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12 col-sm-6">
                        <input type="submit" class="btn btn-primary" @if(isset($bannerInfo)) value="Save Changes" @else value="Add Banner" @endif>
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
var editor_pg_cont = CKEDITOR.replace('caption', {
  customConfig: "{{ asset('assets/ckeditor/mini_config.js') }}",
} );
$.validator.addMethod('imgsize', function (value, element, param) {
    return this.optional(element) || (element.files[0].size <= param)
}, 'File size must be less than 2mb.');
$('#frmx').validate({
  errorElement: 'span',
  errorClass : 'roy-vali-error',
  ignore: [],
  rules: {
    name: {
      required: true
    },
    alt_title: {
      required: true
    },
    banner_image: {
      imgsize: 2000000
    }
  },
  messages: {
    name: {
      required: 'Please enter image name'
    },
    alt_title: {
      required: 'Please enter image alt-title'
    },
    banner_image: {
      required: 'Please upload banner image',
      imgsize: 'Banner size should less than 2MB.',
      accept: 'Please Select Valid Image Format.'
    }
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
    <?php if (!isset($bannerInfo)) { ?>
        $('#banner_image_preview').hide();
    <?php } ?>
    $("#banner_image").change('click',function(){
        Ari_USER_IMAGE_Preview(this);
    });
    
    function Ari_USER_IMAGE_Preview(input_fileupload) {
        if(input_fileupload.files && input_fileupload.files[0]) {
            var fs = input_fileupload.files[0].size;
            if(fs <= 2000000) {
                var fileName = input_fileupload.files[0].name;
                var ext = fileName.split('.').pop().toLowerCase();
                if(ext == "jpg" || ext == "png" || ext == "jpeg" || ext == "gif") {
                    var reader = new FileReader();
                    reader.onload = function (e) {   
                    var image = new Image();
                    image.src = e.target.result;
                        image.onload = function () {
                            var height = this.height;
                            var width = this.width;
                            if( width >= 800 && height >= 600 ) {
                                $('#banner_image_preview').show();
                                $('#banner_image_preview').attr('src', e.target.result);
                                $("#banner-err").html('');
                            } else {
                                $('#banner_image').val('');
                                $("#banner-err").html('Banner Image Width and Height Not Valid. <br/>Current Image Resolution: ' + width + 'x' + height);
                                $('#banner_image_preview').hide();      
                            }
                        }
                    }
                    reader.readAsDataURL(input_fileupload.files[0]);
                } else {
                    //alert('Upload .jpg,.png Image only');
                    $('#banner_image').val('');
                    $("#banner-err").html('Choose only jpg, png, gif image.');
                    $('#banner_image_preview').hide(); 
                }
            } else {
                //alert('Upload Less Than 200KB Photo');
                $('#banner_image').val('');
                $("#banner-err").html('Choose less than 2mb image size.');
                $('#banner_image_preview').hide();   
            }
        }
    }
});
</script>
@endpush

    

