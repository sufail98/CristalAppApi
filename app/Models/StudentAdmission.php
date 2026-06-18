<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;

class StudentAdmission extends Model
{
    use HasApiTokens;
    protected $table = 'tbl_StudentAdmission';
    protected $primaryKey = 'AdmissionId';
        public $timestamps = false;


    protected $fillable = [
        "AccYear" ,
        "Admno" ,
        "Scode" ,
        "SectionId" ,
        "Name" ,
        "Gender" ,
        "AadharNo" ,
        "Father" ,
        "Mother" ,
        "Guardian" ,
        "Relation" ,
        "Occupation" ,
        "HouseName" ,
        "Street" ,
        "PlaceId" ,
        "PostId" ,
        "DistrictId" ,
        "StateId" ,
        "NationalityId" ,
        "LandPhone" ,
        "Mobile" ,
        "Email" ,
        "PreTcNo" ,
        "PreTcDate" ,
        "PretcSchool" ,
        "DOJ" ,
        "DOB" ,
        "BloodGroup" ,
        "ReligionId" ,
        "CategoryId" ,
        "CasteId" ,
        "StdIdonAdm" ,
        "DivIdonAdm" ,
        "MadrassaAdmNo" ,
        "MadrassaStdid" ,
        "MadrassaDivId" ,
        "MediumId" ,
        "FirstLanId" ,
        "SecondLanId" ,
        "MotherTongueId" ,
        "Deformity" ,
        "IdentityMark1" ,
        "IdentityMark2" ,
        "TcNumber" ,
        "TcDate" ,
        "TcStdId" ,
        "TcDivId" ,
        "ConsessionTypeId" ,
        "RelativeStatus" ,
        "BusStatus" ,
        "ActiveStatus" ,
        "VaccinationDate" ,
        "MotherMobile" ,
        "BankName" ,
        "AccountNo" ,
        "ArtsSchool" ,
        "ArtsDistrict" ,
        "ArtsState" ,
        "ArtsNational" ,
        "SportsSchool" ,
        "SportsDistrict" ,
        "SportsState" ,
        "SportsNational" ,
        "PreviousClass" ,
        "HostelStatus" ,
        "DOBInWords" ,
        "PlaceofBirth" ,
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser',
        "PassportNo",
        "PassportExpiry",
        "IqamaNo",
        "IqamaExpiry",
        "FatherIqamaNo",
        "MotherIqamaNo"
    ];

    
}
