<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeSetting extends Model
{
    protected $table = 'tbl_FeeSetting';
    protected $primaryKey = 'FeeSettingId';
        public $timestamps = false;


    protected $fillable = [
        "FeeSettingId",
        "AccYear",
        "LedgerId",
        "StandardId",
        "FeeMonthId",
        "Amount",
        "StartingDate",
        "DueDate",
        "Refundable",
        "NewAdmission",
        "Consession",
        "Status",
        "taxId",
        "taxType",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
