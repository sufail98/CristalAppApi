<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentHolidayRegister extends Model
{
    protected $table = 'tbl_StudentHolidayRegister';
    protected $primaryKey = 'holidayId';
        public $timestamps = false;


    protected $fillable = [
        "holidayId",
        "date",
        "holidayName",
        "narration",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
