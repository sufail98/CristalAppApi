<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    //
    protected $table = 'tbl_District';
    protected $primaryKey = 'DistrictId';
        public $timestamps = false;


    protected $fillable = [
        "District",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
