<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class AjaxController extends Controller
{
    public function checkSlug(Request $request)
    {
        $slug = trim($request->input('slug'));
        $tabName = trim($request->input('tabName'));
        $tabId = trim($request->input('tabId'));

        $ck = DB::table($tabName)->where('slug', '=', $slug)->where('id', '!=', $tabId)
        ->where('status', '!=', '3')->count();
        if ($ck > 0) {
            return "false";
        } else {
            return "true";
        }
    }
}
