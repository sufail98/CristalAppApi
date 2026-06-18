<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentAttendanceDetails extends Model
{
    protected $table = 'tbl_StudentAttendanceDetails';
    protected $primaryKey = 'StudentattendanceDetailsId';
        public $timestamps = false;


    protected $fillable = [
        "StudentattendanceMasterId",
        "AdmissionNo",
        "status",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
