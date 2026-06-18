<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
     protected $table = 'tbl_Route';
    protected $primaryKey = 'RouteId';
        public $timestamps = false;


    protected $fillable = [
        "VehicleId",
        "Route",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
