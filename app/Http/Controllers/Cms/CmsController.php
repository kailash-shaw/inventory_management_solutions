<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CmsPage;
use Carbon\Carbon;
use Validator;
use Session;
use Image;
use Auth;
use DB;

class CmsController extends Controller
{
    public function index()
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'cmsPageList';
        $dataBag['allRecords'] = CmsPage::where('status', '!=', 3)->count();
        $dataBag['cmsPages'] = CmsPage::where('status', '!=', 3)->orderBy('id', 'desc')->paginate(10);
        return view('backend.admin.cms.list', $dataBag);
    }

    public function add()
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'cmsPageAdd';
        return view('backend.admin.cms.add', $dataBag);
    }

    public function save(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'slug' => 'required'
		],[
            'title' => 'Please enter page title',
            'slug' => 'Please add page slug'
        ]);

        $ck = CmsPage::where('slug', '=', trim($request->input('slug')))->where('status', '!=', 3)->count();
        if ($ck > 0) {
            return back()->with('msg', 'Page slug or url already exist, try another')
            ->with('msg_class', 'alert alert-danger');
        }

        $CmsPage = new CmsPage;
        $CmsPage->title = trim($request->input('title'));
        $CmsPage->slug = trim($request->input('slug'));
        $CmsPage->status = trim($request->input('status'));
        $CmsPage->page_content = htmlentities(trim($request->input('page_content')), ENT_QUOTES);
        $CmsPage->meta_title = trim($request->input('meta_title'));
        $CmsPage->meta_desc = trim($request->input('meta_desc'));
        $CmsPage->meta_keyword = trim($request->input('meta_keyword'));
        $CmsPage->canonical_url = trim($request->input('canonical_url'));
        $CmsPage->follow_tag = trim($request->input('follow_tag'));
        $CmsPage->index_tag = trim($request->input('index_tag'));
        $CmsPage->json_markup = htmlentities(trim($request->input('json_markup')), ENT_QUOTES);
        if ($CmsPage->save()) {
            return back()->with('msg', 'Cms page created successfully')
            ->with('msg_class', 'alert alert-success');
        }
        return back();
    }

    public function delete($id)
    {
        $CmsPage = CmsPage::findOrFail($id)->delete();
        return back()->with('msg', 'Cms page deleted successfully')
        ->with('msg_class', 'alert alert-success');
    }

    public function edit($id)
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'cmsPageList';
        $dataBag['pageInfo'] = CmsPage::findOrFail($id);
        return view('backend.admin.cms.add', $dataBag);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'slug' => 'required'
		],[
            'title' => 'Please enter page title',
            'slug' => 'Please add page slug'
        ]);

        $ck = CmsPage::where('slug', '=', trim($request->input('slug')))->where('status', '!=', 3)
        ->where('id', '!=', $id)->count();
        if ($ck > 0) {
            return back()->with('msg', 'Page slug or url already exist, try another')
            ->with('msg_class', 'alert alert-danger');
        }

        $CmsPage = CmsPage::findOrFail($id);
        $CmsPage->title = trim($request->input('title'));
        $CmsPage->slug = trim($request->input('slug'));
        $CmsPage->status = trim($request->input('status'));
        $CmsPage->page_content = htmlentities(trim($request->input('page_content')), ENT_QUOTES);
        $CmsPage->meta_title = trim($request->input('meta_title'));
        $CmsPage->meta_desc = trim($request->input('meta_desc'));
        $CmsPage->meta_keyword = trim($request->input('meta_keyword'));
        $CmsPage->canonical_url = trim($request->input('canonical_url'));
        $CmsPage->follow_tag = trim($request->input('follow_tag'));
        $CmsPage->index_tag = trim($request->input('index_tag'));
        $CmsPage->json_markup = htmlentities(trim($request->input('json_markup')), ENT_QUOTES);
		
		
		
		if($request->has('video_image')) {
            $video_image = $request->file('video_image');
            $real_path = $video_image->getRealPath();
            $file_orgname = $video_image->getClientOriginalName();
            $file_size = $video_image->getSize();
            $file_ext = strtolower($video_image->getClientOriginalExtension());
            $file_newname = "cms"."_".time().".".$file_ext;
            $destinationPath = public_path('/uploads/images');
            $original_path = $destinationPath."/original";
            $thumb_path = $destinationPath."/thumb";
            
            $imgObj = Image::make($real_path);
            $imgObj->resize(300, null, function ($constraint) {
                $constraint->aspectRatio();
            })->save($thumb_path.'/'.$file_newname);

            $video_image->move($original_path, $file_newname);
            $CmsPage->video_image = $file_newname;
        }
		
		if($request->has('video')) {
            $video = $request->file('video');
            $real_path = $video->getRealPath();
            $file_orgname = $video->getClientOriginalName();
            $file_size = $video->getSize();
            $file_ext = strtolower($video->getClientOriginalExtension());
            $file_newname = "cms_video"."_".time().".".$file_ext;
            $destinationPath = public_path('/uploads/videos');
            $original_path = $destinationPath;
            $video->move($original_path, $file_newname);
            $CmsPage->video = $file_newname;
        }
		
		
		
		
		
        if ($CmsPage->save()) {
            return back()->with('msg', 'Cms page updated successfully')
            ->with('msg_class', 'alert alert-success');
        }
        return back();
    }
}
