

@extends('backend.admin.layouts.app')



@push('page_css')



@endpush

    

@section('content_header')

<div class="content-header-left col-md-9 col-12 mb-2">

    <div class="row breadcrumbs-top">

        <div class="col-12">

            <h2 class="content-header-title float-left mb-0">CMS Management</h2>

            <div class="breadcrumb-wrapper col-12">

                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('cms.list') }}">CMS List</a>

                    </li>

                    <li class="breadcrumb-item active">

                        @if(isset($pageInfo)) Edit Page @else Create New Page @endif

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

        <h4 class="card-title">@if(isset($pageInfo)) Edit Page @else Create New Page @endif</h4>

    </div>

    <div class="card-content">

        <form name="frmx" id="frmx" action="@if(isset($pageInfo)){{ route('cms.update', array('id' => $pageInfo->id)) }}@else{{ route('cms.save') }}@endif" method="POST" enctype="multipart/form-data">

        {{ csrf_field() }}

            <div class="card-body">

                <div class="row">

                    <div class="col-12 col-sm-10">

                        <div class="form-group">

                            <label>Page Title: <em class="frm-vali">*</em></label>

                            <input type="text" name="title" id="title" class="form-control" placeholder="Page Title" required="required" maxlength="190"

                                value="@if(isset($pageInfo)){{ $pageInfo->title }}@endif">

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-12 col-sm-8">

                        <div class="form-group">

                            <label>Page Slug: <em class="frm-vali">*</em></label>

                            <input type="text" name="slug" id="slug" class="form-control" placeholder="Page Slug or Url" required="required"

                                value="@if(isset($pageInfo)){{ $pageInfo->slug }}@endif">

                        </div>

                    </div>

                    <div class="col-12 col-sm-2">

                        <div class="form-group">

                            <label>Status:</label>

                            <select name="status" class="form-control">

                                <option value="1" @if(isset($pageInfo) && $pageInfo->status == 1) selected="selected" @endif>Active</option>

                                {{--<option value="0" @if(isset($pageInfo) && $pageInfo->status == 0) selected="selected" @endif>Inactive</option>--}}

                            </select>

                        </div>

                    </div>

                </div>
				
				
				
				<div class="row">

                    <div class="col-12 col-sm-5">
						<div class="form-group">                            
							<label>Upload Image:  [<small>Minimum width & height - 800 x 600</small>]</label><br/>                           
							<input type="file" name="video_image" id="video_image" accept="image/*" @if(!isset($pageInfo)) @endif ><br/>                            
							<img id="video_image_preview" style="width: 400px;" class="img-thumbnail mt-2" 
							@if(isset($pageInfo)) 
								@if($pageInfo->video_image !='') 
									src="{{ asset('uploads/images/thumb/'. $pageInfo->video_image) }}"
								@else  
									src="{{ asset('uploads/images/thumb/default.png') }}" 
								@endif
							@else  
								src="{{ asset('uploads/images/thumb/default.png') }}" 
							@endif
							>                            
							<div id="video_image-err" class="roy-vali-error"></div>       
						</div>                        
                    </div>

                    <div class="col-12 col-sm-5"> 
						<div class="form-group">                            
							<label>Upload Video:  [<small>Maximum Size - Less Than 20 MB</small>]</label><br/>                           
							<input type="file" name="video" id="video" accept="video/*" @if(!isset($pageInfo)) @endif ><br/> 
							 <video  width="350" height="250" controls>
							 @if(isset($pageInfo)) 
								@if($pageInfo->video !='') 
									<source src="{{ asset('uploads/videos/'. $pageInfo->video) }}" type="video/mp4">
								@else  
									
								@endif
							@else  
								
							@endif
							 
							 
							  								
							</video> 
							<div id="video-err" class="roy-vali-error"></div> 	
						</div>                        
                    </div>

                </div>
				
				
				
				
				
				
				

                <div class="row">

                    <div class="col-12 col-sm-12">

                        <div class="form-group">

                            <label>Page Content: </label>

                            <textarea name="page_content" id="page_content" class="form-control" placeholder="Page Content">@if(isset($pageInfo)){!! html_entity_decode($pageInfo->page_content, ENT_QUOTES) !!}@endif</textarea>

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-12 col-sm-12">

                        <h4 class="card-title">Page Seo Information</h4>

                    </div>

                </div>

                <div class="row">

                    <div class="col-12 col-sm-8">

                        <div class="form-group">

                            <label>Meta Title</label>

                            <input type="text" name="meta_title" class="form-control" placeholder="Meta Title" value="@if(isset($pageInfo)){{ $pageInfo->meta_title }}@endif">

                        </div>

                        <div class="form-group">

                            <label>Meta Keywords</label>

                            <input type="text" name="meta_keyword" class="form-control" placeholder="Meta Keywords" value="@if(isset($pageInfo)){{ $pageInfo->meta_keyword }}@endif">

                        </div>

                        <div class="form-group">

                            <label>Meta Description:</label>

                            <textarea name="meta_desc" class="form-control" placeholder="Meta Description">@if(isset($pageInfo)){{ $pageInfo->meta_desc }}@endif</textarea>

                        </div>

                        <div class="form-group">

                            <label>Canonical Url:</label>

                            <input type="url" name="canonical_url" class="form-control" placeholder="Canonical url" value="@if(isset($pageInfo)){{ $pageInfo->canonical_url }}@endif">

                        </div>

                        <div class="form-group">

                            <label>Add Structured data mark-up (Json-LD):</label>

                            <textarea name="json_markup" style="height: 100px;" class="form-control" placeholder="Mark-up">@if(isset($pageInfo)){!! html_entity_decode($pageInfo->json_markup, ENT_QUOTES) !!}@endif</textarea>

                        </div>

                    </div>

                    <div class="col-sm-2">

                        <div class="form-group">

                            <label>Follow Tag :</label>

                            <select name="follow_tag" class="form-control">

                                <option value="1" @if(isset($pageInfo) && $pageInfo->follow_tag == '1') selected="selected" @endif>FOLLOW</option>

                                <option value="0" @if(isset($pageInfo) && $pageInfo->follow_tag == '0') selected="selected" @endif>NO FOLLOW</option>

                            </select>

                        </div>

                        <div class="form-group">

                            <label>Index Tag :</label>

                            <select name="index_tag" class="form-control">

                                <option value="1" @if(isset($pageInfo) && $pageInfo->index_tag == '1') selected="selected" @endif>INDEX</option>

                                <option value="0" @if(isset($pageInfo) && $pageInfo->index_tag == '0') selected="selected" @endif>NO INDEX</option>

                            </select>

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-12 col-sm-6">

                        <input type="submit" class="btn btn-primary" @if(isset($pageInfo)) value="Save Changes" @else value="Create Page" @endif>

                        <input type="hidden" id="tabName" value="cms_pages">

                        <input type="hidden" id="tabId" @if(isset($pageInfo)) value="{{ $pageInfo->id }}" @else value="0" @endif>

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
                            
                                $('#banner_image').val('');
                                $("#banner-err").html('Banner Image Width and Height Not Valid. <br/>Current Image Resolution: ' + width + 'x' + height);
                                $('#banner_image_preview').hide();      
                            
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


