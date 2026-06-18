<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dialylogs extends Model
{
    protected $table = 'tbl_FO_Dialylogs';
     protected $primaryKey = 'DailyLogsId';
     public $timestamps = false;


    protected $fillable = [
        "DailyLogsId",
        "log_date",
        "notes",
        "created_by",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
        
    ];
}
