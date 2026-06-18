<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusRegister extends Model
{
    protected $table = 'tbl_BusRegister';
    protected $primaryKey = 'BusRegisterId';
        public $timestamps = false;


    protected $fillable = [
        "AdmNo",
        "VehicleId",
        "RouteId",
        "BoardingPointId",
        "DOJ",
        "Fare",
        "Remark",
        "Status",
        "AccYear",
        "StandardId",
        "DivisionId",
        "UpdateStatus",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