var editor_pg_cont = CKEDITOR.replace('page_content', {

  customConfig: "{{ asset('assets/ckeditor/maxi_config.js') }}",

} );

$('#frmx').validate({

  errorElement: 'span',

  errorClass : 'roy-vali-error',

  ignore: [],

  normalizer: function( value ) {

    return $.trim( value );

  },

  rules: {

    title: {

      required: true,

      minlength: 3

    },

    slug: {

      required: true,

      nowhitespace: true,

      pattern: /^[A-Za-z\d-.]+$/,

      remote:{

        url: "{{ route('check.slug') }}",

        type: "post",

        data: {

          "slug": function() {

            return $("#slug").val();

          },

          "_token": function() {

            return "{{ csrf_token() }}";

          },

          "tabName": function() {

            return $("#tabName").val();

          },

          "tabId": function() {

            return $("#tabId").val();

          }

        }

      }

    },
	video_image: {
      imgsize: 2000000
    },
	/*video: {
      imgsize: 20000000
    }*/

  },

  messages: {

    title: {

      required: 'Please enter page title'

    },

    slug: {

      required: 'Please enter page slug or url',

      nowhitespace: 'White Space or Blank Space Not Allowed, Use Hyphen.',

      pattern: 'Any Special Character Not Allowed, Except Hyphen.',

      remote: 'This URL Already Exist, Try Another.'

    },
	video_image: {
      required: 'Please upload image',
      imgsize: 'Image size should less than 2MB.',
      accept: 'Please Select Valid Image Format.'
    },
	video: {
      required: 'Please upload video',
      imgsize: 'Video should less than 10MB.',
      accept: 'Please Select Valid Video Format.'
    }
	

  },

  errorPlacement: function(error, element) {

    error.insertAfter(element);

  }

});

