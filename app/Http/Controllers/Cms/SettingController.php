<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Advertisement;
use App\Models\GeneralSetting;
use App\Models\PaypalPaymentGetway;
use App\Models\StripePaymentGetway;
use App\Models\RateSetting;
use App\Models\EmailTemplate;
use Carbon\Carbon;
use Validator;
use Session;
use Image;
use Auth;
use DB;

class SettingController extends Controller
{
   
	public function index() {  
		$dataBag = array();
        $dataBag['chMenu'] = 'general-setting';        
        $dataBag['setting'] = GeneralSetting::where('status', '!=', 3)->orderBy('display_order', 'asc')->get();
        return view('backend.admin.setting.general', $dataBag);		
		
    }

    public function generalAction(Request $request) {       

        $setting = GeneralSetting::where([['status', '1'],])->get();
		
        foreach ($setting as $v) {
			$GeneralSetting = GeneralSetting::findOrFail($v->id);
			$GeneralSetting->content = trim($request->input($v->setting_id));
			$GeneralSetting->save();
        }
		
		return back()->with('msg', 'General Setting updated successfully')
    		->with('msg_class', 'alert alert-success');
    }

	
    public function paypalPaymentGetway() {        
        
        $dataBag = array();     
       
		$dataBag['chMenu'] = 'paypal-setting';     
		$setting = PaypalPaymentGetway::find(1);
		$dataBag['setting'] = $setting;
		
		return view('backend.admin.setting.paypal', $dataBag);
        
    }
   
    public function paypalPaymentGetwayAction(Request $request) {
		
		$PaypalPaymentGetway = PaypalPaymentGetway::findOrFail(1);
		$PaypalPaymentGetway->business_name = trim($request->input('business_name'));
		$PaypalPaymentGetway->sandbox_url = trim($request->input('sandbox_url'));
		$PaypalPaymentGetway->sandbox_ipn_url = trim($request->input('sandbox_ipn_url'));
		$PaypalPaymentGetway->sandbox_user = trim($request->input('sandbox_user'));
		$PaypalPaymentGetway->sandbox_password = trim($request->input('sandbox_password'));
		$PaypalPaymentGetway->live_url = trim($request->input('live_url'));
		$PaypalPaymentGetway->live_ipn_url = trim($request->input('live_ipn_url'));
		$PaypalPaymentGetway->live_user = trim($request->input('live_user'));
		$PaypalPaymentGetway->live_password = trim($request->input('live_password'));
		
		$payment_type = $request->input('payment_type');
		if ($payment_type == 'on') {
            $payment_type = 1;
        } else {
            $payment_type = 0;
        }
		
		
		$PaypalPaymentGetway->payment_type = trim($payment_type);
		$PaypalPaymentGetway->save();
	
		
		
		return back()->with('msg', 'Paypal Setting updated successfully')
    		->with('msg_class', 'alert alert-success');
        
    }

	public function stripePaymentGetway() {        
        
        $dataBag = array();     
       
		$dataBag['chMenu'] = 'stripe-setting';     
		$setting = StripePaymentGetway::find(1);
		$dataBag['setting'] = $setting;
		
		return view('backend.admin.setting.stripe', $dataBag);
        
    }	
	
	public function stripePaymentGetwayAction(Request $request) {
		
		$StripePaymentGetway = StripePaymentGetway::findOrFail(1);
		$StripePaymentGetway->stripe_key = trim($request->input('stripe_key'));
		$StripePaymentGetway->stripe_secret = trim($request->input('stripe_secret'));
		
		
		$payment_type = $request->input('payment_type');
		if ($payment_type == 'on') {
            $payment_type = 1;
        } else {
            $payment_type = 0;
        }
		
		
		$StripePaymentGetway->payment_type = trim($payment_type);
		$StripePaymentGetway->save();
	
		
		
		return back()->with('msg', 'Stripe Setting updated successfully')
    		->with('msg_class', 'alert alert-success');
        
    }
		
    public function creditRate() {  

        $dataBag = array();     
       
		$dataBag['chMenu'] = 'rate-setting';
		$setting = RateSetting::find(1);
		$dataBag['setting'] = $setting;
		
		$dataBag['allRecords'] = RateSetting::where('status', '!=', 3)->count();
        $dataBag['cmsPages'] = RateSetting::where('status', '!=', 3)->orderBy('id', 'desc')->paginate(10);
		
		$rate_date = Carbon::today()->toDateString();
		
		$dataBag['rateDate'] = $rate_date;
		
		return view('backend.admin.setting.rate', $dataBag);
        
    }
   
    public function creditRateAction(Request $request) {
		
		
		
		$rate_date = Carbon::today()->toDateString();
		
		
		$count = RateSetting::where('rate_date', $rate_date)->count();
		$setting = RateSetting::where('rate_date', $rate_date)->get();	
		
		if(!$count){
			
			$RateSetting = new RateSetting;
			$RateSetting->rate_credit  = trim($request->input('rate_credit'));
			$RateSetting->rate_amount = trim($request->input('rate_amount'));
			$RateSetting->rate_date = $rate_date;
			$RateSetting->save();
				
			
			return back()->with('msg', 'Rate Setting updated successfully')
				->with('msg_class', 'alert alert-success');
			
		}else{
			return back()->with('msg', 'Rate Setting updated failed')
				->with('msg_class', 'alert alert-danger');
		}
		
		
		
        
    }

    public function emailTemplate()
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'email-template';
        $dataBag['allRecords'] = EmailTemplate::where('status', '!=', 3)->count();
        $dataBag['listRecords'] = EmailTemplate::where('status', '!=', 3)->orderBy('id', 'desc')->get();//->paginate(10);
        return view('backend.admin.setting.emailTemplate.list', $dataBag);
    }
	
	public function emailTemplateEdit($id)
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'email-template';
        $dataBag['pageInfo'] = EmailTemplate::findOrFail($id);
        return view('backend.admin.setting.emailTemplate.addedit', $dataBag);
    }


	
	public function emailTemplateAction(Request $request, $id)
    {		
        $request->validate([
            'subject' => 'required',
			'content' => 'required',
		],[
            'subject' => 'Please enter subject',
			'content' => 'Please enter subject',
           
        ]);

        $obj = EmailTemplate::findOrFail($id);
        $obj->subject = trim($request->input('subject'));
		$obj->content = trim($request->input('content'));
        if ($obj->save()) {
            return back()->with('msg', 'Email Template updated successfully')
            ->with('msg_class', 'alert alert-success');
        }
        return back();
    }


}
