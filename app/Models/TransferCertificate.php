<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransferCertificate extends Model
{
    protected $table = 'tbl_TransferCertificate';
    protected $primaryKey = 'transferId';
        public $timestamps = false;


    protected $fillable = [
        "transferId",
        "tcNo",
        "accYear",
        "admisionNo",
        "recognizedSchool",
        "name",
        "parentrelationship",
        "identification",
        "nationality",
        "religionandCommunity",
        "belongsTo",
        "dateofBirth",
        "dateofBirthInWords",
        "standard",
        "standardInWords",
        "dateOfAdmission",
        "higherStandard",
        "higherStandardWord",
        "feesDue",
        "feeConcession",
        "lastDate",
        "removedDate",
        "dateofApplication",
        "dateofIssue",
        "reason",
        "intendsProceeding",
        "dateofVaccination",
        "schoolDaysDate",
        "schoolDaysAttended",
        "generalConduct",
        "place",
        "date",
        "MotherName",
        "StdonAdm",
        "Higher_Std",
        "Higher_StdInWords",
        "Games",
        "Failed",
        "Sub1",
        "Sub2",
        "Sub3",
        "Sub4",
        "Sub5",
        "Sub6",
        "LastAppearExam",
        "Remark",
        "NCC",
        "IssuedAccYear",
        "DateOfFirstAdmission",
        "StandardFirstAdmission",
        "Address",
        "StdId",
        "DivId",
        "PassOrFail",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
