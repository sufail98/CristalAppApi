<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Standard extends Model
{
    protected $table = 'tbl_Standard';
    protected $primaryKey = 'StandardId';
        public $timestamps = false;


    protected $fillable = [
        "Standard",
        "StandardWord",
        "OrderNo",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        "ModifiedDate",
        "ModifiedUser"
    ];
}
