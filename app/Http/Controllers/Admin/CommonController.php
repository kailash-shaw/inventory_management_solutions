<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class CommonController extends Controller
{
    public function activeInactive()
    {
        if (isset($_GET['operate']) && isset($_GET['change']) && isset($_GET['target'])) {
            if ($_GET['operate'] != '' && $_GET['change'] != '' && $_GET['target'] != '') {
                $tab = base64_decode(trim($_GET['operate']));
                $sts = trim($_GET['change']);
                $id = base64_decode(trim($_GET['target']));
                $res = DB::table($tab)->where('id', $id)->update(['status' => $sts]);
                if ($res) {
                    $msg = '';
                    if ($tab == 'admins' && $sts == '1') {
                        $msg = 'Admin activated successfully.';
                    }
                    if ($tab == 'admins' && $sts == '0') {
                        $msg = 'Admin deactivated successfully.';
                    }
                    if ($msg != '') {
                        return back()->with('msg', $msg)->with('msg_class', 'alert alert-success');
                    }
                }
            }
        }
        return back();
    }
}
