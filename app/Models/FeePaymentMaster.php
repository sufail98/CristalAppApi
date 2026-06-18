<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeePaymentMaster extends Model
{
    protected $table = 'Tbl_FeePaymentMaster';
    protected $primaryKey = 'FeePaymentMasterId';
        public $timestamps = false;


    protected $fillable = [
        "FeePaymentMasterId",
        "VoucherNo",
        "InvoiceNo",
        "suffixPrefixId",
        "Date",
        "Admno",
        "AccYear",
        "LedgerId",
        "TotalAmount",
        "PaidAmount",
        "Balance",
        "Discount",
        "totalTax",
        "totalFloodCess",
        "status",
        "Narration",
        "FinancialYearId",
        "Canceled",
        "postedStatus",
        "PostedBy",
        "PostedDate",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
