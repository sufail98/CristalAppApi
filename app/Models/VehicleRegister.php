<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleRegister extends Model
{
    protected $table = 'tbl_VehicleRegister';
    protected $primaryKey = 'VehicleId';
        public $timestamps = false;


    protected $fillable = [
        "VehicleNo",
        "VehicleTypeId",
        "VehicleRegisterNo",
        "StaffId",
        "NoOfSeat",
        "Status",
        "LedgerId",
        "InsuranceStart",
        "InsuranceEnd",
        "TaxStart",
        "TaxEnd",
        "PollutionStart",
        "PollutionEnd",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
