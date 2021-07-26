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

use Mail;
use Illuminate\Validation\Rule;
use App\Models\EmailTemplate;
use App\Models\GeneralSetting;



class AdminLoginController extends Controller
{
    public function login()
    {
        $dataBag = array();
        return view('backend.admin.admin_login', $dataBag);
    }

    public function loginAction(Request $request)
    {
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

        $isDelete = Admin::where('email', '=', $email)->first();
        if (!empty($isDelete) && $isDelete->status == 3) {
            return back()->with('msg', 'Sorry! Account not found')
                ->with('msg_class', 'alert alert-danger')
                ->with('msg_title', 'Invalid Authentication');
        }

        if (Auth::guard('admin')->attempt(['email' => $email, 'password' => $password])) {

            $status = Auth::guard('admin')->user()->status;
            if ($status == 0) {
                Auth::guard('admin')->logout();
                return back()->with('msg', 'Sorry! Your account has deactivated')
                    ->with('msg_class', 'alert alert-danger')
                    ->with('msg_title', 'Account Deactivated');
            }
            Session::put('isAdminLogin', 'YES');
            Session::put('loginAdminID', Auth::guard('admin')->user()->id);
            if ($remember_me == '1') {
                setcookie(config("constants.app_name") . "_admin_email", $email, time() + (86400 * 30));
                setcookie(config("constants.app_name") . "_admin_password", $password, time() + (86400 * 30));
            } else {
                unset($_COOKIE[config("constants.app_name") . '_admin_email']);
                unset($_COOKIE[config("constants.app_name") . '_admin_password']);
                setcookie(config("constants.app_name") . "_admin_email", '', time() - 3600);
                setcookie(config("constants.app_name") . "_admin_password", '', time() - 3600);
            }
            return redirect()->route('admin.dashboard');
        } else {
            return back()->with('msg', 'Email or Password Incorrect')
                ->with('msg_class', 'alert alert-danger')
                ->with('msg_title', 'Invalid Authentication');
        };
    }







    public function forgetPassword(Request $request)
    {

        if ($request->isMethod('post')) {

            $rules = [
                'email' => ['required', 'email', 'exists:admins'],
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



            $arr = Admin::where('email',  $email)->first();

            if (!empty($arr)) {



                $user_id = $arr->id;
                $first_name = $arr->first_name;
                $last_name = $arr->last_name;
                $token = md5(csrf_token() . "-" . uniqid(rand(), true) . "-" . microtime(TRUE) . "-" . $user_id);

                $url = route('resetPassword', ['token' => $token]);
                $update = Admin::where('email', '=', $email)->update(['remember_token' => $token]);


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

                $emailData['from_name'] = $GeneralSetting_from_name[0]->content;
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
                    $request->session()->flash('forgetModal', 'Sorry! error occured during update.');
                    return back();
                }
            } else {
                $request->session()->flash('text-color', 'danger');
                $request->session()->flash('msg', 'Sorry! this email-id not registered.');
                // return  $validator->validate();

                return back()->with('msg', 'Sorry! this email-id not registered.')->with('msg_class', 'alert alert-danger');
            }


            return back();
        } else {
            return view('backend.admin.admin_forgot_password');
        }
    }

    public function resetPassword(Request $request, $token)
    {

        $arr = Admin::where('remember_token', '=', $token)->first();
        if (!empty($arr)) {
            $request->session()->put('token', $token);
            return view('backend.admin.admin_reset_password');
        } else {
            $request->session()->flash('text-color', 'danger');
            $request->session()->flash('msg', 'Sorry! Authorization token is not valid.');
            return back()->route('forgetPassword');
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

        $arr = Admin::where('remember_token', $token)->first();

        //dd($arr);


        if ($arr) {



            $email = $arr->email;
            $first_name = $arr->first_name;
            $last_name = $arr->last_name;

            //$update = $arr->update(['password' => $password]); 
            $update = Admin::where('remember_token', '=', $token)->update(['password' => $password]);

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
            $request->session()->flash('msg', 'Your password changed successfully, please login, thankyou.');


            return redirect()->route('admin.login');
        } else {
            $request->session()->flash('text-color', 'danger');
            $request->session()->flash('msg', 'Your authorization toekn is not valid. Please check your mail.');
            return back();
        }
    }
}
