<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentsRegister extends Model
{
    protected $table = 'tbl_FO_AppointmentsRegister';
     protected $primaryKey = 'AppointmentsRegisterId';
     public $timestamps = false;


    protected $fillable = [
        "AppointmentsRegisterId",
        "visitor_id",
        "visitorName",
        "Address",
        "Phone",
        "idProof",
        "staff_id",
        "meeting_date",
        "meeting_time",
        "purpose",
        "status",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser',
        "branchId"


       

        
    ];
}
