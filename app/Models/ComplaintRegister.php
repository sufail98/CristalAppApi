<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComplaintRegister extends Model
{
    protected $table = 'tbl_FO_ComplaintRegister';
     protected $primaryKey = 'ComplaintRegisterId';
     public $timestamps = false;


    protected $fillable = [
        "ComplaintRegisterId",
        "name",
        "phone",
        "category",
        "complaint",
        "priority",
        "assigned_to",
        "status",
        "remarks",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
        
    ];
}
