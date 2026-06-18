<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentAttendanceMaster extends Model
{
        protected $table = 'tbl_StudentAttendanceMaster';
    protected $primaryKey = 'StudentattendanceMasterId';
        public $timestamps = false;


    protected $fillable = [
        "date",
        "AccYear",
        "AccYear",
        "narration",
        "StandardId",
        "DivisionId",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];

}
