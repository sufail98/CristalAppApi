<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeePaymentCancel extends Model
{
    protected $table = 'tbl_FeePaymentCancel';
    protected $primaryKey = 'FeeCancelId';
        public $timestamps = false;


    protected $fillable = [
        "FeeCancelId",
        "FeePaymentDetailsId",
        "AccYear",
        "AdmNo",
        "StandardId",
        "DivisionId",
        "FeeMonthId",
        "LedgerId",
        "FeeCancelDate",
        "Amount",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];


    public function accYearRelation()
    {
        return $this->belongsTo(AccYear::class, 'AccYear', 'AccYear');
    }
}
