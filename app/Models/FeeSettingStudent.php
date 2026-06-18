<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeSettingStudent extends Model
{
    protected $table = 'tbl_FeeSettingStudent';
    protected $primaryKey = 'StudentFeeSettingId';
        public $timestamps = false;


    protected $fillable = [
        "StudentFeeSettingId",
        "AccYear",
        "Date",
        "Admno",
        "FeeMonthId",
        "LedgerId",
        "Narration",
        "Amount",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser',
        "taxtype",
        "taxId"
    ];
}
