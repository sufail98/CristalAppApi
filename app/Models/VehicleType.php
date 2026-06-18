<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleType extends Model
{
     protected $table = 'tbl_VehicleType';
    protected $primaryKey = 'VehicleTypeId';
        public $timestamps = false;


    protected $fillable = [
        "VehicleType",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
