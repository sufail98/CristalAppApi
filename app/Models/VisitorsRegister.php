<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitorsRegister extends Model
{
     protected $table = 'tbl_FO_VisitorsRegister';
     protected $primaryKey = 'VisitorsId';
     public $timestamps = false;


    protected $fillable = [
        "VisitorsId",
        "visitorName",
        "Address",
        "Phone",
        "idProof",
        "purpose",
        "person_to_meet",
        "in_time",
        "out_time",
        "remarks",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser',
        "branchId"
        
    ];
}
