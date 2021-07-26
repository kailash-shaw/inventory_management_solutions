<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ContactMaster extends Model {

    protected $table = 'contact_us_master';
    protected $primaryKey = "id";
    protected $fillable = [
        'first_name',
        'email',
        'last_name',
        'status',
        'msg'
    ];

}
