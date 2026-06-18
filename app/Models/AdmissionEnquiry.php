<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmissionEnquiry extends Model
{
    protected $table = 'tbl_FO_AdmissionEnquiry';
    protected $primaryKey = 'EnquiryId';
        public $timestamps = false;


    protected $fillable = [
        "EnquiryId",
        "AccYear",
        "RegistrationNo",
        "Edate",
        "Name",
        "FatherName",
        "PlaceId",
        "PhoneNo",
        "MobileNo",
        "StandardId",
        "DOB",
        "Lastdate",
        "Tentativedate",
        "JoinedStatus",
        "branchId",     
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser',
        "VoucherNo"
    ];
}
