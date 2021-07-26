<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\User;
//use App\Models\Offer;
//use App\Models\UserSubscriptions;
//use App\Models\UserCredits;

use Carbon\Carbon;
use DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'adminDash';		
		
		$from_date = "";
		$to_date = "";
		$date_from = '';
		$date_to = '';
		
		/*if (isset($_POST['searchByFromdate'])) {		
			$from_date = $request->input('searchByFromdate');
			$to_date = $request->input('searchByTodate');
			
			if($from_date != ''){
				$arr_f_d = explode(" ", $from_date);
				$from_dd = $arr_f_d[0];
				if($from_dd < 10 ){
					$from_dd = '0'.$from_dd;
				}
				$from_mm = Carbon::parse($arr_f_d[1])->month;
				if($from_mm < 10 ){
					$from_mm = '0'.$from_mm;
				}					
				$from_yy = $arr_f_d[2];
				
				$date_from = $from_yy.'-'.$from_mm.'-'.$from_dd. ' 00:0:00';	
				
			}
			if($to_date != ''){
				$arr_t_d = explode(" ", $to_date);
				$to_dd = $arr_t_d[0];
				if($to_dd < 10 ){
					$to_dd = '0'.$to_dd;
				}
				$to_mm = Carbon::parse($arr_t_d[1])->month;
				if($to_mm < 10 ){
					$to_mm = '0'.$to_mm;
				}					
				$to_yy = $arr_t_d[2];
				
				$date_to = $to_yy.'-'.$to_mm.'-'.$to_dd. ' 23:59:59';	
				
			}
				
			/ *if ($date_from != '') {
				$arrSearch[] = ['created_at', '>=', $date_from];					
			}
			if ($date_to != '') {
				$arrSearch[] = ['created_at', '<=', $date_to];
			}* /
			
			
			
			$User_total = User::where('status', '!=',3);			
			if ($date_from != '') {
				$User_total = $User_total->where('created_at','>=',$date_from);  		
			}
			if ($date_to != '') {				
				$User_total = $User_total->where('created_at','<=',$date_to);  		
			}			
			$User_total_count = $User_total->count();		
			$dataBag['user_total_count'] = $User_total_count;
			
			$dataBag['user_total_get'] = $User_total->get();
			
			
			$date_now = Carbon::now();
			$arr_date_now = explode(' ',$date_now);		
			//echo $arr_date_now[0]; die;		
			$User_new = User::where('status', '=',1 )->where('created_at', '=',$arr_date_now[0]);
			if ($date_from != '') {
				$User_new = $User_new->where('created_at','>=',$date_from);  		
			}
			if ($date_to != '') {				
				$User_new = $User_new->where('created_at','<=',$date_to);  		
			}
			$User_new_count = $User_new->count();		
			$dataBag['user_new_count'] = $User_new_count;
			
			if ($date_from != '' || $date_to != '') {
				$User_active = User::where('status', '=',1 );
			}else{
				$last_month = Carbon::now()->subDays(30);		
				$User_active = User::where('status', '=',1 )->where('last_login', '>=', $last_month);
			}
			
			if ($date_from != '') {
				$User_active = $User_active->where('last_login','>=',$date_from);  		
			}
			if ($date_to != '') {				
				$User_active = $User_active->where('last_login','<=',$date_to);  		
			}
			$User_active_count = $User_active->count();		
			$dataBag['user_active_count'] = $User_active_count;
			
			$User_offer_follow = Offer::where('status', '!=',3 )->where('offer_type', '=', 'follow');
			if ($date_from != '') {
				$User_offer_follow = $User_offer_follow->where('created_at','>=',$date_from);  		
			}
			if ($date_to != '') {				
				$User_offer_follow = $User_offer_follow->where('created_at','<=',$date_to);  		
			}
			$User_offer_follow_count = $User_offer_follow->count();		
			$dataBag['user_offer_follow_count'] = $User_offer_follow_count;
			
			$User_offer_stream = Offer::where('status', '!=',3 )->where('offer_type', '=', 'stream');
			if ($date_from != '') {
				$User_offer_stream = $User_offer_stream->where('created_at','>=',$date_from);  		
			}
			if ($date_to != '') {				
				$User_offer_stream = $User_offer_stream->where('created_at','<=',$date_to);  		
			}
			$User_offer_stream_count = $User_offer_stream->count();		
			$dataBag['user_offer_stream_count'] = $User_offer_stream_count;
			
			$User_offer_follow_fulfill = Offer::where('status', '!=',3 )->where('offer_type', '=', 'follow')->where('total_credit_balance', '=', 0);
			if ($date_from != '') {
				$User_offer_follow_fulfill = $User_offer_follow_fulfill->where('updated_at','>=',$date_from);  		
			}
			if ($date_to != '') {				
				$User_offer_follow_fulfill = $User_offer_follow_fulfill->where('updated_at','<=',$date_to);  		
			}
			$User_offer_follow_fulfill_count = $User_offer_follow_fulfill->count();		
			$dataBag['user_offer_follow_fulfill_count'] = $User_offer_follow_fulfill_count;
			
			$User_offer_stream_fulfill = Offer::where('status', '!=',3 )->where('offer_type', '=', 'stream')->where('total_credit_balance', '=', 0);
			if ($date_from != '') {
				$User_offer_stream_fulfill = $User_offer_stream_fulfill->where('updated_at','>=',$date_from);  		
			}
			if ($date_to != '') {				
				$User_offer_stream_fulfill = $User_offer_stream_fulfill->where('updated_at','<=',$date_to);  		
			}
			$User_offer_stream_fulfill_count = $User_offer_stream_fulfill->count();		
			$dataBag['user_offer_stream_fulfill_count'] = $User_offer_stream_fulfill_count;
			
			$User_offer_total = Offer::where('status', '!=',3 );
			if ($date_from != '') {
				$User_offer_total = $User_offer_total->where('created_at','>=',$date_from);  		
			}
			if ($date_to != '') {				
				$User_offer_total = $User_offer_total->where('created_at','<=',$date_to);  		
			}
			$User_offer_total_count = $User_offer_total->count();		
			$dataBag['user_offer_total_count'] = $User_offer_total_count;
			
			$User_offer_total_fulfill = Offer::where('status', '!=',3 )->where('total_credit_balance', '=', 0);
			if ($date_from != '') {
				$User_offer_total_fulfill = $User_offer_total_fulfill->where('updated_at','>=',$date_from);  		
			}
			if ($date_to != '') {				
				$User_offer_total_fulfill = $User_offer_total_fulfill->where('updated_at','<=',$date_to);  		
			}
			$User_offer_total_fulfill_count = $User_offer_total_fulfill->count();		
			$dataBag['user_offer_total_fulfill_count'] = $User_offer_total_fulfill_count;
			
			$UserSubscriptions_total = UserSubscriptions::where('payment_status', '=',1 )->where('pay_amount', '>', 0);
			if ($date_from != '') {
				$UserSubscriptions_total = $UserSubscriptions_total->where('created_at','>=',$date_from);  		
			}
			if ($date_to != '') {				
				$UserSubscriptions_total = $UserSubscriptions_total->where('created_at','<=',$date_to);  		
			}
			$UserSubscriptions_total_count = $UserSubscriptions_total->count();		
			$dataBag['user_subscriptions_total_count'] = $UserSubscriptions_total_count;
			
			
			/ *$UserCredits_total = UserCredits::where('payment_status', '=',1 )->where('pay_amount', '>', 0);
			$UserCredits_total_count = $UserCredits_total->count();		
			$dataBag['user_credits_total_count'] = $UserCredits_total_count;* /	
			$UserCredits_total = DB::table('user_credits')
						->select(DB::raw('SUM(credit) as total_credit'))
					   ->where('payment_status', '=',1 )
					   ->where('pay_amount', '>', 0);
						//->get(); 						
			if ($date_from != '') {
				$UserCredits_total = $UserCredits_total->where('created_at','>=',$date_from);  		
			}
			if ($date_to != '') {				
				$UserCredits_total = $UserCredits_total->where('created_at','<=',$date_to);  		
			}
			$UserCredits_total = $UserCredits_total->get();
			$user_credits_total_count = $UserCredits_total[0]->total_credit;		
			$dataBag['user_credits_total_count'] = $user_credits_total_count;
			
			
			$result_total_amount = DB::table('withdraw_money')
						->select(DB::raw('SUM(amount) as total_amount'));                   
					    //->get(); 
			if ($date_from != '') {
				$result_total_amount = $result_total_amount->where('created_at','>=',$date_from);  		
			}
			if ($date_to != '') {				
				$result_total_amount = $result_total_amount->where('created_at','<=',$date_to);  		
			}			
			$result_total_amount = $result_total_amount->get();		
			$total_amount = $result_total_amount[0]->total_amount;		
			$dataBag['total_payouts'] = $total_amount;			
			
			
			$result_subscriptions_total_amount = DB::table('user_subscriptions')
						->select(DB::raw('SUM(pay_amount) as total_amount'));                   
					    //->get();   
			if ($date_from != '') {
				$result_subscriptions_total_amount = $result_subscriptions_total_amount->where('created_at','>=',$date_from);  		
			}
			if ($date_to != '') {				
				$result_subscriptions_total_amount = $result_subscriptions_total_amount->where('created_at','<=',$date_to);  		
			}
			$result_subscriptions_total_amount = $result_subscriptions_total_amount->get();			
			$subscriptions_total_amount = $result_subscriptions_total_amount[0]->total_amount;	
			
			$result_credits_total_amount = DB::table('user_credits')
						->select(DB::raw('SUM(pay_amount) as total_amount'));                   
					    //->get();
			if ($date_from != '') {
				$result_credits_total_amount = $result_credits_total_amount->where('created_at','>=',$date_from);  		
			}
			if ($date_to != '') {				
				$result_credits_total_amount = $result_credits_total_amount->where('created_at','<=',$date_to);  		
			}	
			$result_credits_total_amount = $result_credits_total_amount->get();				
			$credits_total_amount = $result_credits_total_amount[0]->total_amount;	

			$total_earnings = $subscriptions_total_amount + $credits_total_amount;
			
			$dataBag['total_earnings'] = $total_earnings;
			
			
			
		
		}else{
			
			$User_total = User::where('status', '!=',3 );
			$User_total_count = $User_total->count();		
			$dataBag['user_total_count'] = $User_total_count;
			
			$dataBag['user_total_get'] = $User_total->get();
			
			
			$date_now = Carbon::now();
			$arr_date_now = explode(' ',$date_now);		
			//echo $arr_date_now[0]; die;		
			$User_new = User::where('status', '=',1 )->where('created_at', '=',$arr_date_now[0]);
			$User_new_count = $User_new->count();		
			$dataBag['user_new_count'] = $User_new_count;
			
			$last_month = Carbon::now()->subDays(30);		
			$User_active = User::where('status', '=',1 )->where('last_login', '>=', $last_month);
			$User_active_count = $User_active->count();		
			$dataBag['user_active_count'] = $User_active_count;
			
			$User_offer_follow = Offer::where('status', '!=',3 )->where('offer_type', '=', 'follow');
			$User_offer_follow_count = $User_offer_follow->count();		
			$dataBag['user_offer_follow_count'] = $User_offer_follow_count;
			
			$User_offer_stream = Offer::where('status', '!=',3 )->where('offer_type', '=', 'stream');
			$User_offer_stream_count = $User_offer_stream->count();		
			$dataBag['user_offer_stream_count'] = $User_offer_stream_count;
			
			$User_offer_follow_fulfill = Offer::where('status', '!=',3 )->where('offer_type', '=', 'follow')->where('total_credit_balance', '=', 0);
			$User_offer_follow_fulfill_count = $User_offer_follow_fulfill->count();		
			$dataBag['user_offer_follow_fulfill_count'] = $User_offer_follow_fulfill_count;
			
			$User_offer_stream_fulfill = Offer::where('status', '!=',3 )->where('offer_type', '=', 'stream')->where('total_credit_balance', '=', 0);
			$User_offer_stream_fulfill_count = $User_offer_stream_fulfill->count();		
			$dataBag['user_offer_stream_fulfill_count'] = $User_offer_stream_fulfill_count;
			
			$User_offer_total = Offer::where('status', '!=',3 );
			$User_offer_total_count = $User_offer_total->count();		
			$dataBag['user_offer_total_count'] = $User_offer_total_count;
			
			$User_offer_total_fulfill = Offer::where('status', '!=',3 )->where('total_credit_balance', '=', 0);
			$User_offer_total_fulfill_count = $User_offer_total_fulfill->count();		
			$dataBag['user_offer_total_fulfill_count'] = $User_offer_total_fulfill_count;
			
			$UserSubscriptions_total = UserSubscriptions::where('payment_status', '=',1 )->where('pay_amount', '>', 0);
			$UserSubscriptions_total_count = $UserSubscriptions_total->count();		
			$dataBag['user_subscriptions_total_count'] = $UserSubscriptions_total_count;
			
			
			/ *$UserCredits_total = UserCredits::where('payment_status', '=',1 )->where('pay_amount', '>', 0);
			$UserCredits_total_count = $UserCredits_total->count();		
			$dataBag['user_credits_total_count'] = $UserCredits_total_count;* /	
			$UserCredits_total = DB::table('user_credits')
						->select(DB::raw('SUM(credit) as total_credit'))
					   ->where('payment_status', '=',1 )
					   ->where('pay_amount', '>', 0)
						->get(); 
			$user_credits_total_count = $UserCredits_total[0]->total_credit;		
			$dataBag['user_credits_total_count'] = $user_credits_total_count;
			
			
			$result_total_amount = DB::table('withdraw_money')
						->select(DB::raw('SUM(amount) as total_amount'))                   
					   ->get();   
			$total_amount = $result_total_amount[0]->total_amount;		
			$dataBag['total_payouts'] = $total_amount;
			
			
			
			$result_subscriptions_total_amount = DB::table('user_subscriptions')
						->select(DB::raw('SUM(pay_amount) as total_amount'))                   
					   ->get();   
			$subscriptions_total_amount = $result_subscriptions_total_amount[0]->total_amount;	
			
			$result_credits_total_amount = DB::table('user_credits')
						->select(DB::raw('SUM(pay_amount) as total_amount'))                   
					   ->get();   
			$credits_total_amount = $result_credits_total_amount[0]->total_amount;	

			$total_earnings = $subscriptions_total_amount + $credits_total_amount;
			
			$dataBag['total_earnings'] = $total_earnings;
			
			
		}
		*/
		
		$dataBag['from_date'] = $from_date;
		$dataBag['to_date'] = $to_date;
		
		$dataBag['date_from'] = $date_from;
		$dataBag['date_to'] = $date_to;
		
		
		
				
		
		
		
		
        return view('backend.admin.dashboard', $dataBag);
    }
	
	
	public function chartOffer1(){
		
		$govtRecievablesStatus = DB::select("select LABEL,round(sum(value)/1000000,1) value from (
			select null as link,LABEL,value from (
			select * from (
			select case when 'ALL'='ALL' then 'ALL' else COMPANY end  as link, LABEL,sum(VALUE) value from(
			select * from APEX_BI_GOVT_RCV_V)
			group by  case when 'ALL'='ALL' then 'ALL' else COMPANY end,LABEL
			)
			where link='ALL')
			union all
			select * from (
			select null as link,'Not Yet due for Filing' label,round(SUM(REBATE_AMOUNT)) value
			from  xx_rebate_refund
			where org_id = 10
			and status = 'NOT_REALIZE')
			where 'AL
			L' in ('USD','ALL'))
			group by LABEL");

		$label=[];
		foreach($govtRecievablesStatus as $gs){
			$label[] = $gs->label;
		}
		// return $label;

		$value= [];
		foreach($govtRecievablesStatus as $gs){
			$value[] = $gs->value;
		}
		// return $value;

		$data = array(
			'label' => $label,
			'value' => $value
		);

		// return $data;
		return view('governmentreceivables::dashboard')->with($data);
	} 


	public function chartOffer(Request $request)
	{

		if ($request->ajax()) {

			//$oid = $request->input('oid');

			$dataBag = array();


			//$User = \App\Models\User::select()where('offer_id', '=', $oid)->orderBy('created_at', 'asc')->get();
			//$dataBag['OfferUser'] = $OfferUser;


			/*return view('backend.admin.chart', $dataBag);
			
			{
			  "yearly": [
				{
				  "x": 1996,
				  "y": 322
				},    
				{
				  "x": 2015,
				  "y": 334
				}
			  ],
			  "yearly2": [
				{
				  "x": 1996,
				  "y": 122
				},    
				{
				  "x": 2015,
				  "y": 234
				}
			  ]
			}*/
			
			
			//$arr_ret['yearly'] = array(array('x':1996,'y':322))
			
			/*$arr_ret['yearly'] = ["x" => 1996,"y" => 322];
			
			$arr_ret = array (
    "yearly"  => array("x" => 1996, "y" => 322)
);*/
			
			
			//$json = json_encode($arr_ret);
			//echo $json;
			//return $arr_ret;
			//echo view('backend.admin.chart', $dataBag);
			
			
			
			
			
			
			
			
			
		/*$govtRecievablesStatus = DB::select("select twitch_username,ATE(created_at) as stat_day  from users ");

		$label=[];
		foreach($govtRecievablesStatus as $gs){
			$label[] = $gs->twitch_username;
		}
		// return $label;

		$value= [];
		foreach($govtRecievablesStatus as $gs){
			$value[] = $gs->stat_day;
		}
		// return $value;

		$data = array(
			'label' => $label,
			'value' => $value
		);
			
			
		$json = json_encode($data);	
		echo $json;	*/
		
		$name[]="High - 2013";
		//$name[]="Low - 2013";
		
		$value[]['x']= 1996;
		$value[]['y']= 320;
		
		//$value[]['x']= 1997;
		//$value[]['y']= 324;
		
		$data = array(
			'name' => $name,
			'data' => $value
		);
			
			
		$json = json_encode($data);	
		echo $json;
		
		
			
			
			
			
			
		}
	}
	
	
}
