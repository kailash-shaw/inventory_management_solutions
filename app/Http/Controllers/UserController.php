<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use Auth;
use Hash;
use Session;
use App\Models\EmailTemplate;
use App\Models\GeneralSetting;
use Mail;
use Validator;


class UserController extends Controller
{
    public function index()
    {
        $authID = Auth::guard('admin')->user()->id;
        $dataBag = array();
        $dataBag['chMenu'] = 'adminList';
        $dataBag['allRecords'] = User::where('status', '!=', 3)->where('id', '!=', $authID)->count();
        $dataBag['admins'] = User::where('status', '!=', 3)->orderBy('id', 'desc')->paginate(10);
        return view('backend.admin.client.list', $dataBag);
    }

    public function add()
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'adminAdd';
        return view('backend.admin.client.client', $dataBag);
    }

    public function save(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
            'first_name' => 'required'
        ], [
            'email.unique' => 'This Email-id Already Exist, Try Another.'
        ]);

        $admin = new User;
        $admin->first_name = trim($request->input('first_name'));
        $admin->last_name = trim($request->input('last_name'));
        $admin->email = trim($request->input('email'));
        $admin->password = Hash::make($request->input('password'));
        $admin->contact_no = trim($request->input('contact_no'));
        if ($admin->save()) {
            return back()->with('msg', 'Client created successfully')
                ->with('msg_class', 'alert alert-success');
        }
        return back();
    }



    public function delete($id)
    {
        //User::findOrFail($id)->delete();
        $admin = User::findOrFail($id);
        $admin->status = 3;
        $admin->save();
        return back()->with('msg', 'Client deleted successfully')
            ->with('msg_class', 'alert alert-success');
    }

    public function edit($id)
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'clientList';
        $dataBag['clientInfo'] = User::findOrFail($id);
        return view('backend.admin.client.client', $dataBag);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email,' . $id,
            'first_name' => 'required'
        ], [
            'email.unique' => 'This Email-id Already Exist, Try Another.'
        ]);

        $admin = User::findOrFail($id);
        $admin->first_name = trim($request->input('first_name'));
        $admin->last_name = trim($request->input('last_name'));
        $admin->email = trim($request->input('email'));
        $admin->contact_no = trim($request->input('contact_no'));

        if ($request->input('password') != null) {
            $admin->password = Hash::make($request->input('password'));
        }



        if ($admin->save()) {
            return back()->with('msg', 'Client updated successfully')
                ->with('msg_class', 'alert alert-success');
        }
        return back();
    }



    public function login(Request $request)
    {
        // dd($request->all());


        if ($request->isMethod('post')) {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required'
            ], [
                'email' => 'Please enter email.',
                'password' => 'Please enter password.'
            ]);

            $email = trim($request->input('email'));
            $password = $request->input('password');
            $remember_me = $request->input('remember_me');

            $isDelete = User::where('email', '=', $email)->first();
            if (!empty($isDelete) && $isDelete->status == 3) {
                return back()->with('msg', 'Sorry! Account not found')
                    ->with('msg_class', 'alert alert-danger')
                    ->with('msg_title', 'Invalid Authentication');
            }

            if (Auth::attempt(['email' => $email, 'password' => $password])) {

                $status = Auth::user()->status;
                if ($status == 0) {
                    Auth::guard('admin')->logout();
                    return back()->with('msg', 'Sorry! Your account has deactivated')
                        ->with('msg_class', 'alert alert-danger')
                        ->with('msg_title', 'Account Deactivated');
                }
                // Session::put('isAdminLogin', 'YES');
                // Session::put('loginAdminID', Auth::guard('admin')->user()->id);
                if ($remember_me == '1') {
                    setcookie(config("constants.app_name") . "_admin_email", $email, time() + (86400 * 30));
                    setcookie(config("constants.app_name") . "_admin_password", $password, time() + (86400 * 30));
                } else {
                    unset($_COOKIE[config("constants.app_name") . '_admin_email']);
                    unset($_COOKIE[config("constants.app_name") . '_admin_password']);
                    setcookie(config("constants.app_name") . "_admin_email", '', time() - 3600);
                    setcookie(config("constants.app_name") . "_admin_password", '', time() - 3600);
                }
                // return redirect()->intended(route('admin.dashboard'));
                return redirect()->route('calculation');
            } else {
                return back()->with('msg', 'Email and Password Incorrect')
                    ->with('msg_class', 'alert alert-danger')
                    ->with('msg_title', 'Invalid Authentication');
            }
        }
        $dataBag = array();
        return view('login', $dataBag);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->forget(['isAdminLogin', 'loginAdminID']);
        //Session::forget('isAdminLogin');
        //Session::forget('loginAdminID');

        $request->session()->forget([
            'max_age_sp',
            'user_data_record',
            'user_data_record',
            'spare_part_cost',
            'no_req_fails',
            'stock_out_cost',
            'rate_of_interest_working_capital',
            'total_spare_in_stock',

            'inventory_carrying_cost_rate',
            'probability_failures',
            'fail_assumption',

            'cost_of_failure_probability_failure_cost',
            'including_inventory_carrying_cost_annualy_with_probability',
            'total_computation'
        ]);



        return redirect()->route('login');
    }


    public function resetAdminPassword($id)
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'adminList';
        $dataBag['adminInfo'] = User::findOrFail($id);
        return view('backend.admin.admins.admin_reset_password', $dataBag);
    }

    public function updateAdminPassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required',
            'confirm_password' => 'required'
        ], [
            'password' => 'Please enter password.',
            'confirm_password' => 'Please enter confirm password.'
        ]);

        $password = $request->input('password');
        $confirm_password = $request->input('confirm_password');
        if ($password == $confirm_password) {
            $admin = User::findOrFail($id);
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





    public function forgetPassword(Request $request)
    {

        if ($request->isMethod('post')) {

            $rules = [
                'email' => ['required', 'email', 'exists:users'],
            ];
            $message = [];
            $validator = Validator::make($request->all(), $rules, $message);
            if ($validator->fails()) {

                //dd($validator);
                $request->session()->flash('text-color', 'danger');
                $request->session()->flash('msg', 'Sorry! this email-id not registered.');

                $validator->validate();
            }


            $email = trim($request->input('email'));



            $arr = User::where('email',  $email)->first();

            if (!empty($arr)) {



                $user_id = $arr->id;
                $first_name = $arr->first_name;
                $last_name = $arr->last_name;
                $token = md5(csrf_token() . "-" . uniqid(rand(), true) . "-" . microtime(TRUE) . "-" . $user_id);

                $url = route('userResetPassword', ['token' => $token]);
                $update = User::where('email', '=', $email)->update(['remember_token' => $token]);


                $temp_data = EmailTemplate::where('mail_id', 'forgot_password')->first();
                $template_data = $temp_data;


                $content = $template_data->content;
                $subject = $template_data->subject;

                $content = str_replace("{{link}}", $url, $content);
                $content = str_replace("{{first_name}}", $first_name, $content);
                $content = str_replace("{{last_name}}", $last_name, $content);
                $content = str_replace("{{email}}", $email, $content);
                $content = str_replace("{{SITE_NAME}}", config("constants.site_name"), $content);

                //echo $content; die; // config("constants.site_name")

                $subject = str_replace("{{SITE_NAME}}", config("constants.site_name"), $subject);

                $emailData = array();
                //$emailData['subject'] = trim($template_data->subject);
                $emailData['subject'] = $subject;
                $emailData['template_data'] = trim($content);

                $GeneralSetting_to_email = GeneralSetting::where([['setting_id', 'to_email']])->get();
                $GeneralSetting_from_email = GeneralSetting::where([['setting_id', 'from_email']])->get();
                $GeneralSetting_from_name = GeneralSetting::where([['setting_id', 'from_name']])->get();

                $emailData['from_name'] =  $GeneralSetting_from_name[0]->content;
                $emailData['from_email'] = env('MAIL_FROM_ADDRESS'); //$GeneralSetting_from_email[0]->content;
                $emailData['to_email'] = $GeneralSetting_to_email[0]->content;
                $emailData['to_email'] = $email;
                //echo $emailData['template_data'];die;
                //echo "<pre>"; print_r($emailData); die;
                // dd($emailData);


                if ($update) {
                    Mail::send(['html' => 'emails.password'], ['data' => $emailData], function ($message) use ($emailData) {
                        $message->from($emailData['from_email'], $emailData['from_name']);
                        $message->to($emailData['to_email'])->subject($emailData['subject']);
                        // $message->bcc('ambarish@karmicksolutions.com');
                    });

                    //return back()->with('msg', 'Password reset link sent to your mail, please chech your mail, thankyou.')->with('msg_class', 'alert alert-success');
                    $request->session()->flash('text-color', 'success');
                    $request->session()->flash('msg', 'Password reset link sent to your mail, please check your mail, thank you.');
                    return back();
                } else {

                    //return back()->with('msg', 'Sorry! error occured during update.')->with('msg_class', 'alert alert-danger');
                    $request->session()->flash('text-color', 'danger');
                    $request->session()->flash('msg', 'Sorry! error occured during update.');
                    return back();
                }
            } else {
                $request->session()->flash('text-color', 'danger');
                $request->session()->flash('msg', 'Sorry! this email-id not registered.');


                return back()->with('msg', 'Sorry! this email-id not registered.')->with('msg_class', 'alert alert-danger');
            }
        } else {
            return view('user_forgot_password');
        }
    }

    public function resetPassword(Request $request, $token)
    {

        $arr = User::where('remember_token', '=', $token)->first();

        // dd($arr);
        if (!empty($arr)) {
            $request->session()->put('token', $token);
            return view('user_reset_password');
        } else {
            $request->session()->flash('text-color', 'danger');
            $request->session()->flash('msg', 'Sorry! Authorization token is not valid.');
            return back()->route('userResetPassword');
        }
    }

    public function resetPasswordAction(Request $request)
    {

        $rules = [
            'password' => 'required|min:8',
            'confirm_password' => 'required|same:password'
        ];

        $message = ['confirm_password.same' => 'The password should be same as the new password.'];

        $validator = Validator::make($request->all(), $rules, $message);
        if ($validator->fails()) {
            return  $validator->validate();
        }


        $password = bcrypt(trim($request->input('password')));
        $token = trim($request->input('token'));

        $arr = User::where('remember_token', $token)->first();

        //dd($arr);


        if ($arr) {



            $email = $arr->email;
            $first_name = $arr->first_name;
            $last_name = $arr->last_name;

            //$update = $arr->update(['password' => $password]); 
            $update = User::where('remember_token', '=', $token)->update(['password' => $password]);

            $temp_data = EmailTemplate::where('mail_id', 'reset_password')->get();
            $template_data = $temp_data[0];

            $content = $template_data->content;
            $subject = $template_data->subject;

            $content = str_replace("{{first_name}}", $first_name, $content);
            $content = str_replace("{{last_name}}", $last_name, $content);
            $content = str_replace("{{email}}", $email, $content);
            $content = str_replace("{{password}}", $request->input('password'), $content);
            $content = str_replace("{{SITE_NAME}}", config("constants.site_name"), $content);

            //echo $content; die; // config("constants.site_name")

            $subject = str_replace("{{SITE_NAME}}", config("constants.site_name"), $subject);

            $emailData = array();
            //$emailData['subject'] = trim($template_data->subject);
            $emailData['subject'] = $subject;
            $emailData['template_data'] = trim($content);

            $GeneralSetting_to_email = GeneralSetting::where([['setting_id', 'to_email']])->get();
            $GeneralSetting_from_email = GeneralSetting::where([['setting_id', 'from_email']])->get();
            $GeneralSetting_from_name = GeneralSetting::where([['setting_id', 'from_name']])->get();

            $emailData['from_name'] = $GeneralSetting_from_name[0]->content;
            $emailData['from_email'] = env('MAIL_FROM_ADDRESS'); //$GeneralSetting_from_email[0]->content;
            $emailData['to_email'] = $GeneralSetting_to_email[0]->content;
            $emailData['to_email'] = $email;
            //echo $emailData['template_data'];die;
            //echo "<pre>"; print_r($emailData); die;
            // dd($emailData);



            Mail::send(['html' => 'emails.password'], ['data' => $emailData], function ($message) use ($emailData) {
                $message->from($emailData['from_email'], $emailData['from_name']);
                $message->to($emailData['to_email'])->subject($emailData['subject']);
                $message->bcc('ambarish@karmicksolutions.com');
            });

            $request->session()->flash('text-color', 'success');
            $request->session()->flash('msg', 'Your password changed successfully, please login, thank you.');


            return redirect()->route('login');
        } else {
            $request->session()->flash('text-color', 'danger');
            $request->session()->flash('msg', 'Your authorization toekn is not valid. Please check your mail.');
            return back();
        }
    }
}
