<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogCategoryRelation;
use Carbon\Carbon;
use Validator;
use Session;
use Image;
use Auth;
use DB;

class BlogController extends Controller
{
    public function index()
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'blogList';
        $dataBag['allRecords'] = Blog::where('status', '!=', 3)->count();
        $dataBag['blogs'] = Blog::where('status', '!=', 3)->orderBy('display_order', 'asc')->paginate(10);
        return view('backend.admin.blogs.list', $dataBag);
    }

    public function add()
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'blogAdd';
		$dataBag['reletedBlogs'] = Blog::where('status', '!=', 3)->orderBy('display_order', 'asc')->get();
		$dataBag['blogsCategory'] = BlogCategory::where('status', '!=', 3)->orderBy('display_order', 'asc')->get();
        return view('backend.admin.blogs.add', $dataBag);
    }

    public function save(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'slug' => 'required'
		],[
            'title' => 'Please enter blog title',
            'slug' => 'Please add blog slug'
        ]);

        $ck = Blog::where('slug', '=', trim($request->input('slug')))->where('status', '!=', 3)->count();
        if ($ck > 0) {
            return back()->with('msg', 'Blog slug or url already exist, try another')
            ->with('msg_class', 'alert alert-danger');
        }

        $Blog = new Blog;
        $Blog->title = trim($request->input('title'));
        $Blog->slug = trim($request->input('slug'));
        $Blog->status = trim($request->input('status'));
        $Blog->page_content = htmlentities(trim($request->input('page_content')), ENT_QUOTES);
        $Blog->meta_title = trim($request->input('meta_title'));
        $Blog->meta_desc = trim($request->input('meta_desc'));
        $Blog->meta_keyword = trim($request->input('meta_keyword'));
        $Blog->canonical_url = trim($request->input('canonical_url'));
        $Blog->follow_tag = trim($request->input('follow_tag'));
        $Blog->index_tag = trim($request->input('index_tag'));
        $Blog->json_markup = htmlentities(trim($request->input('json_markup')), ENT_QUOTES);
        $Blog->description = trim($request->input('description'));
        $Blog->display_order = trim($request->input('display_order')) ? trim($request->input('display_order')) : null;
		$Blog->category = 0;
		$Blog->is_published = trim($request->input('is_published'));		
		$Blog->image_alt_title = trim($request->input('image_alt_title'));
		
		$categoryArr = $request->input('category');
		
		
		
        if($request->hasFile('image')) {
            $image = $request->file('image');
            $real_path = $image->getRealPath();
            $file_orgname = $image->getClientOriginalName();
            $file_size = $image->getSize();
            $file_ext = strtolower($image->getClientOriginalExtension());
            $file_newname = "blog"."_".time().".".$file_ext;

            $destinationPath = public_path('/uploads/images');
            $original_path = $destinationPath."/original";
            $thumb_path = $destinationPath."/thumb";
            
            $img = Image::make($real_path);
            $img->resize(400, null, function ($constraint) {
                $constraint->aspectRatio();
            })->save($thumb_path.'/'.$file_newname);

            $image->move($original_path, $file_newname);
            $Blog->image = $file_newname;
        }
		
        if ($Blog->save()) {
			$blog_id = $Blog->id;
			$insArr = array();
			if (!empty($categoryArr)) {
				foreach ($categoryArr as $k => $v) {
					if ($v != '') {
						$arr = array();
						$arr['blog_id'] = $blog_id;
						$arr['category_id'] = trim($v);
						$arr['status'] = 1;					
						array_push($insArr, $arr);
					}
				}
			}
			if (!empty($insArr)) {
				BlogCategoryRelation::where('blog_id', '=', $blog_id)->delete();
				BlogCategoryRelation::insert($insArr);
				
			}
			
			
            return back()->with('msg', 'Blog created successfully')
            ->with('msg_class', 'alert alert-success');
        }
        return back();
    }

    public function delete($id)
    {
        $Blog = Blog::findOrFail($id)->delete();
        return back()->with('msg', 'Blog deleted successfully')
        ->with('msg_class', 'alert alert-success');
    }

    public function edit($id)
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'blogList';
        $dataBag['blogInfo'] = Blog::findOrFail($id);
		$dataBag['reletedBlogs'] = Blog::where('status', '!=', 3)->where('id', '!=', $id)->orderBy('display_order', 'asc')->get();
		$dataBag['blogsCategory'] = BlogCategory::where('status', '!=', 3)->orderBy('display_order', 'asc')->get();
        return view('backend.admin.blogs.add', $dataBag);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'slug' => 'required'
		],[
            'title' => 'Please enter blog title',
            'slug' => 'Please add blog slug'
        ]);

        $ck = Blog::where('slug', '=', trim($request->input('slug')))->where('status', '!=', 3)
        ->where('id', '!=', $id)->count();
        if ($ck > 0) {
            return back()->with('msg', 'Blog slug or url already exist, try another')
            ->with('msg_class', 'alert alert-danger');
        }

        $Blog = Blog::findOrFail($id);
        $Blog->title = trim($request->input('title'));
        $Blog->slug = trim($request->input('slug'));
        $Blog->status = trim($request->input('status'));
        $Blog->page_content = htmlentities(trim($request->input('page_content')), ENT_QUOTES);
        $Blog->meta_title = trim($request->input('meta_title'));
        $Blog->meta_desc = trim($request->input('meta_desc'));
        $Blog->meta_keyword = trim($request->input('meta_keyword'));
        $Blog->canonical_url = trim($request->input('canonical_url'));
        $Blog->follow_tag = trim($request->input('follow_tag'));
        $Blog->index_tag = trim($request->input('index_tag'));
        $Blog->json_markup = htmlentities(trim($request->input('json_markup')), ENT_QUOTES);
        $Blog->description = trim($request->input('description'));
        $Blog->display_order = trim($request->input('display_order')) ? trim($request->input('display_order')) : null;
		//$Blog->category = trim($request->input('category'));
		$Blog->is_published = trim($request->input('is_published'));
		$Blog->image_alt_title = trim($request->input('image_alt_title'));
		
		$categoryArr = $request->input('category');
		
		
		
        if($request->hasFile('image')) {
            $image = $request->file('image');
            $real_path = $image->getRealPath();
            $file_orgname = $image->getClientOriginalName();
            $file_size = $image->getSize();
            $file_ext = strtolower($image->getClientOriginalExtension());
            $file_newname = "blog"."_".time().".".$file_ext;

            $destinationPath = public_path('/uploads/images');
            $original_path = $destinationPath."/original";
            $thumb_path = $destinationPath."/thumb";
            
            $img = Image::make($real_path);
            $img->resize(400, null, function ($constraint) {
                $constraint->aspectRatio();
            })->save($thumb_path.'/'.$file_newname);

            $image->move($original_path, $file_newname);
            $Blog->image = $file_newname;
        }
        if ($Blog->save()) {
			
			
			$blog_id = $id;
			$insArr = array();
			if (!empty($categoryArr)) {
				foreach ($categoryArr as $k => $v) {
					if ($v != '') {
						$arr = array();
						$arr['blog_id'] = $blog_id;
						$arr['category_id'] = trim($v);
						$arr['status'] = 1;					
						array_push($insArr, $arr);
					}
				}
			}
			if (!empty($insArr)) {
				BlogCategoryRelation::where('blog_id', '=', $blog_id)->delete();
				BlogCategoryRelation::insert($insArr);
				
			}
			
			
			
			
			
			
            return back()->with('msg', 'Blog updated successfully')
            ->with('msg_class', 'alert alert-success');
        }
        return back();
    }
	
	
	
	public function listCategory()
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'blogCategoryList';
        $dataBag['allRecords'] = BlogCategory::where('status', '!=', 3)->count();
        $dataBag['blogs'] = BlogCategory::where('status', '!=', 3)->orderBy('display_order', 'asc')->paginate(10);
        return view('backend.admin.blogs.category.list', $dataBag);
    }

    public function addCategory()
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'blogCategoryAdd';
        return view('backend.admin.blogs.category.add', $dataBag);
    }

    public function saveCategory(Request $request)
    {
        $request->validate([
            'name' => 'required'
		],[
            'name' => 'Please enter blog category name'
        ]);

        $ck = BlogCategory::where('name', '=', trim($request->input('name')))->where('status', '!=', 3)->count();
        if ($ck > 0) {
            return back()->with('msg', 'Blog category already exist, try another')
            ->with('msg_class', 'alert alert-danger');
        }

        $BlogCategory = new BlogCategory;
        $BlogCategory->name = trim($request->input('name'));        
        $BlogCategory->status = trim($request->input('status'));  
		$BlogCategory->slug = trim($request->input('slug'));				
        $BlogCategory->display_order = trim($request->input('display_order')) ? trim($request->input('display_order')) : null;
        
        if ($BlogCategory->save()) {
            return back()->with('msg', 'Blog category created successfully')
            ->with('msg_class', 'alert alert-success');
        }
        return back();
    }

    public function deleteCategory($id)
    {
        $Blog = BlogCategory::findOrFail($id)->delete();
        return back()->with('msg', 'Blog category deleted successfully')
        ->with('msg_class', 'alert alert-success');
    }

    public function editCategory($id)
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'blogCategoryList';
        $dataBag['blogInfo'] = BlogCategory::findOrFail($id);
        return view('backend.admin.blogs.category.add', $dataBag);
    }

    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'name' => 'required'
		],[
            'title' => 'Please enter blog category name'
        ]);

        $ck = BlogCategory::where('name', '=', trim($request->input('name')))->where('status', '!=', 3)
        ->where('id', '!=', $id)->count();
        if ($ck > 0) {
            return back()->with('msg', 'Blog category exist, try another')
            ->with('msg_class', 'alert alert-danger');
        }

        $BlogCategory = BlogCategory::findOrFail($id);
        $BlogCategory->name = trim($request->input('name'));        
        $BlogCategory->status = trim($request->input('status'));      
		$BlogCategory->slug = trim($request->input('slug'));		
        $BlogCategory->display_order = trim($request->input('display_order')) ? trim($request->input('display_order')) : null;
        
        if ($BlogCategory->save()) {
            return back()->with('msg', 'Blog category updated successfully')
            ->with('msg_class', 'alert alert-success');
        }
        return back();
    }

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
}
