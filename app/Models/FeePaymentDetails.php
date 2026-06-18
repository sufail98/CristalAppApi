<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeePaymentDetails extends Model
{
    protected $table = 'Tbl_FeePaymentDetails';
    protected $primaryKey = 'FeePaymentDetailsId';
        public $timestamps = false;


    protected $fillable = [
        "FeePaymentDetailsId",
        "FeePaymentMasterId",
        "AccYear",
        "FeeMonthId",
        "LedgerId",
        "DueAmount",
        "PaidAmount",
        "PaidStatus",
        "ChequeNo",
        "ChequeDate",
        "UserId",
        "ExtraDate",
        "Extra1",
        "Extra2",
        "FeeAmount",
        "taxId",
        "taxType",
        "taxAmount",
        "FloodCess",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
