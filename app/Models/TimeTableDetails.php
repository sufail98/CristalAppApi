<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeTableDetails extends Model
{
        protected $table = 'tbl_TimeTableDetails';
    protected $primaryKey = 'timeTableDetailsId';
        public $timestamps = false;


    protected $fillable = [
        "timeTableMasterId",
        "DayName",
        "PeriodNo",
        "SubjectId",
        "userId",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
