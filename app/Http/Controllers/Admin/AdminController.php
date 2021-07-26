<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Admin;
use Validator;
use Session;
use Auth;
use Hash;
use DB;

class AdminController extends Controller
{
    public function adminList()
    {
        $authID = Auth::guard('admin')->user()->id;
        $dataBag = array();
        $dataBag['chMenu'] = 'adminList';
        $dataBag['allRecords'] = Admin::where('status', '!=', 3)->where('id', '!=', $authID)->count();
        $dataBag['admins'] = Admin::where('status', '!=', 3)->where('id', '!=', $authID)
        ->orderBy('id', 'desc')->paginate(10);
        return view('backend.admin.admins.admin_list', $dataBag);
    }

    public function addAdmin()
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'adminAdd';
        return view('backend.admin.admins.admin_add', $dataBag);
    }

    public function createAdmin(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:admins,email',
            'password' => 'required',
            'first_name' => 'required'
		],[
			'email.unique' => 'This Email-id Already Exist, Try Another.'
        ]);
        
        $admin = new Admin;
        $admin->first_name = trim($request->input('first_name'));
        $admin->last_name = trim($request->input('last_name'));
        $admin->email = trim($request->input('email'));
        $admin->password = Hash::make($request->input('password'));
        $admin->contact_no = trim($request->input('contact_no'));
        if ($admin->save()) {
            return back()->with('msg', 'Admin created successfully')
            ->with('msg_class', 'alert alert-success');
        }
        return back();
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->forget(['isAdminLogin', 'loginAdminID']);
        //Session::forget('isAdminLogin');
        //Session::forget('loginAdminID');
        return redirect()->route('admin.login');
    }

    public function deleteAdmin($id)
    {
        //Admin::findOrFail($id)->delete();
        $admin = Admin::findOrFail($id);
        $admin->status = 3;
        $admin->save();
        return back()->with('msg', 'Admin deleted successfully')
        ->with('msg_class', 'alert alert-success');
    }

    public function editAdmin($id)
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'adminList';
        $dataBag['adminInfo'] = Admin::findOrFail($id);
        return view('backend.admin.admins.admin_edit', $dataBag);
    }

    public function updateAdmin(Request $request, $id)
    {
        $request->validate([
            'email' => 'required|email|unique:admins,email,' . $id,
            'first_name' => 'required'
		],[
			'email.unique' => 'This Email-id Already Exist, Try Another.'
        ]);

        $admin = Admin::findOrFail($id);
        $admin->first_name = trim($request->input('first_name'));
        $admin->last_name = trim($request->input('last_name'));
        $admin->email = trim($request->input('email'));
        $admin->contact_no = trim($request->input('contact_no'));
        if ($admin->save()) {
            return back()->with('msg', 'Admin updated successfully')
            ->with('msg_class', 'alert alert-success');
        }
        return back();
    }

    public function resetAdminPassword($id)
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'adminList';
        $dataBag['adminInfo'] = Admin::findOrFail($id);
        return view('backend.admin.admins.admin_reset_password', $dataBag);
    }

    public function updateAdminPassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required',
            'confirm_password' => 'required'
		],[
            'password' => 'Please enter password.',
            'confirm_password' => 'Please enter confirm password.'
        ]);

        $password = $request->input('password');
        $confirm_password = $request->input('confirm_password');
        if ($password == $confirm_password) {
            $admin = Admin::findOrFail($id);
            $admin->password = Hash::make($password);
            if ($admin->save()) {
                return back()->with('msg', 'Password reset successfully')
                ->with('msg_class', 'alert alert-success');
            }
        } else {
            return back()->with('msg', 'Password and Confirm password not match')
            ->with('msg_class', 'alert alert-danger');
        }
        return back();
    }
}
