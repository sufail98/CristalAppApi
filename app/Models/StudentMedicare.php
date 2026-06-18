<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentMedicare extends Model
{
     protected $table = 'tbl_StudentMedicare';
    protected $primaryKey = 'MId';
        public $timestamps = false;


    protected $fillable = [
        "MId",
        "Admno",
        "AccYear",
        "Doctor",
        "Hospital",
        "Prescription",
        "Date",
        "Medicine",
        "ConsultationFee",
        "MedicineAmount",
        "Report",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
