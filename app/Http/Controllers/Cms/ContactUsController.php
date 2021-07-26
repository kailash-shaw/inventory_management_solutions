<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactMaster;
use Carbon\Carbon;
use Validator;
use Session;
use Image;
use Auth;
use DB;

class ContactUsController extends Controller
{
    public function index()
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'contactUsList';
        $dataBag['allRecords'] = ContactMaster::where('status', '!=', 3)->count();
        $dataBag['listRecords'] = ContactMaster::where('status', '!=', 3)->orderBy('id', 'desc')->get();//->paginate(10);
        return view('backend.admin.contact_us.list', $dataBag);
    }

    
    /*public function delete($id)
    {
        $CmsPage = CmsPage::findOrFail($id)->delete();
        return back()->with('msg', 'Cms page deleted successfully')
        ->with('msg_class', 'alert alert-success');
    }*/

    public function view($id)
    {
        $dataBag = array();
        $dataBag['chMenu'] = 'contactUsList';
        $dataBag['pageInfo'] = ContactMaster::findOrFail($id);
        return view('backend.admin.contact_us.view', $dataBag);
    }

    /*public function update(Request $request, $id)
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
        if ($CmsPage->save()) {
            return back()->with('msg', 'Cms page updated successfully')
            ->with('msg_class', 'alert alert-success');
        }
        return back();
    }*/
	
	

	public function ajaxList(Request $request) {
        
        if ($request->ajax()) {
			
			$arrSearch[] = ['status', '<>', '3'];

			$search = $request->input('search');
			$search = $search['value'];
			
			$from_date = $request->input('searchByFromdate');
			$to_date = $request->input('searchByTodate');
			$date_from = '';
			$date_to = '';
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
				
			if ($date_from != '') {
                $arrSearch[] = ['created_at', '>=', $date_from];					
            }
            if ($date_to != '') {
                $arrSearch[] = ['created_at', '<=', $date_to];
            }
			
			
			 			
            /*$areacode = $request->input('areacode');
            $country = $request->input('country');
            $state = $request->input('state');
            $date_from = $request->input('date_from');
            $date_to = $request->input('date_to');
            $status = $request->input('status');

            $arrSearch[] = ['areacode_master.status', '<>', '3'];


            if ($areacode != '') {
                $arrSearch[] = ['areacode_master.areacode', 'like', '%' . $areacode . '%'];
            }
            if ($country != '') {
                $arrSearch[] = ['areacode_master.country', $country];
            }
            if ($state != '') {
                $arrSearch[] = ['areacode_master.state', $state];
            }


            
            if ($status != '') {
                $arrSearch[] = ['areacode_master.status', $status];
            }*/




            $jobs = DB::table('contact_us_master')->select('*');
                 
			$jobs = $jobs->where(function ($query)use ($search) {
                if ($search != '') {
                    $query->orWhere('first_name', 'like', '%' . $search . '%');
					$query->orWhere('last_name', 'like', '%' . $search . '%');
					$query->orWhere('email', 'like', '%' . $search . '%');
                }
            });

				 
            $jobs = $jobs->where($arrSearch);

            $jobs = $jobs->get();
            $iTotalRecords = count($jobs);
            $iDisplayLength = intval($_REQUEST['length']);
            $iDisplayLength = $iDisplayLength < 0 ? $iTotalRecords : $iDisplayLength;
            $iDisplayStart = intval($_REQUEST['start']);
            $sEcho = intval($_REQUEST['draw']);
            $records = array();
            $records["data"] = array();
            $end = $iDisplayStart + $iDisplayLength;
            $end = $end > $iTotalRecords ? $iTotalRecords : $end;
            $order = $request->input('order');
            $column = array('#', 'first_name', 'last_name', 'email', 'updated_at', 'action');
            if ($order[0]['column'] != '') {
                $column_name = $column[$order[0]['column']];
            } else {
                $column_name = $column[0];
            }
            if ($order[0]['dir'] != '') {
                $asc_desc = $order[0]['dir'];
            } else {
                $asc_desc = 'desc';
            }

            $jobs_1 = DB::table('contact_us_master')->select('*');
            $jobs_1 = $jobs_1->where(function ($query)use ($search) {
                if ($search != '') {
                    $query->orWhere('first_name', 'like', '%' . $search . '%');
					$query->orWhere('last_name', 'like', '%' . $search . '%');
					$query->orWhere('email', 'like', '%' . $search . '%');
                }
            });
            $jobs_1 = $jobs_1->where($arrSearch);


            $jobs_1 = $jobs_1->orderBy($column_name, $asc_desc)
                    ->skip($iDisplayStart)
                    ->take($iDisplayLength);
                    //->get();
					
			$jobs_1 =  $jobs_1;		
			$sql =  $jobs_1->toSql();		
			$jobs_1 =  $jobs_1->get();			

            //->toSql();
            //dd($jobs);
            //die;
            $count = $iDisplayStart;
            foreach ($jobs_1 as $t) {
                
                ++$count;
                $records["data"][] = array(
                    $count,
                    $t->first_name,
                    $t->last_name,
                    $t->email,
                    //$t->updated_at,
					date('d F, Y', strtotime($t->created_at)),
                    '<a class="arcs-action" href="'. route('contactus.view', array('id' => $t->id)) .'"><i class="feather icon-eye"></i></a>'
                    
                );
            }
            $records["draw"] = $sEcho;
            $records["recordsTotal"] = $iTotalRecords;
            $records["recordsFiltered"] = $iTotalRecords;
			$records["search"] = $arrSearch;
			$records["sql"] = $date_from;
            echo json_encode($records);
        }
    }
	
	
}
