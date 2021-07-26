<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Admin;
use Validator;
use Session;
use Image;
use Auth;
use Hash;
use DB;

class ProfileController extends Controller
{
    public function myProfile()
    {
        $dataBag = array();
        $dataBag['chMenu'] = '';
        return view('backend.admin.admins.my_profile', $dataBag);
    }

    public function myProfileSave(Request $request)
    {
        $id = Auth::guard('admin')->user()->id;

        $request->validate([
            'email' => 'required|email|unique:admins,email,' . $id,
            'first_name' => 'required'
		],[
			'email.unique' => 'Can not procceed with this email.'
        ]);

        $admin = Admin::findOrFail($id);
        $admin->first_name = trim($request->input('first_name'));
        $admin->last_name = trim($request->input('last_name'));
        $admin->email = trim($request->input('email'));
        $admin->contact_no = trim($request->input('contact_no'));
        $admin->sex = trim($request->input('sex'));
        if($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            $real_path = $image->getRealPath();
            $file_orgname = $image->getClientOriginalName();
            $file_size = $image->getSize();
            $file_ext = strtolower($image->getClientOriginalExtension());
            $file_newname = "admin"."_".time().".".$file_ext;

            $destinationPath = public_path('/uploads/images');
            $original_path = $destinationPath."/original";
            $thumb_path = $destinationPath."/thumb";
            
            $img = Image::make($real_path);
            $img->resize(300, null, function ($constraint) {
                $constraint->aspectRatio();
            })->save($thumb_path.'/'.$file_newname);

            $image->move($original_path, $file_newname);
            $admin->profile_image = $file_newname;
        }
        if ($admin->save()) {
            return back()->with('msg', 'Profile updated successfully')
            ->with('msg_class', 'alert alert-success');
        }
        return back();
    }

    public function changePassword()
    {
        $dataBag = array();
        $dataBag['chMenu'] = '';
        return view('backend.admin.admins.change_password', $dataBag);
    }

    public function updatePassword(Request $request)
    {
        $id = Auth::guard('admin')->user()->id;

        $request->validate([
            'password' => 'required',
            'confirm_password' => 'required',
            'current_password' => 'required'
		],[
            'password' => 'Please enter password.',
            'confirm_password' => 'Please enter confirm password.',
            'current_password' => 'Please enter current password.'
        ]);

        $password = $request->input('password');
        $confirm_password = $request->input('confirm_password');
        $current_password = $request->input('current_password');
        if (Hash::check($current_password, Auth::guard('admin')->user()->password)) {
            if ($password == $confirm_password) {
                $admin = Admin::findOrFail($id);
                $admin->password = Hash::make($password);
                if ($admin->save()) {
                    return back()->with('msg', 'Password changed successfully')
                    ->with('msg_class', 'alert alert-success');
                }
            } else {
                return back()->with('msg', 'Password and Confirm password not match')
                ->with('msg_class', 'alert alert-danger');
            }
        } else {
            return back()->with('msg', 'Current Password Incorrect')
            ->with('msg_class', 'alert alert-danger');
        }
        return back();
    }
}
