<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Advertisement;
use Carbon\Carbon;
use Validator;
use Session;
use Image;
use Auth;
use DB;

class AdvertisementController extends Controller
{
    public function index()
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'advertisementList';
        $dataBag['allRecords'] = Advertisement::where('status', '!=', 3)->count();
        $dataBag['advertisements'] = Advertisement::where('status', '!=', 3)->orderBy('display_order', 'asc')->paginate(10);
        return view('backend.admin.advertisements.list', $dataBag);
    }

    public function add()
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'advertisementAdd';
        return view('backend.admin.advertisements.add', $dataBag);
    }

    public function save(Request $request)
    {
        $request->validate([
            'advertisement_image' => 'required|image|mimes:jpeg,jpg,png|max:2048'        //|dimensions:min_width=800,min_height=600
        ],[
            'advertisement_image.required' => 'Please select advertisement image',
            //'advertisement_image.dimensions' => 'Advertisement dimensions should be (800 x 600)',
            'advertisement_image.max' => 'Maximum 2MB Image Size Accept.'
        ]);

    	$Advertisement = new Advertisement;
    	$Advertisement->name = trim($request->input('name'));
        $Advertisement->alt_title = trim($request->input('alt_title'));
        $Advertisement->title = trim($request->input('title'));
        $Advertisement->caption = htmlentities(trim($request->input('caption')), ENT_QUOTES);
        $Advertisement->button_txt = trim($request->input('button_txt'));
        $Advertisement->button_link = trim($request->input('button_link'));
        $Advertisement->display_order = trim($request->input('display_order')) ? trim($request->input('display_order')) : null;
        $Advertisement->status = trim($request->input('status'));
		
		
		$Advertisement->show_after_rows = trim($request->input('show_after_rows'));

        $advertisement_image = $request->file('advertisement_image');
		$real_path = $advertisement_image->getRealPath();
        $file_orgname = $advertisement_image->getClientOriginalName();
        $file_size = $advertisement_image->getSize();
        $file_ext = strtolower($advertisement_image->getClientOriginalExtension());
        $file_newname = "advertisement"."_".time().".".$file_ext;
        $destinationPath = public_path('/uploads/images');
	    $original_path = $destinationPath."/original";
        $thumb_path = $destinationPath."/thumb";
        
        $imgObj = Image::make($real_path);
    	$imgObj->resize(300, null, function ($constraint) {
	    	$constraint->aspectRatio();
		})->save($thumb_path.'/'.$file_newname);

    	$advertisement_image->move($original_path, $file_newname);
        $Advertisement->image = $file_newname;
        
    	if ($Advertisement->save()) {
    		return back()->with('msg', 'Advertisement added successfully')
    		->with('msg_class', 'alert alert-success');
    	}

    	return back();
    }

    public function delete($id)
    {
        $Advertisement = Advertisement::findOrFail($id)->delete();
        return back()->with('msg', 'Advertisement deleted successfully')
        ->with('msg_class', 'alert alert-success');
    }

    public function edit($id)
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'advertisementList';
        $dataBag['advertisementInfo'] = Advertisement::findOrFail($id);
        return view('backend.admin.advertisements.add', $dataBag);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'advertisement_image' => 'image|mimes:jpeg,jpg,png|max:2048'        //dimensions:min_width=800,min_height=600|
        ],[
            //'advertisement_image.dimensions' => 'Advertisement dimensions should be (800 x 600)',
            'advertisement_image.max' => 'Maximum 2MB Image Size Accept.'
        ]);

    	$Advertisement = Advertisement::findOrFail($id);
    	$Advertisement->name = trim($request->input('name'));
        $Advertisement->alt_title = trim($request->input('alt_title'));
        $Advertisement->title = trim($request->input('title'));
        $Advertisement->caption = htmlentities(trim($request->input('caption')), ENT_QUOTES);
        $Advertisement->button_txt = trim($request->input('button_txt'));
        $Advertisement->button_link = trim($request->input('button_link'));
        $Advertisement->display_order = trim($request->input('display_order')) ? trim($request->input('display_order')) : null;
        $Advertisement->status = trim($request->input('status'));
		
		
		$Advertisement->show_after_rows = trim($request->input('show_after_rows'));
        
        if($request->has('advertisement_image')) {
            $advertisement_image = $request->file('advertisement_image');
            $real_path = $advertisement_image->getRealPath();
            $file_orgname = $advertisement_image->getClientOriginalName();
            $file_size = $advertisement_image->getSize();
            $file_ext = strtolower($advertisement_image->getClientOriginalExtension());
            $file_newname = "advertisement"."_".time().".".$file_ext;
            $destinationPath = public_path('/uploads/images');
            $original_path = $destinationPath."/original";
            $thumb_path = $destinationPath."/thumb";
            
            $imgObj = Image::make($real_path);
            $imgObj->resize(300, null, function ($constraint) {
                $constraint->aspectRatio();
            })->save($thumb_path.'/'.$file_newname);

            $advertisement_image->move($original_path, $file_newname);
            $Advertisement->image = $file_newname;
        }
        
    	if ($Advertisement->save()) {
    		return back()->with('msg', 'Advertisement updated successfully')
    		->with('msg_class', 'alert alert-success');
    	}

    	return back();
    }

}