<?php if (!isset($pageInfo)) { ?>

$( function() {

    $('#title').on('blur', function() {

        if( $.trim( $(this).val() ) != '' ) {

            $('#slug').val(string_to_slug( $(this).val()));

        }

    });

});

<?php } ?>



function string_to_slug(str) {

  str = str.replace(/^\s+|\s+$/g, "");

  str = str.toLowerCase();

  var from = "åàáãäâèéëêìíïîòóöôùúüûñç·/_,:;";

  var to = "aaaaaaeeeeiiiioooouuuunc------";

  for (var i = 0, l = from.length; i < l; i++) {

    str = str.replace(new RegExp(from.charAt(i), "g"), to.charAt(i));

  }

  str = str

    .replace(/[^a-z0-9 -]/g, "") // remove invalid chars

    .replace(/\s+/g, "-") // collapse whitespace and replace by -

    .replace(/-+/g, "-") // collapse dashes

    .replace(/^-+/, "") // trim - from start of text

    .replace(/-+$/, ""); // trim - from end of text

  return str;

}




$(function() {
    <?php if (!isset($pageInfo)) { ?>
        $('#video_image_preview').hide();
    <?php } ?>
    $("#video_image").change('click',function(){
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
	
	
	
	<?php if (!isset($pageInfo)) { ?>
        $('#video_preview').hide();
    <?php } ?>
    $("#video").change('click',function(){
        Ari_USER_VIDEO_Preview(this);
    });
    
	
	
	function Ari_USER_VIDEO_Preview(input_fileupload) {
        if(input_fileupload.files && input_fileupload.files[0]) {
            var fs = input_fileupload.files[0].size;
			//alert(fs);
            if(fs <= 20000000) {
                var fileName = input_fileupload.files[0].name;
                var ext = fileName.split('.').pop().toLowerCase();//ogg|ogv|avi|mpe?g|mov|wmv|flv|mp4
                if(ext == "mp4" || ext == "flv" || ext == "avi" || ext == "ogg") {
                    var reader = new FileReader();
                    reader.readAsDataURL(input_fileupload.files[0]);
					$("#video-err").html('');
                } else {
                    //alert('Upload .jpg,.png Image only');
                    $('#video').val('');
                    $("#video-err").html('Choose only mp4, flv, avi, ogg file.');
                    //$('#video_preview').hide(); 
                }
            } else {
                //alert('Upload Less Than 200KB Photo');
                $('#video').val('');
                $("#video-err").html('Choose less than 20mb  size.');
                //$('#video_preview').hide();   
            }
        }
    }
	
	
	
	
	
	
	
	
	
	
	
});


</script>

@endpush



    



