<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use Carbon\Carbon;
use Validator;
use Session;
use Image;
use Auth;
use DB;

class BannerController extends Controller
{
    public function index()
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'bannerList';
        $dataBag['allRecords'] = Banner::where('status', '!=', 3)->count();
        $dataBag['banners'] = Banner::where('status', '!=', 3)->orderBy('display_order', 'asc')->paginate(10);
        return view('backend.admin.banners.list', $dataBag);
    }

    public function add()
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'bannerAdd';
        return view('backend.admin.banners.add', $dataBag);
    }

    public function save(Request $request)
    {
        $request->validate([
            'banner_image' => 'required|image|mimes:jpeg,jpg,png|dimensions:min_width=800,min_height=600|max:2048'        
        ],[
            'banner_image.required' => 'Please select banner image',
            'banner_image.dimensions' => 'Banner dimensions should be (800 x 600)',
            'banner_image.max' => 'Maximum 2MB Image Size Accept.'
        ]);

    	$Banner = new Banner;
    	$Banner->name = trim($request->input('name'));
        $Banner->alt_title = trim($request->input('alt_title'));
        $Banner->title = trim($request->input('title'));
		$Banner->youtube_code = trim($request->input('youtube_code'));
        $Banner->caption = htmlentities(trim($request->input('caption')), ENT_QUOTES);
        $Banner->button_txt = trim($request->input('button_txt'));
        $Banner->button_link = trim($request->input('button_link'));
        $Banner->display_order = trim($request->input('display_order')) ? trim($request->input('display_order')) : null;
        $Banner->status = trim($request->input('status'));

        $banner_image = $request->file('banner_image');
		$real_path = $banner_image->getRealPath();
        $file_orgname = $banner_image->getClientOriginalName();
        $file_size = $banner_image->getSize();
        $file_ext = strtolower($banner_image->getClientOriginalExtension());
        $file_newname = "banner"."_".time().".".$file_ext;
        $destinationPath = public_path('/uploads/images');
	    $original_path = $destinationPath."/original";
        $thumb_path = $destinationPath."/thumb";
        
        $imgObj = Image::make($real_path);
    	$imgObj->resize(300, null, function ($constraint) {
	    	$constraint->aspectRatio();
		})->save($thumb_path.'/'.$file_newname);

    	$banner_image->move($original_path, $file_newname);
        $Banner->image = $file_newname;
        
    	if ($Banner->save()) {
    		return back()->with('msg', 'Banner added successfully')
    		->with('msg_class', 'alert alert-success');
    	}

    	return back();
    }

    public function delete($id)
    {
        $Banner = Banner::findOrFail($id)->delete();
        return back()->with('msg', 'Banner deleted successfully')
        ->with('msg_class', 'alert alert-success');
    }

    public function edit($id)
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'bannerList';
        $dataBag['bannerInfo'] = Banner::findOrFail($id);
        return view('backend.admin.banners.add', $dataBag);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'banner_image' => 'image|mimes:jpeg,jpg,png|dimensions:min_width=800,min_height=600|max:2048'        
        ],[
            'banner_image.dimensions' => 'Banner dimensions should be (800 x 600)',
            'banner_image.max' => 'Maximum 2MB Image Size Accept.'
        ]);

    	$Banner = Banner::findOrFail($id);
    	$Banner->name = trim($request->input('name'));
        $Banner->alt_title = trim($request->input('alt_title'));
        $Banner->title = trim($request->input('title'));
		$Banner->youtube_code = trim($request->input('youtube_code'));
        $Banner->caption = htmlentities(trim($request->input('caption')), ENT_QUOTES);
        $Banner->button_txt = trim($request->input('button_txt'));
        $Banner->button_link = trim($request->input('button_link'));
        $Banner->display_order = trim($request->input('display_order')) ? trim($request->input('display_order')) : null;
        $Banner->status = trim($request->input('status'));
        
        if($request->has('banner_image')) {
            $banner_image = $request->file('banner_image');
            $real_path = $banner_image->getRealPath();
            $file_orgname = $banner_image->getClientOriginalName();
            $file_size = $banner_image->getSize();
            $file_ext = strtolower($banner_image->getClientOriginalExtension());
            $file_newname = "banner"."_".time().".".$file_ext;
            $destinationPath = public_path('/uploads/images');
            $original_path = $destinationPath."/original";
            $thumb_path = $destinationPath."/thumb";
            
            $imgObj = Image::make($real_path);
            $imgObj->resize(300, null, function ($constraint) {
                $constraint->aspectRatio();
            })->save($thumb_path.'/'.$file_newname);

            $banner_image->move($original_path, $file_newname);
            $Banner->image = $file_newname;
        }
        
    	if ($Banner->save()) {
    		return back()->with('msg', 'Banner updated successfully')
    		->with('msg_class', 'alert alert-success');
    	}

    	return back();
    }

}
