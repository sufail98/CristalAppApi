<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CallLogs extends Model
{
    protected $table = 'tbl_FO_CallLogs';
     protected $primaryKey = 'CallLogId';
     public $timestamps = false;


    protected $fillable = [
        "CallLogId",
        "caller_name",
        "phone",
        "call_type",
        "purpose",
        "message",
        "forwarded_to",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
        
    ];
}
